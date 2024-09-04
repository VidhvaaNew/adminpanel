<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendSms;
use App\Libraries\SendPushNotification;
use App\Libraries\PaytmChecksum;

use App\Models\SchoolV2\Exam;
use App\Models\SchoolV2\ExamSubcategory;
use App\Models\SchoolV2\UserCompaignDetail;
use App\Models\SchoolV2\UserDetail;

use App\Models\SchoolV2\PlanDetail;
use App\Models\SchoolV2\PlanExamDetail;
use App\Models\SchoolV2\UserPaymentDetail;
use App\Models\SchoolV2\UserPlanDetail;

use App\Models\SchoolV2\PushNotification;
use App\Models\SchoolV2\UserNotification;

use DB;
use Session;
use Razorpay\Api\Api;

class PlanOpenController extends Controller
{
    public function __construct()
    {
        $this->middleware('validSchoolV2');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planDetail = DB::connection($ob->db)->table('plan_details')->whereIn('plan_status', ['0','1','2'])->orderBy('id', 'DESC')->get();

        return view('newschool.plan.subscription.en_all_one',  ['role' => $ob, 'v' => '5', 'pageName' => 'Enquired Users', 'plans' => $planDetail]);
    }

    public function viewStore(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $db = $ob->db;

        $userMobile   = trim($request->user_mobile);
        $planCode     = trim($request->plan_code);
        $planDuration = trim($request->plan_duration);
        $planAmount   = trim($request->plan_amount);
        $payMode      = trim($request->pay_mode);
        $payId        = trim($request->payment_id);
        $passWord     = trim($request->user_pwd);

        if($passWord != "8888"){
            return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
        }

        $userDetail = DB::connection($db)->table('user_details')->where('user_mobile', $userMobile)->first();
        if(empty($userDetail)){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! User is not download the APP...."]);
        }

        $userMpin   = $userDetail->user_mpin;
        $userCode   = $userDetail->user_code;
        $userName   = $userDetail->user_name;
        $userEmail  = $userDetail->user_email;
        $userMobile = $userDetail->user_mobile;
        $firebaseToken = $userDetail->firebase_token;
        $packCode = "SE";
        $dateTime = date('Y-m-d H:i:s');
        $mPin     = "1020";

        $packCode     = "W".$this->getPackCode($userCode, $planCode);
        $registerNo    = ($userMpin == "-") ? "".rand(1000, 9999) : $userMpin;

        $userPaymentDetail  = DB::connection($db)->table('user_payment_details')
                                        ->where('user_code', $userCode)->where('plan_code', $planCode)->first();
        $planDetails        = DB::connection($db)->table('plan_details')->where('plan_code', $planCode)->where('plan_status', "2")->first();

        if(empty($planDetails)) {
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Invalid Plan']);
        }

        if(!empty($userPaymentDetail)) {
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'User is already Paid to this Plan']);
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
            $updateStatus = DB::connection($db)->table('user_details')->where('user_mobile', $userMobile)
                                                        ->update(['user_type' => 'PAID', 'user_mpin' => $registerNo, 'updated_at' => $dateTime]);
        }
        else {
            $updateStatus = DB::connection($db)->table('user_details')->where('user_mobile', $userMobile)
                                                        ->update(['user_type' => 'PAID', 'updated_at' => date('Y-m-d H:i:s')]);
        }

        if(!$updateStatus){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'User is not Signup in Application..Status' . $updateStatus]);
        }

        $resultStatus = DB::connection($db)->table('user_payment_details')
                                        ->insert([ 'user_code'         => $userCode,    'plan_code'         => $planCode, 
                                                    'pack_code'         => $packCode,   'pack_status'       => '1',
                                                    'register_no'       => $registerNo, 'plan_amount'       => $planAmount,
                                                    'payment_type'      => $payMode,    'coupon_code'       => "-",
                                                    'net_amount'        => $planAmount, 'order_id'          => "-",
                                                    'payment_id'        => $payId,      'payment_signature' => "-" ,
                                                    'payment_status'    => 'CAPTURED', 
                                                    'created_at'        => $dateTime ,  'updated_at'        => $dateTime ]);

        $resultOneStatus = DB::connection($db)->table('user_plan_details')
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
        $this->sendNotification($userCode, $planCode, $title, $pushMessage, $registerNo, $registerNo, $firebaseToken, $db, $examType);

        //Sending SMS Process
        $msgContent = "Hello $userName, Congratulations! You have successfully subscribed to Vidhvaa classmate ".strip_tags($planName)."%0a ";
        $msgContent .= "package and your student ID is %0a".$mPin .".%0a For security reasons, do not share the ID with anyone else. -VIDHVAA";
        $smsResult = SendSms::sendSpringEdgeSms($msgContent, $userMobile);

        return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "User is updated successfully.."]);

        
    }

    public function getPackCode($userCode, $planCode)
    {
        $newUserCode = substr($userCode, 2);
        $newPlanCode = substr($planCode, 3);
        $newPlanCode = str_replace('D', '', $newPlanCode);
        $packCode = 'PCK'.$newUserCode.$newPlanCode;
        return $packCode;
    }

    public function sendNotification($user_firebase_id, $message, $title, $user_code, $mpin, $planCode, $registerNo, $db)
    {
        $planDetails =  DB::connection($db)->table('plan_details')->where('plan_code', $planCode)->first();

        $type = "online";
        $commonColorCode = "#FFFFFF";

        if (strpos($registerNo, 'G2') !== false) {
            $commonColorCode = "#E6EE9C";
        }
        else if (strpos($registerNo, 'G4') !== false) {
            $commonColorCode = "#FFCC80";
        }
        

        if($planDetails)
        {
            if($planDetails->online_exam_status == 1){
                $type = "online";
                
            }

            if($planDetails->daily_exam_status == 1){
                $type = "daily";
                
            }
        }

        $dataNotification = array (
                    'title'                   => $title, 
                    'message'                 => $message,
                    "background_color"        => $commonColorCode,
                    "title_color"             => "#000000",
                    "message_color"           => "#000000",
                    "title_size"              => "18",
                    "message_size"            => "16",
                    "open_direct"             => "0",
                    'flag'                    => 'subscription',
                    'type'                    => $type,
                    'user_type'               => 'PAID',
                    'action'                  => 'okay',
                    'open_direct'             => '1',
                    'reg_no'                  => "REGISTER NO :".$mpin,
                    'notification_design_type'=> '4'
            );

        $api_key = "AAAAlUyHTRE:APA91bHjKlc1Ts2IzGGGU3HJ95o1rraredHVY33R6Kp4KalDVSY0uaMwxhulT5dEX7S7RmmybogzRZWwD7aO_uuqoxBGpZ-09Puc9E2tApBgwsLpvPLngC2XJawWdE3KX9z7x8b_VHJT";

        $url = 'https://fcm.googleapis.com/fcm/send';

        $fields = array (
            'registration_ids' => array (
                    $user_firebase_id
            ),
            "notification" => array (
                "android_channel_id" => 101,
                "sound"              => "default",
                "body"               =>  strip_tags($message),
                "title"              => strip_tags($title),
                "content_available"  => true,
                "priority"           => "high"
             ),
            'data' => array (
                    'channel_name'       => 'vidhvaa',
                    'channel_id'         => '110',
                    'channel_description'=> 'vidhvaa',
                    'title'              => strip_tags($title), 
                    'message'            => strip_tags($message),
                    "background_color"   => $commonColorCode,
                    "title_color"        => "#000000",
                    "message_color"      => "#000000",
                    "title_size"         => "18",
                    "message_size"       => "16",
                    "open_direct"        => "0",
                    'flag'               => 'subscription',
                    'type'               => $type,
                    'user_type'          => 'PAID',
                    'action'             => 'okay',
                    'open_direct'        => '1',
                    'reg_no'                  => "REGISTER NO :".$mpin,
                    'notification_design_type'=>  '4'
            )
        );

        //header includes Content type and api key
        $headers = array(
            'Content-Type:application/json',
            'Authorization:key='.$api_key
        );
                    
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
            die('FCM Send Error: ' . curl_error($ch));
        }
        curl_close($ch);

        $dateTime = date("Y-m-d H:i:s");
        $ny_time  = date('H:i:s');
        $ny_code  = "NY".rand(100000,999999);

        $users        = new PushNotification($db);
        $userplans    = new UserNotification($db);

        $c = DB::connection($db)->table('push_notifications')->insert(['ny_code'            => $ny_code, 
                                        'ny_type'           => $planCode,  
                                        'ur_type'           => "USER", 
                                        'ny_date'           => $dateTime, 
                                        'ny_time'           => $ny_time, 
                                        'ny_title'          => $title, 
                                        'ny_data'           => $message, 
                                        'data_notification' =>  json_encode($dataNotification),
                                        'ny_status'         => '1',
                                        'created_at'        => $dateTime, 
                                        'updated_at'        => $dateTime]);


        $c1 = DB::connection($db)->table('user_notifications')->insert(['ur_code'    => $user_code, 
                                        'ny_code'    => $ny_code,  
                                        'ny_status'  => '1', 
                                        'ur_status'  => '1', 
                                        'created_at' => $dateTime, 
                                        'updated_at' => $dateTime]);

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

    public function getExpiryDate($noOfDays)
    {
        $nowDate = date("Y-m-d");
        $newDate = date('Y-m-d', strtotime($nowDate. ' + '.$noOfDays.' days'));
        $newDay  = date('l', strtotime($newDate));
        
        switch($newDay) {
            case "Monday": 
                $finalDate = date('Y-m-d', strtotime($newDate. ' + 6 days'));
                break;
            case "Tuesday": 
                $finalDate = date('Y-m-d', strtotime($newDate. ' + 5 days'));
                break;
            case "Wednesday": 
                $finalDate = date('Y-m-d', strtotime($newDate. ' + 4 days'));
                break;
            case "Thursday": 
                $finalDate = date('Y-m-d', strtotime($newDate. ' + 3 days'));
              break;
            case "Friday": 
                $finalDate = date('Y-m-d', strtotime($newDate. ' + 2 days'));
                break;
            case "Saturday": 
                $finalDate = date('Y-m-d', strtotime($newDate. ' + 1 days'));
                break;
            case "Sunday": 
                $finalDate = date('Y-m-d', strtotime($newDate));
                break;
            default:
                $finalDate = date('Y-m-d', strtotime($newDate));
              break;
        }

        return $finalDate;

    }

}