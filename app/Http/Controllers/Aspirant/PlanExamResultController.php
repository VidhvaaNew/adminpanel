<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class PlanExamResultController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

    	return view('aspirant.plan.result.view_one',  ['role' => $ob, 'v' => '5', 'pageName' => 'Exam Results', 'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

     public function viewResult(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $examId   = trim($request->exam_date);

        


        $examCodes = DB::connection($ob->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->where('id', $examId)->first();
        $examType  = "-";
        $examDate  = "-";
        $examName  = "-";
        $orgResults = array();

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

        if($examType == "-"){
            return "no Exam codes found";
        }

        $revisionResults = null;

        if($examType == "schedule")
        {
            $query = "SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, b.sh_code,
                                                                 b.ln_code, b.correct_answer, b.time_taken
                                                            FROM admin_development.schedule_exam_results as b
                                                            LEFT JOIN admin_development.user_details AS a ON a.user_code = b.user_code
                                                            WHERE b.sh_code = '".$examCode."' AND b.plan_code = '".$planCode."'  
                                                                    AND b.exam_date = '".$examDate."'  
                                                                    AND b.all_answer != '-'
                                                                    ORDER BY b.correct_answer DESC, b.time_taken ASC;";

            $query1 = "SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, b.sh_code,
                                                                 b.ln_code, b.revision_score, b.star_count
                                                            FROM admin_development.schedule_exam_results as b
                                                            LEFT JOIN user_details AS a ON a.user_code = b.user_code
                                                            WHERE b.sh_code = '".$examCode."' AND b.plan_code = '".$planCode."'  
                                                                    AND b.exam_date = '".$examDate."'  
                                                                    AND b.all_answer = '-'
                                                                    ORDER BY b.correct_answer DESC, b.time_taken ASC;";

            
            $examResults     = DB::connection($ob->db)->select($query);
            $revisionResults = DB::connection($ob->db)->select($query1);
            //$userCodes       = array_column($examResults, 'user_code');
            $orgResults      = DB::connection($ob->db)->table('exam_results')->select('user_code', 'correct_answer', 'time_taken')
                                                                ->where('plan_code', $planCode)->where('exam_code', $examCode)->get();
            $orgResults  = json_decode(json_encode($orgResults), true);

            
        }
        else if($examType == "online")
        {
            $query = "SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, b.on_code,
                                                                 b.ln_code, b.correct_answer, b.time_taken
                                                            FROM online_exam_results as b
                                                            LEFT JOIN user_details AS a ON a.user_code = b.user_code
                                                            WHERE b.on_code = '".$examCode."' AND b.plan_code = '".$planCode."'  
                                                                   ORDER BY b.correct_answer DESC, b.time_taken ASC;";

           
           

            $examResults = DB::connection($ob->db)->select($query);
            $orgResults  = DB::connection($ob->db)->table('exam_results')->select('user_code', 'correct_answer', 'time_taken')
                                                                ->where('plan_code', $planCode)->where('exam_code', $examCode)->get();
            $orgResults  = json_decode(json_encode($orgResults), true);

            
        }
        else if($examType == "daily")
        {
            $query = "SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, b.dy_code,
                                                                 b.ln_code, b.correct_answer, b.time_taken
                                                            FROM daily_task_results as b
                                                            LEFT JOIN user_details AS a ON a.user_code = b.user_code
                                                            WHERE b.dy_code = '".$examCode."' AND b.plan_code = '".$planCode."'  
                                                                   ORDER BY b.correct_answer DESC, b.time_taken ASC;";

           
           

            $examResults = DB::connection($ob->db)->select($query);

            
        }
        else if($examType == "model")
        {
            $query = "SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, b.mq_code,
                                                                 b.ln_code, b.correct_answer, b.time_taken
                                                            FROM model_exam_results as b
                                                            LEFT JOIN user_details AS a ON a.user_code = b.user_code
                                                            WHERE b.mq_code = '".$examCode."' AND b.plan_code = '".$planCode."'  
                                                                   ORDER BY b.correct_answer DESC, b.time_taken ASC;";

           
           

            $examResults = DB::connection($ob->db)->select($query);

            
        }

       /*header("Content-Type: text/plain");
    
        $j = 1;
        $str = "";
        foreach($examResults as $result){

            $object = array_column($orgResults, null, 'user_code')[$result->user_code] ?? false;
            $orgMark = "";
            $orgTime = "";
            $netNewTime = "";
            if($object != false){
              $orgMark = $object['correct_answer'];
              $orgTime = $object['time_taken'];
              if($orgTime != "" && $orgTime != "0"){
                $netNewTime = floatval($orgTime) / 1000;
              }
            }

            $netTime = "";
            if($result->time_taken != "" && $result->time_taken != "0"){
                $netTime = floatval($result->time_taken) / 1000;
            }

            $str .= $j ."\t" . str_pad($result->user_code, 10, " ", STR_PAD_RIGHT)  ."\t";
            $str .= str_pad($result->user_name, 30, " ", STR_PAD_RIGHT)  ."\t";
            $str .= $result->user_mobile ."\t";
            $str .= str_pad($result->user_email, 35, " ", STR_PAD_RIGHT)  ."\t";
            $str .= str_pad($result->user_district, 35, " ", STR_PAD_RIGHT)  ."\t";
            $str .= str_pad($result->user_state, 20, " ", STR_PAD_RIGHT)  ."\t";
            $str .= str_pad($result->ln_code, 5, " ", STR_PAD_RIGHT)  ."\t";
            $str .= str_pad($result->correct_answer, 3, " ", STR_PAD_RIGHT)  ."\t";
            $str .= str_pad($orgMark, 3, " ", STR_PAD_RIGHT)  ."\t";
            $str .= str_pad($netTime, 10, " ", STR_PAD_RIGHT)  ."\t";
            $str .= str_pad($netNewTime, 10, " ", STR_PAD_RIGHT)  ."\n";
            
            
            
            $j++;
        }

        print $str;*/

       return view('aspirant.plan.result.view_two',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Exams Result', 
                                                            'planCode' => $planCode, 'examName' => $examName, 'examCode' => $examCode, 'examType' => $examType,
                                                            'examDate' => $examDate, 'examResults' => $examResults, 'orgResults' => $orgResults,
                                                            "revisionResults" => $revisionResults]);
    }

    public function viewIndividual(Request $request, $planCode, $examCode, $userCode, $examType)
    {
        $ob = GetCommon::getUserDetails($request);

        $userCode = base64_decode($userCode);
        $planCode = base64_decode($planCode);
        $examCode = base64_decode($examCode);
        $examType = base64_decode($examType);

        $examResults   = array();
        $examQuestions = array();
        $resultArray   = array();

        if($examType == "schedule")
        {

            $examResults   = DB::connection($ob->db)->table('schedule_exam_results')->where('plan_code', $planCode)->where('sh_code', $examCode)->where('user_code', $userCode)->first();
            $examQuestions = DB::connection($ob->db)->table('schedule_exam_questions')->where('sh_code', $examCode)->get();

            //$allAnswer   = $examResults->all_answer;
            //$resultArray = unserialize(base64_decode($allAnswer));
            $resultArray = json_decode($examResults->all_answer);
        }
        else if($examType == "online")
        {

            $examResults   = DB::connection($ob->db)->table('online_exam_results')
                                            ->where('plan_code', $planCode)->where('on_code', $examCode)->where('user_code', $userCode)->first();
            $examQuestions = DB::connection($ob->db)->table('online_exam_questions')->where('on_code', $examCode)->get();

            $allAnswer   = $examResults->all_answer;
            $resultArray = json_decode($allAnswer);
        }
        else if($examType == "daily")
        {
            $results   = new DailyTaskResult($ob->db);
            $questions = new DailyTaskQuestion($ob->db);

            $examResults   = $results->where('plan_code', $planCode)->where('on_code', $examCode)->where('user_code', $userCode)->first();
            $examQuestions = $questions->where('on_code', $examCode)->get();

            $allAnswer   = $examResults->all_answer;
            $resultArray = unserialize(base64_decode($allAnswer));
        }

         return view('aspirant.plan.result.view_three',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Exams Result', 
                                                            'planCode' => $planCode, 'examCode' => $examCode, 'userCode' => $userCode,
                                                            'examType' => $examType,
                                                            'resultData' => $resultArray, 'examQuestions' => $examQuestions]);
        
    }

    public function downloadExcel(Request $request, $planCode, $examCode, $examType, $examDate)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = base64_decode($planCode);
        $examCode = base64_decode($examCode);
        $examType = base64_decode($examType);
        $examDate = base64_decode($examDate);

        // $exams        = new PlanScheduleExam($ob->db);
        // $results      = new ScheduleExamResult($ob->db);
        // $onlineexams  = new PlanOnlineExam($ob->db);
        // $dailytasks   = new PlanDailyTask($ob->db);
        // $modelexams   = new PlanModelExam($ob->db);  FOR Excel download
        $examResults  = [];

        if($examType == "schedule")
        {
            $query = "SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, b.sh_code,
                                                                 b.ln_code, b.correct_answer, b.time_taken
                                                            FROM admin_development.schedule_exam_results as b
                                                            LEFT JOIN user_details AS a ON a.user_code = b.user_code
                                                            WHERE b.sh_code = '".$examCode."' AND b.plan_code = '".$planCode."'  
                                                                    AND b.exam_date = '".$examDate."'  
                                                                    AND b.all_answer != '-'
                                                                    ORDER BY b.correct_answer DESC, b.time_taken ASC;";

            
            $examResults = DB::connection($ob->db)->select($query);

            
        }
        else if($examType == "online")
        {
            $query = "SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, b.on_code,
                                                                 b.ln_code, b.correct_answer, b.time_taken
                                                            FROM online_exam_results as b
                                                            LEFT JOIN user_details AS a ON a.user_code = b.user_code
                                                            WHERE b.on_code = '".$examCode."' AND b.plan_code = '".$planCode."'  
                                                                   ORDER BY b.correct_answer DESC, b.time_taken ASC;";

           
           

            $examResults = DB::connection($ob->db)->select($query);

            
        }
        else if($examType == "daily")
        {
            $query = "SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, b.dy_code,
                                                                 b.ln_code, b.correct_answer, b.time_taken
                                                            FROM daily_task_results as b
                                                            LEFT JOIN user_details AS a ON a.user_code = b.user_code
                                                            WHERE b.dy_code = '".$examCode."' AND b.plan_code = '".$planCode."'  
                                                                   ORDER BY b.correct_answer DESC, b.time_taken ASC;";

           
           

            $examResults = DB::connection($ob->db)->select($query);

            
        }
        else if($examType == "model")
        {
            $query = "SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, b.mq_code,
                                                                 b.ln_code, b.correct_answer, b.time_taken
                                                            FROM model_exam_results as b
                                                            LEFT JOIN user_details AS a ON a.user_code = b.user_code
                                                            WHERE b.mq_code = '".$examCode."' AND b.plan_code = '".$planCode."'  
                                                                   ORDER BY b.correct_answer DESC, b.time_taken ASC;";

           
           

            $examResults = DB::connection($ob->db)->select($query);

            
        }

        $filename ="EXAM_RESULT_".$examDate."_".$examCode.".xls";
        //$contents = "<tr><td>testdata1</td><td>testdata2 </td> <td>testdata2 </td> </tr> \n";
        header('Content-type: application/ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename='.$filename);
        
        //echo $contents;

        $contents = "No \t Code \t Name \t Mobile \t Email \t District \t State \t  Exam Code \t Language \t Answer \t Time Taken \t \n";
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
            $contents .= "".$examCode." \t ";
            $contents .= "".($user->ln_code === "LN01" ? "TAMIL" : "ENGLISH")." \t ";
            $contents .= "".$user->correct_answer." \t ";

            $netTime   = $user->time_taken;
            if($user->time_taken != "" && $user->time_taken != "0")
                $netTime = floatval($user->time_taken) / 1000;

            $contents .= "".$netTime." Seconds \t ";
            $contents .= " \n";

            $j++;
        }

        echo $contents;
    }

}