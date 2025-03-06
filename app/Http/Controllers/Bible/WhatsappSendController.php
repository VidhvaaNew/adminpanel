<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class WhatsappSendController extends Controller
{
	public $version = '9';
    public $pageName = "Whatsapp Send";
    private $db = "prayer-db";
    private $mdb = "jesusdb";
    private $chtdb = "chat-db";
    public function __construct()
    {
        $this->middleware('validBible');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $templateDetail = DB::connection($this->mdb)->table('whatsapp_templates')->get();
       	return view('bible.dmarketing.whatsapp.send_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                                'templateDetail' => $templateDetail]);    
    }

    public function sendData(Request $request)
    {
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

        $templateDetail = DB::connection($this->mdb)->table('whatsapp_templates')->where('template_name',$tempName)->first();

        if(empty($templateDetail)){
            return "No Data Available";
        }

        $langCode = $templateDetail['language'];
        $mobileId = $templateDetail['mobile_id'];
        $apiToken = $templateDetail['api_token'];
        $mobileNos2 = explode("\n" , $mobileNos);

        if(count($mobileNos2) <= 0){
            return "No Mobile Number Available";
        }



        $userResult = array();
        $data = array();
        foreach($mobileNos2 as $mobile)
        {
            $mobile = trim($mobile);
            $userDetails1 = DB::connection($this->db)->table('user_details')->select('country_code')->where('user_mobile',$mobile)->first();
            $cnCode       = (!empty($userDetails1)) ? $userDetails1->country_code : "91";
            $isHeader     = ($headerAvail == "YES") ? true : false;
            if($tempName == '30_days_challenge'){
                list($response, $data) = $this->send30DaysChallenge($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
            }
            if($tempName == '30_days_challenge_latest'){
                list($response, $data) = $this->send30DaysLatest($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
            }
            if($tempName == 'lent_day_2025'){
                list($response, $data) = $this->sendLentDay($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken, $cnCode);
            }
            if($tempName == 'lent_day_2_days'){
                list($response, $data) = $this->sendLentDayImage($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken, $cnCode);
            }
            if($tempName == 'lent_day_new'){
                list($response, $data) = $this->sendLentDayNew($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken, $cnCode);
            }
            if($tempName == 'lent_day_3_days'){
                list($response, $data) = $this->sendLentDayDays($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken, $cnCode);
            }
            if($tempName == 'lent_day_3_days_1'){
                list($response, $data) = $this->sendLentDayDaysNew($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken, $cnCode);
            }
            else {
                 $response = $this->sendHeaderMessage($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
            }
           
            array_push($userResult, ['mB' => $mobile , 'rS' => $response, 'data' => $data]);
        }

        return view('bible.dmarketing.whatsapp.send_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                                'tempName' => $tempName, 'userResult' => $userResult]);    
    }

    public function sendHeaderMessage($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919940724636";
        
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
                    array_push($headerParams, ["type" => "text", "text" => $imageUrl ]);
                    array_push($components, ["type" => "header", "parameters" => $headerParams]);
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

            return $msgId;
        }

        return "Not Send..";
    }

    

    public function send30DaysChallenge($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919940724636";

        $headerParams = [];
        array_push($headerParams, ["type" => "video", "video" => [ "link" => $imageUrl]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
        $msgData = array( "messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "template", "template"=> $template );
        $curl = curl_init();

        curl_setopt_array($curl, array( CURLOPT_URL => $apiUrl, CURLOPT_RETURNTRANSFER => true, CURLOPT_ENCODING => '', CURLOPT_MAXREDIRS => 10, CURLOPT_TIMEOUT => 0, 
                                    CURLOPT_FOLLOWLOCATION => true, CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1, CURLOPT_CUSTOMREQUEST => 'POST', CURLOPT_POSTFIELDS => json_encode($msgData),
                                        CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
        ));

        $response  = curl_exec($curl);
        $curlError = curl_errno($curl);
        $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        $dateTime = date('Y-m-d H:i:s');
        if($httpcode == 200)
        {
            $result    = json_decode($response);
            $reply     = $result->messages;
            $replyData = $reply[0];
            $msgId     = $replyData->id;
            
            $irStatus = DB::connection($this->chtdb)->table('message_details')
                                            ->insert(['from_user_code' => 'UCR17', 'from_user_name' => 'messengeradmiin', 'from_user_mobile' => "9940724636", 
                                                        'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-', 
                                                        'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-', 
                                                        'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName, 
                                                        'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);
            

            //second Message Template
            $templateName1 = "30_days_challenge_new";
            $params1   = [];
            array_push($params1, ["type" => "text", "text" => $orgMobile]);
            $components1 = [];
            array_push($components1, ["type" => "button", "sub_type"=> "url", "index" => "0",  "parameters" => $params1]);
            $template1 = array( "name" => $templateName1, "language"=> array("code" => "en_GB"), "components" => $components1 );
            $msgData1 = array( "messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "template", "template"=> $template1 );
            $curl1 = curl_init();

            curl_setopt_array($curl1, array(CURLOPT_URL => $apiUrl, CURLOPT_RETURNTRANSFER => true, CURLOPT_ENCODING => '', CURLOPT_MAXREDIRS => 10, CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true, CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1, CURLOPT_CUSTOMREQUEST => 'POST', CURLOPT_POSTFIELDS => json_encode($msgData1),
                CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
            ));

            $response1  = curl_exec($curl1);
            $curlError1 = curl_errno($curl1);
            $httpcode1  = curl_getinfo($curl1, CURLINFO_HTTP_CODE);
            $result1    = json_decode($response1);
            $reply1     = $result1->messages;
            $replyData1 = $reply1[0];
            $msgId1     = $replyData1->id;

            $irStatus1 = DB::connection($this->chtdb)->table('message_details')
                                        ->insert(['from_user_code' => 'UCR17', 'from_user_name' => 'messengeradmiin', 'from_user_mobile' => "9940724636", 
                                                    'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-', 
                                                    'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-', 
                                                    'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName1, 
                                                    'msg_data' => $msgId1, 'app_type'=> '1', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);

            return array($msgId ."<--->" . $msgId1, $response);

            curl_close($curl1);
           
        }

        return array("NODATA SENT<--->SECOND MESSAGE IS NOT SENT", $response);

      
    }

    public function send30DaysLatest($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919940724636";

        $params1   = [];
        array_push($params1, ["type" => "text", "text" => $orgMobile]);
        $headerParams = [];
        array_push($headerParams, ["type" => "video", "video" => [ "link" => $imageUrl]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        array_push($components, ["type" => "button", "sub_type"=> "url", "parameters" => $params1]);
        array_push($components, ["type" => "button", "sub_type"=> "url", "index" => "0",  "parameters" => $params1]);
        $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
        $msgData = array( "messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "template", "template"=> $template );
        $curl = curl_init();

        curl_setopt_array($curl, array( CURLOPT_URL => $apiUrl, CURLOPT_RETURNTRANSFER => true, CURLOPT_ENCODING => '', CURLOPT_MAXREDIRS => 10, CURLOPT_TIMEOUT => 0, 
                                    CURLOPT_FOLLOWLOCATION => true, CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1, CURLOPT_CUSTOMREQUEST => 'POST', CURLOPT_POSTFIELDS => json_encode($msgData),
                                        CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
        ));

        $response  = curl_exec($curl);
        $curlError = curl_errno($curl);
        $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        $dateTime = date('Y-m-d H:i:s');
        if($httpcode == 200)
        {
            $result    = json_decode($response);
            $reply     = $result->messages;
            $replyData = $reply[0];
            $msgId     = $replyData->id;
            
            $irStatus = DB::connection($this->chtdb)->table('message_details')
                                            ->insert(['from_user_code' => 'UCR17', 'from_user_name' => 'messengeradmiin', 'from_user_mobile' => "9940724636", 
                                                        'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-', 
                                                        'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-', 
                                                        'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName, 
                                                        'msg_data' => $msgId, 'app_type'=> '2', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);
            
            return array($msgId, $response);
        }

        return array("NODATA SENT<--->SECOND MESSAGE IS NOT SENT", $response);

      
    }


    public function sendLentDay($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken, $countryCode)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = $countryCode . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919940724636";

        $params1   = [];
        array_push($params1, ["type" => "text", "text" => $orgMobile]);
        $headerParams = [];
        array_push($headerParams, ["type" => "video", "video" => [ "link" => $imageUrl]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        array_push($components, ["type" => "button", "sub_type"=> "url", "index" => "0",  "parameters" => $params1]);
        $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
        $msgData = array( "messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "template", "template"=> $template );
        $curl = curl_init();

        curl_setopt_array($curl, array( CURLOPT_URL => $apiUrl, CURLOPT_RETURNTRANSFER => true, CURLOPT_ENCODING => '', CURLOPT_MAXREDIRS => 10, CURLOPT_TIMEOUT => 0, 
                                    CURLOPT_FOLLOWLOCATION => true, CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1, CURLOPT_CUSTOMREQUEST => 'POST', CURLOPT_POSTFIELDS => json_encode($msgData),
                                        CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
        ));

        $response  = curl_exec($curl);
        $curlError = curl_errno($curl);
        $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        $dateTime = date('Y-m-d H:i:s');
        if($httpcode == 200)
        {
            $result    = json_decode($response);
            $reply     = $result->messages;
            $replyData = $reply[0];
            $msgId     = $replyData->id;
            
            $irStatus = DB::connection($this->chtdb)->table('message_details')
                                            ->insert(['from_user_code' => 'UCR17', 'from_user_name' => 'messengeradmiin', 'from_user_mobile' => "9940724636", 
                                                        'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-', 
                                                        'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-', 
                                                        'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName, 
                                                        'msg_data' => $msgId, 'app_type'=> '2', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);
            
            return array($msgId, $response);
        }

        return array("NODATA SENT<--->SECOND MESSAGE IS NOT SENT", $response);

      
    }

     public function sendLentDayImage($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken, $countryCode)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = $countryCode . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919940724636";

        $params1   = [];
        array_push($params1, ["type" => "text", "text" => $orgMobile]);
        $headerParams = [];
        array_push($headerParams, ["type" => "image", "image" => [ "link" => $imageUrl]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        array_push($components, ["type" => "button", "sub_type"=> "url", "index" => "0",  "parameters" => $params1]);
        $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
        $msgData = array( "messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "template", "template"=> $template );
        $curl = curl_init();

        curl_setopt_array($curl, array( CURLOPT_URL => $apiUrl, CURLOPT_RETURNTRANSFER => true, CURLOPT_ENCODING => '', CURLOPT_MAXREDIRS => 10, CURLOPT_TIMEOUT => 0, 
                                    CURLOPT_FOLLOWLOCATION => true, CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1, CURLOPT_CUSTOMREQUEST => 'POST', CURLOPT_POSTFIELDS => json_encode($msgData),
                                        CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
        ));

        $response  = curl_exec($curl);
        $curlError = curl_errno($curl);
        $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        $dateTime = date('Y-m-d H:i:s');
        if($httpcode == 200)
        {
            $result    = json_decode($response);
            $reply     = $result->messages;
            $replyData = $reply[0];
            $msgId     = $replyData->id;
            
            $irStatus = DB::connection($this->chtdb)->table('message_details')
                                            ->insert(['from_user_code' => 'UCR17', 'from_user_name' => 'messengeradmiin', 'from_user_mobile' => "9940724636", 
                                                        'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-', 
                                                        'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-', 
                                                        'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName, 
                                                        'msg_data' => $msgId, 'app_type'=> '2', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);
            
            return array($msgId, $response);
        }

        return array("NODATA SENT<--->SECOND MESSAGE IS NOT SENT", $response);

      
    }

    public function sendLentDayNew($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken, $countryCode)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = $countryCode . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919940724636";

        $params1   = [];
        array_push($params1, ["type" => "text", "text" => $orgMobile]);
        $headerParams = [];
        array_push($headerParams, ["type" => "video", "video" => [ "link" => $imageUrl]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        
        array_push($components, ["type" => "button", "sub_type"=> "url", "index" => "1",  "parameters" => $params1]);
        $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
        $msgData = array( "messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "template", "template"=> $template );
        $curl = curl_init();

        curl_setopt_array($curl, array( CURLOPT_URL => $apiUrl, CURLOPT_RETURNTRANSFER => true, CURLOPT_ENCODING => '', CURLOPT_MAXREDIRS => 10, CURLOPT_TIMEOUT => 0, 
                                    CURLOPT_FOLLOWLOCATION => true, CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1, CURLOPT_CUSTOMREQUEST => 'POST', CURLOPT_POSTFIELDS => json_encode($msgData),
                                        CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
        ));

        $response  = curl_exec($curl);
        $curlError = curl_errno($curl);
        $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        $dateTime = date('Y-m-d H:i:s');
        if($httpcode == 200)
        {
            $result    = json_decode($response);
            $reply     = $result->messages;
            $replyData = $reply[0];
            $msgId     = $replyData->id;
            
            $irStatus = DB::connection($this->chtdb)->table('message_details')
                                            ->insert(['from_user_code' => 'UCR17', 'from_user_name' => 'messengeradmiin', 'from_user_mobile' => "9940724636", 
                                                        'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-', 
                                                        'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-', 
                                                        'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName, 
                                                        'msg_data' => $msgId, 'app_type'=> '2', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);
            
            return array($msgId, $response);
        }

        return array("NODATA SENT<--->SECOND MESSAGE IS NOT SENT", $response);

      
    }

    public function sendLentDayDays($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken, $countryCode)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = $countryCode . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919940724636";

        $params1   = [];
        array_push($params1, ["type" => "text", "text" => $orgMobile]);
        $headerParams = [];
        array_push($headerParams, ["type" => "video", "video" => [ "link" => $imageUrl]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        array_push($components, ["type" => "button", "sub_type"=> "url", "index" => "0",  "parameters" => $params1]);
        $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
        $msgData = array( "messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "template", "template"=> $template );
        $curl = curl_init();

        curl_setopt_array($curl, array( CURLOPT_URL => $apiUrl, CURLOPT_RETURNTRANSFER => true, CURLOPT_ENCODING => '', CURLOPT_MAXREDIRS => 10, CURLOPT_TIMEOUT => 0, 
                                    CURLOPT_FOLLOWLOCATION => true, CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1, CURLOPT_CUSTOMREQUEST => 'POST', CURLOPT_POSTFIELDS => json_encode($msgData),
                                        CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
        ));

        $response  = curl_exec($curl);
        $curlError = curl_errno($curl);
        $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        $dateTime = date('Y-m-d H:i:s');
        if($httpcode == 200)
        {
            $result    = json_decode($response);
            $reply     = $result->messages;
            $replyData = $reply[0];
            $msgId     = $replyData->id;
            
            $irStatus = DB::connection($this->chtdb)->table('message_details')
                                            ->insert(['from_user_code' => 'UCR17', 'from_user_name' => 'messengeradmiin', 'from_user_mobile' => "9940724636", 
                                                        'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-', 
                                                        'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-', 
                                                        'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName, 
                                                        'msg_data' => $msgId, 'app_type'=> '2', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);
            
            return array($msgId, $response);
        }

        return array("NODATA SENT<--->SECOND MESSAGE IS NOT SENT", $response);

      
    }

    public function sendLentDayDaysNew($mobileNo, $whMobileId, $isHeader, $HeaderType, $imageUrl, $langCode, $templateName, $authToken, $countryCode)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = $countryCode . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919940724636";

        $params1   = [];
        array_push($params1, ["type" => "text", "text" => $orgMobile]);
        $headerParams = [];
        array_push($headerParams, ["type" => "video", "video" => [ "link" => $imageUrl]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        $template = array( "name" => $templateName, "language"=> array("code" => "en_GB"), "components" => $components );
        $msgData = array( "messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "template", "template"=> $template );
        $curl = curl_init();

        curl_setopt_array($curl, array( CURLOPT_URL => $apiUrl, CURLOPT_RETURNTRANSFER => true, CURLOPT_ENCODING => '', CURLOPT_MAXREDIRS => 10, CURLOPT_TIMEOUT => 0, 
                                    CURLOPT_FOLLOWLOCATION => true, CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1, CURLOPT_CUSTOMREQUEST => 'POST', CURLOPT_POSTFIELDS => json_encode($msgData),
                                        CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
        ));

        $response  = curl_exec($curl);
        $curlError = curl_errno($curl);
        $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        $dateTime = date('Y-m-d H:i:s');
        if($httpcode == 200)
        {
            $result    = json_decode($response);
            $reply     = $result->messages;
            $replyData = $reply[0];
            $msgId     = $replyData->id;
            
            $irStatus = DB::connection($this->chtdb)->table('message_details')
                                            ->insert(['from_user_code' => 'UCR17', 'from_user_name' => 'messengeradmiin', 'from_user_mobile' => "9940724636", 
                                                        'from_profile_photo' => '-', 'to_user_code' => '-', 'to_user_name' => '-', 
                                                        'to_user_mobile' => $orgMobile, 'to_profile_photo' => '-', 
                                                        'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName, 
                                                        'msg_data' => $msgId, 'app_type'=> '2', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);
            
            return array($msgId, $response);
        }

        return array("NODATA SENT<--->SECOND MESSAGE IS NOT SENT", $response);

      
    }

   
    
    
}