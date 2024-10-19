<?php

namespace App\Http\Controllers\Dotnet;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use DB;

class ExamResultController extends Controller
{
	private $db = "school-db";
	public function storeResult(Request $request)
	{
		$authToken = $request->bearerToken();
        if(empty($authToken)) {
            return response()->json(['Status' => false, 'Message' => 'Authentication Failure'], 401);
        }
        $userDetail = DB::connection($this->db)->table('user_details')->select('user_code', 'user_name')->where('auth_token', $authToken)->first();
        if(empty($userDetail)){
            return response()->json(['Status' => false, 'Message' => 'Authentication Failure'], 401);
        }

        $validator = Validator::make($request->all(), [
            'planCode'     => 'required',
            'examCode'     => 'required',
            'languageCode' => 'required',
            'correctAnswer'=> 'required',
            'wrongAnswer'  => 'required',
            'notAnswer'    => 'required',
            'timeTaken'    => 'required',
        ]);
        if($validator->fails()){  
            $errors = $validator->errors();
            $message = '';
            foreach ($errors->all() as $error) {
               $message .= $error . ' ';
            }       
            return response()->json(['Status' => false, 'Message' => $message], 200);
        }

        $planCode      = trim($request->planCode); 
        $examCode      = trim($request->examCode);
        $languageCode  = trim($request->languageCode);
        $correctAnswer = trim($request->correctAnswer);
        $wrongAnswer   = trim($request->wrongAnswer);
        $notAnswer     = trim($request->notAnswer);    
        $timeTaken     = trim($request->timeTaken);        
        $allAnswer     = $request->allAnswer;
       
        $data          = [];
        $userCode      = $userDetail->user_code;  
        $dateTime      = date('Y-m-d H:i:s');
		$examResult    = DB::connection($this->db)->table('exam_results')->select('user_code')
        															->where('user_code', $userCode)->where('plan_code', $planCode)
        															->where('exam_code', $examCode)->where('ln_code', $languageCode)->first();
		if(empty($examResult)) {

			$transId = $userCode.'E'.date('Ymd').rand(100,999);
			$insertStatus = DB::connection($this->db)->table('exam_results')->insert([
						                    'trans_id'  => $transId, 'user_code' => $userCode, 'exam_code' => $examCode, 'exam_date' => date('Y-m-d'),
						                    'ln_code' => $languageCode, 'plan_code'  => $planCode, 'correct_answer' => $correctAnswer, 'wrong_answer' => $wrongAnswer,
						                    'not_answer' => $notAnswer, 'time_taken' => $timeTaken, 
						                    'all_answer'=> ($allAnswer != "") ? json_encode($allAnswer) : "",
						                    'created_at' => $dateTime, 'updated_at'=> $dateTime  ]);
			if($insertStatus){
            	return response()->json(['Status' => true, 'Message' => 'Result is inserted...'], 200);
			}
        }
        else
        {
        	//Existing User  - Update Process
        	$updateStatus = DB::connection($this->db)->table('exam_results')
        								->where('user_code', $userCode)->where('plan_code', $planCode)
        								->where('exam_code', $examCode)->where('ln_code', $languageCode)
        								->update([ 'correct_answer' => $correctAnswer, 'wrong_answer' => $wrongAnswer,
						                    'not_answer' => $notAnswer, 'all_answer'=> ($allAnswer != "") ? json_encode($allAnswer) : "",
						                    'time_taken' => $timeTaken, 'updated_at'=> $dateTime ]);

        	if($updateStatus){
            	return response()->json(['Status' => true, 'Message' => 'Result is updated...'], 200);
        	}
        }

        return response()->json(['Status' => false , 'Message' => 'Result is not updated...'], 200);
	}
	
}