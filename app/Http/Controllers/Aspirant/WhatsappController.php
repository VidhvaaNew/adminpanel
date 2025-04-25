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
        //file_put_contents("whatsapp.txt", print_r($request->all(), true).PHP_EOL, FILE_APPEND);

        $repData = $request->all();
        $irxStatus = DB::connection($this->chdb)->table('whatsapp_replies')
                                            ->insert(['reply_date' => date('Y-m-d'), 'reply_time' => date('H:i:s'), 'reply_content' => json_encode($repData),
                                                        "created_at"  => date('Y-m-d H:i:s'), "updated_at"  => date('Y-m-d H:i:s')]);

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
            if($msgType == "button") 
            {
                $text     = $mesData['button'];
                $message  = $text['text'];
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
                $btnData   = (array)$mesData['interactive'];
                $btnReply = $btnData['button_reply'];
                $message  = $btnReply['title'];
                $imgId    = $btnReply['id'];
                file_put_contents("whatsapp1.txt", print_r($btnReply, true).PHP_EOL, FILE_APPEND);
                file_put_contents("whatsapp1.txt", $message."--".$imgId.PHP_EOL, FILE_APPEND);
                /*else if($interData['type'] == "nfm_reply")
                {
                    $nfmReply   = $interData['nfm_reply'];
                    $formResp   = $nfmReply['response_json'];
                    $imgId      = $formResp;
                }*/
                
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
                $irStatus = DB::connection($this->chdb)->table('message_details')
                                            ->insert(['from_user_code' => $frUserCode, 'from_user_name' => $frUserName, 'from_user_mobile' => $cusMobData, 
                                                        'from_profile_photo' => $frProfile, 'to_user_code' => $toUserCode, 'to_user_name' => $toUserName, 
                                                        'to_user_mobile' => "9384093936", 'to_profile_photo' => $toProfile, 
                                                        'msg_mode' => 'WHATSAPP', 'msg_type' => $msgType, 'msg_img_id' => $imgId, 
                                                        'msg_data' => $message, 'app_type'=> '1', 'msg_status' => 1,
                                                        "created_at"  => date('Y-m-d H:i:s'), "updated_at"  => date('Y-m-d H:i:s')]);

                if(str_contains($message, 'Hello! Can I get more info on this?')){
                    $response = $this->sendIPLFullPackage($cusMobData);
                }

                if(str_contains($message, 'Hello! Can I get more info on IPL Quiz?')){
                    $response = $this->sendIPLFullPackage($cusMobData);
                }
                /*if(empty($userMsDetail)){
                    $irStatus = DB::connection($this->chdb)->table('message_details')
                                            ->insert(['from_user_code' => $frUserCode, 'from_user_name' => $frUserName, 'from_user_mobile' => $cusMobData, 
                                                        'from_profile_photo' => $frProfile, 'to_user_code' => $toUserCode, 'to_user_name' => $toUserName, 
                                                        'to_user_mobile' => "9384093936", 'to_profile_photo' => $toProfile, 
                                                        'msg_mode' => 'WHATSAPP', 'msg_type' => $msgType, 'msg_img_id' => $imgId, 
                                                        'msg_data' => $message, 'app_type'=> '1', 'msg_status' => 1,
                                                        "created_at"  => date('Y-m-d H:i:s'), "updated_at"  => date('Y-m-d H:i:s')]);

                    //SEND DIWALI AUTOMATED MESSAGE
                    if (str_contains($message, 'Hello! Can I get more info on Current Affairs Quiz?')) { 
                        $response = $this->sendYesNoAnswer($cusMobData);
                    }

                    if (str_contains($message, 'Hello! Can I get more info on TNPSC Mission 2025?')) { 
                        $response = $this->sendWomensDayAll2025($cusMobData);
                    }

                    if($msgType == "interactive" && $imgId == "ca_option_2" ){
                        $response = $this->sendCANoModelExam($cusMobData);
                    }

                    if($msgType == "interactive" && $imgId == "ca_option_1" ){
                        $response = $this->sendCAYesInterested($cusMobData);
                    }
                }
                else {
                    if($msgType == "interactive"){
                        $irStatus = DB::connection($this->chdb)->table('message_details')
                                            ->insert(['from_user_code' => $frUserCode, 'from_user_name' => $frUserName, 'from_user_mobile' => $cusMobData, 
                                                        'from_profile_photo' => $frProfile, 'to_user_code' => $toUserCode, 'to_user_name' => $toUserName, 
                                                        'to_user_mobile' => "9384093936", 'to_profile_photo' => $toProfile, 
                                                        'msg_mode' => 'WHATSAPP', 'msg_type' => $msgType, 'msg_img_id' => $imgId, 
                                                        'msg_data' => $message, 'app_type'=> '1', 'msg_status' => 1,
                                                        "created_at"  => date('Y-m-d H:i:s'), "updated_at"  => date('Y-m-d H:i:s')]);

                    if (str_contains($message, 'Hello! Can I get more info on Current Affairs Quiz?')) { 
                        $response = $this->sendYesNoAnswer($cusMobData);
                    }

                    if($msgType == "interactive" && $imgId == "ca_option_2" ){
                        $response = $this->sendCANoModelExam($cusMobData);
                    }

                    if($msgType == "interactive" && $imgId == "ca_option_1" ){
                        $response = $this->sendCAYesInterested($cusMobData);
                    }
                    }
                }*/

                

                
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

    public function sendCANoModelExam($mobileNo)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/233602513163523/messages";
        $whMobileNo = "919384093936";
        $templateName = "ca_model_exam";
        $authToken    = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
        $imageUrl = "https://d3t1ql1vwawnhc.cloudfront.net/adminpanel/carrermate/1019141950530_IMG.jpg";

        $userMsgDetail = DB::connection($this->chtdb)->table('message_details')->where('to_user_mobile', $orgMobile)->where('msg_img_id', $templateName."-REPLY")->first();
        if(!empty($userMsgDetail)){
            return "already Send..";
        }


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
                                                    'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName."-REPLY", 
                                                    'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);


            return $msgId;
        }

        return "Not Send..";
    }

    public function sendCAYesInterested($mobileNo)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/233602513163523/messages";
        $whMobileNo = "919384093936";
        $templateName = "ca_interested";
        $authToken    = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
        $imageUrl = "https://d3t1ql1vwawnhc.cloudfront.net/adminpanel/carrermate/1019141950530_IMG.jpg";

        $userMsgDetail = DB::connection($this->chtdb)->table('message_details')->where('to_user_mobile', $orgMobile)->where('msg_img_id', $templateName."-REPLY")->first();
        if(!empty($userMsgDetail)){
            return "already Send..";
        }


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
                                                    'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $templateName."-REPLY", 
                                                    'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);


            return $msgId;
        }

        return "Not Send..";
    }

    public function sendYesNoAnswer($mobileNo)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/233602513163523/messages";
        $whMobileNo = "919384093936";
        $authToken    = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";

        $components = array();
        $params = ["text" => "*Hello!*  *Have a nice day!* Do you get More details about this plan?" ];

        $option1 = ['id' => "ca_option_1", 'title' => 'Yes'];
        $option2 = ['id' => "ca_option_2", 'title' => 'Model Exam'];
        $buttons = array();
        array_push($buttons, ['type' => 'reply', 'reply' => $option1]);
        array_push($buttons, ['type' => 'reply', 'reply' => $option2]);

        $components= ["type" => "button",  "body" => $params, 'action' => ['buttons' => $buttons]];
        $msgData = array( "messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "interactive", "interactive"=> $components );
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
                                                    'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => "YES_NO-REPLY", 
                                                    'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1, "created_at"  => $dateTime, "updated_at"  => $dateTime]);


            return $msgId;
        }

        return "Not Send..";
    }

    public function sendIPLFullPackage($mobileNo)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $apiUrl     = "https://graph.facebook.com/v15.0/233602513163523/messages";
        $whMobileNo = "919384093936";
        $templateName = "ipl_register1";
        $authToken    = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
        $imageUrl = "https://d3t1ql1vwawnhc.cloudfront.net/dashboard_slider/careermate/IMG1015490282_SLIDER.jpg";

        $userMsgDetail = DB::connection($this->chtdb)->table('message_details')->where('to_user_mobile', $orgMobile)->where('msg_img_id', $templateName."-REPLY")->first();
        if(!empty($userMsgDetail)){
            return "already Send..";
        }

        $headerParams = [];
        array_push($headerParams, ["type" => "image", "image" => [ "link" => $imageUrl]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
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