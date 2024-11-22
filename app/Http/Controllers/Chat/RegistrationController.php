<?php

namespace App\Http\Controllers\Chat;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Libraries\SendSms;
use DB;

class RegistrationController extends Controller
{
    private $db = "chat-db";
    public function userRegistration(Request $request)
    {
        $result  = ['Status' => false, 'Message' => 'No process is done'];        
        $validator = Validator::make($request->all(), [
            'userMobile' => 'required|integer', 'userName' => 'required', 'countryCode'=> 'required' ]);

        if($validator->fails()){  
            $errors = $validator->errors();
            $message = '';
            foreach ($errors->all() as $error) {
               $message .= $error . ' ';
            }       
            return response()->json(['Status' => false, 'Message' => $message], 200);
        }

        $userName       = trim($request->userName);
        $otpToken       = trim($request->otpToken);
        $userMobile     = trim($request->userMobile);
        $deviceId       = trim($request->deviceId);
        $countryCode    = trim($request->countryCode);
        
        $userCode       = $this->getLetterNew();
        $firebaseToken  = "-";
        $level          = 0;
        $authToken      = uniqid(base64_encode(Str::random(30)));
        $userOtp        = rand(1000,9999);
        $userOtp        = "1234";

        //For Playstore
        if($userMobile == "9898989898" || $userMobile == "9797979797") {
            $userOtp = "9185";
        }

        if (strlen($deviceId) > 20) {
            $deviceId = "abcd3fgh34";
        }

        if($countryCode != "91"){
            $userOtp = "1020";
        }

        if($userMobile == "9384093936"){
        	$response = $this->storeUserDetails("INSERT", $userCode, $userName, $userMobile, $authToken, $userOtp, $deviceId, 
                                                "OTP Succesfully Send To You Mobile Number...", $otpToken, $countryCode);

            return response()->json($response, 200); 
        }

       /* $removeDetail = DB::connection($this->db)->table('user_remove_details')->where('user_mobile', $userMobile)->first();
        if(!empty($removeDetail)){
            return response()->json(['Status' => false, 'Message' => "Your Account is deleted!. Kindly Contact Admin!"], 200);
        }*/

        $checkUserDetail = DB::connection($this->db)->table('user_details')->where('user_mobile', $userMobile)->first();
        if(!empty($checkUserDetail))
        {
            if(!empty($checkUserDetail->otp_verified_at))
            {
                //Already Registered user..
                return response()->json(['Status' => false, 'Message' => "You are already registered. Please login"], 200);
            }
            elseif(empty($checkUserDetail->otp_verified_at))
            {
                //User is not already registered... or pending users
                //echo "Already registered but not verified";
                $storeDetails = DB::connection($this->db)->table('user_details')->where('user_code', $checkUserDetail->user_code)
                                  ->update(['temp_token' => $authToken, 'user_otp' => $userOtp, 'device_id' => $deviceId, 
                                                'user_status' => "0", 'updated_at' => date("Y-m-d H:i:s")]);

                if(!empty($storeDetails))
                {
                    $this->generateOTP($userMobile, $userOtp, $otpToken);
                    return response()->json(['Status' => true, 'AuthToken' => $authToken, 
                                                            'Message' => "OTP is succesfully sent to your mobile number..."], 200);
                }
                else {
                    return response()->json(['Status' => false, 'Message' => "Please try again...."], 200);
                }       
            }
        }
        else
        {        
            //Fresh User No Entry
            $response = $this->storeUserDetails("INSERT", $userCode, $userName, $userMobile, $authToken, $userOtp, $deviceId, 
                                                "OTP Succesfully Send To You Mobile Number...", $otpToken, $countryCode);

            return response()->json($response, 200); 
            
        }
    }

