<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendSms;
use App\Libraries\SendPushNotification;
use App\Libraries\PaytmChecksum;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamSubcategory;
use App\Models\Aspirant\Staging\UserCompaignDetail;
use App\Models\Aspirant\Staging\UserDetail;

use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;
use App\Models\Aspirant\Staging\UserPaymentDetail;
use App\Models\Aspirant\Staging\UserPlanDetail;

use App\Models\Aspirant\Staging\PushNotification;
use App\Models\Aspirant\Staging\UserNotification;

use DB;
use Session;
use Razorpay\Api\Api;

class PlanGeneralOpenController extends Controller
{
    public function viewStore(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $db = "prod-asp-db";

        $userMobile   = trim($request->user_mobile);
        $planCode     = trim($request->plan_code);
        $planDuration = trim($request->plan_duration);
        $planAmount   = trim($request->plan_amount);
        $payMode      = trim($request->pay_mode);
        $payId        = trim($request->payment_id);

        if($request->headers->has('x-api-key'))
        {
            $headerKey = $request->header('x-api-key');

            if($headerKey != "TERETkl0N1FpeTdNMTNZV05TU09DUFhOa2REMEU565608a0523074"){
                return response()->json(['Status' => false, 'Message' => 'Authentication Failure..'], 200);
            }
        }
        else {
            return response()->json(['Status' => false, 'Message' => 'Authentication Failure..'], 200);
        }

       

        $userDetail  = DB::connection($db)->table('user_details')->where('user_mobile', $userMobile)->first();

        if(empty($userDetail)){
        	return response()->json(['status' => false, 'Message' => 'User is not Login to this Mobile Number'], 200);
        }

        $userMpin      = $userDetail->user_mpin;
        $userCode      = $userDetail->user_code;
        $userName      = $userDetail->user_name;
        $userEmail     = $userDetail->user_email;
        $userMobile    = $userDetail->user_mobile;
        $firebaseToken = $userDetail->firebase_token;
        $dateTime      = date('Y-m-d H:i:s');
        $packCode      = "W".$this->getPackCode($userCode, $planCode);
        $registerNo    = $this->generateRegisterNo($planCode, $db);
        $updateStatus  = false;
        $planEdDate    = "";

        
        if($userMpin == "-" || $userMpin == "") {
            $userMpin     = "1020";
            $updateStatus =  DB::connection($db)->table('user_details')->where('user_code', $userCode)->update(['user_type' => 'PAID', 'user_mpin' => '1020']);
        }
        else {
            $updateStatus =  DB::connection($db)->table('user_details')->where('user_code', $userCode)->update(['user_type' => 'PAID', 'updated_at' => date('Y-m-d H:i:s')]);
        }

        if(!$updateStatus){
        	return response()->json(['Status' => false, 'Message' => 'User is not Signup in Application..'], 200);
        }

        $userPaymentDetail  = DB::connection($db)->table('user_payment_details')->where('user_code', $userCode)->where('plan_code', $planCode)->first();
        $planDetails        = DB::connection($db)->table('plan_details')->where('plan_code', $planCode)->whereIn('plan_status', [1,2])->first();

        if(empty($planDetails)) {
            return response()->json(['Status' => false, 'Message' => 'Invalid Plan'], 200);
        }

        if(!empty($userPaymentDetail)) {
            return response()->json(['Status' => false, 'Message' => 'User is already Paid to this Plan'], 200);
        }

        $planEdDate    = $planDetails->plan_end_date;
        $expireDate  = date('Y-m-d', strtotime($planDetails->plan_end_date));
        $examType    = "online";
        $planName    = $planDetails->plan_name;
        $noOfDays    = $planDetails->no_of_days;
        $planExamName  = $planDetails->plan_name;

        if($planDetails->online_exam_status == "1") {
            $examType = "online";
        }
        else if($planDetails->daily_exam_status == "1") {
            $examType = "daily";
        }
        else if($planDetails->schedule_exam_status == "1") {
            $examType = "schedule";
        }

        $resultStatus = DB::connection($db)->table('user_payment_details')->insert([ 'user_code'         => $userCode, 
                                                    'plan_code'         => $planCode, 
                                                    'pack_code'         => $packCode, 
                                                    'pack_status'       => '1',
                                                    'register_no'       => $registerNo,
                                                    'plan_amount'       => $planAmount,
                                                    'payment_type'      => $payMode, 
                                                    'coupon_code'       => "-",
                                                    'net_amount'        => $planAmount,
                                                    'order_id'          => "-",
                                                    'payment_id'        => $payId, 
                                                    'payment_signature' => "-" ,
                                                    'payment_status'    => 'CAPTURED', 
                                                    'created_at'        => $dateTime , 
                                                    'updated_at'        => $dateTime ]);

        $resultOneStatus = DB::connection($db)->table('user_plan_details')->insert(['user_code'          => $userCode,
                                                'pack_code'             => $packCode, 
                                                'plan_code'             => $planCode,
                                                'amount'                => $planAmount,
                                                'quantity'              => '1',
                                                'plan_registered_date'  => $dateTime, 
                                                'no_of_days'            => $noOfDays,
                                                'plan_expired_date'     => $expireDate,
                                                'plan_status'           => '1', 
                                                'created_at'            => $dateTime, 
                                                'updated_at'            => $dateTime]);


        //Push Notification
        $title        = "Subscription";
        $pushMessage  = "Thank you for subscribing to ".$planName."<br>";
        $pushMessage .= "Your Registration Number :<b>".$registerNo."</b> ";
        $pushMessage .= "and M-PIN : <b>".$userMpin."</b> ";

        $this->sendNotification($firebaseToken, $pushMessage, $title, $userCode, $userMpin, $planCode, $registerNo, $db);
         //Sending SMS Process
        $msgContent = "Hello $userName, Thanks for subscribing ".strip_tags($planName)."%0a Register No : ".$registerNo."%0a ";
        $msgContent .= "M-Pin : ".$userMpin."%0a -VIDHVAA";
        $smsResult = SendSms::sendSpringEdgeSms($msgContent, $userMobile);

        if($planCode == "PLA202407D91"){
            $whStatus = $this->sendWhatsApp($userMobile, $registerNo, $userMpin);
        }

        //Sending Email
        //$emailResult = $this->sendExternalMail($userEmail, $userName, $registerNo, $planExamName, $planEdDate, $planCode, $mPin, $planName);

        return response()->json(['Status' => true, 'Message' => 'Plan is opened Successfully'], 200);
     
    }

  



