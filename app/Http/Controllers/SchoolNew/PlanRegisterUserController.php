<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\SchoolV2\ScheduleExam;
use App\Models\SchoolV2\ScheduleExamQuestion;
use App\Models\SchoolV2\ScheduleExamResult;

use App\Models\SchoolV2\ModelExam;
use App\Models\SchoolV2\ModelExamQuestion;
use App\Models\SchoolV2\ModelExamResult;

use App\Models\SchoolV2\Exam;
use App\Models\SchoolV2\ExamCategory;
use App\Models\SchoolV2\PlanDetail;
use App\Models\SchoolV2\PlanExamDetail;
use App\Models\SchoolV2\PlanScheduleExam;
use App\Models\SchoolV2\PlanModelExam;
use App\Models\SchoolV2\PlanOnlineExam;
use App\Models\SchoolV2\PlanDailyTask;

use DB;
use Session;


class PlanRegisterUserController extends Controller
{
    public function __construct()
    {
        $this->middleware('validSchoolV2');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

        return view('newschool.plan.reg_user.view_one',  ['role' => $ob, 'v' => '5', 'pageName' => 'Exam Registered Users', 'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function viewUser(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $examId   = trim($request->exam_date);
        $examType = trim($request->exam_type);

        $scheduleexams = DB::connection($ob->db)->table('plan_schedule_exams');
        $onlineexams  = DB::connection($ob->db)->table('plan_online_exams');
        $dailytasks  = DB::connection($ob->db)->table('plan_daily_tasks');
        $modelexams  = DB::connection($ob->db)->table('plan_model_exams');

        $examCode     = "";
        $examName     = "";
        $examDate     = "";
        $examTime     = "";
        $examDateTime = "";
        $examResults  = array();
        $guestCount   = 0;

        if($examType == "Schedule")
        {
            $examCodes = $scheduleexams->where('plan_code', $planCode)->where('id', $examId)->first();

            if(!$examCodes){
                return "No Record Found..";
            }

            $examCode     = $examCodes->schedule_exam_code;
            $examName     = $examCodes->exam_name;
            $examDate     = $examCodes->exam_date;
            $examTime     = $examCodes->exam_time;
            $examDateTime = $examDate." ".$examTime;
        }
        else if($examType == "Online")
        {
            $examCodes = $onlineexams->where('plan_code', $planCode)->where('id', $examId)->first();

            if(!$examCodes){
                return "No Record Found..";
            }

            $examCode     = $examCodes->online_exam_code;
            $examName     = $examCodes->exam_name;
            $examDate     = $examCodes->exam_date;
            $examTime     = $examCodes->exam_time;
            $examDateTime = $examDate." ".$examTime;
        }
        else if($examType == "Model Exam")
        {
            $examCodes = $modelexams->where('plan_code', $planCode)->where('id', $examId)->first();

            if(!$examCodes){
                return "No Record Found..";
            }

            $examCode     = $examCodes->model_exam_code;
            $examName     = $examCodes->exam_name;
            $examDate     = $examCodes->exam_date;
            $examTime     = $examCodes->exam_time;
            $examDateTime = $examDate." ".$examTime;
        }
        else if($examType == "DailyTask")
        {
            $examCodes = $dailytasks->where('plan_code', $planCode)->where('id', $examId)->first();

            if(!$examCodes){
                return "No Record Found..";
            }

            $examCode     = $examCodes->daily_task_code;
            $examName     = $examCodes->exam_name;
            $examDate     = $examCodes->exam_date;
            $examTime     = $examCodes->exam_time;
            $examDateTime = $examDate." ".$examTime;
        }
        
        if($examType == "Schedule")
        {
            $query = "SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, a.user_reg_no, b.created_at
                            FROM classmate_development.user_free_registration_details as b
                            LEFT JOIN user_details as a on a.user_code = b.user_code
                            WHERE b.exam_code = '".$examCode."' order by b.created_at ASC";

            $examResults = DB::connection($ob->db)->select($query);
            $guestCount = count($examResults);
        }


        $query1 = "SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, a.user_mpin, b.created_at
                        FROM classmate_development.user_registration_details as b
                        LEFT JOIN classmate_development.user_details as a on a.user_code = b.user_code
                        WHERE b.exam_code = '".$examCode."' and plan_code ='".$planCode."' 
                        ORDER BY b.created_at ASC";

        $paidUserList = DB::connection($ob->db)->select($query1);
        
        $paidCount  = count($paidUserList);
        $totalCount = floatval($guestCount) + floatval($paidCount);

        return view('newschool.plan.reg_user.view_two',  ['role' => $ob, 'v' => '5', 'pageName' => 'Exam Registered Users List', 
                                                            'planCode' => $planCode, 'examName' => $examName, 'examCode' => $examCode,
                                                            'usersCount' => $totalCount, 'examType' => $examType,
                                                            'examDate' => $examDate, 'examUsers' => $examResults, 'paidUsers' => $paidUserList]);
    }

    public function getChartUserData(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $examCode = trim($request->exam_code);

        $planCode = base64_decode($planCode);
        $examCode = base64_decode($examCode);

        $exams     = new PlanScheduleExam($ob->db);
        $results   = new ScheduleExamResult($ob->db);
        /*$examCodes = $exams->where('plan_code', $planCode)->where('schedule_exam_code', $examId)->first();

        if(!$examCodes){
            return "No Record Found..";
        }

        $examCode     = $examCodes->schedule_exam_code;
        $examDate     = $examCodes->exam_date;
        $examTime     = $examCodes->exam_time;
        $examDateTime = $examDate." ".$examTime;*/

        $result    = [];
        $dates     = [];
        $arr       = [];
        $k         = 0;

        //echo $examDateTime."\n";


        $examUsers = DB::connection($ob->db)->select("SELECT created_at FROM user_free_registration_details WHERE exam_code ='".$examCode."' order by created_at ASC");

        $paidUsers = DB::connection($ob->db)->select("SELECT created_at FROM user_registration_details WHERE exam_code ='".$examCode."' order by created_at ASC");

        $dateLastThirty = date('Y-m-d H:i:s', strtotime($examDateTime.' - 30 minute'));
     
        $everyMinute = $dateLastThirty."\n";

        //echo $dateLastThirty."\n";
         
        for($i = 1; $i <= 30; $i++)
        {
            if($i == 1) {
             $everyMinute = date('Y-m-d H:i', strtotime($dateLastThirty.' +  1 minute'));
            }
            else {
             $everyMinute = date('Y-m-d H:i', strtotime($everyMinute.' +  1 minute'));
            }

            $minute = $everyMinute = date('H:i', strtotime($everyMinute));

            $dateFrom = $everyMinute.":00";
            $dateTo   = $everyMinute.":59";
            $count    = 0;

            //echo $dateFrom."---".$dateTo."\n";

            foreach($examUsers as $user)
            {
                $tempDate = $user->created_at;

                if (strtotime($tempDate) >= strtotime($dateFrom)  && strtotime($tempDate) <= strtotime($dateTo) )
                {
                    $count++;
                }
            }

            $result[$k] = $count;
            $dates[$k]  = $minute;
            $k++;
        }

        $k = 0;
        for($i = 1; $i <= 30; $i++)
        {
            if($i == 1) {
             $everyMinute = date('Y-m-d H:i', strtotime($dateLastThirty.' +  1 minute'));
            }
            else {
             $everyMinute = date('Y-m-d H:i', strtotime($everyMinute.' +  1 minute'));
            }

            $minute = $everyMinute = date('H:i', strtotime($everyMinute));

            $dateFrom = $everyMinute.":00";
            $dateTo   = $everyMinute.":59";
            $count    = 0;

            

            foreach($paidUsers as $user)
            {
                $tempDate = $user->created_at;

                if (strtotime($tempDate) >= strtotime($dateFrom)  && strtotime($tempDate) <= strtotime($dateTo) )
                {
                    $count++;
                }
            }

            $result1[$k] = $count;
            $k++;
        }

        $arr[0] = $result;
        $arr[1] = $dates;
        $arr[2] = $result1;

        return response()->json($arr, 200);

    }

    public function notRegisterOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

        return view('newschool.plan.not_reg_user.view_one',  ['role' => $ob, 'v' => '5', 'pageName' => 'Exam Not Registered Users', 
            'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function notRegisterTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $examId   = trim($request->exam_date);
        $examType = trim($request->exam_type);

        $scheduleexams = DB::connection($ob->db)->table('plan_schedule_exams');
        $onlineexams   = DB::connection($ob->db)->table('plan_online_exams');
        $dailytasks    = DB::connection($ob->db)->table('plan_daily_tasks');
        $modelexams    = DB::connection($ob->db)->table('plan_model_exams');

        $subCategory  = 

        $examCode     = "";
        $examName     = "";
        $examDate     = "";
        $examTime     = "";
        $examDateTime = "";
        $examResults  = array();
        $guestCount   = 0;

        if($examType == "Schedule")
        {
            $examCodes = $scheduleexams->where('plan_code', $planCode)->where('id', $examId)->first();

            if(!$examCodes){
                return "No Record Found..";
            }

            $examCode     = $examCodes->schedule_exam_code;
            $examName     = $examCodes->exam_name;
            $examDate     = $examCodes->exam_date;
            $examTime     = $examCodes->exam_time;
            $examDateTime = $examDate." ".$examTime;
        }
        else if($examType == "Online")
        {
            $examCodes = $onlineexams->where('plan_code', $planCode)->where('id', $examId)->first();

            if(!$examCodes){
                return "No Record Found..";
            }

            $examCode     = $examCodes->online_exam_code;
            $examName     = $examCodes->exam_name;
            $examDate     = $examCodes->exam_date;
            $examTime     = $examCodes->exam_time;
            $examDateTime = $examDate." ".$examTime;
        }
        else if($examType == "Model Exam")
        {
            $examCodes = $modelexams->where('plan_code', $planCode)->where('id', $examId)->first();

            if(!$examCodes){
                return "No Record Found..";
            }

            $examCode     = $examCodes->model_exam_code;
            $examName     = $examCodes->exam_name;
            $examDate     = $examCodes->exam_date;
            $examTime     = $examCodes->exam_time;
            $examDateTime = $examDate." ".$examTime;
        }
        else if($examType == "DailyTask")
        {
            $examCodes = $dailytasks->where('plan_code', $planCode)->where('id', $examId)->first();

            if(!$examCodes){
                return "No Record Found..";
            }

            $examCode     = $examCodes->daily_task_code;
            $examName     = $examCodes->exam_name;
            $examDate     = $examCodes->exam_date;
            $examTime     = $examCodes->exam_time;
            $examDateTime = $examDate." ".$examTime;
        }
        
        $query = "SELECT 
                        b.user_code,
                        b.user_name,
                        b.user_mobile,
                        b.user_email,
                        b.user_district, 
                        b.user_state, 
                        b.user_mpin,
                        a.register_no
                    FROM
                        admin_development.user_payment_details as a
                        left join user_details as b on b.user_code = a.user_code
                    WHERE
                        a.plan_code = '".$planCode."'
                            AND a.user_code NOT IN (SELECT 
                                c.user_code
                            FROM
                                user_registration_details as c
                            WHERE
                                c.plan_code = '".$planCode."' AND c.exam_code = '".$examCode."')";

        $paidUserList = DB::connection($ob->db)->select($query);
        $paidCount    = count($paidUserList);
        $totalCount   = floatval($paidCount);

        return view('newschool.plan.not_reg_user.view_two',  ['role' => $ob, 'v' => '5', 'pageName' => 'Exam Registered Users List', 
                                                            'planCode' => $planCode, 'examName' => $examName, 'examCode' => $examCode,
                                                            'usersCount' => $totalCount, 'examType' => $examType,
                                                            'examDate' => $examDate, 'paidUsers' => $paidUserList]);
    }
}