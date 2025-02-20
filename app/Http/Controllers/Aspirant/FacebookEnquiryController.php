<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\PaytmChecksum;
use App\Models\Aspirant\Staging\UserDetail;
use App\Models\Aspirant\Staging\UserCompaignDetail;
use App\Models\Aspirant\Staging\UserPlanDetail;
use App\Models\Aspirant\Staging\FreeUserExamDetail;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PaymentTransaction;
use Carbon\Carbon;
use DB;
use Session;
use Razorpay\Api\Api;


class FacebookEnquiryController extends Controller
{
	public $version = '9';
	public $pageName = "DM Enquiry";
    public $chat_app = "chat-db";
	public function __construct()
    {
        $this->middleware('validAspirant');
       $this->middleware('validRole:ADMIN,DMARKETING,SUPPORT');
    }

	public function index(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);
        $planDetail  = DB::connection($ob->db)->table('plan_details')->select('plan_code', 'plan_name', 'sub_title')->where('plan_status', '2')->get();

        $messageDetails  = DB::connection($this->chat_app)->table('message_details')->select('id','msg_data')->where('msg_type','text')->where('msg_mode','WHATSAPP')->where('msg_data','Hello! Can I get more info on this?')->groupBy('msg_data')->get();

        return view('aspirant.facebook_enquiry.view',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'Enquiries' => $planDetail, 'messageDetails' => $messageDetails]);

    }

    public function store(Request $request)
    {

        //Store 

        $ob = GetCommon::getUserDetails($request);

        $planCode = $request->plan_code;
        $date = $request->date;
        $fromTime = $request->from_time;
        $toTime = $request->to_time;
        $msgData = $request->msg_data;

        $passWord = $request->pass_word;
        
        if($passWord != "2421"){
    		return "<h3>Invalid Password...</h3>";
    	}

        $planDetails = DB::connection($ob->db)->table('plan_details')->select('plan_name','sub_title')->where('plan_code', $planCode)->first();
       

        $messageDetails = DB::connection($this->chat_app)
        ->table('message_details')
        ->select('from_user_name', 'from_user_mobile', 'created_at')
        ->when(!empty($msgData), fn($query) => $query->where('msg_data', 'LIKE', "%{$msgData}%"))
        ->when(!empty($date), fn($query) => $query->whereDate('created_at', $date))
        ->when(!empty($fromTime), fn($query) => $query->whereTime('created_at', '>=', $fromTime))
        ->when(!empty($toTime), fn($query) => $query->whereTime('created_at', '<=', $toTime))
        ->get();
    

        $paidUserDetails = DB::connection($ob->db)->select("SELECT user_mobile FROM admin_development.user_details 
         where user_code in (select user_code from admin_development.user_plan_details 
         where plan_code = '".$planCode."')");
          $paidUsers = array();
          if(count($paidUserDetails) > 0){
          foreach($paidUserDetails as $up){
          $paidUsers[] = $up->user_mobile;
          }
          }
          
          $totalCount = count($messageDetails);

          foreach ($messageDetails as $key => $enq) {
              $status = in_array($enq->from_user_mobile, $paidUsers);
              
              // Assign the value to the object property correctly
              $enq->payment_status = $status ? 'Subscribed' : 'UnSubscribed';
          }

        return view('aspirant.facebook_enquiry.list',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'messageDetails' => $messageDetails, 'planCode' => $planCode, 'planDetails' => $planDetails, 'date' => $date, 'fromTime' => $fromTime, 'toTime' => $toTime, 'msgData' => $msgData]);
       
    }

  
    public function downloadExcel(Request $request, $planCode, $date, $fromTime, $toTime, $msgData)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = base64_decode($planCode);
        $planDetail = DB::connection($ob->db)->table('plan_details')->where('plan_code', $planCode)->first();
        if(empty($planDetail)) {
            return "No Plan Found..";
        }

       
        $messageDetails = DB::connection($this->chat_app)
        ->table('message_details')
        ->select('from_user_name', 'from_user_mobile', 'created_at')
        ->when(!empty($msgData), fn($query) => $query->where('msg_data', 'LIKE', "%{$msgData}%"))
        ->when(!empty($date), fn($query) => $query->whereDate('created_at', $date));
        if($fromTime != 'null'){
            $messageDetails = $messageDetails->when(!empty($fromTime), fn($query) => $query->whereTime('created_at', '>=', $fromTime));
        }
        if($toTime != 'null'){
            $messageDetails = $messageDetails->when(!empty($toTime), fn($query) => $query->whereTime('created_at', '<=', $toTime));
        }
        
        $messageDetails = $messageDetails->get();
    
    

        #dd($messageDetails);
        $paidUserDetails = DB::connection($ob->db)->select("SELECT user_mobile FROM admin_development.user_details 
        where user_code in (select user_code from admin_development.user_plan_details 
        where plan_code = '".$planCode."')");
         $paidUsers = array();
         if(count($paidUserDetails) > 0){
         foreach($paidUserDetails as $up){
         $paidUsers[] = $up->user_mobile;
         }
         }
         
         foreach ($messageDetails as $key => $enq) {
             $status = in_array($enq->from_user_mobile, $paidUsers);
             
             // Assign the value to the object property correctly
             $enq->payment_status = $status ? 'Subscribed' : 'UnSubscribed';
         }

        $totalCount = count($messageDetails);

        $filename = $planCode."_Enquiry_users".date('Y-m-d').".xls";
        //$contents = "<tr><td>testdata1</td><td>testdata2 </td> <td>testdata2 </td> </tr> \n";
        header('Content-type: application/ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename='.$filename);
        
        //echo $contents;
      

        $contents = "No \t User Name \t User Number \t Enquiry Date \t Status \n";
        $j = 1;
        foreach ($messageDetails as $value) 
        {

            $contents .= "".$j." \t ";
            $contents .= "".$value->from_user_name == '' ? '' : $value->from_user_name." \t ";
            $contents .= "".$value->from_user_mobile." \t ";
            $contents .= "".Carbon::parse($value->created_at)->format('d-m-Y h:i A')." \t ";
            $contents .= "".$value->payment_status." \t ";

            $contents .= " \n";

            $j++;
        }

        echo $contents;

    }


 }