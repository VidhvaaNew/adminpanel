<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\SchoolV2\ScheduleExam;
use App\Models\SchoolV2\ScheduleExamQuestion;
use App\Models\SchoolV2\ScheduleExamResult;

use App\Models\SchoolV2\Exam;
use App\Models\SchoolV2\ExamCategory;
use App\Models\SchoolV2\PlanDetail;
use App\Models\SchoolV2\PlanExamDetail;
use App\Models\SchoolV2\PlanScheduleExam;
use App\Models\SchoolV2\PlanOnlineExam;
use App\Models\SchoolV2\PlanDailyTask;
use App\Models\SchoolV2\PlanModelExam;

use DB;
use Session;


class ScheduleResultController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchoolV2');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$categories  = new ExamCategory($ob->db);
    	$exams       = new Exam($ob->db);

        $examCategory = $categories->get();
        $subCategory  = $exams->get();

        //print "<pre>";
        //print_r($subCategory);

    	return view('newschool.schedule.result.result_one',  ['role' => $ob, 'v' => '3', 'pageName' => 'Schedule Exams', 'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function getPlan(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        

        $catCode  = "";
        if($request->has('cat_code')){
            $catCode  = trim($request->cat_code);
        }

        $exCode  = "";
        if($request->has('ex_code')){
            $exCode  = trim($request->ex_code);
        }
        $exType  = "schedule";

        $planDetail = array();

        if($request->has('ex_type')){
            $exType  = trim($request->ex_type);
        }


        if($exType == "schedule"){
            $planDetail = DB::connection($ob->db)
                        ->select("SELECT A.plan_code, A.plan_name FROM plan_exam_details as B
                                    LEFT JOIN plan_details as A ON A.plan_code = B.plan_code
                                    WHERE B.ct_code = '".$catCode."' and B.ex_code = '".$exCode."' 
                                            and A.schedule_exam_status = '1' ");
        }
        else if($catCode == "" && $exCode == "" && $exType == "all"){
            $planDetail = DB::connection($ob->db)
                        ->select("SELECT A.plan_code, A.plan_name FROM plan_exam_details as B
                                    LEFT JOIN plan_details as A ON A.plan_code = B.plan_code
                                    ");
        }
        else if($exType == "all"){
            $planDetail = DB::connection($ob->db)
                        ->select("SELECT A.plan_code, A.plan_name FROM plan_exam_details as B
                                    LEFT JOIN plan_details as A ON A.plan_code = B.plan_code
                                    WHERE B.ct_code = '".$catCode."' and B.ex_code = '".$exCode."' ");
        }
        

        $str = "<option value = ''>-----Select Plan-----</option>";
        foreach($planDetail as $plan)
        {
            $str .= "<option value ='".$plan->plan_code."'>".$plan->plan_code."-".$plan->plan_name."</option>";
        }

        echo $str;
    }

    public function getExamDate(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
       
        $exams        = new PlanScheduleExam($ob->db);
        $onlineexams  = new PlanOnlineExam($ob->db);
        $dailytasks   = new PlanDailyTask($ob->db);
        $modelexams   = new PlanModelExam($ob->db);

        $examDates   = DB::connection($ob->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->orderby('exam_date','ASC')->get();
        $onlineDates = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->orderby('exam_date','ASC')->get();
        $dailyDates  = DB::connection($ob->db)->table('plan_daily_tasks')->where('plan_code', $planCode)->orderby('exam_date','ASC')->get();
        $modelDates  = DB::connection($ob->db)->table('plan_model_exams')->where('plan_code', $planCode)->orderby('exam_date','ASC')->get();

        $str = "<option value = ''>-----Select Date-----</option>";

        foreach($examDates as $dates)
        {
            $dateAndTime = $dates->exam_date." ".$dates->exam_time;
            $currentDate = date('Y-m-d H:i:s');

            $str .= "<option value ='".$dates->id."'>Schedule-".$dates->exam_name."-".$dateAndTime."</option>";

        }

        foreach($onlineDates as $dates)
        {
            $dateAndTime = $dates->exam_date." ".$dates->exam_time;
            $currentDate = date('Y-m-d H:i:s');

            $str .= "<option value ='".$dates->id."'>Online-".$dates->exam_name."-".$dateAndTime."</option>";

        }

        foreach($dailyDates as $dates)
        {
            $dateAndTime = $dates->exam_date." ".$dates->exam_time;
            $currentDate = date('Y-m-d H:i:s');

            $str .= "<option value ='".$dates->id."'>DailyTask-".$dates->exam_name."-".$dateAndTime."</option>";

        }

        foreach($modelDates as $dates)
        {
            $dateAndTime = $dates->exam_date." ".$dates->exam_time;
            $currentDate = date('Y-m-d H:i:s');

            $str .= "<option value ='".$dates->id."'>Model Exam-".$dates->exam_name."-".$dateAndTime."</option>";

        }

        echo $str;
    }

    public function viewResult(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $examId   = trim($request->exam_date);

        $exams     = new PlanScheduleExam($ob->db);
        $results   = new ScheduleExamResult($ob->db);
        $examCodes = $exams->where('plan_code', $planCode)->where('id', $examId)->first();

        if(!$examCodes){
            return "No Record Found..";
        }

        $examCode = $examCodes->schedule_exam_code;
        $examDate = $examCodes->exam_date;
        $examName = $examCodes->exam_name;

        //echo $planCode ."--".$examId."--".$examCode."--".$examDate;

        /*$examResults = $results->where('plan_code', $planCode)->where('sh_code', $examCode)->->where('exam_date', $examDate)
                                                              ->orderByRaw("CAST(correct_answer as UNSIGNED) DESC")
                                                              ->orderByRaw("CAST(time_taken as UNSIGNED) ASC")
                                                               ->get();*/

        $query = "SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, b.sh_code,
                                                                 b.ln_code, b.correct_answer, b.time_taken
                                                            FROM admin_development.schedule_exam_results as b
                                                            LEFT JOIN user_details AS a ON a.user_code = b.user_code
                                                            WHERE b.sh_code = '".$examCode."' AND b.plan_code = '".$planCode."'  
                                                                    AND b.exam_date = '".$examDate."'  
                                                                    
                                                                    ORDER BY b.correct_answer DESC, b.time_taken ASC;";

        $query1 = "SELECT user_code, plan_code, count(user_code) as total 
        									FROM admin_development.schedule_exam_results 
        									where  exam_date <= '".$examDate."' 
        									group by user_code, plan_code order by total DESC;";
       

        $examResults = DB::connection($ob->db)->select($query);

        $oldResults  = DB::connection($ob->db)->select($query1);

        $old = array();

        foreach($oldResults  as $result)
        {
        	$old[$result->user_code] = $result->total;
        }


        return view('newschool.schedule.result.result_two',  ['role' => $ob, 'v' => '3', 'pageName' => 'Schedule Exams Result', 
                                                            'planCode' => $planCode, 'examName' => $examName, 'examCode' => $examCode,
                                                            'examDate' => $examDate, 'examResults' => $examResults, 'oldResults' => $old]);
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

        return view('newschool.schedule.result.result_three',  ['role' => $ob, 'v' => '3', 'pageName' => 'Schedule Exams Result', 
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