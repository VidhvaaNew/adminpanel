<?php

namespace App\Http\Controllers\Chat;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Libraries\ImageUpload;
use DB;
use GuzzleHttp\Client;

class SendMessageController extends Controller
{
    private $db = "chat-db";
    public function sendMessage(Request $request)
    {
        $authToken = $request->bearerToken();
        if(empty($authToken)) {
            return response()->json(['Status' => false, 'Message' => 'Authentication Failure'], 401);
        }
        $userDetail = DB::connection($this->db)->table('user_details')->where('auth_token', $authToken)->first();
        if(empty($userDetail)){
            return response()->json(['Status' => false, 'Message' => 'Authentication Failure'], 401);
        }

        $validator = Validator::make($request->all(), [ 'customerMobile' => 'required', 'userFlag' => 'required', 'userMessage' => 'required']);
        if($validator->fails()){  
            $errors = $validator->errors();
            $message = '';
            foreach ($errors->all() as $error) {
               $message .= $error . ' ';
            }       
            return response()->json(['status' => false, 'message' => $message], 200);
        }

        $userCode   = $userDetail->user_code;
        $userName   = $userDetail->user_name;
        $userType   = $userDetail->user_type;
        $userPhoto  = $userDetail->user_photo_url;
        $userMobile = $userDetail->user_mobile;
        $custMobile = trim($request->customerMobile);
        $userFlag   = trim($request->userFlag);
        $custMsg    = trim($request->userMessage);

        switch($userFlag){
            case "1":
                //Whatsapp

                $whMobileId  = "233602513163523";       //For Careermate
                $whMobileNo  = "919384093936";
                $apiUrl      = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
                $autToken    = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
                $replyData   = array("preview_url" => false, "body" => $custMsg);
                $msgData     = array("messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => "91".$custMobile, "type" => "text", "text" => $replyData);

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

                    $toUserDetail = DB::connection($this->db)->table('user_details')->where('user_mobile', $custMobile)->first();
                    $toUserCode = "-";
                    $toUserName = "-";
                    $toProfile  = "-";
                    if(!empty($toUserDetail)){
                        $toUserCode = $toUserDetail->user_code;
                        $toUserName = $toUserDetail->user_name;
                        $toProfile  = $toUserDetail->user_photo_url;
                    }

                    if($toUserCode == "-"){
                        $toMsgDetail = DB::connection($this->db)->table('message_details')->where('from_user_mobile', $custMobile)->first();
                         if(!empty($toMsgDetail)){
                            $toUserName = $toMsgDetail->to_user_name;
                        }
                    }

                    $insertStatus = DB::connection($this->db)->table('message_details')
                                                ->insert(['from_user_code' => $userCode, 'from_user_name' => $userName, 'from_user_mobile' => $userMobile, 
                                                        'from_profile_photo' => $userPhoto, 'to_user_code' => $toUserCode, 'to_user_name' => $toUserName, 
                                                        'to_user_mobile' => $custMobile, 'to_profile_photo' => $toProfile, 
                                                        'msg_mode' => 'WHATSAPP', 'msg_type' => "text", 'msg_img_id' => $repId, 
                                                        'msg_data' => $custMsg, 'app_type'=> '1', 'msg_status' => 1,
                                                        "created_at"  => $dateTime, "updated_at"  => $dateTime ]);

                    return response()->json(['Status' => true, 'Message' => "Message is sent.."], 200);
                }

                return response()->json(['Status' => false, 'Message' => "Error! message is not sent..."], 200);



                break;
            case "2":
                break;
            case "3":
                break;

        }

    }
}