<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;



use DB;
use Session;


class WhatsappController extends Controller
{
     private $db = "prayer-db";

	public function getData(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        file_put_contents("whatsapp.txt", print_r($request->all(), true).PHP_EOL, FILE_APPEND);

       $entry      = $request->entry;
        $enData     = $entry[0];
        $changes    = $enData['changes'];
        $chData     = $changes[0];
        $cnValue    = $chData['value'];
        $metData    = $cnValue['metadata'];
        $toMobile   = $metData['display_phone_number'];
        $toMobId    = $metData['phone_number_id'];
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


        $db = "prod-asp-db";
        if($toMobile == "917305638251"){
            $db = "neet-sch-db";
        }

    	

    	$whatsappDetail = DB::connection($this->db)->table('whatsapp_details')->where('msg_id', $msgId)->first();

    	if(empty($whatsappDetail)){

    		 $insertStatus = DB::connection($this->db)->table('whatsapp_details')->insert(["user_mobile" => $cusMobile,
    		 									 "msg_id"            => $msgId,
        										 "msg_type"          => $msgType,
        										 "msg_img_id"        => $imgId,
        										 "msg_date"          => $cusDate,
        										 "msg_mode"          => "REPLY",
        										 "msg_data"          => $message,
        										 "created_at"        => date('Y-m-d H:i:s'),
        										 "updated_at"        => date('Y-m-d H:i:s')
        										]);

    	}
    }


    public function sendAptitudeData(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);


    	$apiUrl   = "https://graph.facebook.com/v15.0/104336669212696/messages";
    	$autToken = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";

        $query = "SELECT   
                        b.user_code,
                        b.user_name,
                        b.user_mobile,
                        b.user_email,
                        b.user_district, 
                        b.user_state, 
                        b.user_mpin,
                        a.register_no
                    FROM
                        admin_development.user_payment_details as a
                        left join user_details as b on b.user_code = a.user_code
                        left join schedule_exam_results as c on c.user_code = a.user_code
                    WHERE
                        a.plan_code = 'PLA202209D60' AND
                        c.sh_code = 'SE10257' AND c.all_answer != '-'";

       
        $paidUserList = DB::connection($this->$db)->select($query);

       

        foreach($paidUserList as $paid)
        {
            $userName = $paid->user_name;
            $mobileNo = $paid->user_mobile;

            
            echo $userName."---".$mobileNo."--->";
            /*$mobileNo = "91".$mobileNo;

            $template = array("name" => "general_awareness_exam");
            $langCode = array("code" => "en_GB");

            $params   = [];
            array_push($params, ["type" => "text", "text" => $userName]);
            array_push($params, ["type" => "text", "text" => "26"]);

            $headerParams = [];
            array_push($headerParams, ["type" => "image", "image" => [ "link" => "https://d3t1ql1vwawnhc.cloudfront.net/whatsapp/whatsapp.jpg"]  ]);

            

            $components = [];
            array_push($components, ["type" => "header", "parameters" => $headerParams]);
            array_push($components, ["type" => "body", "parameters" => $params]);

            $template = array( "name" => "general_awareness_exam",
                                "language"   => $langCode,
                                "components" => $components
                                );

            $msgData = array( "messaging_product" => "whatsapp",
                              "recipient_type" => "individual",
                              "to"         => $mobileNo,
                              "type"       => "template",
                              "template"   => $template
                            );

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
            CURLOPT_HTTPHEADER => array(
                                    'Authorization: Bearer '.$autToken,
                                    'Content-Type: application/json'
                                    ),
            ));

            $response  = curl_exec($curl);
            $curlError = curl_errno($curl);
            
            file_put_contents("whatsapp.txt", $response.PHP_EOL, FILE_APPEND);


            if ($curlError) {
                $errorMsg = curl_error($curl);
                echo "Whatsapp Error :".$errorMsg."\n";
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

                $db = "prod-asp-db";
                $whatsappdetails  = new WhatsappDetail($db);

                $insertStatus = $whatsappdetails->insert(["user_mobile" => $mobileNo,
                                                     "msg_id"            => $msgId,
                                                     "msg_type"          => "text",
                                                     "msg_img_id"        => "-",
                                                     "msg_date"          => date('Y-m-d H:i:s'),
                                                     "msg_mode"          => "SEND",
                                                     "msg_data"          => json_encode($msgData),
                                                     "created_at"        => date('Y-m-d H:i:s'),
                                                     "updated_at"        => date('Y-m-d H:i:s')
                                                    ]);

                echo "success...";

            }*/

            echo "\n";

        }


    }
}