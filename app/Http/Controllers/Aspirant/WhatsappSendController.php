<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class WhatsappSendController extends Controller
{
	public $version = '9';
    public $pageName = "Whatsapp Send";
    private $mdb = "careermatedb";
    private $mdb1 = "mongodb";
    private $chtdb = "chat-db";
    public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        // $templateDetail = DB::connection($this->mdb)->table('whatsapp_templates')->get();
       	return view('aspirant.dmarketing.whatsapp.send_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                                'templateDetail' => @$templateDetail]);    
    }

    public function sendData(Request $request)
    {
        ini_set('max_execution_time', 200); 
        $ob = GetCommon::getUserDetails($request);

        $tempName    = trim($request->template_name);
        $headerAvail = trim($request->header_parameter);
        $headerType  = trim($request->header_parameter_type);
        $headerValue = trim($request->header_parameter_value);
        $mobileNos   = trim($request->mobile_nos);
        $passWord    = trim($request->pass_word);

        if($passWord != "2421"){
            return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
        }

        $templateDetail = $tempName;

        /*"mobile_id": "233602513163523",
        "template_name": "107_subscribed_user",
        "header_param": "1",
        "header_param_type": "text",
        "language": "en_GB",
        "status": "1",
        "api_token": "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB",
        "body_params": "0",
        "no_of_params": "0",
        "param_array": "[]"*/

        if(empty($templateDetail)){
            return "No Data Available";
        }

        $langCode = 'en_GB';
        $mobileId = '233602513163523';
        $apiToken = 'EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB';
        $mobileNos2 = explode("\n" , $mobileNos);

        if(count($mobileNos2) <= 0){
            return "No Mobile Number Available";
        }

        $userResult = array();
        $data       = array();
        foreach($mobileNos2 as $mobile)
        {
            $mobile = trim($mobile);
            $isHeader = ($headerAvail == "YES") ? true : false;
            
            if($tempName == "78_independence_day_winners"){
                 list($response, $data) = $this->sendWinnerMessage($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
            }
            else if($tempName == "except_top_1000"){
                 list($response, $data) = $this->sendExcept1000Message($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
            }
            else if($tempName == "diwali_plan_story"){
                 list($response, $data) = $this->sendDiwaliStory($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
            }
            else if($tempName == "constitution_day_quiz"){
                list($response, $data) = $this->sendConstitionDay($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
            }
            else if($tempName == "50_days_winners_video"){
                list($response, $data) = $this->send50DaysWinnersVideo($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
            }
            else if($tempName == "tnpsc_mission_25_coupon_new"){
                list($response, $data) = $this->sendTnpscMission25Coupon($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
            }
            else if($tempName == "exam_postponed"){
                list($response, $data) = $this->sendExamPostponed($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
            }
            else if($tempName == "50_days_winners_function_one"){
                list($response, $data) = $this->sendWinnersFunction($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
            }
            else if($tempName == "tnpsc_mission_exam_coupon"){
                list($response, $data) = $this->sendTnpscMission25Coupon($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
            }
            else if($tempName == "pongal_quiz"){
                list($response, $data) = $this->sendPongalQuiz($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
            }
            else if($tempName == "womens_day_2025"){
                list($response, $data) = $this->sendWomensDay2025($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
            }
            // else if($tempName == "exam_subscription_latest"){
            //     list($response, $data) = $this->examSubscriptionLatest($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
            // }
            else if($tempName == "current_affair_2025"){
                list($response, $data) = $this->examSubscriptionLatest($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
            }
            else if($tempName == "pdf_template_ca"){
                list($response, $data) = $this->caSendPdf($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
                }
            else if($tempName == "current_affair_exam_subscription"){
                list($response, $data) = $this->currentAffairSubscriptionLatest($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
                }
            else if($tempName == "intrested_current_affair1"){
                    list($response, $data) = $this->sendCA20251($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
                }
            else if($tempName == "upsc_current_affair_2"){
                list($response, $data) = $this->sendCA2025($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
                }
            else if($tempName == "model_exam_pdf_ca"){
                list($response, $data) = $this->sendCA2025_text($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
                }
            else{
                 list($response, $data) = $this->sendHeaderMessage($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
            }

            
            array_push($userResult, ['mB' => $mobile , 'rS' => $response, 'data' => $data]);
        }

        return view('aspirant.dmarketing.whatsapp.send_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                                'tempName' => $tempName, 'userResult' => $userResult]);  
    }

    public function sendHeaderMessage($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919384093936";
        
        if($isHeader)
        {
            $headerParams = [];
            $components   = [];
            switch ($HeaderType) {
                case 'IMAGE':
                    array_push($headerParams, ["type" => "image", "image" => [ "link" => $imageUrl]  ]);
                    array_push($components, ["type" => "header", "parameters" => $headerParams]);
                    break;
                case 'VIDEO':
                    array_push($headerParams, ["type" => "video", "video" => [ "link" => $imageUrl]  ]);
                    array_push($components, ["type" => "header", "parameters" => $headerParams]);
                    break;
                case 'TEXT':
                    //array_push($headerParams, ["type" => "text", "text" => $imageUrl ]);
                    //array_push($components, ["type" => "header", "parameters" => $headerParams]);
                    break;
                
                default:
                    // code...
                    break;
            }
            $template = array( "name" => $templateName, "language" => array("code" => $langCode), "components" => $components );
        }
        else{
            $template = array( "name" => $templateName, "language" => array("code" => $langCode) );
        }
        
        $msgData  = array( "messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "template", 
                                                                                        "template" => $template);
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
            CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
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
            $result    = json_decode($response);
            $reply     = $result->messages;
            $replyData = $reply[0];
            $msgId     = $replyData->id;
            $dateTime = date('Y-m-d H:i:s');

            $insertStatus =DB::connection($this->mdb)->table('whatsapp_messages')
                                        ->insert([ 'mobile_id' => $whMobileId, 'mobile_no'   => $whMobileNo,
                                                "user_mobile" => $mobileNo,    "msg_id"      => $msgId,
                                                 "msg_type"   => "text",       "msg_img_id"  => "",
                                                 "msg_date"   => $dateTime,    "msg_mode"    => "SEND",
                                                 "msg_data"   => $templateName,
                                                 "created_at" => $dateTime,    "updated_at"  => $dateTime ]);

            return array($msgId, $response);
        }

        return array("Not Send..", $response);
    }

    public function sendWinnerMessage($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919384093936";

         $query = "SELECT 
                        b.user_code,
                        b.user_name,
                        b.user_mobile,
                        b.user_email,
                        b.user_district, 
                        b.user_state, 
                        b.user_mpin,
                        a.user_rank,
                        a.user_mark
                    FROM
                        admin_development.leader_board_details as a
                        left join user_details as b on b.user_code = a.user_code
                    WHERE a.plan_code = 'PLA202407D91' AND b.user_mobile =".$orgMobile;

        $userList = DB::connection("prod-asp-db")->select($query);
        $userRank = "";
        $userMark = "";
        if(count($userList) > 0){
            $userRank = $userList[0]->user_rank;
            $userMark = $userList[0]->user_mark;
        }

        if($userRank == ""){
            $query = "SELECT 
                        b.user_code,
                        b.user_name,
                        b.user_mobile,
                        b.user_email,
                        b.user_district, 
                        b.user_state, 
                        b.user_mpin,
                        a.user_rank,
                        a.user_mark
                    FROM
                        admin_development.leader_board_toppers as a
                        left join user_details as b on b.user_code = a.user_code
                    WHERE b.user_mobile =".$orgMobile;

            $userList = DB::connection("prod-asp-db")->select($query);

            if(count($userList) > 0){
                $userRank = $userList[0]->user_rank;
                $userMark = $userList[0]->user_mark;
            }

        }

        if($userRank != ""){

            $params   = [];
            array_push($params, ["type" => "text", "text" => "(" . $userMark ." Marks)". $userRank ]);
            $headerParams = [];
            array_push($headerParams, ["type" => "video", "video" => [ "link" => "https://d3t1ql1vwawnhc.cloudfront.net/videos/vidhvaa/1920x1080.mp4"]  ]);
            $components = [];
            array_push($components, ["type" => "header", "parameters" => $headerParams]);
            array_push($components, ["type" => "body", "parameters" => $params]);
            $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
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
                CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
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
                $result    = json_decode($response);
                $reply     = $result->messages;
                $replyData = $reply[0];
                $msgId     = $replyData->id;
                $dateTime = date('Y-m-d H:i:s');

                $insertStatus =DB::connection($this->mdb)->table('whatsapp_messages')
                                            ->insert([ 'mobile_id' => $whMobileId, 'mobile_no'   => $whMobileNo,
                                                    "user_mobile" => $mobileNo,    "msg_id"      => $msgId,
                                                     "msg_type"   => "text",       "msg_img_id"  => "",
                                                     "msg_date"   => $dateTime,    "msg_mode"    => "SEND",
                                                     "msg_data"   => $templateName,
                                                     "created_at" => $dateTime,    "updated_at"  => $dateTime ]);

                return $msgId;
            }

        }

        
        

        return "Not Send..";
    }

    public function sendExcept1000Message($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919384093936";

        $query = "SELECT 
                        b.user_code,
                        b.user_name,
                        b.user_mobile,
                        b.user_email,
                        b.user_district, 
                        b.user_state, 
                        b.user_mpin,
                        a.user_rank,
                        a.user_mark
                    FROM
                        admin_development.leader_board_details as a
                        left join admin_development.user_details as b on b.user_code = a.user_code
                    WHERE a.plan_code = 'PLA202407D91' AND b.user_mobile ='".$orgMobile ."'";

        $userList = DB::connection("prod-asp-db")->select($query);
        $userRank = "";
        $userMark = "";
        if(count($userList) > 0){
            $userRank = $userList[0]->user_rank;
            $userMark = $userList[0]->user_mark;
        }

        if($userRank == ""){
            $query = "SELECT 
                        b.user_code,
                        b.user_name,
                        b.user_mobile,
                        b.user_email,
                        b.user_district, 
                        b.user_state, 
                        b.user_mpin,
                        a.user_rank,
                        a.user_mark
                    FROM
                        admin_development.leader_board_toppers as a
                        left join admin_development.user_details as b on b.user_code = a.user_code
                    WHERE b.user_mobile ='".$orgMobile ."'";

            $userList = DB::connection("prod-asp-db")->select($query);

            if(count($userList) > 0){
                $userRank = $userList[0]->user_rank;
                $userMark = $userList[0]->user_mark;
            }

        }

        if($userRank != ""){

            $params   = [];
            array_push($params, ["type" => "text", "text" => "(" . $userMark ." Marks)". $userRank ]);
            $headerParams = [];
            array_push($headerParams, ["type" => "video", "video" => [ "link" => "https://d3t1ql1vwawnhc.cloudfront.net/videos/vidhvaa/1920x1080.mp4"]  ]);
            $components = [];
            array_push($components, ["type" => "header", "parameters" => $headerParams]);
            array_push($components, ["type" => "body", "parameters" => $params]);
            $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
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
                CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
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
                $result    = json_decode($response);
                $reply     = $result->messages;
                $replyData = $reply[0];
                $msgId     = $replyData->id;
                $dateTime = date('Y-m-d H:i:s');

                $insertStatus =DB::connection($this->mdb)->table('whatsapp_messages')
                                            ->insert([ 'mobile_id' => $whMobileId, 'mobile_no'   => $whMobileNo,
                                                    "user_mobile" => $mobileNo,    "msg_id"      => $msgId,
                                                     "msg_type"   => "text",       "msg_img_id"  => "",
                                                     "msg_date"   => $dateTime,    "msg_mode"    => "SEND",
                                                     "msg_data"   => $templateName,
                                                     "created_at" => $dateTime,    "updated_at"  => $dateTime ]);

                return $msgId;
            }

        }

        return "Not Send..";
    }

    public function sendDiwaliStory($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919384093936";

        $params   = [];
        array_push($params, ["type" => "text", "text" => "https://www.youtube.com/watch?v=cPshkHuh5Qg"]);
        $headerParams = [];
        array_push($headerParams, ["type" => "video", "video" => [ "link" => $imageUrl]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        array_push($components, ["type" => "body", "parameters" => $params]);
        $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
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
            CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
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
            $result    = json_decode($response);
            $reply     = $result->messages;
            $replyData = $reply[0];
            $msgId     = $replyData->id;
            $dateTime = date('Y-m-d H:i:s');

            $insertStatus =DB::connection($this->mdb)->table('whatsapp_messages')
                                        ->insert([ 'mobile_id' => $whMobileId, 'mobile_no'   => $whMobileNo,
                                                "user_mobile" => $mobileNo,    "msg_id"      => $msgId,
                                                 "msg_type"   => "text",       "msg_img_id"  => "",
                                                 "msg_date"   => $dateTime,    "msg_mode"    => "SEND",
                                                 "msg_data"   => $templateName,
                                                 "created_at" => $dateTime,    "updated_at"  => $dateTime ]);

            return $msgId;
        }

        return "Not Send..";
    }

    public function sendConstitionDay($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919384093936";

        $params   = [];
        array_push($params, ["type" => "text", "text" => $orgMobile]);
        $headerParams = [];
        array_push($headerParams, ["type" => "image", "image" => [ "link" => $imageUrl]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        array_push($components, ["type" => "button", "sub_type"=> "url", "index" => "0",  "parameters" => $params]);
        $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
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
            CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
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
            $result    = json_decode($response);
            $reply     = $result->messages;
            $replyData = $reply[0];
            $msgId     = $replyData->id;
            $dateTime = date('Y-m-d H:i:s');

            $irStatus1 = DB::connection($this->chtdb)->table('message_details')
                                        ->insert(['from_user_code' => 'UCR10', 'from_user_name' => 'careemateadmin', 'from_user_mobile' => "9384093936", 
                                                    'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-', 
                                                    'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-', 
                                                    'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName, 
                                                    'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);


            return array($msgId, $response);
        }

        return array("Not Send..", $response);
    }

    public function send50DaysWinnersVideo($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919384093936";

        $userDetail = DB::connection("prod-asp-db")->table('user_details')->select('user_name', 'user_code')->where('user_mobile', $orgMobile)->first();

        $userName = "User";
        $userCode = "-";
        $userRank = 1000;
        if(!empty($userDetail)){
            $userName = $userDetail->user_name;
            $userCode = $userDetail->user_code;
        }

        $rankList = DB::connection("prod-asp-db")->table('leader_board_toppers')->select('user_rank', 'user_code')
                                                            ->where('user_code', $userCode)->where('plan_code', 'PLA202411D99')->first();

        if(!empty($rankList)){
           $userRank= $rankList->user_rank;
        }
        else{
            $rankList1 = DB::connection("prod-asp-db")->table('leader_board_details')->select('user_rank', 'user_code')
                                                            ->where('user_code', $userCode)->where('plan_code', 'PLA202411D99')->first();

             if(!empty($rankList1)){
               $userRank = $rankList1->user_rank;
            }
        }

        if($userRank == 1000){
            return array("No Data Send...", "-");
        }

        $videoLink = DB::connection($this->mdb1)->table('user_video')->where('rank', intval($userRank))->first();

        print_r($videoLink);

        $videoUrl = "";
        if(!empty($videoLink)){
            $videoUrl = $videoLink['link'];
        }

        echo "---".$userName."--".$userCode."--".$userRank;

        $params   = [];
        array_push($params, ["type" => "text", "text" => $userName ]);
        $headerParams = [];
        array_push($headerParams, ["type" => "video", "video" => [ "link" => $videoUrl]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        array_push($components, ["type" => "body", "parameters" => $params]);
        $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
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
                CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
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
                $result    = json_decode($response);
                $reply     = $result->messages;
                $replyData = $reply[0];
                $msgId     = $replyData->id;
                $dateTime = date('Y-m-d H:i:s');

                $irStatus1 = DB::connection($this->chtdb)->table('message_details')
                                        ->insert(['from_user_code' => 'UCR10', 'from_user_name' => 'careemateadmin', 'from_user_mobile' => "9384093936", 
                                                    'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-', 
                                                    'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-', 
                                                    'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName, 
                                                    'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);

                return array($msgId, $response);
            }

        
        

        return array("No Data Send..", $response);
    }

    public function sendTnpscMission25Coupon($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919384093936";

        $params   = [];
        array_push($params, ["type" => "text", "text" => $orgMobile]);
        $headerParams = [];
        array_push($headerParams, ["type" => "video", "video" => [ "link" => $imageUrl]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        array_push($components, ["type" => "button", "sub_type"=> "url", "index" => "0",  "parameters" => $params]);
        $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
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
            CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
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
            $result    = json_decode($response);
            $reply     = $result->messages;
            $replyData = $reply[0];
            $msgId     = $replyData->id;
            $dateTime = date('Y-m-d H:i:s');

            $irStatus1 = DB::connection($this->chtdb)->table('message_details')
                                        ->insert(['from_user_code' => 'UCR10', 'from_user_name' => 'careemateadmin', 'from_user_mobile' => "9384093936", 
                                                    'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-', 
                                                    'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-', 
                                                    'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName, 
                                                    'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);


            return array($msgId, $response);
        }

        return array("Not Send..", $response);
    }
    public function sendExamPostponed($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919384093936";

        $params   = [];
        array_push($params, ["type" => "text", "text" => $orgMobile]);
        $headerParams = [];
        array_push($headerParams, ["type" => "image", "image" => [ "link" => $imageUrl]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        #array_push($components, ["type" => "button", "sub_type"=> "url", "index" => "0",  "parameters" => $params]);
        $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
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
            CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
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
            $result    = json_decode($response);
            $reply     = $result->messages;
            $replyData = $reply[0];
            $msgId     = $replyData->id;
            $dateTime = date('Y-m-d H:i:s');

            $irStatus1 = DB::connection($this->chtdb)->table('message_details')
                                        ->insert(['from_user_code' => 'UCR10', 'from_user_name' => 'careemateadmin', 'from_user_mobile' => "9384093936", 
                                                    'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-', 
                                                    'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-', 
                                                    'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName, 
                                                    'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);


            return array($msgId, $response);
        }

        return array("Not Send..", $response);
    }

     public function sendWinnersFunction($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919384093936";

        $params   = [];
        array_push($params, ["type" => "text", "text" => "Register"]);
        $headerParams = [];
        array_push($headerParams, ["type" => "text", "text" => "வித்வாவின் வெற்றியாளர்களுக்கு பரிசளிப்பு விழா"  ]);
        $components = [];
        
        array_push($components, ["type" => "button", "sub_type"=> "flow", "index" => "0",  "parameters" => $params]);
        $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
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
            CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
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
            $result    = json_decode($response);
            $reply     = $result->messages;
            $replyData = $reply[0];
            $msgId     = $replyData->id;
            $dateTime = date('Y-m-d H:i:s');

            $irStatus1 = DB::connection($this->chtdb)->table('message_details')
                                        ->insert(['from_user_code' => 'UCR10', 'from_user_name' => 'careemateadmin', 'from_user_mobile' => "9384093936", 
                                                    'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-', 
                                                    'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-', 
                                                    'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName, 
                                                    'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);


            return array($msgId, $response);
        }

        return array("Not Send..", $response);
    }

     public function sendPongalQuiz($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919384093936";

        $params   = [];
        array_push($params, ["type" => "text", "text" => $orgMobile]);
        $headerParams = [];
        array_push($headerParams, ["type" => "video", "video" => [ "link" => $imageUrl]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        array_push($components, ["type" => "button", "sub_type"=> "url", "index" => "0",  "parameters" => $params]);
        $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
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
            CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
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
            $result    = json_decode($response);
            $reply     = $result->messages;
            $replyData = $reply[0];
            $msgId     = $replyData->id;
            $dateTime = date('Y-m-d H:i:s');

            $irStatus1 = DB::connection($this->chtdb)->table('message_details')
                                        ->insert(['from_user_code' => 'UCR10', 'from_user_name' => 'careemateadmin', 'from_user_mobile' => "9384093936", 
                                                    'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-', 
                                                    'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-', 
                                                    'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName, 
                                                    'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);


            return array($msgId, $response);
        }

        return array("Not Send..", $response);
    }

    public function sendWomensDay2025($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919384093936";

        $params   = [];
        array_push($params, ["type" => "text", "text" => $orgMobile]);
        $headerParams = [];
        array_push($headerParams, ["type" => "video", "video" => [ "link" => $imageUrl]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        array_push($components, ["type" => "button", "sub_type"=> "url", "index" => "0",  "parameters" => $params]);
        $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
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
            CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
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
            $result    = json_decode($response);
            $reply     = $result->messages;
            $replyData = $reply[0];
            $msgId     = $replyData->id;
            $dateTime = date('Y-m-d H:i:s');

            $irStatus1 = DB::connection($this->chtdb)->table('message_details')
                                        ->insert(['from_user_code' => 'UCR10', 'from_user_name' => 'careemateadmin', 'from_user_mobile' => "9384093936", 
                                                    'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-', 
                                                    'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-', 
                                                    'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName, 
                                                    'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);


            return array($msgId, $response);
        }

        return array("Not Send..", $response);
    }
    public function sendCA2025($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
        $orgMobile = $mobileNo;
        $mobileNo = "91" . $mobileNo;
        $apiUrl = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919384093936";

        $params = [];
        array_push($params, ["type" => "text", "text" => $orgMobile]);
        $headerParams = [];
        array_push($headerParams, ["type" => "image", "image" => [ "link" => $imageUrl] ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        array_push($components, ["type" => "button", "sub_type"=> "url", "index" => "0", "parameters" => $params]);
        $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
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
        CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
        ));

        $response = curl_exec($curl);
        $curlError = curl_errno($curl);

        if ($curlError) {
        $errorMsg = curl_error($curl);
        return "Whatsapp Error :".$errorMsg."\n";
        }

        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);
        if($httpcode == 200)
        {
        $result = json_decode($response);
        $reply = $result->messages;
        $replyData = $reply[0];
        $msgId = $replyData->id;
        $dateTime = date('Y-m-d H:i:s');
        
        $irStatus1 = DB::connection($this->chtdb)->table('message_details')
        ->insert(['from_user_code' => 'UCR10', 'from_user_name' => 'careemateadmin', 'from_user_mobile' => "9384093936",
        'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-',
        'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-',
        'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName,
        'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1, "created_at" => $dateTime, "updated_at" => $dateTime]);
        
        
        return array($msgId, $response);
        }

        return array("Not Send..", $response);
    }

    public function sendCA2025_text($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
        $orgMobile = $mobileNo;
        $mobileNo = "91" . $mobileNo;
        $apiUrl = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919384093936";

        $params = [];
        array_push($params, ["type" => "text", "text" => $orgMobile]);
        $headerParams = [];
        array_push($headerParams, ["type" => "document", "document" => [ "link" => $imageUrl, "filename" => "CA Model Exam.pdf"] ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        // array_push($components, ["type" => "button", "sub_type"=> "url", "index" => "0", "parameters" => $params]);
        $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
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
        CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
        ));

        $response = curl_exec($curl);
        $curlError = curl_errno($curl);

        if ($curlError) {
        $errorMsg = curl_error($curl);
        return "Whatsapp Error :".$errorMsg."\n";
        }

        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);
        if($httpcode == 200)
        {
        $result = json_decode($response);
        $reply = $result->messages;
        $replyData = $reply[0];
        $msgId = $replyData->id;
        $dateTime = date('Y-m-d H:i:s');
        
        $irStatus1 = DB::connection($this->chtdb)->table('message_details')
        ->insert(['from_user_code' => 'UCR10', 'from_user_name' => 'careemateadmin', 'from_user_mobile' => "9384093936",
        'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-',
        'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-',
        'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName,
        'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1, "created_at" => $dateTime, "updated_at" => $dateTime]);
        
        
        return array($msgId, $response);
        }

        return array("Not Send..", $response);
    }


    public function sendCA20251($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
        $orgMobile = $mobileNo;
        $mobileNo = "91" . $mobileNo;
        $apiUrl = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919384093936";

        $params = [];
        array_push($params, ["type" => "text", "text" => $orgMobile]);
        $headerParams = [];
        array_push($headerParams, ["type" => "video", "video" => [ "link" => $imageUrl] ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        array_push($components, ["type" => "button", "sub_type"=> "url", "index" => "0", "parameters" => $params]);
        $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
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
        CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
        ));

        $response = curl_exec($curl);
        $curlError = curl_errno($curl);

        if ($curlError) {
        $errorMsg = curl_error($curl);
        return "Whatsapp Error :".$errorMsg."\n";
        }

        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);
        if($httpcode == 200)
        {
        $result = json_decode($response);
        $reply = $result->messages;
        $replyData = $reply[0];
        $msgId = $replyData->id;
        $dateTime = date('Y-m-d H:i:s');
        
        $irStatus1 = DB::connection($this->chtdb)->table('message_details')
        ->insert(['from_user_code' => 'UCR10', 'from_user_name' => 'careemateadmin', 'from_user_mobile' => "9384093936",
        'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-',
        'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-',
        'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName,
        'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1, "created_at" => $dateTime, "updated_at" => $dateTime]);
        
        
        return array($msgId, $response);
        }

        return array("Not Send..", $response);
    }

    public function sendCA2025($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919384093936";

        $params   = [];
        array_push($params, ["type" => "text", "text" => $orgMobile]);
        $headerParams = [];
        array_push($headerParams, ["type" => "video", "video" => [ "link" => $imageUrl]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        array_push($components, ["type" => "button", "sub_type"=> "url", "index" => "1",  "parameters" => $params]);
        $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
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
            CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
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
            $result    = json_decode($response);
            $reply     = $result->messages;
            $replyData = $reply[0];
            $msgId     = $replyData->id;
            $dateTime = date('Y-m-d H:i:s');

            $irStatus1 = DB::connection($this->chtdb)->table('message_details')
                                        ->insert(['from_user_code' => 'UCR10', 'from_user_name' => 'careemateadmin', 'from_user_mobile' => "9384093936", 
                                                    'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-', 
                                                    'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-', 
                                                    'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName, 
                                                    'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);


            return array($msgId, $response);
        }

        return array("Not Send..", $response);
    }


    

    public function examSubscriptionLatest($userMobile, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
            $chdb       = "chat_db";
            $mobileNo   = "91" . $userMobile;

            $planDetails = DB::table('admin_development.plan_details')->select('plan_name')->where('plan_code', "PLA202503D116")->where('plan_status', "2")->first();
        
            $planName    = $planDetails->plan_name;
            $userDetail = DB::table('admin_development.user_details')->select('user_code','user_mpin')->where('user_mobile', $userMobile)->first();
            $userMpin   = $userDetail->user_mpin;
            $userCode   = $userDetail->user_code;
            $userPaymentDetail = DB::table('admin_development.user_payment_details')->select('register_no')->where('user_code', $userCode)->where('plan_code', "PLA202503D116")->first();
            if($userPaymentDetail == null){

            return array("Not Send..", "User Is Not Registered");

            }
            $userRegNo = $userPaymentDetail->register_no;
            
            $whMobileId = "233602513163523";
            $authToken  = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
            $apiUrl    = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
            $tempName  = "exam_subscription_latest";
            // $tamilLink = "https://d3t1ql1vwawnhc.cloudfront.net/Women's-day-2025/Tamil.pdf";
            // $englishLink = "https://d3t1ql1vwawnhc.cloudfront.net/Women's-day-2025/English.pdf";
    
            $params   = [];
            array_push($params, ["type" => "text", "text" => $planName]);
            array_push($params, ["type" => "text", "text" => $userRegNo]);
            array_push($params, ["type" => "text", "text" => $userMpin]);
            // array_push($params, ["type" => "text", "text" => $tamilLink]);
            // array_push($params, ["type" => "text", "text" => $englishLink]);
            $headerParams = [];
            array_push($headerParams, ["type" => "image", "image" => [ "link" => $imageUrl]  ]);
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
    
                $frUserDetail = DB::connection($this->chtdb)->table('user_details')->where('user_mobile', "9384093936")->first();
                $frUserCode = "-";
                $frUserName = "-";
                $frProfile  = "-";
                if(!empty($frUserDetail)){
                    $frUserCode = $frUserDetail->user_code;
                    $frUserName = $frUserDetail->user_name;
                    $frProfile  = $frUserDetail->user_photo_url;
                }
    
                $toUserDetail = DB::connection($this->chtdb)->table('user_details')->where('user_mobile', $userMobile)->first();
                $toUserCode = "-";
                $toUserName = "-";
                $toProfile  = "-";
                if(!empty($toUserDetail)){
                    $toUserCode = $toUserDetail->user_code;
                    $toUserName = $toUserDetail->user_name;
                    $toProfile  = $toUserDetail->user_photo_url;
                }
    
                $irStatus = DB::connection($this->chtdb)->table('message_details')
                                                ->insert(['from_user_code' => $frUserCode, 'from_user_name' => $frUserName, 'from_user_mobile' => "9384093936", 
                                                            'from_profile_photo' => $frProfile, 'to_user_code' => $toUserCode, 'to_user_name' => $toUserName, 
                                                            'to_user_mobile' => $userMobile, 'to_profile_photo' => $toProfile, 
                                                            'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $tempName, 
                                                            'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1,
                                                            "created_at"  => date('Y-m-d H:i:s'), "updated_at"  => date('Y-m-d H:i:s')]);


            return array($msgId, $response);
        }

        return array("Not Send..", $response);
    }


    public function currentAffairSubscriptionLatest($userMobile, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
            $chdb       = "chat_db";
            $mobileNo   = "91" . $userMobile;

            $planDetails = DB::table('admin_development.plan_details')->select('plan_name')->where('plan_code', "PLA202503D116")->where('plan_status', "2")->first();
            $planName    = $planDetails->plan_name;
            $userDetail = DB::table('admin_development.user_details')->select('user_code','user_mpin')->where('user_mobile', $userMobile)->first();
            $userMpin   = $userDetail->user_mpin;
            $userCode   = $userDetail->user_code;
            $userPaymentDetail = DB::table('admin_development.user_payment_details')->select('register_no')->where('user_code', $userCode)->where('plan_code', "PLA202503D116")->first();
            if($userPaymentDetail == null){

            return array("Not Send..", "User Is Not Registered");

            }
            $userRegNo = $userPaymentDetail->register_no;
            
            $whMobileId = "233602513163523";
            $authToken  = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
            $apiUrl    = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
            $tempName  = "exam_subscription_latest";
            $tamilLink = "https://d3t1ql1vwawnhc.cloudfront.net/carrermate/current_affairs/pdf/Current_Affairs_Quiz-tamil.pdf";
            $englishLink = "https://d3t1ql1vwawnhc.cloudfront.net/carrermate/current_affairs/pdf/Current_Affairs_Quiz-English.pdf";
    
            $params   = [];
            array_push($params, ["type" => "text", "text" => $planName]);
            array_push($params, ["type" => "text", "text" => $userRegNo]);
            array_push($params, ["type" => "text", "text" => $userMpin]);
            array_push($params, ["type" => "text", "text" => $tamilLink]);
            array_push($params, ["type" => "text", "text" => $englishLink]);
            $headerParams = [];
            array_push($headerParams, ["type" => "image", "image" => [ "link" => $imageUrl]  ]);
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
    
                $frUserDetail = DB::connection($this->chtdb)->table('user_details')->where('user_mobile', "9384093936")->first();
                $frUserCode = "-";
                $frUserName = "-";
                $frProfile  = "-";
                if(!empty($frUserDetail)){
                    $frUserCode = $frUserDetail->user_code;
                    $frUserName = $frUserDetail->user_name;
                    $frProfile  = $frUserDetail->user_photo_url;
                }
    
                $toUserDetail = DB::connection($this->chtdb)->table('user_details')->where('user_mobile', $userMobile)->first();
                $toUserCode = "-";
                $toUserName = "-";
                $toProfile  = "-";
                if(!empty($toUserDetail)){
                    $toUserCode = $toUserDetail->user_code;
                    $toUserName = $toUserDetail->user_name;
                    $toProfile  = $toUserDetail->user_photo_url;
                }
    
                $irStatus = DB::connection($this->chtdb)->table('message_details')
                                                ->insert(['from_user_code' => $frUserCode, 'from_user_name' => $frUserName, 'from_user_mobile' => "9384093936", 
                                                            'from_profile_photo' => $frProfile, 'to_user_code' => $toUserCode, 'to_user_name' => $toUserName, 
                                                            'to_user_mobile' => $userMobile, 'to_profile_photo' => $toProfile, 
                                                            'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $tempName, 
                                                            'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1,
                                                            "created_at"  => date('Y-m-d H:i:s'), "updated_at"  => date('Y-m-d H:i:s')]);


            return array($msgId, $response);
        }

        return array("Not Send..", $response);
    }

     public function caSendPdf($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919384093936";
        $pdf1 = "https://d3t1ql1vwawnhc.cloudfront.net/carrermate/current_affairs/pdf/Current_Affairs_Quiz-tamil.pdf";
        $pdf2 = "https://d3t1ql1vwawnhc.cloudfront.net/carrermate/current_affairs/pdf/Current_Affairs_Quiz-English.pdf";

        $params   = [];
        array_push($params, ["type" => "text", "text" => $pdf1]);
        array_push($params, ["type" => "text", "text" => $pdf2]);
        $headerParams = [];
        array_push($headerParams, ["type" => "image", "image" => [ "link" => $imageUrl]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        array_push($components, ["type" => "body", "parameters" => $params]);
        $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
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
            CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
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
            $result    = json_decode($response);
            $reply     = $result->messages;
            $replyData = $reply[0];
            $msgId     = $replyData->id;
            $dateTime = date('Y-m-d H:i:s');

            $irStatus1 = DB::connection($this->chtdb)->table('message_details')
                                        ->insert(['from_user_code' => 'UCR10', 'from_user_name' => 'careemateadmin', 'from_user_mobile' => "9384093936", 
                                                    'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-', 
                                                    'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-', 
                                                    'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName, 
                                                    'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);


            return array($msgId, $response);
        }

        return array("Not Send..", $response);
    }


    public function currentAffairSubscriptionLatest($userMobile, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
            $chdb       = "chat_db";
            $mobileNo   = "91" . $userMobile;

            $planDetails = DB::table('admin_development.plan_details')->select('plan_name')->where('plan_code', "PLA202503D116")->where('plan_status', "2")->first();
            $planName    = $planDetails->plan_name;
            $userDetail = DB::table('admin_development.user_details')->select('user_code','user_mpin')->where('user_mobile', $userMobile)->first();
            $userMpin   = $userDetail->user_mpin;
            $userCode   = $userDetail->user_code;
            $userPaymentDetail = DB::table('admin_development.user_payment_details')->select('register_no')->where('user_code', $userCode)->where('plan_code', "PLA202503D116")->first();
            if($userPaymentDetail == null){

            return array("Not Send..", "User Is Not Registered");

            }
            $userRegNo = $userPaymentDetail->register_no;
            
            $whMobileId = "233602513163523";
            $authToken  = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
            $apiUrl    = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
            $tempName  = "current_affair_exam_subscription";
            $tamilLink = "https://d3t1ql1vwawnhc.cloudfront.net/carrermate/current_affairs/pdf/Current_Affairs_Quiz-tamil.pdf";
            $englishLink = "https://d3t1ql1vwawnhc.cloudfront.net/carrermate/current_affairs/pdf/Current_Affairs_Quiz-English.pdf";
    
            $params   = [];
            array_push($params, ["type" => "text", "text" => $planName]);
            array_push($params, ["type" => "text", "text" => $userRegNo]);
            array_push($params, ["type" => "text", "text" => $userMpin]);
            array_push($params, ["type" => "text", "text" => $tamilLink]);
            array_push($params, ["type" => "text", "text" => $englishLink]);
            $headerParams = [];
            array_push($headerParams, ["type" => "image", "image" => [ "link" => $imageUrl]  ]);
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
    
                $frUserDetail = DB::connection($this->chtdb)->table('user_details')->where('user_mobile', "9384093936")->first();
                $frUserCode = "-";
                $frUserName = "-";
                $frProfile  = "-";
                if(!empty($frUserDetail)){
                    $frUserCode = $frUserDetail->user_code;
                    $frUserName = $frUserDetail->user_name;
                    $frProfile  = $frUserDetail->user_photo_url;
                }
    
                $toUserDetail = DB::connection($this->chtdb)->table('user_details')->where('user_mobile', $userMobile)->first();
                $toUserCode = "-";
                $toUserName = "-";
                $toProfile  = "-";
                if(!empty($toUserDetail)){
                    $toUserCode = $toUserDetail->user_code;
                    $toUserName = $toUserDetail->user_name;
                    $toProfile  = $toUserDetail->user_photo_url;
                }
    
                $irStatus = DB::connection($this->chtdb)->table('message_details')
                                                ->insert(['from_user_code' => $frUserCode, 'from_user_name' => $frUserName, 'from_user_mobile' => "9384093936", 
                                                            'from_profile_photo' => $frProfile, 'to_user_code' => $toUserCode, 'to_user_name' => $toUserName, 
                                                            'to_user_mobile' => $userMobile, 'to_profile_photo' => $toProfile, 
                                                            'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $tempName, 
                                                            'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1,
                                                            "created_at"  => date('Y-m-d H:i:s'), "updated_at"  => date('Y-m-d H:i:s')]);


            return array($msgId, $response);
        }

        return array("Not Send..", $response);
    }
}