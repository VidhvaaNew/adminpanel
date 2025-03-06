<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendSms;
use App\Libraries\SendPushNotification;
use App\Libraries\PaytmChecksum;
use DB;
use Session;
use Razorpay\Api\Api;

class PlanOpenController extends Controller
{
    private $db = "prayer-db";
    public function __construct()
    {
        $this->middleware('validBible');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planDetail = DB::connection($this->db)->table('plan_details')->where('plan_status', '2')->orderBy('id', 'DESC')->get();
        return view('bible.plan.subscription.en_all_one',  ['role' => $ob, 'v' => '5', 'pageName' => 'Enquired Users', 'plans' => $planDetail]);
    }

    public function viewStore(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $userMobile   = trim($request->user_mobile);
        $planCode     = trim($request->plan_code);
        $planDuration = trim($request->plan_duration);
        $planAmount   = trim($request->plan_amount);
        $payMode      = trim($request->pay_mode);
        $payId        = trim($request->payment_id);
        $passWord     = trim($request->user_pwd);

        if($passWord != "2421"){
            return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
        }

        $userDetail = DB::connection($this->db)->table('user_details')->where('user_mobile', $userMobile)->first();
        if(empty($userDetail)){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! User is not download the APP...."]);
        }

        $userMpin   = $userDetail->user_mpin;
        $userCode   = $userDetail->user_code;
        $userName   = $userDetail->user_name;
        $userEmail  = $userDetail->user_email;
        $userMobile = $userDetail->user_mobile;
        $firebaseToken = $userDetail->firebase_token;
        $registerNo    = ($userMpin == "-") ? "".rand(1000, 9999) : $userMpin;
        $packCode      = "M".$this->getPackCode($userCode, $planCode);
        $updateStatus  = false;
        $planEdDate    = "";

        $userPaymentDetail  = DB::connection($this->db)->table('user_payment_details')
                                            ->where('user_code', $userCode)->where('plan_code', $planCode)->first();
        $planDetails        = DB::connection($this->db)->table('plan_details')->where('plan_code', $planCode)->where('plan_status', "2")->first();

        if(empty($planDetails)) {
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Invalid Plan']);
        }

        if(!empty($userPaymentDetail)) {
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'User is already Paid to this Plan']);
        }

         //check other plans
        if($planCode == "PLA2025BIBLE26"){
            $userPlanDetail = DB::connection($this->db)->table('user_plan_details')->where('user_code', $userCode)->where('plan_code', "PLA2025BIBLE27")->first(); 
            if(!empty($userPlanDetail)){
                // return response()->json(['Status' => false, 'Message' => 'You have already registered to தபசு கால வேதாகம வினாடி வினா - 2025'], 200);
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "User Details is already updated...."]);
            }
        }
        if($planCode == "PLA2025BIBLE27"){
            $userPlanDetail = DB::connection($this->db)->table('user_plan_details')->where('user_code', $userCode)->where('plan_code', "PLA2025BIBLE26")->first(); 
            if(!empty($userPlanDetail)){
                // return response()->json(['Status' => false, 'Message' => 'தவக்காலத் திருப்பாடுகளின் விவிலிய வினாடி வினா - 2025'], 200);
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "User Details is already updated...."]);
                 
            }
        }

        $planEdDate  = $planDetails->plan_end_date;
        $expireDate  = date('Y-m-d', strtotime($planDetails->plan_end_date));
        $examType    = "online";
        $planName    = $planDetails->plan_name;
        $noOfDays    = $planDetails->no_of_days;
        $planExamName = $planName;
        $dateTime     = date('Y-m-d H:i:s');

        if($planDetails->online_exam_status == "1") {
            $examType = "online";
        }
        else if($planDetails->schedule_exam_status == "1") {
            $examType = "schedule";
        }

        if($userMpin == "-" || $userMpin == "" ) {
            $updateStatus = DB::connection($this->db)->table('user_details')->where('user_mobile', $userMobile)
                                                        ->update(['user_type' => 'PAID', 'user_mpin' => $registerNo, 'updated_at' => $dateTime]);
        }
        else {
            $updateStatus = DB::connection($this->db)->table('user_details')->where('user_mobile', $userMobile)
                                                        ->update(['user_type' => 'PAID', 'updated_at' => date('Y-m-d H:i:s')]);
        }

        if(!$updateStatus){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'User is not Signup in Application..Status' . $updateStatus]);
        }

        $resultStatus = DB::connection($this->db)->table('user_payment_details')
                                        ->insert([ 'user_code'         => $userCode,    'plan_code'         => $planCode, 
                                                    'pack_code'         => $packCode,   'pack_status'       => '1',
                                                    'register_no'       => $registerNo, 'plan_amount'       => $planAmount,
                                                    'payment_type'      => $payMode,    'coupon_code'       => "-",
                                                    'net_amount'        => $planAmount, 'order_id'          => "-",
                                                    'payment_id'        => $payId,      'payment_signature' => "-" ,
                                                    'payment_status'    => 'CAPTURED', 
                                                    'created_at'        => $dateTime ,  'updated_at'        => $dateTime ]);

        $resultOneStatus = DB::connection($this->db)->table('user_plan_details')
                                        ->insert(['user_code'          => $userCode,    'pack_code'             => $packCode, 
                                                'plan_code'             => $planCode,   'amount'                => $planAmount,
                                                'quantity'              => '1',         'plan_registered_date'  => $dateTime, 
                                                'no_of_days'            => $noOfDays,   'plan_expired_date'     => $expireDate,
                                                'plan_status'           => '1',         'created_at'            => $dateTime, 
                                                'updated_at'            => $dateTime]);

        //Push Notification
        $title        = "Subscription";
        $pushMessage  = "Thank you for subscribing to ".$planName."<br>";
        $pushMessage .= "Your Registration Number :<b>".$registerNo."</b> ";
        $this->sendNotification($userCode, $planCode, $title, $pushMessage, $registerNo, $registerNo, $firebaseToken, $this->db, $examType);

        //Sending SMS Process
        $msgContent = "Hello $userName, Thanks for subscribing ".strip_tags($planName)."%0a Register No : ".$registerNo."%0a ";
        $msgContent .= "M-Pin : ".$registerNo."%0a -VIDHVAA";
        $smsResult = SendSms::sendSpringEdgeSms($msgContent, $userMobile);

        return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "User is updated successfully.."]);
    }

    public function getPackCode($userCode, $planCode)
    {
        $newUserCode = substr($userCode, 2);
        $planCode = str_replace('BIBLE', '', $planCode);
        $packCode = 'W'.$userCode.$planCode.date('mdHis');
        return $packCode;
    }


    public function sendNotification($userCode, $planCode, $title, $message, $registerNo, $mpin, $firebaseToken, $db, $examType)
    {
        $nyDate   = date("Y-m-d");
        $nyTime   = date("H:i:s");
        $dateTime = date("Y-m-d H:i:s");
        $nyCode   = "NY".rand(100000,999999);
        $dataNotification = array (
                    'title'                   => $title, 
                    'message'                 => $message,
                    "background_color"        => "#D4E6F1",
                    "title_color"             => "#133e4e",
                    "message_color"           => "#133e4e",
                    "title_size"              => "18",
                    "message_size"            => "16",
                    "open_direct"             => "0",
                    'flag'                    => 'dashboard',
                    'type'                    => "",
                    'action'                  => 'okay',
                    'open_direct'             => '0',
                    'notification_design_type'=> '3'
            );
        
        $data = ['ny_code' => $nyCode, 'ny_type' => $planCode,  'ur_type' => "USER", 
                        'ny_date' => $dateTime, 'ny_time' => $nyTime, 'ny_title' => $title, 'ny_data' => $message, 
                        'data_notification' => json_encode($dataNotification),
                        'ny_status' => '1', 'created_at' => $dateTime, 'updated_at' => $dateTime];

        $insertStatus = DB::connection($this->db)->table('push_notifications')->insert($data);

        $data1 = ['ur_code' => $userCode, 'ny_code' => $nyCode,  'ny_status' => '1', 
                    'ur_status' => '1', 'created_at' => $dateTime, 'updated_at' => $dateTime];

        $newInsertStatus = DB::connection($this->db)->table('user_notifications')->insert($data1);

        $api_key  = "AAAAlUyHTRE:APA91bHjKlc1Ts2IzGGGU3HJ95o1rraredHVY33R6Kp4KalDVSY0uaMwxhulT5dEX7S7RmmybogzRZWwD7";
        $api_key .="aO_uuqoxBGpZ-09Puc9E2tApBgwsLpvPLngC2XJawWdE3KX9z7x8b_VHJT";
        $url      = 'https://fcm.googleapis.com/fcm/send';

        $fields = array (
            'registration_ids' => array ( $firebaseToken ),
            "notification" => array (
                "android_channel_id" => 101,
                "sound"              => "default",
                "body"               =>  strip_tags($message),
                "title"              => strip_tags($title),
                "content_available"  => true,
                "priority"           => "high"
             ),
            'data' => $dataNotification
        );

        //header includes Content type and api key
        $headers = array( 'Content-Type:application/json', 'Authorization:key='.$api_key );
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
        $result = curl_exec($ch);
        if ($result === FALSE) {
            echo "do nothing";
        }
        curl_close($ch);
    }

    public function sendExternalMail($userEmail, $userName, $registerNo, $examName, $examDate, $planCode, $mpin, $planName)
    {
        $ch = curl_init();
  
        $url = "https://vidhvaa.in/api/send-mail-only";
        $contentData = ['userEmail'   => $userEmail,
                        'userName'    => $userName, 
                        'registerNo'  => $registerNo, 
                        'examName'    => $examName,
                        'packageName' => $planName,
                        'mpin'        => $mpin,
                        'examDate'    => $examDate];
      
        $data = http_build_query($contentData);
      
        $getUrl = $url."?".$data;
      
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_URL, $getUrl);
        curl_setopt($ch, CURLOPT_TIMEOUT, 80);
           
        $response = curl_exec($ch);
            
        /* if(curl_error($ch)){
            echo 'Request Error:' . curl_error($ch);
        }else{
            echo $response;
        }*/
           
        curl_close($ch);
    }

   
}