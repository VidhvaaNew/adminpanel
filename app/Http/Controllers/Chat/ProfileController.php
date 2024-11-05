<?php

namespace App\Http\Controllers\Chat;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Libraries\ImageUpload;
use DB;

class ProfileController extends Controller
{
    private $db = "chat-db";
     public function uploadUserProfileImage(Request $request)
    {
        $authToken = $request->bearerToken();
        if(empty($authToken)) {
            return response()->json(['Status' => false, 'Message' => 'Authentication Failure'], 401);
        }
        $userDetail = DB::connection($this->db)->table('user_details')->where('auth_token', $authToken)->first();
        if(empty($userDetail)){
            return response()->json(['Status' => false, 'Message' => 'Authentication Failure'], 401);
        }

        $validator = Validator::make($request->all(), [ 'image'  => 'image|mimes:jpeg,png,jpg|max:2048' ]);
        if($validator->fails()){  
            $errors = $validator->errors();
            $message = '';
            foreach ($errors->all() as $error) {
               $message .= $error . ' ';
            }       
            return response()->json(['Status' => false, 'Message' => $message], 200);
        }

        $userCode = $userDetail->user_code;
        $dateTime = date('Y-m-d H:i:s');

        if(is_file($request->file('image')) )
        {
            $file     = $request->file('image');
            $unCode   = $userCode.rand(100,999);
            $imgName  = $unCode.'_B_'.date("Y-m-d").'.'.$file->extension();
            $cdnUrl   = ImageUpload::addAzureUpload($imgName, $file, '/chat-profile/jesusthemessenger/');
            $upStatus = DB::connection($this->db)->table('user_details')->where('user_code', $userCode)
                                                ->update(['user_photo_url' => $cdnUrl, 'updated_at' => $dateTime]);

            return response()->json(['Status' => true, 'Message' => 'Image is uploaded.', 'profileImage' => $cdnUrl], 200);
        }

        return response()->json(['Status' => false, 'Message' => 'Image is not uploaded.', 'profileImage' => ""], 200);
    }
}