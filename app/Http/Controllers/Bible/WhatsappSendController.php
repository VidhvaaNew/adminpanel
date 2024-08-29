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
        $mobileNos2 = explode("," , $mobileNos);

        if(count($mobileNos2) <= 0){
            return "No Mobile Number Available";
        }

        $userResult = array();
        foreach($mobileNos2 as $mobile)
        {
            $isHeader = ($headerAvail == "YES") ? true : false;
            $response = $this->sendHeaderMessage($mobile, $mobileId, $isHeader, $headerType, $headerValue, $langCode, $tempName, $apiToken);
            array_push($userResult, ['mB' => $mobile , 'rS' => $response]);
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

    
}