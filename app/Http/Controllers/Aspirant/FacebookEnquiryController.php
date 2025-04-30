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
       $this->middleware('validRole:ADMIN,DMARKETING,SUPPORT,TELECALLING');
    }

    public function index(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);
        $type = request()->query('type');

        if($type == 'support'){

            $version = "12";

        }else{

            $version = $this->version;

        }
        $planDetail  = DB::connection($ob->db)->table('plan_details')->select('plan_code', 'plan_name', 'sub_title')->where('plan_status', '2')->get();

        $messageDetails  = DB::connection($this->chat_app)->table('message_details')->select('id','msg_data')->where('msg_type','text')->where('msg_mode','WHATSAPP')->where('msg_data','Hello! Can I get more info on this?')->groupBy('msg_data')->get();

        return view('aspirant.facebook_enquiry.view',  ['role' => $ob, 'v' => $version, 'pageName' => $this->pageName, 'Enquiries' => $planDetail, 'messageDetails' => $messageDetails, 'type' => $type]);

    }

    public function store(Request $request)
    {

        // Validate password
        if ($request->pass_word !== "2421") {
            return "<h3>Invalid Password...</h3>";
        }
    
        // Get user details
        $ob = GetCommon::getUserDetails($request);

        $type = request()->query('type');

        if($type == 'support'){

            $version = "12";

        }else{

            $version = $this->version;

        }
        
        $planCode = $request->plan_code;
    
        // Fetch plan details
        $planDetails = DB::connection($ob->db)
            ->table('plan_details')
            ->select('plan_name', 'sub_title')
            ->where('plan_code', $planCode)
            ->first();
    
           
        // Fetch message details with dynamic filtering
        $messageDetails = DB::connection($this->chat_app)
        ->table('message_details')
        ->select('from_user_name', 'from_user_mobile', 'created_at')
        ->when($request->msg_data, function ($query) use ($request) {
            return $query->where('msg_data', 'LIKE', "%{$request->msg_data}%");
        })
        ->when($request->from_date_time, function ($query) use ($request) {
            return $query->where('created_at', '>=', $request->from_date_time);
        })
        ->when($request->to_date_time, function ($query) use ($request) {
            return $query->where('created_at', '<=', $request->to_date_time);
        })
        ->get();

        // $messageDetails = DB::connection($this->chat_app)
        // ->table('message_details')
        // ->select('from_user_name', 'from_user_mobile', 'created_at')
        // ->when($request->msg_data, function ($query) use ($request) {
        //     return $query->where('msg_data', 'LIKE', "%{$request->msg_data}%");
        // })
        // ->when(!empty($request->from_date_time), function ($query) use ($request) {
        //     return $query->where('created_at', '>=', date('Y-m-d H:i:s', strtotime($request->from_date_time)));
        // })
        // ->when(!empty($request->to_date_time), function ($query) use ($request) {
        //     return $query->where('created_at', '<=', date('Y-m-d H:i:s', strtotime($request->to_date_time)));
        // })
        // ->where('from_user_name', '!=', 'careemateadmin')
        // ->get();
    
        // Get all paid user mobile numbers in a single query
        $paidUsers = DB::connection($ob->db)
            ->table('admin_development.user_details')
            ->whereIn('user_code', function ($query) use ($planCode) {
                $query->select('user_code')
                    ->from('admin_development.user_plan_details')
                    ->where('plan_code', $planCode);
            })
            ->pluck('user_mobile')
            ->toArray();
    
        // Fetch call statuses in a single query
        $callStatuses = DB::connection($ob->db)
            ->table('facebookenquiry_call_status')
            ->whereIn('mobile_number', $messageDetails->pluck('from_user_mobile'))
            ->pluck('status', 'mobile_number')
            ->toArray();
    
        $descriptions = DB::connection($ob->db)
            ->table('facebookenquiry_call_status')
            ->whereIn('mobile_number', $messageDetails->pluck('from_user_mobile'))
            ->pluck('description', 'mobile_number')
            ->toArray();
    
        // Process message details
        foreach ($messageDetails as $enq) {
            $enq->payment_status = in_array($enq->from_user_mobile, $paidUsers) ? 'Subscribed' : 'UnSubscribed';
            $enq->status = $callStatuses[$enq->from_user_mobile] ?? "No Record Found";
            $enq->description = $descriptions[$enq->from_user_mobile] ?? "No Record Found";
        }
    
        return view('aspirant.facebook_enquiry.list', ['role' => $ob,'v' => $version,'pageName' => $this->pageName,'messageDetails' => $messageDetails,'planCode' => $planCode,'planDetails' => $planDetails,'from_date_time' => $request->from_date_time,'to_date_time' => $request->to_date_time,'msgData' => $request->msg_data, 'type' => $type]);
    }
    

  
    public function downloadExcel(Request $request, $planCode, $from_date_time, $to_date_time, $msgData)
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
        ->when($msgData, function ($query) use ($msgData) {
            return $query->where('msg_data', 'LIKE', "%{$msgData}%");
        })
        ->when(!empty($from_date_time), function ($query) use ($from_date_time) {
            return $query->where('created_at', '>=', date('Y-m-d H:i:s', strtotime($from_date_time)));
        })
        ->when(!empty($to_date_time), function ($query) use ($to_date_time) {
            return $query->where('created_at', '<=', date('Y-m-d H:i:s', strtotime($to_date_time)));
        })
        ->where('from_user_name', '!=', 'careemateadmin')
        ->get();
    

        // $messageDetails = DB::connection($this->chat_app)
        // ->table('message_details')
        // ->select('from_user_name', 'from_user_mobile', 'created_at')
        // ->when(!empty($msgData), fn($query) => $query->where('msg_data', 'LIKE', "%{$msgData}%"))
        // ->when(!empty($date), fn($query) => $query->where('created_at', $date));
        // if($from_date_time != 'null'){
        //     $messageDetails = $messageDetails->when(!empty($from_date_time), fn($query) => $query->where('created_at', '>=', $from_date_time));
        // }
        // if($to_date_time != 'null'){
        //     $messageDetails = $messageDetails->when(!empty($to_date_time), fn($query) => $query->whereTime('created_at', '<=', $to_date_time));
        // }
        
        // $messageDetails = $messageDetails->get();

       
        $paidUserDetails = DB::connection($ob->db)->select("SELECT user_mobile FROM admin_development.user_details 
        where user_code in (select user_code from admin_development.user_plan_details 
        where plan_code = '".$planCode."')");
         $paidUsers = array();
         if(count($paidUserDetails) > 0){
         foreach($paidUserDetails as $up){
         $paidUsers[] = $up->user_mobile;
         }
         }
         
         foreach ($messageDetails as $enq) {
            $enq->payment_status = in_array($enq->from_user_mobile, $paidUsers) ? 'Subscribed' : 'UnSubscribed';
            $enq->status = $callStatuses[$enq->from_user_mobile] ?? "No Record Found";
            $enq->description = $descriptions[$enq->from_user_mobile] ?? "No Record Found";
        }

        $totalCount = count($messageDetails);

        $filename = $planCode."_Enquiry_users".date('Y-m-d').".xls";
        //$contents = "<tr><td>testdata1</td><td>testdata2 </td> <td>testdata2 </td> </tr> \n";
        header('Content-type: application/ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename='.$filename);
        
        //echo $contents;
      

        $contents = "No \t User Name \t User Number \t Status \t Description \t Enquiry Date \t Payment Status \n";
        $j = 1;
        foreach ($messageDetails as $value) 
        {

            $contents .= "".$j." \t ";
            $contents .= "".$value->from_user_name == '' ? '' : $value->from_user_name." \t ";
            $contents .= "".$value->from_user_mobile." \t ";
            $contents .= "".$value->status." \t ";
            $contents .= "".$value->description." \t ";
            $contents .= "".Carbon::parse($value->created_at)->format('d-m-Y h:i A')." \t ";
            $contents .= "".$value->payment_status." \t ";

            $contents .= " \n";

            $j++;
        }

        echo $contents;

    }

    public function statusUpdate(Request $request){

        
        $ob = GetCommon::getUserDetails($request);

        dd($ob);

        DB::table('facebookenquiry_call_status')->updateOrInsert(
            ['mobile_number' => $request->messageId], // Condition to check if the record exists
            [
                "status"      => $request->status,
                "description" => $request->description,
                "updated_at"  => now(), 
                "created_at"  => now()  
            ]
        );

     return response()->json(['success' => true, 'message' => 'Status updated successfully!']);

    }


 }