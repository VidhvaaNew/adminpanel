<?php

namespace App\Http\Controllers\Dotnet;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use DB;

class UserController extends Controller
{
    private $db = "school-db";
    public function userRegistration(Request $request)
    {
        $result  = ['Status' => false, 'Message' => 'No process is done'];        
        $validator = Validator::make($request->all(), [
            'userName' => 'required', 'boardCode' => 'required', 'standardCode'=> 'required', 'mediumCode'=> 'required', 'groupCode'=> 'required',
            'groupCode'=> 'required', 'school' => 'required' ]);

        if($validator->fails()){  
            $errors = $validator->errors();
            $message = '';
            foreach ($errors->all() as $error) {
               $message .= $error . ' ';
            }       
            return response()->json(['Status' => false, 'Message' => $message], 200);
        }

        $userName     = trim($request->userName);
        $boardCode    = trim($request->boardCode);
        $standardCode = trim($request->standardCode);
        $mediumCode   = trim($request->mediumCode);
        $groupCode    = trim($request->groupCode);
        $schoolName   = trim($request->school);
        
        $userCode     = $this->getLetterNew();
        $authToken    = uniqid(base64_encode(Str::random(30)));
        $passWord     = rand(10000, 99999);

        

        $checkUserDetail = DB::connection($this->db)->table('user_details')->where('user_name', $userName)->where('board_code', $boardCode)
                                                                            ->where('standard_code', $standardCode)->where('medium_code', $mediumCode)->first();
        if(!empty($checkUserDetail)) {
            return response()->json(['Status' => false, 'Message' => "Student is already registered..."], 200);
        }
        else
        {        
            //Fresh User No Entry
            $storeDetails = DB::connection($this->db)->table('user_details')->insert(['user_code' => $userCode, 'user_name'     => $userName,  
                                                'password'      => $passWord,   'board_code' => $boardCode,   'standard_code'  => $standardCode,
                                                'medium_code'   => $mediumCode, 'group_code'  => $groupCode,    'school'      => $schoolName, 
                                                'auth_token'    => $authToken,  'user_status'   => "1", 
                                                'created_at'    => date("Y-m-d H:i:s"),     'updated_at'    => date("Y-m-d H:i:s")]);

            return response()->json(['Status' => false, 'Message' => "Student entry is registered successfully...", 'passWord' => $passWord, 'AuthToken' => $authToken], 200); 
        }
    }

    public function userLogin(Request $request)
    {       
        $validator = Validator::make($request->all(), [ 'userName' => 'required', 'passWord' => 'required' ]);
        if($validator->fails()){  
            $errors = $validator->errors();
            $message = '';
            foreach ($errors->all() as $error) {
               $message .= $error . ' ';
            }       
            return response()->json(['Status' => false, 'Message' => $message], 200);     
        }

        $userName      = trim($request->userName);
        $passWord      = trim($request->passWord);
        $authToken     = uniqid(base64_encode(Str::random(30)));
        $userOtp       = rand(1000,9999);
        $userOtp        = "1234";
        $countryCode   = trim($request->countryCode);
        
        $userDetail = DB::connection($this->db)->table('user_details')->where('user_name', $userName)->where('password', $passWord)->first();
        if(empty($userDetail)){
            return response()->json(['Status' => false, 'Message' => "Mobile No is not registered. Please Signup...."], 200);
        }

        //Already Registered User
        $resultStatus = DB::connection($this->db)->table('user_details')->where('user_code', $userDetail->user_code)
                                    ->update(['auth_token' => $authToken, 'updated_at' => date("Y-m-d H:i:s")]);

        if($resultStatus) {
            return response()->json(['Status' => true, 'AuthToken' => $authToken, 'Message' => "User Login Successfully.."], 200);
        }
        return response()->json(['Status' => false, 'Message' => 'No process is done'], 200);
    }

    public function getLetterNew()
    {
        $codes = DB::connection($this->db)->table('user_details')->orderBy('id', 'DESC')->first();
        $regCode = 0;
        if(!empty($codes)) {
            $temp = explode('ST', $codes->user_code);
            if(sizeof($temp) >= 1) {
                $oldCode = $temp[1];
                $regCode = floatval($oldCode);
            }
        }
        $regCode = floatval($regCode) + 1;
        return "ST".$regCode;
    }
}