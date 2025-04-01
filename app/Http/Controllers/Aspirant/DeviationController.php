<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class DeviationController extends Controller
{
	public $version = '9';
    public $pageName = "Answer Difference";
    public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

        return view('aspirant.plan.result.deviation_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode    = trim($request->plan_code);
        $examId      = trim($request->exam_date);
        $planName    = "";
        $examType    = "online";
        $examCode    = "";
        $examDate    = "";
        $examName    = "";
        $examResults = array();

        $planDetail = DB::connection($ob->db)->table('plan_details')->where('plan_code', $planCode)->first();
        if(empty($planDetail)){
            return "No Plans Found....";
        }

        $planName = $planDetail->plan_name;
        if($planDetail->online_exam_status == "1") {
            $examType = "online";
        }
        else if($planDetail->schedule_exam_status == "1") {
            $examType = "schedule";
        }
        else if($planDetail->daily_exam_status == "1") {
            $examType = "daily";
        }
        else if($planDetail->daily_exam_status == "1") {
            $examType = "daily";
        }
        else if($planDetail->model_exam_status == "1") {
            $examType = "model";
        }

        switch ($examType) {
            case 'model':
                $examCodes = DB::connection($ob->db)->table('plan_model_exams')->where('plan_code', $planCode)->where('id', $examId)->first();
                if(!empty($examCodes)){
                    $examCode = $examCodes->model_exam_code;
                    $examDate = $examCodes->exam_date;
                    $examName = $examCodes->exam_name;

                    $examResults = DB::connection($ob->db)->select("SELECT 
                                                        a.user_code,
                                                        a.user_name,
                                                        a.user_mobile,
                                                        b.ln_code as language_code,
                                                        b.correct_answer as user_mark,
                                                        IF(c.correct_answer is not null, c.correct_answer, '') as original_mark,
                                                        IF(c.correct_answer != b.correct_answer, 'NOT', '') as result,
                                                        ROW_NUMBER() OVER (ORDER BY b.correct_answer DESC, b.time_taken ASC) as user_rank,
                                                        b.time_taken,
                                                        a.created_at
                                                    FROM
                                                        admin_development.model_exam_results AS b
                                                            LEFT JOIN
                                                        admin_development.user_details AS a ON a.user_code = b.user_code
                                                            LEFT JOIN 
                                                        admin_development.exam_results as  c ON c.plan_code = b.plan_code and c.exam_code = b.mq_code and c.user_code = b.user_code
                                                            
                                                    WHERE
                                                        b.mq_code = '".$examCode."' and b.plan_code ='".$planCode."'
                                                    ORDER BY b.correct_answer DESC , b.time_taken ASC ");

                }
                break;
            case 'schedule':
                $examCodes = DB::connection($ob->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->where('id', $examId)->first();
                if(!empty($examCodes)){
                    $examCode = $examCodes->schedule_exam_code;
                    $examDate = $examCodes->exam_date;
                    $examName = $examCodes->exam_name;

                    $examResults = DB::connection($ob->db)->select("SELECT 
                                                        a.user_code,
                                                        a.user_name,
                                                        a.user_mobile,
                                                        b.ln_code as language_code,
                                                        b.correct_answer as user_mark,
                                                        IF(c.correct_answer is not null, c.correct_answer, '') as original_mark,
                                                        IF(c.correct_answer != b.correct_answer, 'NOT', '') as result,
                                                        ROW_NUMBER() OVER (ORDER BY b.correct_answer DESC, b.time_taken ASC) as user_rank,
                                                        b.time_taken,
                                                        a.created_at
                                                    FROM
                                                        admin_development.schedule_exam_plan_results AS b
                                                            LEFT JOIN
                                                        admin_development.user_details AS a ON a.user_code = b.user_code
                                                            LEFT JOIN 
                                                        admin_development.exam_results as  c ON c.plan_code = b.plan_code and c.exam_code = b.sh_code and c.user_code = b.user_code
                                                            
                                                    WHERE
                                                        b.sh_code = '".$examCode."' and b.plan_code ='".$planCode."' 
                                                    ORDER BY b.correct_answer DESC , b.time_taken ASC ");
                }
                break;
            case 'online':
                $examCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)->first();
                if(!empty($examCodes)){
                    $examCode = $examCodes->online_exam_code;
                    $examDate = $examCodes->exam_date;
                    $examName = $examCodes->exam_name;
                }
                break;
            case 'daily':
                $examCodes = DB::connection($ob->db)->table('plan_daily_tasks')->where('plan_code', $planCode)->where('id', $examId)->first();
                if(!empty($examCodes)){
                    $examCode = $examCodes->daily_exam_code;
                    $examDate = $examCodes->exam_date;
                    $examName = $examCodes->exam_name;
                }
                break;
            
            default:
                // code...
                break;
        }

        if(empty($examResults)) {
            return "No Results Found...";
        }

        return view('aspirant.plan.result.deviation_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'examType' => $examType,
                                                                'planCode' => $planCode, 'planName' =>$planName, 'examCode' => $examCode, 'examName' => $examName,
                                                                'examDate' => $examDate,
                                                                'examResults' => $examResults]);
    }

    public function changeMarks(Request $request, $planCode, $examCode, $userCode, $examType)
    {
        $ob = GetCommon::getUserDetails($request);

        $userCode = base64_decode($userCode);
        $planCode = base64_decode($planCode);
        $examCode = base64_decode($examCode);
        $examType = base64_decode($examType);

        switch ($examType) {
            case 'model':
                $examResult = DB::connection($ob->db)->table('model_exam_results')->where('plan_code', $planCode)->where('mq_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();

                $orgResult  = DB::connection($ob->db)->table('exam_results')->where('plan_code', $planCode)->where('exam_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();
                if(!empty($examResult) && !empty($orgResult)){
                   
                   return view('aspirant.plan.result.deviation_three',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'examType' => $examType,
                                                                'planCode' => $planCode, 'examCode' => $examCode, 'userCode' => $userCode,
                                                                'examResult' => $examResult, 'orgResult' => $orgResult]);

                }
                break;
            case 'schedule':
                $examResult = DB::connection($ob->db)->table('schedule_exam_plan_results')->where('plan_code', $planCode)->where('sh_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();

                $orgResult  = DB::connection($ob->db)->table('exam_results')->where('plan_code', $planCode)->where('exam_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();
                if(!empty($examResult) && !empty($orgResult)){
                   
                   return view('aspirant.plan.result.deviation_three',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'examType' => $examType,
                                                                'planCode' => $planCode, 'examCode' => $examCode, 'userCode' => $userCode,
                                                                'examResult' => $examResult, 'orgResult' => $orgResult]);

                }
                break;
            case 'online':
                $examResult = DB::connection($ob->db)->table('online_exam_results')->where('plan_code', $planCode)->where('on_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();

                $orgResult  = DB::connection($ob->db)->table('exam_results')->where('plan_code', $planCode)->where('exam_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();
                if(!empty($examResult) && !empty($orgResult)){
                   
                   return view('aspirant.plan.result.deviation_three',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'examType' => $examType,
                                                                'planCode' => $planCode, 'examCode' => $examCode, 'userCode' => $userCode,
                                                                'examResult' => $examResult, 'orgResult' => $orgResult]);

                }
                break;
            case 'daily':
                $examResult = DB::connection($ob->db)->table('daily_task_results')->where('plan_code', $planCode)->where('dy_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();

                $orgResult  = DB::connection($ob->db)->table('exam_results')->where('plan_code', $planCode)->where('exam_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();
                if(!empty($examResult) && !empty($orgResult)){
                   
                   return view('aspirant.plan.result.deviation_three',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'examType' => $examType,
                                                                'planCode' => $planCode, 'examCode' => $examCode, 'userCode' => $userCode,
                                                                'examResult' => $examResult, 'orgResult' => $orgResult]);

                }
                break;
            
            default:
                return "No Results Found...";
                break;
        }

        return "No Results Found...";
    }


    public function finalChange(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $userPwd = $request->userPwd;

        if($userPwd != "2124"){
             return response()->json(['Status' => false, 'Message' => 'Invalid Password'], 200);
        }

        $userCode = base64_decode($request->userCode);
        $planCode = base64_decode($request->planCode);
        $examCode = base64_decode($request->examCode);
        $examType = base64_decode($request->examType);
        $dateTime = date('Y-m-d H:i:s');

        //return response()->json(['Status' => true, 'Message' => 'success', 'Data' => $userCode."--".$planCode."--".$examCode."--".$examType], 200);

        switch ($examType) {
            case 'model':
                $examResult = DB::connection($ob->db)->table('model_exam_results')->where('plan_code', $planCode)->where('mq_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();

                $orgResult  = DB::connection($ob->db)->table('exam_results')->where('plan_code', $planCode)->where('exam_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();
                if(!empty($examResult) && !empty($orgResult)){

                    $logData = $planCode."-".$examCode."-".$examResult->correct_answer."-".$examResult->time_taken."-".$orgResult->correct_answer;

                    $insertStatus = DB::connection($ob->db)->table('log_details')->insert(['user_code' => $userCode, 'log_type' => 'CHANGE_MARK_MODEL',
                                                                                            'log_data' => $logData, 'created_at' => $dateTime, 'updated_at' => $dateTime  ]);
                   
                    $updateStatus = DB::connection($ob->db)->table('model_exam_results')->where('plan_code', $planCode)->where('mq_code', $examCode)
                                                                                        ->where('user_code', $userCode)
                                                                                        ->update(['correct_answer' => $orgResult->correct_answer,
                                                                                                    'time_taken' => $orgResult->time_taken, 'updated_at' => $dateTime ]);

                    if($updateStatus) {
                        return response()->json(['Status' => true, 'Message' => 'success'], 200);
                    }

                     return response()->json(['Status' => false, 'Message' => 'Failure'], 200);

                }
                break;
            case 'schedule':
                $examResult = DB::connection($ob->db)->table('schedule_exam_plan_results')->where('plan_code', $planCode)->where('sh_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();

                $orgResult  = DB::connection($ob->db)->table('exam_results')->where('plan_code', $planCode)->where('exam_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();
                if(!empty($examResult) && !empty($orgResult)){
                   
                    $logData = $planCode."-".$examCode."-".$examResult->correct_answer."-".$examResult->time_taken."-".$orgResult->correct_answer;

                    $insertStatus = DB::connection($ob->db)->table('log_details')->insert(['user_code' => $userCode, 'log_type' => 'CHANGE_MARK_SCHEDULE',
                                                                                            'log_data' => $logData, 'created_at' => $dateTime, 'updated_at' => $dateTime  ]);
                   
                    $updateStatus = DB::connection($ob->db)->table('schedule_exam_plan_results')->where('plan_code', $planCode)->where('sh_code', $examCode)
                                                                                        ->where('user_code', $userCode)
                                                                                        ->update(['correct_answer' => $orgResult->correct_answer,
                                                                                                    'time_taken' => $orgResult->time_taken, 'updated_at' => $dateTime ]);

                    if($updateStatus) {
                        return response()->json(['Status' => true, 'Message' => 'success'], 200);
                    }

                     return response()->json(['Status' => false, 'Message' => 'Failure'], 200);

                }
                break;
            case 'online':
                $examResult = DB::connection($ob->db)->table('online_exam_results')->where('plan_code', $planCode)->where('on_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();

                $orgResult  = DB::connection($ob->db)->table('exam_results')->where('plan_code', $planCode)->where('exam_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();
                if(!empty($examResult) && !empty($orgResult)){
                   
                    $logData = $planCode."-".$examCode."-".$examResult->correct_answer."-".$examResult->time_taken."-".$orgResult->correct_answer;

                    $insertStatus = DB::connection($ob->db)->table('log_details')->insert(['user_code' => $userCode, 'log_type' => 'CHANGE_MARK_ONLINE',
                                                                                            'log_data' => $logData, 'created_at' => $dateTime, 'updated_at' => $dateTime  ]);
                   
                    $updateStatus = DB::connection($ob->db)->table('online_exam_results')->where('plan_code', $planCode)->where('on_code', $examCode)
                                                                                        ->where('user_code', $userCode)
                                                                                        ->update(['correct_answer' => $orgResult->correct_answer,
                                                                                                    'time_taken' => $orgResult->time_taken, 'updated_at' => $dateTime ]);

                    if($updateStatus) {
                        return response()->json(['Status' => true, 'Message' => 'success'], 200);
                    }

                     return response()->json(['Status' => false, 'Message' => 'Failure'], 200);

                }
                break;
            case 'daily':
                $examResult = DB::connection($ob->db)->table('daily_task_results')->where('plan_code', $planCode)->where('dy_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();

                $orgResult  = DB::connection($ob->db)->table('exam_results')->where('plan_code', $planCode)->where('exam_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();
                if(!empty($examResult) && !empty($orgResult)){
                   
                  $logData = $planCode."-".$examCode."-".$examResult->correct_answer."-".$examResult->time_taken."-".$orgResult->correct_answer;

                    $insertStatus = DB::connection($ob->db)->table('log_details')->insert(['user_code' => $userCode, 'log_type' => 'CHANGE_MARK_ONLINE',
                                                                                            'log_data' => $logData, 'created_at' => $dateTime, 'updated_at' => $dateTime  ]);
                   
                    $updateStatus = DB::connection($ob->db)->table('daily_task_results')->where('plan_code', $planCode)->where('dy_code', $examCode)
                                                                                        ->where('user_code', $userCode)
                                                                                        ->update(['correct_answer' => $orgResult->correct_answer,
                                                                                                    'time_taken' => $orgResult->time_taken, 'updated_at' => $dateTime ]);

                    if($updateStatus) {
                        return response()->json(['Status' => true, 'Message' => 'success'], 200);
                    }

                     return response()->json(['Status' => false, 'Message' => 'Failure'], 200);

                }
                break;
            
            default:
                return "No Results Found...";
                break;
        }

        return "No Results Found...";
    }
}