    public function userOtpCheck(Request $request)
    {
        $authToken = $request->bearerToken();
        if(empty($authToken)) {
            return response()->json(['Status' => false, 'message' => "Authentication Failure.1."], 401);
        }
        
        $userDetail = DB::connection($this->db)->table('user_details')->where('temp_token', $authToken)->first();
        if(empty($userDetail)){
            return response()->json(['Status' => false, 'Message' => "Authentication Failure.2."], 200);
        }
        
        $validator = Validator::make($request->all(), ['userOtp' => 'required' ]);
        if($validator->fails()){  
            $errors = $validator->errors();
            $message = '';
            foreach ($errors->all() as $error) {
               $message .= $error . ' ';
            }       
            return response()->json(['Status' => false, 'message' => $message], 200);     
        }

        $firebaseToken  = trim($request->firebaseToken);
        $userOtp        = trim($request->userOtp);
        $level          = 0;
        $userCode       = $userDetail->user_code;
        $userType       = $userDetail->user_type;
        $userName       = $userDetail->user_name;
        $userMobile     = $userDetail->user_mobile;
        $userState      = false;
        $systemOtp      = $userDetail->user_otp;
    
        if($userMobile != "9898989898" || $userMobile != "9797979797") {
            if($userOtp != $systemOtp) {
                return response()->json(['Status' => false, 'Message' => "Invalid OTP.."], 200);
            }
        }
       
        $newAuthToken           = uniqid(base64_encode(Str::random(30)));
        $data                   = array();
        $data['user_status']    = "1";
        $data['auth_token']     = $newAuthToken;
        $data['firebase_token'] = (!empty($firebaseToken)) ? $firebaseToken : "";
        if(empty($userDetail->otp_verified_at))
        {
            $data['otp_verified_at'] = date('Y-m-d H:i:s');
            $data['user_otp']  = '';
        }
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['user_status'] = "1";

        $updateStatus = DB::connection($this->db)->table('user_details')->where('user_code', $userCode)->update($data);
        $filePath     = $userDetail->user_photo_url;
        $result       = ['Status' => true, 'Message' => "OTP is successfully verified...", 
                                     'UserName'  => $userName,  'UserType'  => $userType,   'UserCode'  => $userCode, 
                                     'AuthToken' => $newAuthToken,  'UserMobile' => $userDetail->user_mobile, 'profileImage' => $filePath];

        return response()->json($result, 200);
    }

    public function userLogin(Request $request)
    {       
        $validator = Validator::make($request->all(), [ 'userMobile' => 'required|integer', 'countryCode' => 'required' ]);
        if($validator->fails()){  
            $errors = $validator->errors();
            $message = '';
            foreach ($errors->all() as $error) {
               $message .= $error . ' ';
            }       
            return response()->json(['Status' => false, 'Message' => $message], 200);     
        }

        $userMobile    = trim($request->userMobile);
        $otpToken      = trim($request->otpToken);
        $deviceId      = trim($request->deviceId);
        $authToken     = uniqid(base64_encode(Str::random(30)));
        $userOtp       = rand(1000,9999);
        $userOtp        = "1234";
        $countryCode   = trim($request->countryCode);

        //For Playstore and AppStore
        if($userMobile == "9898989898" || $userMobile == "9797979797") {
            $userOtp = "9185";
        }

        if (strlen($deviceId) > 20) {
            $deviceId = "abcd3fgh34";
        }

        if($countryCode != "91"){
            $userOtp = "1020";
        }
        
        $userDetail = DB::connection($this->db)->table('user_details')->where('user_mobile', $userMobile)->first();
        if(empty($userDetail)){
            $removeDetail = DB::connection($this->db)->table('user_remove_details')->where('user_mobile', $userMobile)->first();

            if(empty($removeDetail)){
                return response()->json(['Status' => false, 'Message' => "Mobile No is not registered. Please Signup...."], 200);
            }
            else{
                return response()->json(['Status' => false, 'Message' => "Your Account is deleted!. Kindly Contact Admin!...."], 200);
            }
        }



        if($userDetail->country_code != $countryCode){
            return response()->json(['Status' => false, 'Message' => "Invalid Country Code...."], 200);
        }

        if(empty($userDetail->otp_verified_at)) {
            //Mobile Number Not Verified Register OTP So
            return response()->json(['Status' => false, 'Message' => "Mobile No is not registered. Please Signup...."], 200);
        }



        //Already Registered User
        $resultStatus = DB::connection($this->db)->table('user_details')->where('user_code', $userDetail->user_code)
                                    ->update(['user_otp' => $userOtp, 'temp_token' => $authToken, 'updated_at' => date("Y-m-d H:i:s")]);

        if($resultStatus) {
            $sStatus = $this->generateOTP($userMobile, $userOtp, $otpToken);
            return response()->json(['Status' => true, 'AuthToken' => $authToken, 'Message' => "User Login Successfully.."], 200);
        }
        return response()->json(['Status' => false, 'Message' => 'No process is done'], 200);
    }