    public function getPackCode($userCode, $planCode)
    {
        $newUserCode = substr($userCode, 2);
        $newPlanCode = substr($planCode, 3);
        $newPlanCode = str_replace('D', '', $newPlanCode);
        $packCode = 'PCK'.$newUserCode.$newPlanCode;
        return $packCode;
    }

    public function generateRegisterNo($planCode, $db)
    {
        if($planCode == "PLA202407D91"){
            $payDetail = DB::connection($db)->table('user_payment_details')->select('register_no')->where('plan_code', $planCode)->orderby('id', 'desc')->first();

            if(empty($payDetail)){
                return "IND7801";
            }

            $oldRegNo = $payDetail->register_no;
            $regNos   = explode("IND78", $oldRegNo);
            $numVal   = floatval($regNos[1]);
            $numVal   = floatval($numVal) + 1;
            $finalNo = "" . $numVal;
            if($numVal < 10){
              $finalNo = "0" . $numVal;
            }
            return "IND78".$finalNo;
        }

        /*$userplans     = new UserPlanDetail($db);
        $userpayments  = new UserPaymentDetail($db);
        $plans         = new PlanDetail($db);
        $planexams     = new PlanExamDetail($db);
        $subcategories = new ExamSubcategory($db);


        $planDetails     = $plans->where('plan_code', $planCode)->where('plan_status', 2)->first();
        $planExamDetails = $planexams->select('ct_code', 'ex_code')->where('plan_code', $planCode)->first();
        $examDetails     = $subcategories->select('ex_short_name', 'ex_code')->get();
        $prefixCode      = "D";
        $prefixExamCode  = "G4";
        $prefixLetter    = "A";
        $prefixNumber    = "001";
        if($planDetails)
        {
            //Get Prefix Exam Code
            $dailyStatus    = $planDetails->daily_exam_status;
            $onlineStatus   = $planDetails->online_exam_status;
            $scheduleStatus = $planDetails->schedule_exam_status;

            if($dailyStatus == "1") {
                $prefixCode = "D";
            }
            else if($onlineStatus == "1") {
                $prefixCode = "L";
            }
            else if($scheduleStatus == "1") {
                $prefixCode = "S";
            }
            //Get Competative Exam Code
            if($planExamDetails)
            {
                $examCode = $planExamDetails->ex_code;

                foreach($examDetails as $exam)
                {
                    if(trim($exam->ex_code) == trim($examCode))
                    {
                        $prefixExamCode = $exam->ex_short_name;
                    }
                }
            }
        }
        $prefix = $prefixCode.$prefixExamCode;
        $onCodes = $userpayments->select('register_no')->where('register_no', 'LIKE', '%'.$prefix.'%')->orderBy('id', 'DESC')->first();
        if($onCodes)
        {
            $temp = explode($prefix, $onCodes->register_no);

            if(sizeof($temp) >= 2)
            {
                $regLetter = substr($temp[1], 0, 1);    // Letter may be A, B...
                $regNumber = substr($temp[1], 1);       // Number may 1,2...

                $regNumber = floatval($regNumber) + 1;
                $prefixLetter = $this->getLetter($regNumber);

                if(floatval($regNumber) < 10) {
                     $prefixNumber = '00'.$regNumber;
                }
                else if(floatval($regNumber) < 100) {
                     $prefixNumber = '0'.$regNumber;
                }
                else {
                    $prefixNumber = $regNumber;
                }
            }
        }
        return $prefix.$prefixLetter.$prefixNumber;*/
    }

