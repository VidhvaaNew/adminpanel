<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendSms;

use DB;


class UpiCollectController extends Controller
{
	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        return view('aspirant.upi.index',  ['role' => $ob, 'v' => '5', 'pageName' => 'UPI Collect']);
    }

    public function lowAmount(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.upi.index_low_amount',  ['role' => $ob, 'v' => '5', 'pageName' => 'UPI Collect']);
    }

    public function directUpi(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.upi.direct_pay',  ['role' => $ob, 'v' => '5', 'pageName' => 'UPI Collect']);
    }

    public function sendWhatsAppData(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $mobileNo = trim($request->mobile);
        $mobileNo = "91" . $mobileNo;
        $regNo    = "78IND06";
        $mPin     = "1020";

        $whMobileId  = "233602513163523";
        $authToken = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
        $apiUrl    = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";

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

        echo $response;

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
            echo "success...".$msgId;
        }
    }
}