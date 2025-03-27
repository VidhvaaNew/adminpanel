<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendSms;
use Google\Client;
use DB;

class PlanOpenController extends Controller
{
    private $chdb = "chat-db";
    public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planDetail = DB::connection($ob->db)->table('plan_details')->whereIn('plan_status', ['0','1','2'])->orderBy('id', 'DESC')->get();
        return view('aspirant.plan.subscription.en_all_one',  ['role' => $ob, 'v' => '5', 'pageName' => 'Enquired Users', 'plans' => $planDetail]);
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
        $couponCode   = trim($request->coupon_code);

        if($passWord != "2421"){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Invalid Key Value...']);
        }

        $userDetail  = DB::connection($ob->db)->table('user_details')->where('user_mobile', $userMobile)->first();
        if(empty($userDetail)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'User is not signup the application']);
        }

        $userMpin   = $userDetail->user_mpin;
        $userCode   = $userDetail->user_code;
        $userName   = $userDetail->user_name;
        $userEmail  = $userDetail->user_email;
        $userMobile = $userDetail->user_mobile;
        $userType   = $userDetail->user_type;
        $dateTime   = date('Y-m-d H:i:s');
        $firebaseToken = $userDetail->firebase_token;
        $couponCode = ($couponCode == "") ? "-" : $couponCode;
        
        $planDetail = DB::connection($ob->db)->table('plan_details')->where('plan_code', $planCode)->where('plan_status', '2')->first();
        if(empty($planDetail)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Invalid Plan']);
        }

        $userPaymentDetail  = DB::connection($ob->db)->table('user_payment_details')->where('user_code', $userCode)->where('plan_code', $planCode)->first();
        if(!empty($userPaymentDetail)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'User is Already Registered this plan']);
        }

        $expireDate  = date('Y-m-d', strtotime($planDetail->plan_end_date));
        $examType    = "online";
        $planName    = $planDetail->plan_name . $planDetail->sub_title;
        $noOfDays    = $planDetail->no_of_days;
        $plnAmount   = $planDetail->plan_amount;
        $prefixCode  = $planDetail->plan_details;
        $referType   = $planDetail->referal_type;
        $comboStatus = $planDetail->combo_plan_status;

        if($planDetail->online_exam_status == "1") {
            $examType = "online";
        }
        else if($planDetail->daily_exam_status == "1") {
            $examType = "daily";
        }
        else if($planDetail->schedule_exam_status == "1") {
            $examType = "schedule";
        }

        $packCode     = "W".$this->getPackCode($userCode, $planCode);
        $registerNo   = $this->generateRegisterNo($planCode, $db, $userCode, $prefixCode, $comboStatus);
        $updateStatus = false;

        if($userType == "GUEST"){
            if($userMpin == "-"){
                $userMpin = "1020";
            }
            $updateStatus = DB::connection($ob->db)->table('user_details')->where('user_mobile', $userMobile)
                                                            ->update(['user_type' => 'PAID', 'user_mpin' => $userMpin, 'updated_at' => date('Y-m-d H:i:s')]);
            if(!$updateStatus){
                return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Please Try After sometime']);
            }
        }

        $resultStatus =  DB::connection($ob->db)->table('user_payment_details')->insert([ 'user_code'=> $userCode,              'plan_code' => $planCode, 
                                                        'pack_code'         => $packCode,               'pack_status'       => '1',
                                                        'register_no'       => $registerNo,             'plan_amount'       => $planAmount,
                                                        'payment_type'      => "MANUAL-".$payMode,      'coupon_code'       => $couponCode,
                                                        'net_amount'        => $planAmount,             'order_id'          => "MANUAL",
                                                        'payment_id'        => $payId,                  'payment_signature' => "-" ,
                                                        'payment_status'    => 'CAPTURED',              'created_at'        => $dateTime ,  'updated_at'=> $dateTime ]);

        $resultOneStatus = DB::connection($ob->db)->table('user_plan_details')->insert(['user_code' => $userCode,
                                            'pack_code'             => $packCode,           'plan_code'             => $planCode,           'amount'                => $planAmount,
                                            'quantity'              => '1',                 'plan_registered_date'  => $dateTime,           'no_of_days'            => $noOfDays,
                                            'plan_expired_date'     => $expireDate,         'plan_status'           => '1',                 'created_at'            => $dateTime, 
                                            'updated_at'            => $dateTime]);

        // for coupon 
        $couponCount =  DB::connection($ob->db)->table('coupon_details')->where('coupon_ref_type', 1)->where('user_code',$userCode)->select('user_code')->get();

        if(count($couponCount) == 0)
        {
            if($planDetail->referal_type == 1)
            {
                $oldRegNo      = $userDetail->id;
                $lastTwoChars  = substr($oldRegNo, -2);
                $numVal        = floatval($lastTwoChars) + 1;
                $finalNo       = ($numVal >= 10) ? $numVal : "0" . $numVal;
                $referalCoupon = "CU".$oldRegNo;

                $cuStatus = DB::connection($ob->db)->table('coupon_details')->insert([ 'coupon_code'       => $referalCoupon,       'user_code'         => $userCode,
                                                                                        'coupon_type'       => 'COMMON',            'coupon_percentage' => '20',
                                                                'referal_coupon_percentage' => '20',        'coupon_amount'     => '0',         'coupon_status'=> '1',
                                                                'coupon_ref_type'   => '1',                 'plan_code'         => $planCode,   'coupon_mode' => 'ALL',
                                                                'created_at'        => $dateTime,           'updated_at'        => $dateTime]);

                $cuStatus1 = DB::connection($ob->db)->table('user_referal_transactions')->insert(['user_code'         => $userCode,     'referal_coupon'    => $referalCoupon,
                                        'coupon_used_count' => '0',             'amount_earned'     => '0',         'status'            => '0',
                                        'created_at'        => $dateTime,       'updated_at'        => $dateTime]); 
                 
                $couponCodeStr = 'Coupon Code';
                $msgContent = "Dear Subscriber, Your $couponCodeStr $referalCoupon is now Available -VIDHVAA.";
                SendSms::sendSpringEdgeSms($msgContent, $userMobile);
            }
        }

        $couponDetails = DB::connection($ob->db)->table('coupon_details')->select('coupon_ref_type','coupon_percentage','referal_coupon_percentage','user_code')
                                                            ->where('coupon_code', @$couponCode)->first();

        if($couponDetails != null)
        {
            if($couponDetails->coupon_ref_type == 1)
            {
                $details = DB::connection($ob->db)->table('user_referal_transactions')->select('user_code','referal_coupon','coupon_used_count','amount_earned')
                                                                                    ->where('referal_coupon', $couponCode)->first();
                $couponUsedCount   = $details->coupon_used_count;
                $amountEarned      = $details->amount_earned;
                $referalUserCode   = $details->user_code;
                $couponUsedCount   = $couponUsedCount + 1;
                $couponPercent     = $couponDetails->coupon_percentage;
                $referalCouponPercent = $couponDetails->referal_coupon_percentage;
                $discountAmount    = (floatval($couponPercent) /100) * floatval($plnAmount);
                $percentAmount     = (floatval($referalCouponPercent) /100) * floatval($plnAmount);
                $totalAmount       = round($percentAmount) + $amountEarned;
               
                if($userCode == $referalUserCode){

                    $ruStatus = DB::connection($ob->db)->table('user_referal_details')->insert(['user_code'         => $userCode,       'plan_code'         => $planCode,
                                                 'referal_user_code' => $referalUserCode,           'referal_coupon'    => $couponCode,     'amount_earned'     => 0,
                                                 'actual_discount_amount' => $discountAmount,       'amount_status'     => '0',             'self'              => '1',
                                                 'created_at'        => $dateTime,          'updated_at'        => $dateTime ]);

                }
                else {

                    $ruStatus1 =  DB::connection($ob->db)->table('user_referal_details')->insert([ 'user_code'         => $userCode,    'plan_code'         => $planCode,
                                                            'referal_user_code' => $referalUserCode,        'referal_coupon'    => $couponCode,     
                                                            'amount_earned'     => round($percentAmount),   'actual_discount_amount' => $discountAmount,
                                                            'amount_status'     => '0',                     'self'              => '0',
                                                            'created_at'        => $dateTime,               'updated_at'        => $dateTime ]);

                    $ruStatus2 = DB::connection($ob->db)->table('user_referal_transactions')->where('user_code', $referalUserCode)->update([
                                                            'coupon_used_count' => $couponUsedCount,    'amount_earned'     => $totalAmount,        'status'            => '0',
                                                            'updated_at'        => $dateTime ]);

                    }

               }
        }

        //Push Notification
        $title    = "Subscription";
        $pushMessage  = "Thank you for subscribing to ".$planName."<br>Your Registration Number :<b>".$registerNo."</b> and M-PIN : <b>".$userMpin."</b>";
        $this->sendNotification($userCode, $planCode, $title, $pushMessage, $registerNo, $userMpin, $firebaseToken, $ob->db, $examType);

        //Sending SMS Process
        $msgContent = "Hello $userName, Thanks for subscribing ".strip_tags($planName)."%0a Register No : ".$registerNo."%0a ";
        $msgContent .= "M-Pin : ".$userMpin."%0a -VIDHVAA";
        $smsResult = SendSms::sendSpringEdgeSms($msgContent, $userMobile);

        $whStatus = $this->sendWhatsApp($userMobile, $planName, $registerNo, $userMpin, $planCode);

        //Sending Email
        //$emailResult = $this->sendExternalMail($userEmail, $userName, $registerNo, $examType, "2021-07-30", $planCode, $userMpin, $planName);

        return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "User is updated successfully.."]);
    }

    public function getPackCode($userCode, $planCode)
    {
        $newUserCode = substr($userCode, 2);
        $newPlanCode = substr($planCode, 3);
        $newPlanCode = str_replace('D', '', $newPlanCode);
        $packCode    = 'PCK'.$newUserCode.$newPlanCode;
        return $packCode;
    }

    public function generateRegisterNo($planCode, $db, $userCode, $prefixCode, $comboStatus)
    {
        //common prefix register number generation
        $payDetail   = DB::connection($db)->table('user_payment_details')->select('register_no')->where('plan_code', $planCode)->orderby('id', 'desc')->first();
        $prefixRegNo = "";

        if(empty($payDetail)){
            $prefixRegNo = $prefixCode."01";
        }
        else{
            $regNos      = explode($prefixCode, $payDetail->register_no);
            $numVal      = floatval($regNos[1]) + 1;
            $finalNo     = ($numVal >= 10) ? $numVal : "0".$numVal;
            $prefixRegNo = $prefixCode.$finalNo;
        }

        if($comboStatus == "0"){
            //only Prefix
            return $prefixRegNo;
        }
        else {
            //Combo Status 1 or 2 or 3 etc...
            $planCodes     = DB::connection($db)->table('plan_details')->where('plan_status', 2)->where('combo_plan_status', $comboStatus)->pluck('plan_code');
            $checkUserPlan = DB::connection($db)->table('user_plan_details')->where('user_code', $userCode)->whereIn('plan_code', $planCodes)->get();

            if(count($checkUserPlan) == 0) {
                //No other plans registered so genenerate prefix register number
                return $prefixRegNo;
            }
            else {
                $paymDetail = DB::connection($db)->table('user_payment_details')->select('register_no')->where('user_code', $userCode)->whereIn('plan_code', $planCodes)->orderby('id', 'desc')->first();
                if(!empty($paymDetail)){
                    return $paymDetail->register_no;
                }
                else {
                    return $prefixRegNo;
                }
            }
        }

        //Dummy return - no use
        return $prefixRegNo;
    }

    public function sendNotification($user_code, $planCode, $title, $message, $registerNo, $mpin, $fireBaseId, $db, $examType)
    {
        $backColor = "#f5b041";
        $textColor = "#000000";
        $apiPath   = resource_path() . '/certificates/nbmedia-d6c7b-5b217888db72.json';
        $apiToken  = $this->getAccessToken($apiPath);
        $apiUrl    = 'https://fcm.googleapis.com/v1/projects/nbmedia-d6c7b/messages:send';

        $dataNotification = array ( 'title' => $title, 'message' => $message,  "background_color" => $backColor, "title_color"=> $textColor, "message_color"=> $textColor, 
                                    "title_size" => "18", "message_size" => "16", "open_direct" => "0", 'flag' => 'subscription',  'type' => $examType,
                                    'user_type'  => 'PAID', 'mpin' => "M-PIN :".$mpin, 'action' => 'okay', 'open_direct' => '1',  'reg_no' => "REGISTER NO :".$registerNo,
                                    'notification_design_type'=> '4' );

       


        $message1 = ['token' => $fireBaseId, "notification" => array( 'title' => strip_tags($title), "body" => strip_tags($message)  ),
                                    'data' => array ('title'=> strip_tags($title),  'message'            => strip_tags($message),   "background_color" => $backColor, 
                                    "title_color"=> $textColor, "message_color"=> $textColor, "title_size" => "18", "message_size" => "16", "open_direct" => "0", 
                                    'flag' => 'subscription',  'type' => $examType, 'user_type'  => 'PAID', 'mpin' => "M-PIN :".$mpin, 'action' => 'okay', 
                                    'open_direct' => '1',  'reg_no' => "REGISTER NO :".$registerNo, 'notification_design_type'=> '4'   )];

        try {
            $client   = new \GuzzleHttp\Client;
            $response = $client->post($apiUrl, [ 'headers' => ['Authorization' => 'Bearer '.$apiToken, 'Content-Type' => 'application/json' ], 'json' => ['message' => $message1 ]  ]);
        }
        catch(Exception $e) {
          $response = $e->getMessage();
        }

       

        $dateTime = date("Y-m-d H:i:s");
        $ny_time  = date('H:i:s');
        $ny_code  = "NY".rand(100000,999999);

        $iOneStatus = DB::connection($db)->table('push_notifications')->insert(['ny_code' => $ny_code,     'ny_type'=> $planCode,  'ur_type' => "USER",    'ny_date'=> $dateTime, 
                                                                            'ny_time' => $ny_time,      'ny_title'=> $title,    'ny_data' => $message, 
                                                                            'data_notification' =>  json_encode($dataNotification),
                                                                            'ny_status' => '1',         'created_at' => $dateTime,      'updated_at'=> $dateTime]);


        $iTwoStatus = DB::connection($db)->table('user_notifications')->insert(['ur_code'=> $user_code,   'ny_code'=> $ny_code,   'ny_status'  => '1',    'ur_status'  => '1', 
                                                                                        'created_at' => $dateTime, 'updated_at' => $dateTime]);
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

    public function getAccessToken($serviceAccountPath) {
       $client = new Client();
       $client->setAuthConfig($serviceAccountPath);
       $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
       $client->useApplicationDefaultCredentials();
       $token = $client->fetchAccessTokenWithAssertion();
       return $token['access_token'];
    }


    public function sendWhatsApp($userMobile, $planName, $regNo, $mPin, $planCode)
    {
        $mobileNo   = "91" . $userMobile;
        $whMobileId = "233602513163523";
        $authToken  = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
        $apiUrl    = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $tempName  = "current_affair_exam_subscription";
        $tamilLink = "https://d3t1ql1vwawnhc.cloudfront.net/carrermate/current_affairs/pdf/Current_Affairs_Quiz-tamil.pdf";
        $englishLink = "https://d3t1ql1vwawnhc.cloudfront.net/carrermate/current_affairs/pdf/Current_Affairs_Quiz-English.pdf";

        $params   = [];
        array_push($params, ["type" => "text", "text" => $planName]);
        array_push($params, ["type" => "text", "text" => $regNo]);
        array_push($params, ["type" => "text", "text" => $mPin]);
        $headerParams  = [];
        $headeImageUrl = "https://d3t1ql1vwawnhc.cloudfront.net/logo/logo_whatsapp.png";
        
        if($planCode == "PLA202503D116"){
            $tempName  = "current_affair_exam_subscription";
            array_push($params, ["type" => "text", "text" => $tamilLink]);
            array_push($params, ["type" => "text", "text" => $englishLink]);
            $headeImageUrl = "https://d3t1ql1vwawnhc.cloudfront.net/carrermate/current_affairs/c_a_2.jpg";
        }
        
        array_push($headerParams, ["type" => "image", "image" => [ "link" => $headeImageUrl]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        array_push($components, ["type" => "body", "parameters" => $params]);
        $template = array( "name" => $tempName, "language"=> array("code" => "en_GB"), "components" => $components );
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

            $frUserDetail = DB::connection($this->chdb)->table('user_details')->where('user_mobile', "9384093936")->first();
            $frUserCode = "-";
            $frUserName = "-";
            $frProfile  = "-";
            if(!empty($frUserDetail)){
                $frUserCode = $frUserDetail->user_code;
                $frUserName = $frUserDetail->user_name;
                $frProfile  = $frUserDetail->user_photo_url;
            }

            $toUserDetail = DB::connection($this->chdb)->table('user_details')->where('user_mobile', $userMobile)->first();
            $toUserCode = "-";
            $toUserName = "-";
            $toProfile  = "-";
            if(!empty($toUserDetail)){
                $toUserCode = $toUserDetail->user_code;
                $toUserName = $toUserDetail->user_name;
                $toProfile  = $toUserDetail->user_photo_url;
            }

            $irStatus = DB::connection($this->chdb)->table('message_details')
                                            ->insert(['from_user_code' => $frUserCode, 'from_user_name' => $frUserName, 'from_user_mobile' => "9384093936", 
                                                        'from_profile_photo' => $frProfile, 'to_user_code' => $toUserCode, 'to_user_name' => $toUserName, 
                                                        'to_user_mobile' => $userMobile, 'to_profile_photo' => $toProfile, 
                                                        'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $tempName, 
                                                        'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1,
                                                        "created_at"  => date('Y-m-d H:i:s'), "updated_at"  => date('Y-m-d H:i:s')]);

            return $msgId;
            
            
        }
    }


   
    public function getCoupon(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $userDetail = DB::connection($ob->db)->table('user_details')->where('user_mobile',trim($request->userMobile))->select('user_code')->first();
        if(empty($userDetail)){
            return "";
        }

        $couponDetail = DB::connection($ob->db)->table('coupon_details')->where('user_code',$userDetail->user_code)->select('coupon_code')->first();
        if(empty($couponDetail)){
            return "";
        }
        return $couponDetail->coupon_code;
    }

}