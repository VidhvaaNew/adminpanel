<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\ScheduleExam;
use App\Models\Aspirant\Staging\ScheduleExamQuestion;
use App\Models\Aspirant\Staging\ScheduleExamResult;

use App\Models\Aspirant\Staging\OnlineExam;
use App\Models\Aspirant\Staging\OnlineExamQuestion;
use App\Models\Aspirant\Staging\OnlineExamResult;

use App\Models\Aspirant\Staging\DailyTask;
use App\Models\Aspirant\Staging\DailyTaskQuestion;
use App\Models\Aspirant\Staging\DailyTaskResult;

use App\Models\Aspirant\Staging\ModelExam;
use App\Models\Aspirant\Staging\ModelExamQuestion;
use App\Models\Aspirant\Staging\ModelExamResult;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;
use App\Models\Aspirant\Staging\PlanScheduleExam;
use App\Models\Aspirant\Staging\PlanOnlineExam;
use App\Models\Aspirant\Staging\PlanDailyTask;
use App\Models\Aspirant\Staging\PlanModelExam;

use DB;
use Session;


class ScheduleExamCheckController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	

       $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

    	return view('aspirant.schedule.exam_check.index',  ['role' => $ob, 'v' => '3', 'pageName' => 'Schedule Exams', 'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    
    public function checkExam(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $examId   = trim($request->exam_date);

        $exams             = new PlanScheduleExam($ob->db);
        $scheduleexams     = new ScheduleExam($ob->db);
        $schedulequestions = new ScheduleExamQuestion($ob->db);

        $examCodes = DB::connection($ob->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

        if(!$examCodes){
            return "No Record Found..";
        }

        $examCode = $examCodes->schedule_exam_code;
        $examDate = $examCodes->exam_date;
        $examName = $examCodes->exam_name;

        $questionTamil    = $schedulequestions->where('sh_code', $examCode)->where('ln_code', 'LN01')->orderByRaw("CAST(sh_order as UNSIGNED) ASC")->get();
        $questionTEnglish = $schedulequestions->where('sh_code', $examCode)->where('ln_code', 'LN02')->orderByRaw("CAST(sh_order as UNSIGNED) ASC")->get();

        $tamilCount   = count($questionTamil);
        $englishCount = count($questionTEnglish);

        $array = array();

        
        $array['taSecError'] = "";
        $array['enSecError'] = "";
        $array['taOrdError'] = "";
        $array['enOrdError'] = "";
        $array['taPatError'] = "";
        $array['enPatError'] = "";
        $array['taQueError'] = "";
        $array['enQueError'] = "";
        $array['dupliError'] = "";

        $array['taa1Error'] = "";
        $array['ena1Error'] = "";
        $array['taa2Error'] = "";
        $array['ena2Error'] = "";
        $array['taa3Error'] = "";
        $array['ena3Error'] = "";
        $array['taa4Error'] = "";
        $array['ena4Error'] = "";

        $array['taCuError'] = "";
        $array['enCuError'] = "";

        $array['taExError'] = "";
        $array['enExError'] = "";
        $array['enExError'] = "";
        $tamilSeconds       = 0;
        $englishSeconds     = 0;

        $array['taSecStatus'] = true;
        $array['enSecStatus'] = true;
        $array['taOrdStatus'] = true;
        $array['enOrdStatus'] = true;
        $array['taPatStatus'] = true;
        $array['enPatStatus'] = true;
        $array['taQueStatus'] = true;
        $array['enQueStatus'] = true;
        $array['dupliStatus'] = true;

        $array['taa1Status'] = true;
        $array['ena1Status'] = true;
        $array['taa2Status'] = true;
        $array['ena2Status'] = true;
        $array['taa3Status'] = true;
        $array['ena3Status'] = true;
        $array['taa4Status'] = true;
        $array['ena4Status'] = true;

        $array['taCuStatus'] = true;
        $array['enCuStatus'] = true;

        $array['taExStatus'] = true;
        $array['enExStatus'] = true;

       
        foreach($questionTamil as $tamil)
        {
            if ( !is_numeric($tamil->sh_seconds) ) {
                $array['taSecStatus'] = false;
                $array['taSecError'] .= "Invalid Seconds for Q.Code ".$tamil->sh_ques_id."<br>";
            }

            if ( !is_numeric($tamil->sh_order) ) {
                $array['taOrdStatus'] = false;
                $array['taOrdError'] .= "Invalid Seconds for Q.Code ".$tamil->sh_ques_id."<br>";
            }

            if ( !is_numeric($tamil->sh_pattern) ) {
                $array['taPatStatus'] = false;
                $array['taPatError'] .= "Invalid Pattern for Q.Code ".$tamil->sh_ques_id."<br>";
            }

            if($tamil->sh_question == "" || empty($tamil->sh_question))
            {
                $array['taQueStatus'] = false;
                $array['taQueError'] .= "Empty Question for Q.Code ".$tamil->sh_ques_id."<br>";
            }

            if($tamil->sh_ans_1 == "" || empty($tamil->sh_ans_1))
            {
                $array['taa1Status'] = false;
                $array['taa1Error'] .= "Empty Ans 1 for Q.Code ".$tamil->sh_ques_id."<br>";
            }
            if($tamil->sh_ans_2 == "" || empty($tamil->sh_ans_2))
            {
                $array['taa2Status'] = false;
                $array['taa2Error'] .= "Empty Ans 1 for Q.Code ".$tamil->sh_ques_id."<br>";
            }
            if($tamil->sh_ans_3 == "" || empty($tamil->sh_ans_3))
            {
                $array['taa3Status'] = false;
                $array['taa3Error'] .= "Empty Ans 1 for Q.Code ".$tamil->sh_ques_id."<br>";
            }
            if($tamil->sh_ans_4 == "" || empty($tamil->sh_ans_4))
            {
                $array['taa4Status'] = false;
                $array['taa4Error'] .= "Empty Ans 1 for Q.Code ".$tamil->sh_ques_id."<br>";
            }

            if ( !is_numeric($tamil->sh_correct_ans) ) {
                $array['taCuStatus'] = false;
                $array['taCuError'] .= "Invalid Correct Ans for Q.Code ".$tamil->sh_ques_id."<br>";
            }

            if ( is_numeric($tamil->sh_correct_ans) ) {

                if(floatval($tamil->sh_correct_ans) > 4)
                {
                    $array['taCuStatus'] = false;
                    $array['taCuError'] .= "Correct Ans > 4 for Q.Code ".$tamil->sh_ques_id."<br>";
                }

                if(floatval($tamil->sh_correct_ans) == 0)
                {
                    $array['taCuStatus'] = false;
                    $array['taCuError'] .= "Correct Ans = 0 for Q.Code ".$tamil->sh_ques_id."<br>";
                }
            }

            if($tamil->sh_explain == "" || empty($tamil->sh_explain))
            {
                $array['taExStatus'] = false;
                $array['taExError'] .= "Empty Explanation for Q.Code ".$tamil->sh_ques_id."<br>";
            }

            $tamilSeconds = floatval($tamilSeconds) + floatval($tamil->sh_seconds);

        }

        foreach($questionTEnglish as $english)
        {
            if ( !is_numeric($english->sh_seconds) ) {
                $array['enSecStatus'] = false;
                $array['enSecError'] .= "Invalid Seconds for Q.Code ".$english->sh_ques_id."<br>";
            }

            if ( !is_numeric($english->sh_order) ) {
                $array['enOrdStatus'] = false;
                $array['enOrdError'] .= "Invalid Order for Q.Code ".$english->sh_ques_id."<br>";
            }

            if ( !is_numeric($english->sh_pattern) ) {
                $array['enPatStatus'] = false;
                $array['enPatError'] .= "Invalid Pattern for Q.Code ".$english->sh_ques_id."<br>";
            }

            if($english->sh_question == "" || empty($english->sh_question))
            {
                $array['enQueStatus'] = false;
                $array['enQueError'] .= "Empty Question for Q.Code ".$english->sh_ques_id."<br>";
            }

            if($english->sh_ans_1 == "" || empty($english->sh_ans_1))
            {
                $array['ena1Status'] = false;
                $array['ena1Error'] .= "Empty Question for Q.Code ".$english->sh_ques_id."<br>";
            }

            if($english->sh_ans_2 == "" || empty($english->sh_ans_2))
            {
                $array['ena2Status'] = false;
                $array['ena2Error'] .= "Empty Question for Q.Code ".$english->sh_ques_id."<br>";
            }

            if($english->sh_ans_3 == "" || empty($english->sh_ans_3))
            {
                $array['ena3Status'] = false;
                $array['ena3Error'] .= "Empty Question for Q.Code ".$english->sh_ques_id."<br>";
            }

            if($english->sh_ans_4 == "" || empty($english->sh_ans_4))
            {
                $array['ena4Status'] = false;
                $array['ena4Error'] .= "Empty Question for Q.Code ".$english->sh_ques_id."<br>";
            }

            if ( !is_numeric($english->sh_correct_ans) ) {
                $array['enCuStatus'] = false;
                $array['enCuError'] .= "Invalid Correct Ans for Q.Code ".$english->sh_ques_id."<br>";
            }

            if ( is_numeric($english->sh_correct_ans) ) {

                if(floatval($english->sh_correct_ans) > 4)
                {
                    $array['enCuStatus'] = false;
                    $array['enCuError'] .= "Correct Ans > 4 for Q.Code ".$english->sh_ques_id."<br>";
                }

                if(floatval($english->sh_correct_ans) == 0)
                {
                    $array['enCuStatus'] = false;
                    $array['enCuError'] .= "Correct Ans = 0 for Q.Code ".$english->sh_ques_id."<br>";
                }
            }

            if($english->sh_explain == "" || empty($english->sh_explain))
            {
                $array['enExStatus'] = false;
                $array['enExError'] .= "Empty Explanation for Q.Code ".$english->sh_ques_id."<br>";
            }

            $englishSeconds = floatval($englishSeconds) + floatval($english->sh_seconds);

        }

        $duplicateQuestions = DB::connection($ob->db)->select("SELECT sh_ques_id FROM schedule_exam_questions 
                                                                WHERE sh_code='".$examCode."' group by sh_ques_id having count(*) >= 2");

        if(!empty($duplicateQuestions)){
            $array['dupliStatus'] = false;

            foreach($duplicateQuestions as $dup){
                $array['dupliError'] .= "Code :".$dup->sh_ques_id."<br>";
            }
        }



        return view('aspirant.schedule.exam_check.view',  ['role' => $ob, 'v' => '3', 'pageName' => 'Schedule Exams Check', 
                                                            'planCode' => $planCode, 'examName' => $examName, 'examCode' => $examCode,
                                                            'examDate' => $examDate, 'examCodes' => $examCodes,
                                                            'tamilCount' => $tamilCount, 'englishCount' => $englishCount, 
                                                            'tamilSeconds' => $tamilSeconds, 'englishSeconds' => $englishSeconds,
                                                            'results' => $array
                                                            ]);
    }

    public function checkExamAll(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $examId   = trim($request->exam_date);

        /*$exams        = new PlanScheduleExam($ob->db);
        $onlineexams  = new PlanOnlineExam($ob->db);
        $dailytasks   = new PlanDailyTask($ob->db);
        $modelexams   = new PlanModelExam($ob->db);

        $scheduleexams     = new ScheduleExam($ob->db);
        $schedulequestions = new ScheduleExamQuestion($ob->db);

        $exammodel      = new ModelExam($ob->db);
        $modelquestions = new ModelExamQuestion($ob->db);

        $examonline     = new OnlineExam($ob->db);
        $onlinequestions = new OnlineExamQuestion($ob->db);

        $examdaily      = new DailyTask($ob->db);
        $dailyquestions = new DailyTaskQuestion($ob->db);*/

        $examCodes = DB::connection($ob->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->where('id', $examId)->first();
        $examType  = "-";
        $examDate  = "-";
        $examName  = "-";

        if(!empty($examCodes)){
            $examType  = "schedule";

            $examCode = $examCodes->schedule_exam_code;
            $examDate = $examCodes->exam_date;
            $examName = $examCodes->exam_name;
        }

        if($examType == "-")
        {
            $examCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

            if(!empty($examCodes)){
                $examType  = "online";

                $examCode = $examCodes->online_exam_code;
                $examDate = $examCodes->exam_date;
                $examName = $examCodes->exam_name;
            }
        }

        if($examType == "-")
        {
            $examCodes = DB::connection($ob->db)->table('plan_daily_tasks')->where('plan_code', $planCode)->where('id', $examId)->first();

            if(!empty($examCodes)){
                $examType  = "daily";

                $examCode = $examCodes->daily_task_code;
                $examDate = $examCodes->exam_date;
                $examName = $examCodes->exam_name;
            }
        }


        if($examType == "-")
        {
            $examCodes = DB::connection($ob->db)->table('plan_model_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

            if(!empty($examCodes)){
                $examType  = "model";

                $examCode = $examCodes->model_exam_code;
                $examDate = $examCodes->exam_date;
                $examName = $examCodes->exam_name;
            }
        }


        $array = array();

        $array['taSecError'] = "";
        $array['enSecError'] = "";
        $array['taOrdError'] = "";
        $array['enOrdError'] = "";
        $array['taPatError'] = "";
        $array['enPatError'] = "";
        $array['taQueError'] = "";
        $array['enQueError'] = "";
        $array['dupliError'] = "";

        $array['taa1Error'] = "";
        $array['ena1Error'] = "";
        $array['taa2Error'] = "";
        $array['ena2Error'] = "";
        $array['taa3Error'] = "";
        $array['ena3Error'] = "";
        $array['taa4Error'] = "";
        $array['ena4Error'] = "";

        $array['taCuError'] = "";
        $array['enCuError'] = "";

        $array['taExError'] = "";
        $array['enExError'] = "";
        $array['enExError'] = "";
        $tamilSeconds       = 0;
        $englishSeconds     = 0;

        $array['taSecStatus'] = true;
        $array['enSecStatus'] = true;
        $array['taOrdStatus'] = true;
        $array['enOrdStatus'] = true;
        $array['taPatStatus'] = true;
        $array['enPatStatus'] = true;
        $array['taQueStatus'] = true;
        $array['enQueStatus'] = true;
        $array['dupliStatus'] = true;

        $array['taa1Status'] = true;
        $array['ena1Status'] = true;
        $array['taa2Status'] = true;
        $array['ena2Status'] = true;
        $array['taa3Status'] = true;
        $array['ena3Status'] = true;
        $array['taa4Status'] = true;
        $array['ena4Status'] = true;

        $array['taCuStatus'] = true;
        $array['enCuStatus'] = true;

        $array['taExStatus'] = true;
        $array['enExStatus'] = true;

        /*if($examType == "schedule")
        {
            $questionTamil    = $schedulequestions->where('sh_code', $examCode)->where('ln_code', 'LN01')
                                                                    ->orderByRaw("CAST(sh_order as UNSIGNED) ASC")->get();
            $questionTEnglish = $schedulequestions->where('sh_code', $examCode)
                                                    ->where('ln_code', 'LN02')->orderByRaw("CAST(sh_order as UNSIGNED) ASC")->get();

            $tamilCount   = count($questionTamil);
            $englishCount = count($questionTEnglish);

            foreach($questionTamil as $tamil)
            {
                if ( !is_numeric($tamil->sh_seconds) ) {
                    $array['taSecStatus'] = false;
                    $array['taSecError'] .= "Invalid Seconds for Q.Code ".$tamil->sh_ques_id."<br>";
                }

                if ( !is_numeric($tamil->sh_order) ) {
                    $array['taOrdStatus'] = false;
                    $array['taOrdError'] .= "Invalid Seconds for Q.Code ".$tamil->sh_ques_id."<br>";
                }

                if ( !is_numeric($tamil->sh_pattern) ) {
                    $array['taPatStatus'] = false;
                    $array['taPatError'] .= "Invalid Pattern for Q.Code ".$tamil->sh_ques_id."<br>";
                }

                if($tamil->sh_question == "" || empty($tamil->sh_question))
                {
                    $array['taQueStatus'] = false;
                    $array['taQueError'] .= "Empty Question for Q.Code ".$tamil->sh_ques_id."<br>";
                }

                if($tamil->sh_ans_1 == "" || empty($tamil->sh_ans_1))
                {
                    $array['taa1Status'] = false;
                    $array['taa1Error'] .= "Empty Ans 1 for Q.Code ".$tamil->sh_ques_id."<br>";
                }
                if($tamil->sh_ans_2 == "" || empty($tamil->sh_ans_2))
                {
                    $array['taa2Status'] = false;
                    $array['taa2Error'] .= "Empty Ans 1 for Q.Code ".$tamil->sh_ques_id."<br>";
                }
                if($tamil->sh_ans_3 == "" || empty($tamil->sh_ans_3))
                {
                    $array['taa3Status'] = false;
                    $array['taa3Error'] .= "Empty Ans 1 for Q.Code ".$tamil->sh_ques_id."<br>";
                }
                if($tamil->sh_ans_4 == "" || empty($tamil->sh_ans_4))
                {
                    $array['taa4Status'] = false;
                    $array['taa4Error'] .= "Empty Ans 1 for Q.Code ".$tamil->sh_ques_id."<br>";
                }

                if ( !is_numeric($tamil->sh_correct_ans) ) {
                    $array['taCuStatus'] = false;
                    $array['taCuError'] .= "Invalid Correct Ans for Q.Code ".$tamil->sh_ques_id."<br>";
                }

                if ( is_numeric($tamil->sh_correct_ans) ) {

                    if(floatval($tamil->sh_correct_ans) > 4)
                    {
                        $array['taCuStatus'] = false;
                        $array['taCuError'] .= "Correct Ans > 4 for Q.Code ".$tamil->sh_ques_id."<br>";
                    }

                    if(floatval($tamil->sh_correct_ans) == 0)
                    {
                        $array['taCuStatus'] = false;
                        $array['taCuError'] .= "Correct Ans = 0 for Q.Code ".$tamil->sh_ques_id."<br>";
                    }
                }

                if($tamil->sh_explain == "" || empty($tamil->sh_explain))
                {
                    $array['taExStatus'] = false;
                    $array['taExError'] .= "Empty Explanation for Q.Code ".$tamil->sh_ques_id."<br>";
                }

                $tamilSeconds = floatval($tamilSeconds) + floatval($tamil->sh_seconds);

            }

            foreach($questionTEnglish as $english)
            {
                if ( !is_numeric($english->sh_seconds) ) {
                    $array['enSecStatus'] = false;
                    $array['enSecError'] .= "Invalid Seconds for Q.Code ".$english->sh_ques_id."<br>";
                }

                if ( !is_numeric($english->sh_order) ) {
                    $array['enOrdStatus'] = false;
                    $array['enOrdError'] .= "Invalid Order for Q.Code ".$english->sh_ques_id."<br>";
                }

                if ( !is_numeric($english->sh_pattern) ) {
                    $array['enPatStatus'] = false;
                    $array['enPatError'] .= "Invalid Pattern for Q.Code ".$english->sh_ques_id."<br>";
                }

                if($english->sh_question == "" || empty($english->sh_question))
                {
                    $array['enQueStatus'] = false;
                    $array['enQueError'] .= "Empty Question for Q.Code ".$english->sh_ques_id."<br>";
                }

                if($english->sh_ans_1 == "" || empty($english->sh_ans_1))
                {
                    $array['ena1Status'] = false;
                    $array['ena1Error'] .= "Empty Question for Q.Code ".$english->sh_ques_id."<br>";
                }

                if($english->sh_ans_2 == "" || empty($english->sh_ans_2))
                {
                    $array['ena2Status'] = false;
                    $array['ena2Error'] .= "Empty Question for Q.Code ".$english->sh_ques_id."<br>";
                }

                if($english->sh_ans_3 == "" || empty($english->sh_ans_3))
                {
                    $array['ena3Status'] = false;
                    $array['ena3Error'] .= "Empty Question for Q.Code ".$english->sh_ques_id."<br>";
                }

                if($english->sh_ans_4 == "" || empty($english->sh_ans_4))
                {
                    $array['ena4Status'] = false;
                    $array['ena4Error'] .= "Empty Question for Q.Code ".$english->sh_ques_id."<br>";
                }

                if ( !is_numeric($english->sh_correct_ans) ) {
                    $array['enCuStatus'] = false;
                    $array['enCuError'] .= "Invalid Correct Ans for Q.Code ".$english->sh_ques_id."<br>";
                }

                if ( is_numeric($english->sh_correct_ans) ) {

                    if(floatval($english->sh_correct_ans) > 4)
                    {
                        $array['enCuStatus'] = false;
                        $array['enCuError'] .= "Correct Ans > 4 for Q.Code ".$english->sh_ques_id."<br>";
                    }

                    if(floatval($english->sh_correct_ans) == 0)
                    {
                        $array['enCuStatus'] = false;
                        $array['enCuError'] .= "Correct Ans = 0 for Q.Code ".$english->sh_ques_id."<br>";
                    }
                }

                if($english->sh_explain == "" || empty($english->sh_explain))
                {
                    $array['enExStatus'] = false;
                    $array['enExError'] .= "Empty Explanation for Q.Code ".$english->sh_ques_id."<br>";
                }

                $englishSeconds = floatval($englishSeconds) + floatval($english->sh_seconds);

            }

            $duplicateQuestions = DB::connection($ob->db)->select("SELECT sh_ques_id FROM schedule_exam_questions 
                                                                    WHERE sh_code='".$examCode."' group by sh_ques_id having count(*) >= 2");

            if(!empty($duplicateQuestions)){
                $array['dupliStatus'] = false;

                foreach($duplicateQuestions as $dup){
                    $array['dupliError'] .= "Code :".$dup->sh_ques_id."<br>";
                }
            }
        }

        if($examType == "model")
        {
            $questionTamil    = $modelquestions->where('mq_code', $examCode)->where('ln_code', 'LN01')
                                                                    ->orderByRaw("CAST(mq_order as UNSIGNED) ASC")->get();
            $questionTEnglish = $modelquestions->where('mq_code', $examCode)
                                                    ->where('ln_code', 'LN02')->orderByRaw("CAST(mq_order as UNSIGNED) ASC")->get();

            $tamilCount   = count($questionTamil);
            $englishCount = count($questionTEnglish);

            foreach($questionTamil as $tamil)
            {
                if ( !is_numeric($tamil->mq_seconds) ) {
                    $array['taSecStatus'] = false;
                    $array['taSecError'] .= "Invalid Seconds for Q.Code ".$tamil->mq_ques_id."<br>";
                }

                if ( !is_numeric($tamil->mq_order) ) {
                    $array['taOrdStatus'] = false;
                    $array['taOrdError'] .= "Invalid Seconds for Q.Code ".$tamil->mq_ques_id."<br>";
                }

                if ( !is_numeric($tamil->mq_pattern) ) {
                    $array['taPatStatus'] = false;
                    $array['taPatError'] .= "Invalid Pattern for Q.Code ".$tamil->mq_ques_id."<br>";
                }

                if($tamil->mq_question == "" || empty($tamil->mq_question))
                {
                    $array['taQueStatus'] = false;
                    $array['taQueError'] .= "Empty Question for Q.Code ".$tamil->mq_ques_id."<br>";
                }

                if($tamil->mq_ans_1 == "" || empty($tamil->mq_ans_1))
                {
                    $array['taa1Status'] = false;
                    $array['taa1Error'] .= "Empty Ans 1 for Q.Code ".$tamil->mq_ques_id."<br>";
                }
                if($tamil->mq_ans_2 == "" || empty($tamil->mq_ans_2))
                {
                    $array['taa2Status'] = false;
                    $array['taa2Error'] .= "Empty Ans 1 for Q.Code ".$tamil->mq_ques_id."<br>";
                }
                if($tamil->mq_ans_3 == "" || empty($tamil->mq_ans_3))
                {
                    $array['taa3Status'] = false;
                    $array['taa3Error'] .= "Empty Ans 1 for Q.Code ".$tamil->mq_ques_id."<br>";
                }
                if($tamil->mq_ans_4 == "" || empty($tamil->mq_ans_4))
                {
                    $array['taa4Status'] = false;
                    $array['taa4Error'] .= "Empty Ans 1 for Q.Code ".$tamil->mq_ques_id."<br>";
                }

                if ( !is_numeric($tamil->mq_correct_ans) ) {
                    $array['taCuStatus'] = false;
                    $array['taCuError'] .= "Invalid Correct Ans for Q.Code ".$tamil->mq_ques_id."<br>";
                }

                if ( is_numeric($tamil->mq_correct_ans) ) {

                    if(floatval($tamil->mq_correct_ans) > 4)
                    {
                        $array['taCuStatus'] = false;
                        $array['taCuError'] .= "Correct Ans > 4 for Q.Code ".$tamil->mq_ques_id."<br>";
                    }

                    if(floatval($tamil->mq_correct_ans) == 0)
                    {
                        $array['taCuStatus'] = false;
                        $array['taCuError'] .= "Correct Ans = 0 for Q.Code ".$tamil->mq_ques_id."<br>";
                    }
                }

                if($tamil->mq_explain == "" || empty($tamil->mq_explain))
                {
                    $array['taExStatus'] = false;
                    $array['taExError'] .= "Empty Explanation for Q.Code ".$tamil->mq_ques_id."<br>";
                }

                $tamilSeconds = floatval($tamilSeconds) + floatval($tamil->mq_seconds);

            }

            foreach($questionTEnglish as $english)
            {
                if ( !is_numeric($english->mq_seconds) ) {
                    $array['enSecStatus'] = false;
                    $array['enSecError'] .= "Invalid Seconds for Q.Code ".$english->mq_ques_id."<br>";
                }

                if ( !is_numeric($english->mq_order) ) {
                    $array['enOrdStatus'] = false;
                    $array['enOrdError'] .= "Invalid Order for Q.Code ".$english->mq_ques_id."<br>";
                }

                if ( !is_numeric($english->mq_pattern) ) {
                    $array['enPatStatus'] = false;
                    $array['enPatError'] .= "Invalid Pattern for Q.Code ".$english->mq_ques_id."<br>";
                }

                if($english->mq_question == "" || empty($english->mq_question))
                {
                    $array['enQueStatus'] = false;
                    $array['enQueError'] .= "Empty Question for Q.Code ".$english->mq_ques_id."<br>";
                }

                if($english->mq_ans_1 == "" || empty($english->mq_ans_1))
                {
                    $array['ena1Status'] = false;
                    $array['ena1Error'] .= "Empty Question for Q.Code ".$english->mq_ques_id."<br>";
                }

                if($english->mq_ans_2 == "" || empty($english->mq_ans_2))
                {
                    $array['ena2Status'] = false;
                    $array['ena2Error'] .= "Empty Question for Q.Code ".$english->mq_ques_id."<br>";
                }

                if($english->mq_ans_3 == "" || empty($english->mq_ans_3))
                {
                    $array['ena3Status'] = false;
                    $array['ena3Error'] .= "Empty Question for Q.Code ".$english->mq_ques_id."<br>";
                }

                if($english->mq_ans_4 == "" || empty($english->mq_ans_4))
                {
                    $array['ena4Status'] = false;
                    $array['ena4Error'] .= "Empty Question for Q.Code ".$english->mq_ques_id."<br>";
                }

                if ( !is_numeric($english->mq_correct_ans) ) {
                    $array['enCuStatus'] = false;
                    $array['enCuError'] .= "Invalid Correct Ans for Q.Code ".$english->mq_ques_id."<br>";
                }

                if ( is_numeric($english->mq_correct_ans) ) {

                    if(floatval($english->mq_correct_ans) > 4)
                    {
                        $array['enCuStatus'] = false;
                        $array['enCuError'] .= "Correct Ans > 4 for Q.Code ".$english->mq_ques_id."<br>";
                    }

                    if(floatval($english->mq_correct_ans) == 0)
                    {
                        $array['enCuStatus'] = false;
                        $array['enCuError'] .= "Correct Ans = 0 for Q.Code ".$english->mq_ques_id."<br>";
                    }
                }

                if($english->mq_explain == "" || empty($english->mq_explain))
                {
                    $array['enExStatus'] = false;
                    $array['enExError'] .= "Empty Explanation for Q.Code ".$english->mq_ques_id."<br>";
                }

                $englishSeconds = floatval($englishSeconds) + floatval($english->mq_seconds);

            }

            $duplicateQuestions = DB::connection($ob->db)->select("SELECT mq_ques_id FROM model_exam_questions 
                                                                    WHERE mq_code='".$examCode."' group by mq_ques_id having count(*) >= 2");

            if(!empty($duplicateQuestions)){
                $array['dupliStatus'] = false;

                foreach($duplicateQuestions as $dup){
                    $array['dupliError'] .= "Code :".$dup->mq_ques_id."<br>";
                }
            }
        }

        if($examType == "daily")
        {
            $questionTamil    = $dailyquestions->where('dy_code', $examCode)->where('ln_code', 'LN01')
                                                                    ->orderByRaw("CAST(dy_order as UNSIGNED) ASC")->get();
            $questionTEnglish = $dailyquestions->where('dy_code', $examCode)
                                                    ->where('ln_code', 'LN02')->orderByRaw("CAST(dy_order as UNSIGNED) ASC")->get();

            $tamilCount   = count($questionTamil);
            $englishCount = count($questionTEnglish);

            foreach($questionTamil as $tamil)
            {
                if ( !is_numeric($tamil->dy_seconds) ) {
                    $array['taSecStatus'] = false;
                    $array['taSecError'] .= "Invalid Seconds for Q.Code ".$tamil->dy_ques_id."<br>";
                }

                if ( !is_numeric($tamil->dy_order) ) {
                    $array['taOrdStatus'] = false;
                    $array['taOrdError'] .= "Invalid Seconds for Q.Code ".$tamil->dy_ques_id."<br>";
                }

                if ( !is_numeric($tamil->dy_pattern) ) {
                    $array['taPatStatus'] = false;
                    $array['taPatError'] .= "Invalid Pattern for Q.Code ".$tamil->dy_ques_id."<br>";
                }

                if($tamil->dy_question == "" || empty($tamil->dy_question))
                {
                    $array['taQueStatus'] = false;
                    $array['taQueError'] .= "Empty Question for Q.Code ".$tamil->dy_ques_id."<br>";
                }

                if($tamil->dy_ans_1 == "" || empty($tamil->dy_ans_1))
                {
                    $array['taa1Status'] = false;
                    $array['taa1Error'] .= "Empty Ans 1 for Q.Code ".$tamil->dy_ques_id."<br>";
                }
                if($tamil->dy_ans_2 == "" || empty($tamil->dy_ans_2))
                {
                    $array['taa2Status'] = false;
                    $array['taa2Error'] .= "Empty Ans 1 for Q.Code ".$tamil->dy_ques_id."<br>";
                }
                if($tamil->dy_ans_3 == "" || empty($tamil->dy_ans_3))
                {
                    $array['taa3Status'] = false;
                    $array['taa3Error'] .= "Empty Ans 1 for Q.Code ".$tamil->dy_ques_id."<br>";
                }
                if($tamil->dy_ans_4 == "" || empty($tamil->dy_ans_4))
                {
                    $array['taa4Status'] = false;
                    $array['taa4Error'] .= "Empty Ans 1 for Q.Code ".$tamil->dy_ques_id."<br>";
                }

                if ( !is_numeric($tamil->dy_correct_ans) ) {
                    $array['taCuStatus'] = false;
                    $array['taCuError'] .= "Invalid Correct Ans for Q.Code ".$tamil->dy_ques_id."<br>";
                }

                if ( is_numeric($tamil->dy_correct_ans) ) {

                    if(floatval($tamil->dy_correct_ans) > 4)
                    {
                        $array['taCuStatus'] = false;
                        $array['taCuError'] .= "Correct Ans > 4 for Q.Code ".$tamil->dy_ques_id."<br>";
                    }

                    if(floatval($tamil->dy_correct_ans) == 0)
                    {
                        $array['taCuStatus'] = false;
                        $array['taCuError'] .= "Correct Ans = 0 for Q.Code ".$tamil->dy_ques_id."<br>";
                    }
                }

                if($tamil->dy_explain == "" || empty($tamil->dy_explain))
                {
                    $array['taExStatus'] = false;
                    $array['taExError'] .= "Empty Explanation for Q.Code ".$tamil->dy_ques_id."<br>";
                }

                $tamilSeconds = floatval($tamilSeconds) + floatval($tamil->dy_seconds);

            }

            foreach($questionTEnglish as $english)
            {
                if ( !is_numeric($english->dy_seconds) ) {
                    $array['enSecStatus'] = false;
                    $array['enSecError'] .= "Invalid Seconds for Q.Code ".$english->dy_ques_id."<br>";
                }

                if ( !is_numeric($english->dy_order) ) {
                    $array['enOrdStatus'] = false;
                    $array['enOrdError'] .= "Invalid Order for Q.Code ".$english->dy_ques_id."<br>";
                }

                if ( !is_numeric($english->dy_pattern) ) {
                    $array['enPatStatus'] = false;
                    $array['enPatError'] .= "Invalid Pattern for Q.Code ".$english->dy_ques_id."<br>";
                }

                if($english->dy_question == "" || empty($english->dy_question))
                {
                    $array['enQueStatus'] = false;
                    $array['enQueError'] .= "Empty Question for Q.Code ".$english->dy_ques_id."<br>";
                }

                if($english->dy_ans_1 == "" || empty($english->dy_ans_1))
                {
                    $array['ena1Status'] = false;
                    $array['ena1Error'] .= "Empty Question for Q.Code ".$english->dy_ques_id."<br>";
                }

                if($english->dy_ans_2 == "" || empty($english->dy_ans_2))
                {
                    $array['ena2Status'] = false;
                    $array['ena2Error'] .= "Empty Question for Q.Code ".$english->dy_ques_id."<br>";
                }

                if($english->dy_ans_3 == "" || empty($english->dy_ans_3))
                {
                    $array['ena3Status'] = false;
                    $array['ena3Error'] .= "Empty Question for Q.Code ".$english->dy_ques_id."<br>";
                }

                if($english->dy_ans_4 == "" || empty($english->dy_ans_4))
                {
                    $array['ena4Status'] = false;
                    $array['ena4Error'] .= "Empty Question for Q.Code ".$english->dy_ques_id."<br>";
                }

                if ( !is_numeric($english->dy_correct_ans) ) {
                    $array['enCuStatus'] = false;
                    $array['enCuError'] .= "Invalid Correct Ans for Q.Code ".$english->dy_ques_id."<br>";
                }

                if ( is_numeric($english->dy_correct_ans) ) {

                    if(floatval($english->dy_correct_ans) > 4)
                    {
                        $array['enCuStatus'] = false;
                        $array['enCuError'] .= "Correct Ans > 4 for Q.Code ".$english->dy_ques_id."<br>";
                    }

                    if(floatval($english->dy_correct_ans) == 0)
                    {
                        $array['enCuStatus'] = false;
                        $array['enCuError'] .= "Correct Ans = 0 for Q.Code ".$english->dy_ques_id."<br>";
                    }
                }

                if($english->dy_explain == "" || empty($english->dy_explain))
                {
                    $array['enExStatus'] = false;
                    $array['enExError'] .= "Empty Explanation for Q.Code ".$english->dy_ques_id."<br>";
                }

                $englishSeconds = floatval($englishSeconds) + floatval($english->dy_seconds);

            }

            $duplicateQuestions = DB::connection($ob->db)->select("SELECT dy_ques_id FROM daily_task_questions 
                                                                    WHERE dy_code='".$examCode."' group by dy_ques_id having count(*) >= 2");

            if(!empty($duplicateQuestions)){
                $array['dupliStatus'] = false;

                foreach($duplicateQuestions as $dup){
                    $array['dupliError'] .= "Code :".$dup->dy_ques_id."<br>";
                }
            }
        }*/

        if($examType == "online")
        {
            $questionTamil    = DB::connection($ob->db)->table('online_exam_questions')->where('on_code', $examCode)->where('ln_code', 'LN01')
                                                                    ->orderByRaw("CAST(on_order as UNSIGNED) ASC")->get();
            $questionTEnglish = DB::connection($ob->db)->table('online_exam_questions')->where('on_code', $examCode)
                                                    ->where('ln_code', 'LN02')->orderByRaw("CAST(on_code as UNSIGNED) ASC")->get();

            $tamilCount   = count($questionTamil);
            $englishCount = count($questionTEnglish);

            foreach($questionTamil as $tamil)
            {
                if ( !is_numeric($tamil->on_seconds) ) {
                    $array['taSecStatus'] = false;
                    $array['taSecError'] .= "Invalid Seconds for Q.Code ".$tamil->on_ques_id."<br>";
                }

                if ( !is_numeric($tamil->on_order) ) {
                    $array['taOrdStatus'] = false;
                    $array['taOrdError'] .= "Invalid Seconds for Q.Code ".$tamil->on_ques_id."<br>";
                }

                if ( !is_numeric($tamil->on_pattern) ) {
                    $array['taPatStatus'] = false;
                    $array['taPatError'] .= "Invalid Pattern for Q.Code ".$tamil->on_ques_id."<br>";
                }

                if($tamil->on_question == "" || empty($tamil->on_question))
                {
                    $array['taQueStatus'] = false;
                    $array['taQueError'] .= "Empty Question for Q.Code ".$tamil->on_ques_id."<br>";
                }

                if($tamil->on_ans_1 == "" || empty($tamil->on_ans_1))
                {
                    $array['taa1Status'] = false;
                    $array['taa1Error'] .= "Empty Ans 1 for Q.Code ".$tamil->on_ques_id."<br>";
                }
                if($tamil->on_ans_2 == "" || empty($tamil->on_ans_2))
                {
                    $array['taa2Status'] = false;
                    $array['taa2Error'] .= "Empty Ans 1 for Q.Code ".$tamil->on_ques_id."<br>";
                }
                if($tamil->on_ans_3 == "" || empty($tamil->on_ans_3))
                {
                    $array['taa3Status'] = false;
                    $array['taa3Error'] .= "Empty Ans 1 for Q.Code ".$tamil->on_ques_id."<br>";
                }
                if($tamil->on_ans_4 == "" || empty($tamil->on_ans_4))
                {
                    $array['taa4Status'] = false;
                    $array['taa4Error'] .= "Empty Ans 1 for Q.Code ".$tamil->on_ques_id."<br>";
                }

                if ( !is_numeric($tamil->on_correct_ans) ) {
                    $array['taCuStatus'] = false;
                    $array['taCuError'] .= "Invalid Correct Ans for Q.Code ".$tamil->on_ques_id."<br>";
                }

                if ( is_numeric($tamil->on_correct_ans) ) {

                    if(floatval($tamil->on_correct_ans) > 4)
                    {
                        $array['taCuStatus'] = false;
                        $array['taCuError'] .= "Correct Ans > 4 for Q.Code ".$tamil->on_ques_id."<br>";
                    }

                    if(floatval($tamil->on_correct_ans) == 0)
                    {
                        $array['taCuStatus'] = false;
                        $array['taCuError'] .= "Correct Ans = 0 for Q.Code ".$tamil->on_ques_id."<br>";
                    }
                }

                if($tamil->on_explain == "" || empty($tamil->on_explain))
                {
                    $array['taExStatus'] = false;
                    $array['taExError'] .= "Empty Explanation for Q.Code ".$tamil->on_ques_id."<br>";
                }

                $tamilSeconds = floatval($tamilSeconds) + floatval($tamil->on_seconds);

            }

            foreach($questionTEnglish as $english)
            {
                if ( !is_numeric($english->on_seconds) ) {
                    $array['enSecStatus'] = false;
                    $array['enSecError'] .= "Invalid Seconds for Q.Code ".$english->on_ques_id."<br>";
                }

                if ( !is_numeric($english->on_order) ) {
                    $array['enOrdStatus'] = false;
                    $array['enOrdError'] .= "Invalid Order for Q.Code ".$english->on_ques_id."<br>";
                }

                if ( !is_numeric($english->on_pattern) ) {
                    $array['enPatStatus'] = false;
                    $array['enPatError'] .= "Invalid Pattern for Q.Code ".$english->on_ques_id."<br>";
                }

                if($english->on_question == "" || empty($english->on_question))
                {
                    $array['enQueStatus'] = false;
                    $array['enQueError'] .= "Empty Question for Q.Code ".$english->on_ques_id."<br>";
                }

                if($english->on_ans_1 == "" || empty($english->on_ans_1))
                {
                    $array['ena1Status'] = false;
                    $array['ena1Error'] .= "Empty Question for Q.Code ".$english->on_ques_id."<br>";
                }

                if($english->on_ans_2 == "" || empty($english->on_ans_2))
                {
                    $array['ena2Status'] = false;
                    $array['ena2Error'] .= "Empty Question for Q.Code ".$english->on_ques_id."<br>";
                }

                if($english->on_ans_3 == "" || empty($english->on_ans_3))
                {
                    $array['ena3Status'] = false;
                    $array['ena3Error'] .= "Empty Question for Q.Code ".$english->on_ques_id."<br>";
                }

                if($english->on_ans_4 == "" || empty($english->on_ans_4))
                {
                    $array['ena4Status'] = false;
                    $array['ena4Error'] .= "Empty Question for Q.Code ".$english->on_ques_id."<br>";
                }

                if ( !is_numeric($english->on_correct_ans) ) {
                    $array['enCuStatus'] = false;
                    $array['enCuError'] .= "Invalid Correct Ans for Q.Code ".$english->on_ques_id."<br>";
                }

                if ( is_numeric($english->on_correct_ans) ) {

                    if(floatval($english->on_correct_ans) > 4)
                    {
                        $array['enCuStatus'] = false;
                        $array['enCuError'] .= "Correct Ans > 4 for Q.Code ".$english->on_ques_id."<br>";
                    }

                    if(floatval($english->on_correct_ans) == 0)
                    {
                        $array['enCuStatus'] = false;
                        $array['enCuError'] .= "Correct Ans = 0 for Q.Code ".$english->on_ques_id."<br>";
                    }
                }

                if($english->on_explain == "" || empty($english->on_explain))
                {
                    $array['enExStatus'] = false;
                    $array['enExError'] .= "Empty Explanation for Q.Code ".$english->on_ques_id."<br>";
                }

                $englishSeconds = floatval($englishSeconds) + floatval($english->on_seconds);

            }

            $duplicateQuestions = DB::connection($ob->db)->select("SELECT on_ques_id FROM online_exam_questions 
                                                                    WHERE on_code='".$examCode."' group by on_ques_id having count(*) >= 2");

            if(!empty($duplicateQuestions)){
                $array['dupliStatus'] = false;

                foreach($duplicateQuestions as $dup){
                    $array['dupliError'] .= "Code :".$dup->on_ques_id."<br>";
                }
            }
        }

        

        

       
        



        return view('aspirant.schedule.exam_check.view',  ['role' => $ob, 'v' => '3', 'pageName' => 'Schedule Exams Check', 
                                                            'planCode' => $planCode, 'examName' => $examName, 'examCode' => $examCode,
                                                            'examDate' => $examDate, 'examCodes' => $examCodes,
                                                            'tamilCount' => $tamilCount, 'englishCount' => $englishCount, 
                                                            'tamilSeconds' => $tamilSeconds, 'englishSeconds' => $englishSeconds,
                                                            'results' => $array
                                                            ]);
    }


    public function viewIndividualResult(Request $request, $planCode, $examCode, $userCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $userCode = base64_decode($userCode);
        $planCode = base64_decode($planCode);
        $examCode = base64_decode($examCode);

        $exams     = new PlanScheduleExam($ob->db);
        $results   = new ScheduleExamResult($ob->db);
        $questions = new ScheduleExamQuestion($ob->db);
    
        $examResults   = $results->where('plan_code', $planCode)->where('sh_code', $examCode)->where('user_code', $userCode)->first();
        $examQuestions = $questions->where('sh_code', $examCode)->get();

        if(!$examResults){
            echo "No Record Found..";
        }

        $allAnswer   = $examResults->all_answer;
        $resultArray = unserialize(base64_decode($allAnswer));

        return view('aspirant.schedule.result.result_three',  ['role' => $ob, 'v' => '3', 'pageName' => 'Schedule Exams Result', 
                                                            'planCode' => $planCode, 'examCode' => $examCode, 'userCode' => $userCode,
                                                            'resultData' => $resultArray, 'examQuestions' => $examQuestions]);
       
    }


     public function downloadExcel(Request $request, $planCode, $examCode)
    {
    	$ob = GetCommon::getUserDetails($request);

        $planCode = base64_decode($planCode);
        $examCode = base64_decode($examCode);

        $exams     = new PlanScheduleExam($ob->db);
        $results   = new ScheduleExamResult($ob->db);
        $examCodes = $exams->where('plan_code', $planCode)->where('schedule_exam_code', $examCode)->first();

        if(empty($examCodes)){
            return "No Record Found..";
        }

        //$examCode = $examCodes->schedule_exam_code;
        $examDate = $examCodes->exam_date;
        $examName = $examCodes->exam_name;

        
        $query = "SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, b.sh_code,
                                                                 b.ln_code, b.correct_answer, b.time_taken
                                                            FROM admin_development.schedule_exam_results as b
                                                            LEFT JOIN user_details AS a ON a.user_code = b.user_code
                                                            WHERE b.sh_code = '".$examCode."' AND b.plan_code = '".$planCode."'  
                                                                    AND b.exam_date = '".$examDate."'  
                                                                    AND b.all_answer != '-'
                                                                    ORDER BY b.correct_answer DESC, b.time_taken ASC;";

        $query1 = "SELECT user_code, plan_code, count(user_code) as total 
        									FROM admin_development.schedule_exam_results 
        									where all_answer != '-' and exam_date <= '".$examDate."' 
        									group by user_code, plan_code order by total DESC;";
       

        $examResults = DB::connection($ob->db)->select($query);

        $oldResults  = DB::connection($ob->db)->select($query1);

        $old = array();

        foreach($oldResults  as $result)
        {
        	$old[$result->user_code] = $result->total;
        }


        $filename ="SCHEDULED_EXAM_RESULT_".$examDate.".xls";
		//$contents = "<tr><td>testdata1</td><td>testdata2 </td> <td>testdata2 </td> </tr> \n";
		header('Content-type: application/ms-excel; charset=UTF-8');
		header('Content-Disposition: attachment; filename='.$filename);
		
		//echo $contents;

		$contents = "No \t Code \t Name \t Mobile \t Email \t District \t State \t  Exam Code \t Language \t Answer \t Time Taken \t Exam Count \t Type \t \n";
		$j = 1;
		foreach ($examResults as $user) 
		{

			$contents .= "".$j." \t ";
			$contents .= "".$user->user_code." \t ";
			$contents .= "".$user->user_name." \t ";
			$contents .= "".$user->user_mobile." \t ";
			$contents .= "".$user->user_email." \t ";
			$contents .= "".$user->user_district." \t ";
			$contents .= "".$user->user_state." \t ";
			$contents .= "".$user->sh_code." \t ";
			$contents .= "".($user->ln_code === "LN01" ? "TAMIL" : "ENGLISH")." \t ";
			$contents .= "".$user->correct_answer." \t ";
			$contents .= "".$user->time_taken." \t ";
			$contents .= "".$old[$user->user_code] ." \t ";
			$contents .= "".($old[$user->user_code] == "1") ? "NEW" : "OLD" ." \t ";
			

			$contents .= " \n";

            $j++;
        }

        echo $contents;
		

    	
    }



}