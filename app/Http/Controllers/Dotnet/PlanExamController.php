<?php

namespace App\Http\Controllers\Dotnet;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use DB;

class PlanExamController extends Controller
{
    private $db = "school-db";
    public function getExamDetail(Request $request)
    {
        $authToken = $request->bearerToken();
        if(empty($authToken)) {
            return response()->json(['Status' => false, 'Message' => 'Authentication Failure'], 401);
        }
        $userDetail = DB::connection($this->db)->table('user_details')->where('auth_token', $authToken)->first();
        if(empty($userDetail)){
            return response()->json(['Status' => false, 'Message' => 'Authentication Failure'], 401);
        }    

        $boardCode     = $userDetail->board_code;
        $standardCode  = $userDetail->standard_code;
        $mediumCode    = $userDetail->medium_code;

        $planDetail = DB::connection($this->db)->table('plan_details')->where('plan_status', '2')->where('board_code', $boardCode)
                                                                            ->where('standard_code', $standardCode)->where('medium_code', $mediumCode)->first();

        if(empty($planDetail)){
            return response()->json(['Status' => false, 'Message' => 'No Plan Found...'], 200);
        }
       
        $planCode = $planDetail->plan_code;
        $planName = $planDetail->plan_name;

        $planExams = DB::connection($this->db)->table('plan_exams')->where('plan_code', $planCode)->where('board_code', $boardCode)
                                                                            ->where('standard_code', $standardCode)->where('medium_code', $mediumCode)
                                                                            ->where('exam_status', '1')->orderBy('exam_date', 'ASC')->orderBy('exam_time', 'ASC')->get();

        if(count($planExams) <= 0) {
            return response()->json(['Status' => false, 'Message' => 'No Plan Found...'], 200);
        }
        
        $data        = array();
        $examLists   = array();
        $isAvailable = false;
        foreach($planExams as $exam){

            $data['planCode']    = $exam->plan_code;
            $data['examCode']    = $exam->exam_code;
            $data['examName']    = $exam->exam_name;
            $data['examDate']    = $exam->exam_date ." ".$exam->exam_time;
            $data['endTime']     = $exam->exam_end_time;

            $data['languages']   = array();
            $langCodes   = explode("-", $exam->exam_language);
            if(sizeof($langCodes) > 0){
                foreach($langCodes as $ln) {
                    $lx   = explode(":", $ln);
                    if($lx[0] == "LN01"){
                        array_push($data['languages'], ['LanguageCode' => $lx[0], 'LanguageName' => "TAMIL", 'LanguageStatus' => ($lx[1] == "1") ? true : false]);
                    }
                    else if($lx[0] == "LN02"){
                        array_push($data['languages'], ['LanguageCode' => $lx[0], 'LanguageName' => "ENGLISH", 'LanguageStatus' => ($lx[1] == "1") ? true : false]);
                    }
                }
            }
            $data['shuffleQues'] = $exam->shuffle_question;

            if(strtotime(date('Y-m-d H:i:s')) <= strtotime($data['examDate'])){
                array_push($examLists, $data);
                $isAvailable = true;
            }
            
        }

        if($isAvailable){
            return response()->json(['Status' => true, 'Message' => 'Success', 'Data' => $examLists], 200);
        }

        return response()->json(['Status' => false, 'Message' => 'No Plan Found...'], 200);
    }
}