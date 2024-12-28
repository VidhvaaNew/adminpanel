<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\PaytmChecksum;

use App\Models\SchoolV2\UserDetail;
use App\Models\SchoolV2\LogDetail;
use App\Models\SchoolV2\UserCompaignDetail;
use App\Models\SchoolV2\UserPlanDetail;


use App\Models\SchoolV2\PlanDetail;
use App\Models\SchoolV2\WhatsappDetail;

use DB;
use Response;
use Image;
use GuzzleHttp\Client;;

use Session;
use Razorpay\Api\Api;


class DmWhatsappController extends Controller
{
	public $version = '9';
	public $pageName = "Whatsapp User";
	public $pageType = "Whatsapp User";
	public function __construct()
    {
        $this->middleware('validSchoolV2');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	return view('newschool.dmarketing.user.whatsapp_view_1',  ['role' => $ob, 
                            'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => $this->pageType]);
    }

    public function getDetail(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $db = "neet-sch-db";

        $fromDate  = trim($request->from_date);
        $userPwd   = trim($request->user_pwd);

        if($userPwd != "VID@321"){
            return response()->json(['Status' => false, 'Message' => 'Invalid Password!'], 200);
        }

        $dateOne = $fromDate." 00:00:00";
        $dateTwo = $fromDate." 23:59:59";

        $whatsapp = new WhatsappDetail($db);

        $whatDetail = $whatsapp->whereBetween('msg_date', [$dateOne, $dateTwo])->get();

        $whatData = array();

        if(!empty($whatDetail))
        {
            foreach($whatDetail as $what)
            {
                array_push($whatData, ['id'  => $what->id, 
                                        'mobileNo'  => $what->user_mobile, 
                                        'msgType'  => $what->msg_type,
                                        'msgDate'  => $what->msg_date,
                                        'msgImgId' => $what->msg_img_id,
                                        'msgMode'  => $what->msg_mode,
                                        'msgData'  => $what->msg_data ]);

            }
        }

        return view('newschool.dmarketing.user.whatsapp_view_2',  ['role' => $ob, 
                            'v' => $this->version, 'pageName' => $this->pageName, 
                            'pageType' => $this->pageType, 'Data' => $whatData]);
    }

    public function sendReply(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $db = "neet-sch-db";

        $msgId    = trim($request->id);
        $replyMsg = trim($request->replyMsg);
        $userPwd  = trim($request->userPwd);

        if($userPwd != "VID@321"){
            return response()->json(['Status' => false, 'Message' => 'Invalid Password!'], 200);
        }

        $whMobileId = "192476100619331";
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $autToken   = "EAACuKq35T4ABO977H9cgZCDZBMt1Fnwve07iZBSrd4HfG2pBwykSZCbREbEmsZCu";
        $autToken  .="USVCb812x5soG5pPvWPvUfwjzpVgRCQa9KqaWwzxCVVNW8fGAdLu4uUoAGQBvcFERme";
        $autToken  .="OMFQX6x4ZBZAJZA01eMGgfqhNBvTfF53m0JhXk5COEDfFMJhhI8m4MieGZApPF1DSnNEnlOepOJPC2WrDs";
        $replyData  = array( "preview_url" => false, "body" => $replyMsg);

        $whatsapp   = new WhatsappDetail($db);
        $whatDetail = $whatsapp->where('id', $msgId)->first();

        if(empty($whatDetail)) {
            return response()->json(['Status' => false, 'Message' => 'No Data Found...'], 200);
        }

        $mobileNo = $whatDetail->user_mobile;
        $msgData  = array( "messaging_product" => "whatsapp", "recipient_type" => "individual",
                          "to" => $mobileNo, "type" => "text", "text"   => $replyData);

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
                CURLOPT_HTTPHEADER => array('Authorization: Bearer '.$autToken, 'Content-Type: application/json'),
                ));

        $response  = curl_exec($curl);
        $curlError = curl_errno($curl);

        if ($curlError) {
            $errorMsg = curl_error($curl);
            return response()->json(['Status' => false, 'Message' => $errorMsg], 200);
        }

        $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        echo $httpcode;

        if($httpcode == 200)
        {
            $result  = json_decode($response);
            $reply   = $result->messages;
            $repData = $reply[0];
            $repId   = $repData->id;

             $insertStatus = $whatsapp->insert(["user_mobile" => $mobileNo,
                                                 "msg_id"            => $repId,
                                                 "msg_type"          => "text",
                                                 "msg_img_id"        => "",
                                                 "msg_date"          => date('Y-m-d H:i:s'),
                                                 "msg_mode"          => "SEND",
                                                 "msg_data"          => $replyMsg,
                                                 "created_at"        => date('Y-m-d H:i:s'),
                                                 "updated_at"        => date('Y-m-d H:i:s')
                                                ]);

            return response()->json(['Status' => true, 'Message' => "Message is sent.."], 200);
        }

        return response()->json(['Status' => false, 'Message' => "Message is not sent.."], 200);

       
    }

    public function viewImage(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $ImgId = trim($request->id);

        if($ImgId != "")
        {
            $curl = curl_init();
            curl_setopt_array($curl, array(
              CURLOPT_URL => 'https://graph.facebook.com/v18.0/'.$ImgId.'/',
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => '',
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 0,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => 'GET',
              CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer EAACuKq35T4ABO977H9cgZCDZBMt1Fnwve07iZBSrd4HfG2pBwykSZCbREbEmsZCuUSVCb812x5soG5pPvWPvUfwjzpVgRCQa9KqaWwzxCVVNW8fGAdLu4uUoAGQBvcFERmeOMFQX6x4ZBZAJZA01eMGgfqhNBvTfF53m0JhXk5COEDfFMJhhI8m4MieGZApPF1DSnNEnlOepOJPC2WrDs'
              ),
            ));

            $response = curl_exec($curl);
            $resData  = json_decode($response);
            $resUrl   = $resData->url;
            $mime     = $resData->mime_type;
            $temp     = explode("/", $mime);
            $imgName  = date('Y-m-d H:i:s') ."-" . rand(10000, 99999) . ".".$temp[1];

            $client = new Client(['base_uri' => $resUrl]);
            $headers = [
                'Authorization' => 'Bearer EAACuKq35T4ABO977H9cgZCDZBMt1Fnwve07iZBSrd4HfG2pBwykSZCbREbEmsZCuUSVCb812x5soG5pPvWPvUfwjzpVgRCQa9KqaWwzxCVVNW8fGAdLu4uUoAGQBvcFERmeOMFQX6x4ZBZAJZA01eMGgfqhNBvTfF53m0JhXk5COEDfFMJhhI8m4MieGZApPF1DSnNEnlOepOJPC2WrDs ',
                'Content-Type'  => $mime,
            ];
            $response = $client->request('GET', '' , [
                'headers' => $headers
            ]);
            $body = $response->getBody()->getContents();
            $base64 = base64_encode($body);
            $mime = "image/jpeg";
            $img = ('data:' . $mime . ';base64,' . $base64);
            return "<img src=$img alt='ok' class='img-fluid'>";

            
        }

        echo "No File Found..";
                               
    }

    public function getImageUrl($msgId)
    {
        

        

        

        return $resData->url;
    }
}