    public function generateComboRegisterNo($planCode, $db)
    {
        $userplans     = new UserPlanDetail($db);
        $userpayments  = new UserPaymentDetail($db);
        $plans         = new PlanDetail($db);
        $planexams     = new PlanExamDetail($db);
        $subcategories = new ExamSubcategory($db);


        $planDetails     = $plans->where('plan_code', $planCode)->where('plan_status', 2)->first();
        $planExamDetails = $planexams->select('ct_code', 'ex_code')->where('plan_code', $planCode)->first();
        $examDetails     = $subcategories->select('ex_short_name', 'ex_code')->get();
        $prefixCode      = "D";
        $prefixExamCode  = "";
        $prefixLetter    = "";
        $prefixNumber    = "001";
        $prefix = "COMBO".$prefixExamCode;
        $onCodes = $userpayments->select('register_no')->where('register_no', 'LIKE', '%'.$prefix.'%')->orderBy('id', 'DESC')->first();
        if($onCodes)
        {
            $temp = explode($prefix, $onCodes->register_no);

            if(sizeof($temp) >= 2)
            {
                $regLetter = substr($temp[1], 0, 1);    // Letter may be A, B...
                $regNumber = substr($temp[1], 1);       // Number may 1,2...

                $regNumber = floatval($regNumber) + 1;
                $prefixLetter = $this->getLetter($regNumber);

                if(floatval($regNumber) < 10) {
                     $prefixNumber = '00'.$regNumber;
                }
                else if(floatval($regNumber) < 100) {
                     $prefixNumber = '0'.$regNumber;
                }
                else {
                    $prefixNumber = $regNumber;
                }
            }
        }
        return $prefix.$prefixLetter.$prefixNumber;
    }

    public function getTitle($registerNo)
    {
        $examName = "Vidhvaa";
        if (strpos($registerNo, 'DG') !== false) {
            $examName = "Daily Task Exam";
        }
        else if (strpos($registerNo, 'LG') !== false) {
            $examName = "Live Online Exam";
        }
        return $examName;
    }

