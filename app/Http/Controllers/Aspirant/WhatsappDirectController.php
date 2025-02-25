<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class WhatsappDirectController extends Controller
{
	public $version = '9';
    public $pageName = "Whatsapp Send";
    private $mdb = "careermatedb";
    private $mdb1 = "mongodb";
    private $chtdb = "chat-db";
    public function __construct()
    {
        
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $templateDetail = array();
        array_push($templateDetail, ['code' => '1', 'name' => 'womens_day_2025_landing_page']);
        array_push($templateDetail, ['code' => '2', 'name' => 'womens_day_2025']);
       	return view('aspirant.dmarketing.whatsapp.direct_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'templateDetail' => $templateDetail]);    
    }

    public function sendMessage(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $templateName = trim($request->template);
        $userPassword = trim($request->user_pwd);
        $mobileNo     = trim($request->user_mobile);

        if($userPassword != "1111"){
            return response()->json(['Status' => false, 'Message' => 'Invalid Password'], 200);
        }

        list($msgId, $response) = $this->sendWomensDay2025($mobileNo, $templateName);
        return response()->json(['Status' => true, 'Message' => 'Message sent \n'.$msgId], 200);
    }

    public function sendWomensDay2025($mobileNo, $templateName)
    {
        $orgMobile  = $mobileNo;
        $mobileNo   = "91" . $mobileNo;
        $whMobileId = "233602513163523";
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919384093936";
        $authToken  = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
        $imageUrl   = "https://d3t1ql1vwawnhc.cloudfront.net/carrermate/womensday/womens_day_2025_prasanth.mp4";
        $langCode   = "en_GB";

        if($templateName == "womens_day_2025_landing_page") {
            $headerParams = [];
            $components   = [];
            array_push($headerParams, ["type" => "video", "video" => [ "link" => $imageUrl]  ]);
            array_push($components, ["type" => "header", "parameters" => $headerParams]);
        }
        else {
            $params   = [];
            array_push($params, ["type" => "text", "text" => $orgMobile]);
            $headerParams = [];
            array_push($headerParams, ["type" => "video", "video" => [ "link" => $imageUrl]  ]);
            $components = [];
            array_push($components, ["type" => "header", "parameters" => $headerParams]);
            array_push($components, ["type" => "button", "sub_type"=> "url", "index" => "0",  "parameters" => $params]);
        }
        
        $template = array( "name" => $templateName, "language"=> array("code" => $langCode), "components" => $components );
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

}