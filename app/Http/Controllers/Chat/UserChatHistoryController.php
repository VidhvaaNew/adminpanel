<?php

namespace App\Http\Controllers\Chat;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Libraries\ImageUpload;
use DB;
use GuzzleHttp\Client;

class UserChatHistoryController extends Controller
{
    private $db = "chat-db";
    public function getUserMessages(Request $request)
    {
        $authToken = $request->bearerToken();
        if(empty($authToken)) {
            return response()->json(['Status' => false, 'Message' => 'Authentication Failure'], 401);
        }
        $userDetail = DB::connection($this->db)->table('user_details')->where('auth_token', $authToken)->first();
        if(empty($userDetail)){
            return response()->json(['Status' => false, 'Message' => 'Authentication Failure'], 401);
        }

        $userCode = $userDetail->user_code;
        $userName = "";
        $userType = $userDetail->user_type;
        $userMobile = $userDetail->user_mobile;
        $custMobile = trim($request->customerMobile);

        $msgDetails = DB::connection($this->db)->table('message_details')->where(function ($query) use ($custMobile){
                                                                                        $query->where('to_user_mobile', $custMobile)
                                                                                              ->orWhere('from_user_mobile', $custMobile);
                                                                                          })->orderBy('created_at', 'ASC')->get();

        //return response()->json(['Status' => false, 'Message' => $msgDetails], 200);

        if(count($msgDetails) <= 0){
            return response()->json(['Status' => false, 'Message' => 'No Messages Found...'], 200);
        }

        $msgData = array();
        foreach($msgDetails as $msg){

            $imgUrl = "";
            if($msg->msg_type == "image"){
                $imgUrl = url('/'). "/api/chat/view-image?id=" . $msg->msg_img_id;
            }

            if($msg->from_user_mobile == $custMobile){
                if($userName == "" || $userName == "-"){
                    $userName = $msg->from_user_name;
                }
                array_push($msgData, ['msgType' => "SEND", 'userCode' => $msg->to_user_code, 'userName' => $msg->to_user_name, 'profilePhoto' => $msg->to_profile_photo,
                                        'userMobile' => $msg->to_user_mobile,
                                        'msgMode' => $msg->msg_mode, 'msgCategory' => $msg->msg_type, 
                                        'msgImgId' => ($msg->msg_type == "image") ? $imgUrl : $msg->msg_img_id,
                                        'msgData' => $msg->msg_data, 'msgDate' => $msg->created_at ]) ;
            }
            if($msg->to_user_mobile == $custMobile){
                if($userName == "" || $userName == "-"){
                    $userName = $msg->to_user_name;
                }
                array_push($msgData, ['msgType' => "REPLY", 'userCode' => $msg->from_user_code, 'userName' => $msg->from_user_name,
                                        'userMobile' => $msg->from_user_mobile, 
                                        'profilePhoto' => $msg->from_profile_photo, 'msgMode' => $msg->msg_mode, 'msgCategory' => $msg->msg_type, 
                                        'msgImgId' => ($msg->msg_type == "image") ? $imgUrl : $msg->msg_img_id,
                                        'msgData' => $msg->msg_data, 'msgDate' => $msg->created_at ]) ;
            }
        }

        if($userName == "" || $userName == "-"){
            $userName = "User";
        }

        return response()->json(['Status' => true, 'Message' => 'Success', 'Data' => $msgData, 'UserName' => $userName], 200);
    }

    public function viewImage(Request $request)
    {
        $ImgId = trim($request->id);
        $mdb = "careermatedb";

        if($ImgId == "") {
            return response()->json(['Status' => false, 'Message' => 'Invalid Image Id...'], 200);
        }

        $templateDetail = DB::connection($mdb)->table('whatsapp_templates')->get();
        if(count($templateDetail) <=0) {
            return response()->json(['Status' => false, 'Message' => 'No Data Found...'], 200);
        }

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
        //return "<html><head></head><body><img src=$img alt='ok' class='img-fluid'></body></html>";
        header('Content-type: '.$mime);
        echo $body;
    }
}