    public function getLetter($regNumber)
    {
        $regLetter = "A";
        $fromValue = 1;
        $toValue   = 0;
        $midRange  = 1000;

        if(floatval($regNumber) >= 1 && floatval($regNumber) <= 1000 ) {
            $regLetter = "A";
        }
        else if(floatval($regNumber) >= 1001 && floatval($regNumber) <= 2000 ) {
            $regLetter = "B";
        }
        else if(floatval($regNumber) >= 2001 && floatval($regNumber) <= 3000 ) {
            $regLetter = "C";
        }
        else if(floatval($regNumber) >= 3001 && floatval($regNumber) <= 4000 ) {
            $regLetter = "D";
        }
        else if(floatval($regNumber) >= 4001 && floatval($regNumber) <= 5000 ) {
            $regLetter = "E";
        }
        else if(floatval($regNumber) >= 5001 && floatval($regNumber) <= 6000 ) {
            $regLetter = "F";
        }
        else if(floatval($regNumber) >= 6001 && floatval($regNumber) <= 7000 ) {
            $regLetter = "G";
        }
        else if(floatval($regNumber) >= 7001 && floatval($regNumber) <= 8000 ) {
            $regLetter = "H";
        }
        else if(floatval($regNumber) >= 8001 && floatval($regNumber) <= 9000 ) {
            $regLetter = "I";
        }
        else if(floatval($regNumber) >= 9001 && floatval($regNumber) <= 10000 ) {
            $regLetter = "J";
        }
        else if(floatval($regNumber) >= 10001 && floatval($regNumber) <= 11000 ) {
            $regLetter = "K";
        }
        else if(floatval($regNumber) >= 11001 && floatval($regNumber) <= 12000 ) {
            $regLetter = "L";
        }
        else if(floatval($regNumber) >= 12001 && floatval($regNumber) <= 13000 ) {
            $regLetter = "M";
        }
        else if(floatval($regNumber) >= 13001 && floatval($regNumber) <= 14000 ) {
            $regLetter = "N";
        }
        else if(floatval($regNumber) >= 14001 && floatval($regNumber) <= 15000 ) {
            $regLetter = "O";
        }
        else if(floatval($regNumber) >= 15001 && floatval($regNumber) <= 16000 ) {
            $regLetter = "P";
        }
        else if(floatval($regNumber) >= 16001 && floatval($regNumber) <= 17000 ) {
            $regLetter = "Q";
        }
        else if(floatval($regNumber) >= 17001 && floatval($regNumber) <= 18000 ) {
            $regLetter = "R";
        }
        else if(floatval($regNumber) >= 18001 && floatval($regNumber) <= 19000 ) {
            $regLetter = "S";
        }
        else if(floatval($regNumber) >= 19001 && floatval($regNumber) <= 20000 ) {
            $regLetter = "T";
        }
        else if(floatval($regNumber) >= 20001 && floatval($regNumber) <= 21000 ) {
            $regLetter = "U";
        }
        else if(floatval($regNumber) >= 21001 && floatval($regNumber) <= 22000 ) {
            $regLetter = "V";
        }
        else if(floatval($regNumber) >= 22001 && floatval($regNumber) <= 23000 ) {
            $regLetter = "W";
        }
        else if(floatval($regNumber) >= 23001 && floatval($regNumber) <= 24000 ) {
            $regLetter = "X";
        }
        else if(floatval($regNumber) >= 24001 && floatval($regNumber) <= 25000 ) {
            $regLetter = "Y";
        }
        else if(floatval($regNumber) >= 25001 && floatval($regNumber) <= 26000 ) {
            $regLetter = "Z";
        }
        else {
            $regLetter = "A";
        }
        return $regLetter;
    }



   
     public function sendNotification($firebaseToken, $message, $title, $userCode, $mpin, $planCode, $registerNo, $db)
    {
        $planDetails = DB::connection($db)->table('plan_details')->where('plan_code', $planCode)->first();

        $type = "online";
        $commonColorCode = "#FFCC80";


        if(!empty($planDetails))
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
                    'mpin'                    => "M-PIN :".$mpin,
                    'action'                  => 'okay',
                    'open_direct'             => '1',
                    'reg_no'                  => "REGISTER NO :".$registerNo,
                    'notification_design_type'=> '4'
            );

