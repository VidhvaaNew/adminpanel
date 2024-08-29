<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\ScheduleExam;
use App\Models\Aspirant\Staging\ScheduleExamQuestion;
use App\Models\Aspirant\Staging\ScheduleExamResult;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;
use App\Models\Aspirant\Staging\PlanScheduleExam;

use App\Models\Aspirant\Staging\DailyTask;
use App\Models\Aspirant\Staging\ModelExam;
use App\Models\Aspirant\Staging\OnlineExam;

use App\Models\Aspirant\Staging\DailyTaskQuestion;
use App\Models\Aspirant\Staging\ModelExamQuestion;
use App\Models\Aspirant\Staging\OnlineExamQuestion;

use DB;
use Session;

class QuestionMoveTestController extends Controller
{
	private $oldAspirantDB;
	public function __construct()
    {
        $this->middleware('validAspirant');
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.exam.move_question.view_one',  ['role' => $ob, 'v' => '6', 'pageName' => 'Question Move' ]);
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $dailyCode  = trim($request->exam_code);
        $frExamType = trim($request->from_exam_type);
        $examType  = trim($request->exam_type);
        $langCode  = trim($request->ln_code);
        $qsSeries  = trim($request->qs_code);

        $codeOne = trim($request->t1);
        $codes   = explode(",", $codeOne);
        $query   = "";

        if(sizeof($codes) > 0)
        {
            foreach($codes as $cd)
            {
                if($frExamType == "ONLINE") {
                    $query .= "on_ques_id = '".trim($cd)."' OR ";
                }
                else if($frExamType == "SCHEDULE") {
                    $query .= "sh_ques_id = '".trim($cd)."' OR ";
                }
                else if($frExamType == "DAILY") {
                    $query .= "dy_ques_id = '".trim($cd)."' OR ";
                }
            }
        }

        if($frExamType == "ONLINE") {
            $query .= "on_ques_id = '--' ";
        }
        else if($frExamType == "SCHEDULE") {
            $query .= "sh_ques_id = '--' ";
        }
        else if($frExamType == "DAILY") {
            $query .= "dy_ques_id = '--' ";
        }


        if($frExamType == "ONLINE")
        {
        	 $query = "SELECT
                        on_ques_id as ques_id,
                        ln_code,
                        on_pattern as qs_pattern,
                        on_seconds as qs_seconds,
                        on_question as qs_question,
                        on_ans_1 as ans_1,
                        on_ans_2 as ans_2,
                        on_ans_3 as ans_3,
                        on_ans_4 as ans_4,
                        on_correct_ans as correct_ans,
                        on_explain as qs_explain
                    FROM
                        admin_development.online_exam_questions
                    WHERE ".$query;
                    

        	$examQuestions  = DB::connection($ob->db)->select($query);
        }
        else if($frExamType == "SCHEDULE")
        {
        	$query = "SELECT
                        sh_ques_id as ques_id,
                        ln_code,
                        sh_pattern as qs_pattern,
                        sh_seconds as qs_seconds,
                        sh_question as qs_question,
                        sh_ans_1 as ans_1,
                        sh_ans_2 as ans_2,
                        sh_ans_3 as ans_3,
                        sh_ans_4 as ans_4,
                        sh_correct_ans as correct_ans,
                        sh_explain as qs_explain
                    FROM
                        admin_development.schedule_exam_questions
                    WHERE ".$query;

        	$examQuestions  = DB::connection($ob->db)->select($query);
        }
        else if($frExamType == "DAILY")
        {
            $query = "SELECT
                        dy_ques_id as ques_id,
                        ln_code,
                        dy_pattern as qs_pattern,
                        dy_seconds as qs_seconds,
                        dy_question as qs_question,
                        dy_ans_1 as ans_1,
                        dy_ans_2 as ans_2,
                        dy_ans_3 as ans_3,
                        dy_ans_4 as ans_4,
                        dy_correct_ans as correct_ans,
                        dy_explain as qs_explain
                    FROM
                        admin_development.schedule_exam_questions
                    WHERE ".$query;

            $examQuestions  = DB::connection($ob->db)->select($query);
        }

       
       

        return view('aspirant.exam.move_question.view_two',  ['role' => $ob, 'v' => '6', 'pageName' => 'Question Move' , 'codes' => $codeOne, 
                                                                    'examCode' => $dailyCode, 'examType' => $examType, 
                                                                    'langCode' => $langCode, 'qsSeries' => $qsSeries, 
                                                                    'examQuestions' =>$examQuestions, 'frExamType' => $frExamType,
                                                                     ]);
    }

