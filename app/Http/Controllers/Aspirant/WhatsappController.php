<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class WhatsappController extends Controller
{
    private $mdb1 = "careermatedb";
    private $mdb2 = "jesusdb";
    private $chdb = "chat-db";
    private $chtdb = "chat-db";
	public function getData(Request $request)
    {
        file_put_contents("whatsapp.txt", print_r($request->all(), true).PHP_EOL, FILE_APPEND);

        $entry      = $request->entry;
        $enData     = $entry[0];
        $changes    = $enData['changes'];
        $chData     = $changes[0];
        $cnValue    = $chData['value'];
        $metData    = $cnValue['metadata'];
        $toMobile   = $metData['display_phone_number']; 
        $toMobId    = $metData['phone_number_id'];

        $db = $this->mdb1;
        if($toMobile == "919940724636"){
            $db = $this->mdb2;          //Jesus the Messenger
        }



        if(isset($cnValue['contacts']))
        {
            $cnData     = $cnValue['contacts'];
            $contacts   = $cnData[0];
            $cnProfile  = $contacts['profile'];
            $cusName    = $cnProfile['name'];
            $cusMobile  = $contacts['wa_id'];

            //messages
            $mesArray  = $cnValue['messages'];
            $mesData   = $mesArray[0];
            $timeStamp = $mesData['timestamp'];
            $msgId     = $mesData['id'];
            $cusDate   = date('Y-m-d H:i:s', $timeStamp);

            //Message Text
            $message = "";
            $msgType = $mesData['type'];
            $imgId   = "";
            if($msgType == "text") 
            {
                $text     = $mesData['text'];
                $message  = $text['body'];
            }
            else if($msgType == "image") 
            {
                $imageData  = $mesData['image'];
                $imgId      = $imageData['id'];
            }
            else if($msgType == "sticker") 
            {
                $imageData  = $mesData['sticker'];
                $imgId      = $imageData['id'];
            }
            else if($msgType == "reaction") 
            {
                $imageData  = $mesData['reaction'];
                $message    = $imageData['emoji'];
            }
            else if($msgType == "audio") 
            {
                $imageData  = $mesData['audio'];
                $imgId     = $imageData['id'];
            }
            else if($msgType == "video") 
            {
                $imageData  = $mesData['video'];
                $imgId     = $imageData['id'];
            }
            else if($msgType == "interactive") 
            {
                $interData  = $mesData['interactive'];
                $nfmReply   = $interData['nfm_reply'];
                $formResp   = $nfmReply['response_json'];
                $imgId      = $formResp;
            }

            $iStatus = DB::connection($db)->table('whatsapp_messages')
                                            ->insert(['mobile_id' => $toMobId, 'mobile_no' =>$toMobile, 'user_mobile' => $cusMobile,
                                                        'msg_id' => $msgId,     'msg_type'  => $msgType, 'msg_img_id'  => $imgId,
                                                        'msg_date' => $cusDate, 'msg_mode'  => "REPLY",  'msg_data'    => $message,
                                                         "created_at"  => date('Y-m-d H:i:s'), "updated_at"  => date('Y-m-d H:i:s') ]);

            if($toMobile == "919384093936")
            {
                $cusMobData   = substr($cusMobile, 2);
                $frUserDetail = DB::connection($this->chdb)->table('user_details')->where('user_mobile', $cusMobData[1])->first();
                $frUserCode = "-";
                $frUserName = "-";
                $frProfile  = "-";
                if(!empty($frUserDetail)){
                    $frUserCode = $frUserDetail->user_code;
                    $frUserName = $frUserDetail->user_name;
                    $frProfile  = $frUserDetail->user_photo_url;
                }

                $toUserDetail = DB::connection($this->chdb)->table('user_details')->where('user_mobile', "9384093936")->first();
                $toUserCode = "-";
                $toUserName = "-";
                $toProfile  = "-";
                if(!empty($toUserDetail)){
                    $toUserCode = $toUserDetail->user_code;
                    $toUserName = $toUserDetail->user_name;
                    $toProfile  = $toUserDetail->user_photo_url;
                }

                if($frUserName == "-"){
                    $frUserName = $cusName;
                }

                $userMsDetail = DB::connection($this->chdb)->table('message_details')->where('from_user_mobile', $cusMobData)->where('msg_data', $message)->first();
                if(empty($userMsDetail)){
                    $irStatus = DB::connection($this->chdb)->table('message_details')
                                            ->insert(['from_user_code' => $frUserCode, 'from_user_name' => $frUserName, 'from_user_mobile' => $cusMobData, 
                                                        'from_profile_photo' => $frProfile, 'to_user_code' => $toUserCode, 'to_user_name' => $toUserName, 
                                                        'to_user_mobile' => "9384093936", 'to_profile_photo' => $toProfile, 
                                                        'msg_mode' => 'WHATSAPP', 'msg_type' => $msgType, 'msg_img_id' => $imgId, 
                                                        'msg_data' => $message, 'app_type'=> '1', 'msg_status' => 1,
                                                        "created_at"  => date('Y-m-d H:i:s'), "updated_at"  => date('Y-m-d H:i:s')]);

                    //SEND DIWALI AUTOMATED MESSAGE
                    if (str_contains($message, 'Hello! Can I get more info on TNPSC Mission 2025?')) { 
                        $response = $this->sendWomensDayAll2025($cusMobData);
                    }
                }

                

                
            }
            else if($toMobile == "919940724636")
            {
                $cusMobData   = substr($cusMobile, 2);
                $frUserDetail = DB::connection($this->chdb)->table('user_details')->where('user_mobile', $cusMobData[1])->first();
                $frUserCode = "-";
                $frUserName = "-";
                $frProfile  = "-";
                if(!empty($frUserDetail)){
                    $frUserCode = $frUserDetail->user_code;
                    $frUserName = $frUserDetail->user_name;
                    $frProfile  = $frUserDetail->user_photo_url;
                }

                $toUserDetail = DB::connection($this->chdb)->table('user_details')->where('user_mobile', "9940724636")->first();
                $toUserCode = "-";
                $toUserName = "-";
                $toProfile  = "-";
                if(!empty($toUserDetail)){
                    $toUserCode = $toUserDetail->user_code;
                    $toUserName = $toUserDetail->user_name;
                    $toProfile  = $toUserDetail->user_photo_url;
                }

                if($frUserName == "-"){
                    $frUserName = $cusName;
                }

                $irStatus = DB::connection($this->chdb)->table('message_details')
                                            ->insert(['from_user_code' => $frUserCode, 'from_user_name' => $frUserName, 'from_user_mobile' => $cusMobData, 
                                                        'from_profile_photo' => $frProfile, 'to_user_code' => $toUserCode, 'to_user_name' => $toUserName, 
                                                        'to_user_mobile' => "9940724636", 'to_profile_photo' => $toProfile, 
                                                        'msg_mode' => 'WHATSAPP', 'msg_type' => $msgType, 'msg_img_id' => $imgId, 
                                                        'msg_data' => $message, 'app_type'=> '2', 'msg_status' => 1,
                                                        "created_at"  => date('Y-m-d H:i:s'), "updated_at"  => date('Y-m-d H:i:s')]);
            }

            
        }

        if(isset($cnValue['statuses']))
        {
            $cnData     = $cnValue['statuses'];
            $statuses   = $cnData[0];
            $msgId      = $statuses['id'];
            $msgStatus  = $statuses['status'];
            $timeStamp  = $statuses['timestamp'];
            $cusMobile  = $statuses['recipient_id'];

            if($toMobile == "919384093936")
            {
                $msgDetail = DB::connection($this->chdb)->table('message_details')->where('from_user_mobile', '9384093936')->where('msg_data', $msgId)->first();

                if(!empty($msgDetail)){
                    if($msgStatus == "delivered"){
                        $upStatus = DB::connection($this->chdb)->table('message_details')->where('from_user_mobile', '9384093936')->where('msg_data', $msgId)
                                                                                         ->where('id', $msgDetail->id)
                                                                                         ->update(['deliv_status' => '1', 'updated_at' => date('Y-m-d H:i:s')]);
                    }
                    if($msgStatus == "read"){
                        $upStatus = DB::connection($this->chdb)->table('message_details')->where('from_user_mobile', '9384093936')->where('msg_data', $msgId)
                                                                                         ->where('id', $msgDetail->id)
                                                                                         ->update(['read_status' => '1', 'updated_at' => date('Y-m-d H:i:s')]);
                    }
                }
            }
            else if($toMobile == "919940724636")
            {
                $msgDetail = DB::connection($this->chdb)->table('message_details')->where('from_user_mobile', '9940724636')->where('msg_data', $msgId)->first();

                if(!empty($msgDetail)){
                    if($msgStatus == "delivered"){
                        $upStatus = DB::connection($this->chdb)->table('message_details')->where('from_user_mobile', '9940724636')->where('msg_data', $msgId)
                                                                                         ->where('id', $msgDetail->id)
                                                                                         ->update(['deliv_status' => '1', 'updated_at' => date('Y-m-d H:i:s')]);
                    }
                    if($msgStatus == "read"){
                        $upStatus = DB::connection($this->chdb)->table('message_details')->where('from_user_mobile', '9940724636')->where('msg_data', $msgId)
                                                                                         ->where('id', $msgDetail->id)
                                                                                         ->update(['read_status' => '1', 'updated_at' => date('Y-m-d H:i:s')]);
                    }
                }
            }


            $iStatus = DB::connection($db)->table('whatsapp_messages')
                                            ->insert(['mobile_id' => $toMobId, 'mobile_no' =>$toMobile, 'user_mobile' => $cusMobile, 
                                                        'msg_id' => $msgId,     'msg_type'  => "STATUS", 'msg_img_id'  => $msgStatus,
                                                        'msg_date' => $timeStamp, 'msg_mode'  => "REPLY",  'msg_data'    => "-",
                                                         "created_at"  => date('Y-m-d H:i:s'), "updated_at"  => date('Y-m-d H:i:s') ]);
        }

        
    }

    public function sendDiwaliStory($mobileNo)
    {

        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/233602513163523/messages";
        $whMobileNo = "919384093936";
        $templateName = "diwali_plan_story";
        $authToken    = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";

        $params   = [];
        array_push($params, ["type" => "text", "text" => "https://www.youtube.com/watch?v=cPshkHuh5Qg"]);
        $headerParams = [];
        array_push($headerParams, ["type" => "video", "video" => [ "link" => "https://d3t1ql1vwawnhc.cloudfront.net/videos/vidhvaa/diwali_challenge_video.mp4"]  ]);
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

            $irStatus = DB::connection($this->chdb)->table('message_details')
                                            ->insert(['from_user_code' => "UCR10", 'from_user_name' => "careemateadmin", 'from_user_mobile' => "9384093936", 
                                                        'from_profile_photo' => "-", 'to_user_code' => "-", 'to_user_name' => "-", 
                                                        'to_user_mobile' => $orgMobile, 'to_profile_photo' => "-", 
                                                        'msg_mode' => 'WHATSAPP', 'msg_type' => "SEND", 'msg_img_id' => $msgId, 
                                                        'msg_data' => $templateName, 'app_type'=> '1', 'msg_status' => 1,
                                                        "created_at"  => date('Y-m-d H:i:s'), "updated_at"  => date('Y-m-d H:i:s')]);

            return $msgId;
        }

        return "Not Send..";
    }

    public function sendWomensDay2025($mobileNo)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/233602513163523/messages";
        $whMobileNo = "919384093936";
        $templateName = "womens_day_2025_landing_page";
        $authToken    = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
        $imageUrl = "https://d3t1ql1vwawnhc.cloudfront.net/carrermate/womensday/womens_day_2025_prasanth.mp4";

        $userMsgDetail = DB::connection($this->chtdb)->table('message_details')->where('to_user_mobile', $orgMobile)->where('msg_img_id', $templateName."-REPLY")->first();
        if(!empty($userMsgDetail)){
            return "already Send..";
        }


        $params   = [];
        array_push($params, ["type" => "text", "text" => $orgMobile]);
        $headerParams = [];
        array_push($headerParams, ["type" => "video", "video" => [ "link" => $imageUrl]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        //array_push($components, ["type" => "button", "sub_type"=> "url", "index" => "0",  "parameters" => $params]);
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
                                                    'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName."-REPLY", 
                                                    'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);


            return $msgId;
        }

        return "Not Send..";
    }


    public function sendWomensDayAll2025($mobileNo)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/233602513163523/messages";
        $whMobileNo = "919384093936";
        $templateName = "womens_day_2025_all";
        $authToken    = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
        $imageUrl = "https://d3t1ql1vwawnhc.cloudfront.net/carrermate/womensday/womens_day_2025_prasanth.mp4";

        $userMsgDetail = DB::connection($this->chtdb)->table('message_details')->where('to_user_mobile', $orgMobile)->where('msg_img_id', $templateName."-REPLY")->first();
        if(!empty($userMsgDetail)){
            return "already Send..";
        }


        $params   = [];
        array_push($params, ["type" => "text", "text" => $orgMobile]);
        $headerParams = [];
        array_push($headerParams, ["type" => "video", "video" => [ "link" => $imageUrl]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        array_push($components, ["type" => "button", "sub_type"=> "url", "index" => "0",  "parameters" => $params]);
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
                                                    'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName."-REPLY", 
                                                    'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);


            return $msgId;
        }

        return "Not Send..";
    }

}