        $api_key = "AAAAlUyHTRE:APA91bHjKlc1Ts2IzGGGU3HJ95o1rraredHVY33R6Kp4KalDVSY0uaMwxhulT5dEX7S7RmmybogzRZWwD7aO_uuqoxBGpZ-09Puc9E2tApBgwsLpvPLngC2XJawWdE3KX9z7x8b_VHJT";
        $url = 'https://fcm.googleapis.com/fcm/send';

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
                    'mpin'               => "M-PIN :".$mpin,
                    'user_type'          => 'PAID',
                    'action'             => 'okay',
                    'open_direct'        => '1',
                    'reg_no'             => "REGISTER NO :".$registerNo,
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

        $c = DB::connection($db)->table('push_notifications')->insert(['ny_code'   => $ny_code, 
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


        $c1 = DB::connection($db)->table('user_notifications')->insert(['ur_code'    => $userCode, 
                                        'ny_code'    => $ny_code,  
                                        'ny_status'  => '1', 
                                        'ur_status'  => '1', 
                                        'created_at' => $dateTime, 
                                        'updated_at' => $dateTime]);
    }

    public function sendExternalMail($userEmail, $userName, $registerNo, $examName, $examDate, $planCode, $mpin, $planName)
    {
        $ch = curl_init();
  
        $url = "https://admin.vidhvaa.co.in/aspirant/guest/check-mail";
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

    public function sendWhatsApp($userMobile, $regNo, $mPin)
    {
        $chdb       = "chat-db";
        $mobileNo   = "91" . $userMobile;
        $whMobileId = "233602513163523";
        $authToken  = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
        $apiUrl    = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $tempName  = "78_independece_day_exam_subscription";

        $params   = [];
        array_push($params, ["type" => "text", "text" => $regNo]);
        array_push($params, ["type" => "text", "text" => $mPin]);
        $headerParams = [];
        array_push($headerParams, ["type" => "image", "image" => [ "link" => "https://d3t1ql1vwawnhc.cloudfront.net/independence-day/whatsapp_ind.jpg"]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        array_push($components, ["type" => "body", "parameters" => $params]);
        $template = array( "name" => "78_independece_day_exam_subscription", "language"=> array("code" => "en_GB"), "components" => $components );
        $msgData = array( "messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "template", "template"=> $template );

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
            CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json' ),
        ));

        $response  = curl_exec($curl);
        $curlError = curl_errno($curl);

        if ($curlError) {
            $errorMsg = curl_error($curl);
            return "Whatsapp Error :".$errorMsg."\n";
        }

        $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        if($httpcode == 200)
        {
            //Success
            $result = json_decode($response);
            $reply  = $result->messages;

            $replyData = $reply[0];
            $msgId     = $replyData->id;

            $frUserDetail = DB::connection($chdb)->table('user_details')->where('user_mobile', "9384093936")->first();
            $frUserCode = "-";
            $frUserName = "-";
            $frProfile  = "-";
            if(!empty($frUserDetail)){
                $frUserCode = $frUserDetail->user_code;
                $frUserName = $frUserDetail->user_name;
                $frProfile  = $frUserDetail->user_photo_url;
            }

            $toUserDetail = DB::connection($chdb)->table('user_details')->where('user_mobile', $userMobile)->first();
            $toUserCode = "-";
            $toUserName = "-";
            $toProfile  = "-";
            if(!empty($toUserDetail)){
                $toUserCode = $toUserDetail->user_code;
                $toUserName = $toUserDetail->user_name;
                $toProfile  = $toUserDetail->user_photo_url;
            }

            $irStatus = DB::connection($chdb)->table('message_details')
                                            ->insert(['from_user_code' => $frUserCode, 'from_user_name' => $frUserName, 'from_user_mobile' => "9384093936", 
                                                        'from_profile_photo' => $frProfile, 'to_user_code' => $toUserCode, 'to_user_name' => $toUserName, 
                                                        'to_user_mobile' => $userMobile, 'to_profile_photo' => $toProfile, 
                                                        'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $tempName, 
                                                        'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1,
                                                        "created_at"  => date('Y-m-d H:i:s'), "updated_at"  => date('Y-m-d H:i:s')]);

            return $msgId;
            
            
        }

    }

}