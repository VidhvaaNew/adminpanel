<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class WhatsappViewController extends Controller
{
	public $version = '9';
    public $pageName = "Whatsapp View";
    private $mdb = "careermatedb";
    private $mdb1 = "mongodb";
    private $chtdb = "chat-db";
     private $templateName = "womens_day_2025";
    public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING,SUPPORT,TELECALLING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        
        $userWhatDetail = DB::connection($this->chtdb)->table('message_details')->where('msg_img_id', $this->templateName)->get();
        return view('aspirant.dmarketing.whatsapp.view_data_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'userDetail' => $userWhatDetail]);    
    }

    public function indexNew(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        
        $userWhatDetail = DB::connection($this->chtdb)->table('message_details')->where('msg_img_id', $this->templateName)->get();
        return view('aspirant.dmarketing.whatsapp.view_data_new',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'userDetail' => $userWhatDetail]);    
    }

    public function viewMobileOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        
        $userWhatDetail = DB::connection($this->chtdb)->table('message_details')->where('msg_img_id', $this->templateName)->get();
        return view('aspirant.dmarketing.whatsapp.view_data_mobile',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'userDetail' => $userWhatDetail]);    
    }

    public function viewMobileTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $mobile     = trim($request->mobile);
        $userName   = "";
        $paidStatus = " App Not Installed";

        $msgDetail = DB::connection($this->chtdb)->table('message_details')->select('from_user_name', 'from_user_mobile', 'to_user_name', 'to_user_mobile', 
                                                                            'msg_type', 'msg_img_id', 'msg_data','created_at')
                                                                            ->where(function ($query) use ($mobile) {
                                                                                $query->where('from_user_mobile', '=', $mobile)
                                                                                      ->orWhere('to_user_mobile', '=', $mobile);
                                                                            })
                                                                            ->where('app_type', '1')
                                                                            ->orderBy('id', 'ASC')->get();
        $userName = "";
        if(!empty($msgDetail)){
            $userName = $msgDetail[0]->from_user_name;
            if($userName == "careemateadmin"){
                $userName = $msgDetail[0]->to_user_name;
            }
        }

        $userDetail = DB::connection($ob->db)->table('user_details')->select('user_code','user_type')->where('user_mobile', $mobile)->first();
        if(!empty($userDetail)){
          
            $userPlanDetails =DB::connection($ob->db)->select("SELECT plan_code FROM admin_development.user_plan_details where 
                                                                    user_code = '".$userDetail->user_code."' and plan_code in 
                                                                    (select plan_code from admin_development.plan_details where plan_status = '2')");

            if(empty($userPlanDetails)){
                $paidStatus = "App Installed <br> but No Plan Subscribed";
            }
            else {
                $paidStatus = "";
                foreach($userPlanDetails as $uplan){
                    $paidStatus = $paidStatus." ".$uplan->plan_code." : Subscribed <br>";
                }
            }
        }
        
        return view('aspirant.dmarketing.whatsapp.view_data_mobile_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'Data' => $msgDetail,
                                                                                'userMobile' => $mobile, 'userName' => $userName, 'paidStatus' => $paidStatus]);    
    }

    public function getLastMsgDetail(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $msgDetail = DB::connection($this->chtdb)->table('message_details')->select('from_user_name', 'from_user_mobile', 'msg_type', 'msg_img_id', 'msg_data','created_at')
                                                                    ->where('to_user_mobile', '9384093936')
                                                                    ->where('app_type', '1')
                                                                    ->where('msg_type', '!=', 'interactive')
                                                                    ->orderBy('id', 'DESC')->limit(500)
                                                                    ->get();


        return response()->json(['Status' => true, 'Message' => 'success', 'Data' => $msgDetail], 200);
    }

    public function getIndMsgDetail(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $mobile = trim($request->mobile);

        $msgDetail = DB::connection($this->chtdb)->table('message_details')->select('from_user_name', 'from_user_mobile', 'to_user_name', 'to_user_mobile', 
                                                                            'msg_type', 'msg_img_id', 'msg_data','created_at')
                                                                            ->where(function ($query) use ($mobile) {
                                                                                $query->where('from_user_mobile', '=', $mobile)
                                                                                      ->orWhere('to_user_mobile', '=', $mobile);
                                                                            })
                                                                            ->where('app_type', '1')
                                                                            ->orderBy('id', 'ASC')->get();
        $name = "";
        /*if(!empty($msgDetail)){
            $name = $msgDetail[0]->from_user_name;
            if($name == "careemateadmin"){
                $name = $msgDetail[0]->to_user_name;
            }
        }*/

         $userDetail = DB::connection($ob->db)->table('user_details')->select('user_code','user_type')->where('user_mobile', $mobile)->first();

         if(empty($userDetail)){
            $name = $name." App Not Installed";
         }
         else{

            $userPlanDetails =DB::connection($ob->db)->select("SELECT plan_code FROM admin_development.user_plan_details where 
                                                                    user_code = '".$userDetail->user_code."' and plan_code in 
                                                                    (select plan_code from admin_development.plan_details where plan_status = '2')");

            if(empty($userPlanDetails)){
                $name = $name."App Installed <br> but No Plan Subscribed";
            }
            else {

                foreach($userPlanDetails as $uplan){
                    $name = $name." ".$uplan->plan_code." : Subscribed <br>";
                }
            }
         }




        return response()->json(['Status' => true, 'Message' => 'success', 'Data' => $msgDetail, 'urName' => $name], 200);
    }

    public function getIndMsgDetailOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $mobile     = trim($request->mobile);
        $userName   = "";
        $paidStatus = "";
        $msgDetail = DB::connection($this->chtdb)->table('message_details')->select('from_user_name', 'from_user_mobile', 'to_user_name', 'to_user_mobile', 
                                                                            'msg_type', 'msg_img_id', 'msg_data','created_at')
                                                                            ->where(function ($query) use ($mobile) {
                                                                                $query->where('from_user_mobile', '=', $mobile)
                                                                                      ->orWhere('to_user_mobile', '=', $mobile);
                                                                            })
                                                                            ->where('app_type', '1')
                                                                            ->orderBy('id', 'ASC')->get();
        if(!empty($msgDetail)){
            $userName = $msgDetail[0]->from_user_name;
            if($userName == "careemateadmin"){
                $userName = $msgDetail[0]->to_user_name;
            }
        }

        $userDetail = DB::connection($ob->db)->table('user_details')->select('user_code','user_type')->where('user_mobile', $mobile)->first();
        $paidStatus = "";
        if(empty($userDetail)){
            $paidStatus = $paidStatus." App Not Installed";
        }
        else{

            $userPlanDetails =DB::connection($ob->db)->select("SELECT plan_code FROM admin_development.user_plan_details where 
                                                                user_code = '".$userDetail->user_code."' and plan_code in 
                                                                (select plan_code from admin_development.plan_details where plan_status = '2')");

            if(empty($userPlanDetails)){
                $paidStatus = $paidStatus."App Installed <br> but No Plan Subscribed";
            }
            else {

                foreach($userPlanDetails as $uplan){
                    $paidStatus = $paidStatus." ".$uplan->plan_code." : Subscribed <br>";
                }
            }
        }

        return response()->json(['Status' => true, 'Message' => 'success', 'Data' => $msgDetail, 'paidStatus' => $paidStatus, 'userName' => $userName], 200);
    }

     public function sendReply(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $mobileNo = trim($request->id);
        $replyMsg = trim($request->replyMsg);
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;

        $templateDetail = DB::connection($this->mdb)->table('whatsapp_templates')->get();
        if(count($templateDetail) <=0) {
            return response()->json(['Status' => false, 'Message' => 'No Data Found...'], 200);
        }

        $templateOne = $templateDetail[0];
        $whMobileId  = $templateOne["mobile_id"];
        $whMobileNo  = "919384093936";
        $apiUrl      = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $autToken    = $templateOne["api_token"];
        $replyData   = array("preview_url" => false, "body" => $replyMsg);
        $msgData     = array("messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "text", "text" => $replyData);

        $curl = curl_init();
        curl_setopt_array($curl, array(
                CURLOPT_URL => $apiUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode($msgData),
                CURLOPT_HTTPHEADER => array('Authorization: Bearer '.$autToken, 'Content-Type: application/json'),
                ));

        $response  = curl_exec($curl);
        $curlError = curl_errno($curl);

        if ($curlError) {
            $errorMsg = curl_error($curl);
            return response()->json(['Status' => false, 'Message' => $errorMsg], 200);
        }

        $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        if($httpcode == 200)
        {
            $result  = json_decode($response);
            $reply   = $result->messages;
            $repData = $reply[0];
            $repId   = $repData->id;
            $dateTime = date('Y-m-d H:i:s');

            $irStatus1 = DB::connection($this->chtdb)->table('message_details')
                                        ->insert(['from_user_code' => 'UCR10', 'from_user_name' => 'careemateadmin', 'from_user_mobile' => "9384093936", 
                                                    'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-', 
                                                    'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-', 
                                                    'msg_mode' => 'WHATSAPP', 'msg_type' => "REPLY", 'msg_img_id' => $repId, 
                                                    'msg_data' => $replyMsg, 'app_type'=> '1', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);

            return response()->json(['Status' => true, 'Message' => "Message is sent.."], 200);
        }

        return response()->json(['Status' => false, 'Message' => "Message is not sent.."], 200);
    }

    
}