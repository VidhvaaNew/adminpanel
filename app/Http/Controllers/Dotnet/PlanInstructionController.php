<?php

namespace App\Http\Controllers\Dotnet;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use DB;

class PlanInstructionController extends Controller
{
    private $db = "school-db";
    public function getInsDetail(Request $request)
    {
        $authToken = $request->bearerToken();
        if(empty($authToken)) {
            return response()->json(['Status' => false, 'Message' => 'Authentication Failure'], 401);
        }
        $userDetail = DB::connection($this->db)->table('user_details')->where('auth_token', $authToken)->first();
        if(empty($userDetail)){
            return response()->json(['Status' => false, 'Message' => 'Authentication Failure'], 401);
        }    

        $planCode  = trim($request->plan_code);
        $langCode  = trim($request->lang_code);
        $planDetail = DB::connection($this->db)->table('plan_instruction_details')->where('plan_code', $planCode)->where('ln_code', $langCode)->first();

        if(empty($planDetail)){
            return response()->json(['Status' => false, 'Message' => 'No Instruction Found...'], 200);
        }
       
        $data        = array();
        array_push($data, ['Instruction' => $planDetail->plan_instruction, 'Header' => $planDetail->content_header, 'Footer' => $planDetail->content_footer ]);
        return response()->json(['Status' => true, 'Message' => 'Success', 'Data' => $data], 200);
    }
}