    public function storeUserDetails($type, $userCode, $userName, $userMobile, $authToken, $userOtp, $deviceId, $message, $otpToken, $countryCode)
    {
        $storeDetails = false;
        $userType     = "user";
        if($userMobile == "9384093936"){
            $userType = "admin";
        }
        if($userMobile == "9940724636"){
            $userType = "admin";
        }

        if($type == "INSERT")
        {
            $storeDetails = DB::connection($this->db)->table('user_details')->insert(['user_code' => $userCode,  
                                                'user_name'     => $userName,   'user_mobile' => $userMobile,   'country_code'  => $countryCode,
                                                'user_type'     => $userType,   'temp_token'  => $authToken,    'user_otp'      => $userOtp, 
                                                'device_id'     => $deviceId,   'user_status'   => "0", 
                                                'created_at'    => date("Y-m-d H:i:s"),     'updated_at'    => date("Y-m-d H:i:s")]);

            $tempUserDetail = DB::connection($this->db)->table('user_details')->select('id')->where('user_mobile', $userMobile)
                                                                        ->where('temp_token', $authToken)->first();

            if(!empty($tempUserDetail))
            {
                $tempId       = $tempUserDetail->id;
                $newUserCode  = "UCR".$tempId;

                $updateStatus = DB::connection($this->db)->table('user_details')->where('user_mobile', $userMobile)
                                            ->where('temp_token', $authToken)->update(['user_code' => $newUserCode]);

            }

        }
        else if($type == "UPDATE")
        {
            $storeDetails = DB::connection($this->db)->table('user_details')->where('user_code', $userCode)
                                        ->update(['user_name'   => $userName,       'user_email' => $userEmail,     'user_mobile'   => $userMobile, 
                                                'country_code'  => $countryCode,    'user_type'  => $userType,      'user_otp'      => $userOtp, 
                                                'temp_token'    => $authToken,      'device_id'  => $deviceId,      'user_status'   => "0", 
                                                'created_at'    => date("Y-m-d H:i:s"),     'updated_at'    => date("Y-m-d H:i:s")]);
        }

        $result = [];
        if($storeDetails) {
            $this->generateOTP($userMobile, $userOtp, $otpToken);
            $result = ['Status' => true, 'AuthToken' => $authToken, 'Message' => $message];
        }
        else {
            $result = ['Status' => false, 'Message' => "Please Try Again...."];
        }

        return $result;
    }

    public function getLetterNew()
    {
        $codes = DB::connection($this->db)->table('user_details')->orderBy('id', 'DESC')->first();
        $regCode = 100000;

        if(!empty($codes))
        {
            $temp = explode('UCR', $codes->user_code);

            if(sizeof($temp) >= 1)
            {
                $oldCode = $temp[1];
                if(floatval($oldCode) > 100000) {
                    $regCode = floatval($oldCode);
                }
            }
        }

        $regCode = floatval($regCode) + 1;
        return "UCR".$regCode;
    }

    public function generateOTP($userMobile, $userOtp, $otpToken = '')
    {
        if($userMobile == "9898989898" || $userMobile == "9797979797") {
            return false;
        }
        $otpMessage  = "OTP for your verification on VIDHVAA is ".$userOtp." and is valid for 100Seconds. ";
        $otpMessage .= "Do not share this OTP with anyone for security reasons code-".$otpToken;            
        //SendSms::sendSpringEdgeSms($otpMessage, $userMobile);
        return true;
    }
}