    public function viewThree(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCode = trim($request->exam_code);
        $examType  = trim($request->exam_type);
        $frExamType = trim($request->from_exam_type);
        $langCode  = trim($request->lang_code);
        $qsSeries  = trim($request->qs_series);

        $codeOne = trim($request->codes);
        $codes   = explode(",", $codeOne);
        $query   = "";

        if(sizeof($codes) > 0)
        {
            foreach($codes as $cd)
            {
                if($frExamType == "ONLINE") {
                    $query .= "on_ques_id = '".trim($cd)."' OR ";
                }
                else if($frExamType == "SCHEDULE") {
                    $query .= "sh_ques_id = '".trim($cd)."' OR ";
                }
                else if($frExamType == "DAILY") {
                    $query .= "dy_ques_id = '".trim($cd)."' OR ";
                }
            }
        }

        if($frExamType == "ONLINE") {
            $query .= "on_ques_id = '--' ";
        }
        else if($frExamType == "SCHEDULE") {
            $query .= "sh_ques_id = '--' ";
        }
        else if($frExamType == "DAILY") {
            $query .= "dy_ques_id = '--' ";
        }


        if($frExamType == "ONLINE")
        {
             $query = "SELECT
                        on_ques_id as ques_id,
                        ln_code,
                        on_pattern as qs_pattern,
                        on_seconds as qs_seconds,
                        on_question as qs_question,
                        on_ans_1 as ans_1,
                        on_ans_2 as ans_2,
                        on_ans_3 as ans_3,
                        on_ans_4 as ans_4,
                        on_correct_ans as correct_ans,
                        on_explain as qs_explain
                    FROM
                        admin_development.online_exam_questions
                    WHERE ".$query;
                    

            $examQuestions  = DB::connection($ob->db)->select($query);
        }
        else if($frExamType == "SCHEDULE")
        {
            $query = "SELECT
                        sh_ques_id as ques_id,
                        ln_code,
                        sh_pattern as qs_pattern,
                        sh_seconds as qs_seconds,
                        sh_question as qs_question,
                        sh_ans_1 as ans_1,
                        sh_ans_2 as ans_2,
                        sh_ans_3 as ans_3,
                        sh_ans_4 as ans_4,
                        sh_correct_ans as correct_ans,
                        sh_explain as qs_explain
                    FROM
                        admin_development.schedule_exam_questions
                    WHERE ".$query;

            $examQuestions  = DB::connection($ob->db)->select($query);
        }
        else if($frExamType == "DAILY")
        {
            $query = "SELECT
                        dy_ques_id as ques_id,
                        ln_code,
                        dy_pattern as qs_pattern,
                        dy_seconds as qs_seconds,
                        dy_question as qs_question,
                        dy_ans_1 as ans_1,
                        dy_ans_2 as ans_2,
                        dy_ans_3 as ans_3,
                        dy_ans_4 as ans_4,
                        dy_correct_ans as correct_ans,
                        dy_explain as qs_explain
                    FROM
                        admin_development.schedule_exam_questions
                    WHERE ".$query;

            $examQuestions  = DB::connection($ob->db)->select($query);
        }


        $x = 1;
        $c = 0;
        foreach($examQuestions as $qs)
        {

            $qsOrder = $x;
            $qsCode  = $qsSeries."".$x;

            if($examType == "DAILY")
            {
                $taskQuestion = new DailyTaskQuestion($ob->db);
                $rowCount     = $taskQuestion->where('dy_ques_id', $qsCode)->where('dy_code', $examCode)->first();

                if(empty($rowCount))
                {
                    $insertStatus = $taskQuestion->insert([
                                                    'dy_ques_id'  => $qsCode,
                                                    'dy_code'     => $examCode,
                                                    'ln_code'     => $langCode,
                                                    'dy_order'    => $qsOrder,
                                                    'dy_pattern'  => $qs->qs_pattern,
                                                    'dy_seconds'  => $qs->qs_seconds,
                                                    'dy_question' => $qs->qs_question,
                                                    'dy_ans_1'    => $qs->ans_1,
                                                    'dy_ans_2'    => $qs->ans_2,
                                                    'dy_ans_3'    => $qs->ans_3,
                                                    'dy_ans_4'    => $qs->ans_4,
                                                    'dy_correct_ans' => $qs->correct_ans,
                                                    'dy_explain'  => $qs->qs_explain,
                                                    'created_at'  => date('Y-m-d H:i:s'),
                                                    'updated_at'  => date('Y-m-d H:i:s')
                                                    ]);

                    if($insertStatus){
                        $c++;
                    }
                }
            }
            else if($examType == "ONLINE")
            {
                $taskQuestion = new OnlineExamQuestion($ob->db);
                $rowCount     = $taskQuestion->where('on_ques_id', $qsCode)->where('on_code', $examCode)->first();

                if(empty($rowCount))
                {
                    $insertStatus = $taskQuestion->insert([
                                                    'on_ques_id'  => $qsCode,
                                                    'on_code'     => $examCode,
                                                    'ln_code'     => $langCode,
                                                    'on_order'    => $qsOrder,
                                                    'on_pattern'  => $qs->qs_pattern,
                                                    'on_seconds'  => $qs->qs_seconds,
                                                    'on_question' => $qs->qs_question,
                                                    'on_ans_1'    => $qs->ans_1,
                                                    'on_ans_2'    => $qs->ans_2,
                                                    'on_ans_3'    => $qs->ans_3,
                                                    'on_ans_4'    => $qs->ans_4,
                                                    'on_correct_ans' => $qs->correct_ans,
                                                    'on_explain'  => $qs->qs_explain,
                                                    'created_at'  => date('Y-m-d H:i:s'),
                                                    'updated_at'  => date('Y-m-d H:i:s')
                                                    ]);

                    if($insertStatus){
                        $c++;
                    }
                }
            }
            else if($examType == "SCHEDULE")
            {
                $taskQuestion = new ScheduleExamQuestion($ob->db);
                $rowCount     = $taskQuestion->where('sh_ques_id', $qsCode)->where('sh_code', $examCode)->first();

                if(empty($rowCount))
                {
                    $insertStatus = $taskQuestion->insert([
                                                    'sh_ques_id'  => $qsCode,
                                                    'sh_code'     => $examCode,
                                                    'ln_code'     => $langCode,
                                                    'sh_order'    => $qsOrder,
                                                    'sh_pattern'  => $qs->qs_pattern,
                                                    'sh_seconds'  => $qs->qs_seconds,
                                                    'sh_question' => $qs->qs_question,
                                                    'sh_ans_1'    => $qs->ans_1,
                                                    'sh_ans_2'    => $qs->ans_2,
                                                    'sh_ans_3'    => $qs->ans_3,
                                                    'sh_ans_4'    => $qs->ans_4,
                                                    'sh_correct_ans' => $qs->correct_ans,
                                                    'sh_explain'  => $qs->qs_explain,
                                                    'created_at'  => date('Y-m-d H:i:s'),
                                                    'updated_at'  => date('Y-m-d H:i:s')
                                                    ]);

                    if($insertStatus){
                        $c++;
                    }
                }
            }

            $x++;

        }


        return view('aspirant.exam.move_question.view_three',  ['role' => $ob, 'v' => '6', 'pageName' => 'Question Move' , 'insertCount' => $c]);
    }


}