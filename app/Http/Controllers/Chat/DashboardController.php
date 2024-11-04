<?php

namespace App\Http\Controllers\Chat;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Libraries\ImageUpload;
use DB;

class DashboardController extends Controller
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
        $userType = $userDetail->user_type;
        $userMobile = $userDetail->user_mobile;

        switch ($userType) {
            case 'user':
                $msgDetails = DB::connection($this->db)->table('message_details')->where(function ($query) use ($userMobile){
                                                                                        $query->where('to_user_code', $userMobile)
                                                                                              ->orWhere('from_user_mobile', $userMobile);
                                                                                          })->orderBy('created_at', 'ASC')->get();

                if(count($msgDetails) <= 0){
                    return response()->json(['Status' => false, 'Message' => 'No Messages Found...'], 200);
                }

                $msgData = array();
                foreach($msgDetails as $msg){
                    if($msg->from_user_code == $userCode){
                        array_push($msgData, ['msgType' => "SEND", 'userCode' => $msg->to_user_code, 'userName' => $msg->to_user_name, 'profilePhoto' => $msg->to_profile_photo,
                                                'userMobile' => $msg->to_user_mobile,
                                                'msgMode' => $msg->msg_mode, 'msgCategory' => $msg->msg_type, 'msgImgId' => $msg->msg_img_id,
                                                'msgData' => $msg->msg_data, 'msgDate' => $msg->created_at ]) ;
                    }
                    if($msg->to_user_code == $userCode){
                        array_push($msgData, ['msgType' => "REPLY", 'userCode' => $msg->from_user_code, 'userName' => $msg->from_user_name,
                                                'userMobile' => $msg->from_user_mobile, 
                                                'profilePhoto' => $msg->from_profile_photo, 'msgMode' => $msg->msg_mode, 'msgCategory' => $msg->msg_type, 
                                                'msgImgId' => $msg->msg_img_id, 'msgData' => $msg->msg_data, 'msgDate' => $msg->created_at ]) ;
                    }
                }

                return response()->json(['Status' => true, 'Message' => 'Success', 'Data' => $msgData], 200);

                break;

            case 'admin':

                $msgDetails = DB::connection($this->db)->table('message_details')->where('to_user_mobile', $userMobile)->orderBy('created_at', 'DESC')->limit(200)->get();

                $msgData = array();
                foreach($msgDetails as $msg){
                    $msgDate = explode(" ", $msg->created_at);
                    array_push($msgData, ['msgType' => "REPLY", 'userCode' => $msg->from_user_code, 'userName' => $msg->from_user_name,
                                                'userMobile' => $msg->from_user_mobile,
                                                'profilePhoto' => $msg->from_profile_photo, 'msgMode' => $msg->msg_mode, 'msgCategory' => $msg->msg_type, 
                                                'msgImgId' => $msg->msg_img_id, 'msgData' => $msg->msg_data, 'msgDate' => $msgDate[0], 
                                                'msgTime' => date('h:i A', strtotime($msgDate[1]))  ]) ;
                }

                return response()->json(['Status' => true, 'Message' => 'Success', 'Data' => $msgData], 200);
                break;
            
            default:
                # code...
                break;
        }

        
        return response()->json(['Status' => false, 'Message' => 'No Data Found...', 'Data' => []], 200);
    }
}