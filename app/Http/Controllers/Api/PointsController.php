<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Libraries\GetMobileCommon;

use App\Models\Aspirant\Staging\ScheduleExam;
use App\Models\Aspirant\Staging\ScheduleExamQuestion;
use App\Models\Aspirant\Staging\ScheduleExamResult;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;
use App\Models\Aspirant\Staging\PlanScheduleExam;

use DB;

class PointsController extends Controller
{
    public function getUserList(Request $request)
    {
        $planCode = "PLA202311D66";
        $prd_db   = "prod-asp-db";

        $userDetail = DB::connection($prd_db)->select("SELECT 
                                                a.user_code,
                                                b.user_name,
                                                b.user_mobile,
                                                b.user_email,
                                                b.user_district,
                                                b.user_state
                                            FROM
                                                admin_development.user_plan_details as a
                                                left join admin_development.user_details as b on b.user_code = a.user_code
                                            WHERE
                                                a.plan_code = 'PLA202311D66';");

        $userData = array();
        $planData = array();

        if(empty($userDetail)){
            return response()->json(['status' => false, 'Message' => 'No Data Found..'], 200);
        }

        $planscheduleexam = new PlanScheduleExam($prd_db);
        $planExamDetail   = $planscheduleexam->where('plan_code', $planCode)
                                                ->where('exam_date', '<=', date('Y-m-d'))
                                                ->orderBy('exam_date', 'ASC')->get();

        if(empty($planExamDetail)){
            return response()->json(['status' => false, 'Message' => 'No Plan Found..'], 200);
        }

        $scheduleexamresult = new ScheduleExamResult($prd_db);
        $resultDetail       = $scheduleexamresult->select('user_code', 'sh_code',  'correct_answer')
                                                    ->where('plan_code', $planCode)
                                                    ->where('exam_date', '<=', date('Y-m-d'))
                                                    ->get();

        $totalPoints = 700;
        $userPoints  = 700;
        $userAnswer  = "";
        foreach($userDetail as $detail)
        {
            $userPoints = 700;
            $userCode   = $detail->user_code;
            $userAnswer = "";
            $answers    = array();
            $k          = 0;


            foreach($planExamDetail as $exam){

                $examDateTime = $exam->exam_date." ".$exam->exam_time;
                $currentTime  = date('Y-m-d H:i:s');
                $examCode     = $exam->schedule_exam_code;
                $examName     = $exam->exam_name;
                $userWritten  = false;
                //$userAnswer  = "";
               
                 

                if(strtotime($currentTime) > strtotime($examDateTime))
                {
                    $userPoints  = intval($userPoints) - 100;


                    if(!empty($resultDetail))
                    {
                        $userAnswer  = "";
                        foreach($resultDetail as $result)
                        {
                            if($result->user_code == $userCode && $result->sh_code == $examCode)
                            {
                                $correactAnswer = $result->correct_answer;
                                $newAnswer = 0;
                                $wrngAnswer = 0;
                                if(intval($correactAnswer) >= 90){
                                    $newAnswer  = intval($correactAnswer) * 2;
                                    $userPoints = intval($userPoints) + (intval($correactAnswer) * 2);
                                }
                                else {
                                    $wrngAnswer  = 100 - intval($correactAnswer);
                                    $wrngAnswer  = intval($wrngAnswer) *2;

                                    if(intval($wrngAnswer) < 100){
                                        $wrngAnswer  = 100 - intval($wrngAnswer);
                                        $userPoints = intval($userPoints) + intval($wrngAnswer);
                                    }
                                    else{
                                        $userPoints = (intval($userPoints) + 100) - intval($wrngAnswer);
                                    }

                                    
                                }

                                $userAnswer  = $correactAnswer."/100<br>";
                                $userWritten = true;

                                break;
                            }
                        }
                    }

                    if(!$userWritten){
                        $userPoints  = intval($userPoints) - 100;
                    }

                    if($userAnswer == ""){
                        $userAnswer = "Absent";
                    }

                }




            }



            if($detail->user_name != ""){
                if($detail->user_code != "UR44470" && $detail->user_code != "UR1008313" &&
                    $detail->user_code != "UR102548" &&
                    $detail->user_code != "UR18930" &&
                    $detail->user_code != "UR1008401" &&
                    $detail->user_code != "UR53488" &&
                    $detail->user_code != "UR105867"
                        ){
                    array_push($userData, ['userCode'    => $detail->user_code,
                                    'userNode'   => $detail->user_name,
                                    'userMobile' => $detail->user_mobile,
                                    'userEmail'  => $detail->user_email,
                                    'userDist'   => $detail->user_district,
                                    'userState'  => $detail->user_state,
                                    'userMark'   => $userAnswer,
                                    'totalPoints' => $totalPoints,
                                    'userPoints'  => $userPoints
                                    ]);
                }
                
            }

            

           
        }

         usort($userData, function ($a, $b) {return $a['userPoints'] < $b['userPoints'];});

        return response()->json(['Status' => true, 'Message' => 'success', 'Data' => $userData], 200);


    }
}