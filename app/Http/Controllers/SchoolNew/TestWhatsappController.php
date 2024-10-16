<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\SchoolV2\WhatsappDetail;

use DB;
use Session;


class TestWhatsappController extends Controller
{
	public function sendAptitudeData(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$apiUrl   = "https://graph.facebook.com/v15.0/104336669212696/messages";
    	$autToken = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";

    	$mobileNo = "917305638250";
    	$userName = "Geetha Madam";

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
        echo $httpcode;

        if($httpcode == 200)
        {
        	$result = json_decode($response);
            $reply  = $result->messages;

            $replyData = $reply[0];
            $msgId     = $replyData->id;

            echo $msgId;
        }
    }

    public function sendIndivMessage(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $whMobileId = "192476100619331";

        $apiUrl   = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $autToken = "EAACuKq35T4ABO977H9cgZCDZBMt1Fnwve07iZBSrd4HfG2pBwykSZCbREbEmsZCuUSVCb812x5soG5pPvWPvUfwjzpVgRCQa9KqaWwzxCVVNW8fGAdLu4uUoAGQBvcFERmeOMFQX6x4ZBZAJZA01eMGgfqhNBvTfF53m0JhXk5COEDfFMJhhI8m4MieGZApPF1DSnNEnlOepOJPC2WrDs";

        $mobileNo = "917708337203";
        $userName = "Balamurugan";


        

       
        $data = array( "preview_url" => false,
                            "body" => "This is the *third* message in the whatsapp"
                            );

        $msgData = array( "messaging_product" => "whatsapp",
                          "recipient_type" => "individual",
                          "to"         => $mobileNo,
                          "type"       => "text",
                          "text"   => $data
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
        echo $httpcode;

        if($httpcode == 200)
        {
            $result = json_decode($response);
            $reply  = $result->messages;

            $replyData = $reply[0];
            $msgId     = $replyData->id;

            echo $msgId;
        }
    }
}