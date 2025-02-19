<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use DB;
use GuzzleHttp\Client;

class DmWhatsappController extends Controller
{
	public $version = '9';
	public $pageName = "Whatsapp User";
	public $pageType = "Whatsapp User";
    private $mdb = "careermatedb";
	public function __construct()
    {
        //$this->middleware('validAspirant');
        //$this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    	return view('aspirant.dmarketing.user.whatsapp_view_1',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                        'pageType' => $this->pageType]);
    }

    public function getDetail(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $fromDate   = trim($request->from_date);
        $userOption = trim($request->user_option);

        

        $dateOne = $fromDate." 00:00:00";
        $dateTwo = $fromDate." 23:59:59";

        switch ($userOption) {
            case 'ALL':
                $whatDetail = DB::connection($this->mdb)->table('whatsapp_messages')->whereBetween('created_at', [$dateOne, $dateTwo])->get();
                break;
            case 'SEND':
                $whatDetail = DB::connection($this->mdb)->table('whatsapp_messages')->whereBetween('created_at', [$dateOne, $dateTwo])
                                                                    ->where('msg_mode', 'SEND')->get();
                break;
            case 'REPLY':
                $whatDetail = DB::connection($this->mdb)->table('whatsapp_messages')->whereBetween('created_at', [$dateOne, $dateTwo])
                                                                   ->where('msg_mode', 'REPLY')->where('msg_type', '!=', 'STATUS')->get();
                break;
            case 'STATUS':
                $whatDetail = DB::connection($this->mdb)->table('whatsapp_messages')->whereBetween('created_at', [$dateOne, $dateTwo])
                                                                  ->where('msg_type', 'STATUS')->get();
                break;
            
            default:
                $whatDetail = DB::connection($this->mdb)->table('whatsapp_messages')->whereBetween('created_at', [$dateOne, $dateTwo])->get();
                break;
        }
        
        $whatData   = array();

        if(count($whatDetail) > 0) {
            foreach($whatDetail as $what)
            {
                $msgDate = $what['msg_date'];
                if($what['msg_type'] == "STATUS"){
                    $msgDate = date('Y-m-d H:i:s', $what['msg_date']);
                }

                array_push($whatData, ['msgId'  => $what['msg_id'],      'mobileNo'  => $what['user_mobile'], 
                                        'msgType'  => $what['msg_type'], 'msgDate'   => $msgDate,
                                        'msgImgId' => $what['msg_img_id'], 'msgMode' => $what['msg_mode'], 'msgData'  => $what['msg_data'] ]);
                
            }
            usort($whatData, function ($a, $b) {return $a['msgDate'] < $b['msgDate'];});
        }

         // Current page for pagination
        $page = $request->page; 

        // Manually slice array of product to display on page
        $perPage = 20;
        $offset = ($page-1) * $perPage;
        $data = array_slice($whatData, $offset, $perPage);

        // Your pagination 
        $final_data = new Paginator($data, count($whatData), $perPage, $page, ['path'  => $request->url(),'query' => $request->query(),]);



        return view('aspirant.dmarketing.user.whatsapp_view_2',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                                        'pageType' => $this->pageType, 'Data' => $final_data]);
    }

    public function viewReply(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $userMobile   = trim($request->user_mobile);

        $whatDetail = DB::connection($this->mdb)->table('whatsapp_messages')->where('user_mobile', $userMobile)->get();
        $whatData   = array();

        if(count($whatDetail) > 0) {
            foreach($whatDetail as $what)
            {
                $msgDate = $what['msg_date'];
                if($what['msg_type'] == "STATUS"){
                    $msgDate = date('Y-m-d H:i:s', $what['msg_date']);
                }
                $mDate = date("d M Y", strtotime($msgDate));
                $mTime = date('h:i A', strtotime($msgDate));

                if($what['msg_type'] != "STATUS"){
                    array_push($whatData, ['msgId'  => $what['msg_id'],      'mobileNo'  => $what['user_mobile'], 
                                        'msgType'  => $what['msg_type'], 'msgDate'   => $mDate, 'msgTime' => $mTime, 'date' => $msgDate,
                                        'msgImgId' => $what['msg_img_id'], 'msgMode' => $what['msg_mode'], 'msgData'  => $what['msg_data'] ]);
                }
                
            }
            usort($whatData, function ($a, $b) {return $a['date'] >= $b['date'];});
        }


        return view('aspirant.dmarketing.user.whatsapp_view_3',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                                        'pageType' => $this->pageType, 'Data' => $whatData, 'userMobile' => $userMobile]);
    }

    public function checkMsgStatus(Request $request)
    {
        $ob    = GetCommon::getUserDetails($request);
        $msgId = trim($request->id);

        $templateDetail = DB::connection($this->mdb)->table('whatsapp_templates')->get();

        if(count($templateDetail) <=0) {
            return response()->json(['Status' => false, 'Message' => 'No Data Found...'], 200);
        }

        $templateOne = $templateDetail[0];
        $whMobileId  = $templateOne["mobile_id"];
        $whMobileNo  = "919384093936";
        $apiUrl      = "https://graph.facebook.com/v1/".$whMobileId."/messages/" . $msgId;
        $autToken    = $templateOne["api_token"];

        $curl = curl_init();
        curl_setopt_array($curl, array(
                CURLOPT_URL => $apiUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'PUT',
                CURLOPT_HTTPHEADER => array('Authorization: Bearer '.$autToken, 'Content-Type: application/json'),
                ));

        $response  = curl_exec($curl);
        $curlError = curl_errno($curl);

        if ($curlError) {
            $errorMsg = curl_error($curl);
            return response()->json(['Status' => false, 'Message' => $errorMsg], 200);
        }

        echo $response;

        $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        if($httpcode == 200)
        {
            $result  = json_decode($response);

            print "<pre>";
            print_r($result);
        }
    }

    public function sendReply(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $mobileNo = trim($request->id);
        $replyMsg = trim($request->replyMsg);

        $templateDetail = DB::connection($this->mdb)->table('whatsapp_templates')->get();
        if(count($templateDetail) <=0) {
            return response()->json(['Status' => false, 'Message' => 'No Data Found...'], 200);
        }

        $templateOne = $templateDetail[0];
        $whMobileId  = $templateOne["mobile_id"];
        $whMobileNo  = "919384093936";
        $apiUrl      = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $autToken    = $templateOne["api_token"];
        $replyData   = array("preview_url" => false, "body" => $replyMsg);
        $msgData     = array("messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "text", "text" => $replyData);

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
        if($httpcode == 200)
        {
            $result  = json_decode($response);
            $reply   = $result->messages;
            $repData = $reply[0];
            $repId   = $repData->id;
            $dateTime = date('Y-m-d H:i:s');
            $insertStatus = DB::connection($this->mdb)->table('whatsapp_messages')
                                        ->insert([ 'mobile_id' => $whMobileId, 'mobile_no'   => $whMobileNo,
                                                "user_mobile" => $mobileNo,    "msg_id"      => $repId,
                                                 "msg_type"   => "text",       "msg_img_id"  => "",
                                                 "msg_date"   => $dateTime,    "msg_mode"    => "SEND",
                                                 "msg_data"   => $replyMsg,
                                                 "created_at" => $dateTime,    "updated_at"  => $dateTime ]);

            return response()->json(['Status' => true, 'Message' => "Message is sent.."], 200);
        }

        return response()->json(['Status' => false, 'Message' => "Message is not sent.."], 200);
    }

    public function viewImage(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $ImgId = trim($request->id);

        if($ImgId == "") {
            return response()->json(['Status' => false, 'Message' => 'Invalid Image Id...'], 200);
        }

        $templateDetail = DB::connection($this->mdb)->table('whatsapp_templates')->get();
        if(count($templateDetail) <=0) {
            return response()->json(['Status' => false, 'Message' => 'No Data Found...'], 200);
        }

        echo $ImgId;

        $templateOne = $templateDetail[0];
        $autToken    = $templateOne["api_token"];
        $apiUrl      = 'https://graph.facebook.com/v18.0/'.$ImgId.'/';

        $curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => $apiUrl,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'GET',
          CURLOPT_HTTPHEADER => array('Authorization: Bearer '.$autToken ),
        ));

        $response = curl_exec($curl);
        $resData  = json_decode($response);
        $resUrl   = $resData->url;
        $mime     = $resData->mime_type;
        $temp     = explode("/", $mime);
        $imgName  = date('Y-m-d H:i:s') ."-" . rand(10000, 99999) . ".".$temp[1];

        $client   = new Client(['base_uri' => $resUrl]);
        $headers  = [ 'Authorization' => 'Bearer '.$autToken, 'Content-Type'  => $mime ];
        $response = $client->request('GET', '' , [ 'headers' => $headers ]);
        $body     = $response->getBody()->getContents();
        $img      = ('data:image/jpeg;base64,' . base64_encode($body));
        return "<img src=$img alt='ok' class='img-fluid'>";
    }

    public function viewAudio(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $ImgId = trim($request->id);

        if($ImgId == "") {
            return response()->json(['Status' => false, 'Message' => 'Invalid Image Id...'], 200);
        }

        $templateDetail = DB::connection($this->mdb)->table('whatsapp_templates')->get();
        if(count($templateDetail) <=0) {
            return response()->json(['Status' => false, 'Message' => 'No Data Found...'], 200);
        };

        $templateOne = $templateDetail[0];
        $autToken    = $templateOne["api_token"];
        $apiUrl      = 'https://graph.facebook.com/v18.0/'.$ImgId.'/';

        $curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => $apiUrl,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'GET',
          CURLOPT_HTTPHEADER => array('Authorization: Bearer '.$autToken ),
        ));

        $response = curl_exec($curl);
        $resData  = json_decode($response);
        $resUrl   = $resData->url;
        $mime     = $resData->mime_type;
        $fileSize = $resData->file_size;
        $temp     = explode("/", $mime);
        $imgName  = date('Y-m-d H:i:s') ."-" . rand(10000, 99999) . ".".$temp[1];

        $client   = new Client(['base_uri' => $resUrl]);
        $headers  = [ 'Authorization' => 'Bearer '.$autToken, 'Content-Type'  => $mime ];
        $response = $client->request('GET', '' , [ 'headers' => $headers ]);
        $body     = $response->getBody()->getContents();
        $img      = ('data:audio/ogg;base64,' . base64_encode($body));
        return "<html><head></head><body><audio autoplay='true' controls='' preload='auto' style = 'width:400px;height:70px;'> <source src='".$img."' type='audio/ogg' /> </audio></body></html>";
    }

    public function viewVideo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $ImgId = trim($request->id);
        if($ImgId == "") {
            return response()->json(['Status' => false, 'Message' => 'Invalid Image Id...'], 200);
        }

        $templateDetail = DB::connection($this->mdb)->table('whatsapp_templates')->get();
        if(count($templateDetail) <=0) {
            return response()->json(['Status' => false, 'Message' => 'No Data Found...'], 200);
        };

        $templateOne = $templateDetail[0];
        $autToken    = $templateOne["api_token"];
        $apiUrl      = 'https://graph.facebook.com/v18.0/'.$ImgId.'/';

        $curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => $apiUrl,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'GET',
          CURLOPT_HTTPHEADER => array('Authorization: Bearer '.$autToken ),
        ));

        $response = curl_exec($curl);
        $resData  = json_decode($response);
        $resUrl   = $resData->url;
        $mime     = $resData->mime_type;
        $fileSize = $resData->file_size;
        $temp     = explode("/", $mime);
        $imgName  = date('Y-m-d H:i:s') ."-" . rand(10000, 99999) . ".".$temp[1];

        $client   = new Client(['base_uri' => $resUrl]);
        $headers  = [ 'Authorization' => 'Bearer '.$autToken, 'Content-Type'  => $mime ];
        $response = $client->request('GET', '' , [ 'headers' => $headers ]);
        $body     = $response->getBody()->getContents();
        $img      = ('data:video/mp4;base64,' . base64_encode($body));
        return "<html><head></head><body><video width='375' height='440' controls> <source src='".$img."' type='video/mp4' /> </video></body></html>";
    }

    public function getImageUrl($msgId) {
        return $resData->url;
    }


    public function paginate($items, $request, $perPage = 5, $page = null)
    {
        $pageName = 'page';
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, [
            'path' => LengthAwarePaginator::resolveCurrentPath() . "?".$request->getQueryString(),
            'pageName' => $pageName,
        ]);
    }
}