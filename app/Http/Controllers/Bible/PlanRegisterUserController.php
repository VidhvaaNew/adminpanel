<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\ScheduleExam;
use App\Models\Aspirant\Staging\ScheduleExamQuestion;
use App\Models\Aspirant\Staging\ScheduleExamResult;

use App\Models\Aspirant\Staging\ModelExam;
use App\Models\Aspirant\Staging\ModelExamQuestion;
use App\Models\Aspirant\Staging\ModelExamResult;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;
use App\Models\Aspirant\Staging\PlanScheduleExam;
use App\Models\Aspirant\Staging\PlanModelExam;
use App\Models\Aspirant\Staging\PlanOnlineExam;
use App\Models\Aspirant\Staging\PlanDailyTask;

use DB;
use Session;


class PlanRegisterUserController extends Controller
{
     private $db = "prayer-db";
    public function __construct()
    {
        $this->middleware('validBible');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $examCategory = DB::connection($this->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($this->db)->table('exams')->get();

        return view('bible.plan.reg_user.view_one',  ['role' => $ob, 'v' => '7', 'pageName' => 'Exam Registered Users', 
                                                'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function viewUser(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $examId   = trim($request->exam_date);
        $examType = trim($request->exam_type);
        $examCode = "";
        $examName = "";
        $examDate = "";
        
        $examCodes = DB::connection($this->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)->first();
        if(!empty($examCodes)){
            $examCode = $examCodes->online_exam_code;
            $examName = $examCodes->exam_name;
            $examDate = $examCodes->exam_date;
        }
        else{
            $examCodes1 = DB::connection($this->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->where('id', $examId)->first();
            if(!empty($examCodes1)){
                $examCode = $examCodes1->schedule_exam_code;
                $examName = $examCodes1->exam_name;
                $examDate = $examCodes1->exam_date;
            }
        }

        if($examCode == ""){
            return "No Record Found..";
        }

        $query = "SELECT user_code, user_name, user_mobile, user_district, user_state, user_mpin, ln_code
                            FROM prayer_development.user_details 
                            WHERE user_code in (SELECT distinct(user_code) FROM prayer_development.log_details 
                            where log_type = 'QUESTIONS' AND log_data = '".$planCode ."-". $examCode ."-LN01' order by created_at DESC) ";

        //echo $query;

        $regUserDetails = DB::connection($this->db)->select($query);
        $paidUserList   = array();
        foreach($regUserDetails as $reg) {

            $obj = array_column($paidUserList, null, 'uC')[$reg->user_code] ?? false;
            if($obj != false){
                continue;
            }

            array_push($paidUserList, ['uC' => $reg->user_code, 'uM' => $reg->user_mobile, 'uD' => $reg->user_district, 'uN' => $reg->user_name,
                                        'uS' => $reg->user_state, 'uReg' => $reg->user_mpin, 'uL' => $reg->ln_code]);
        }
        
        $paidCount  = count($paidUserList);
        $totalCount = floatval($paidCount);

        return view('bible.plan.reg_user.view_two',  ['role' => $ob, 'v' => '7', 'pageName' => 'Exam Registered Users List', 
                                                            'planCode' => $planCode, 'examName' => $examName, 'examCode' => $examCode,
                                                            'usersCount' => $totalCount, 'examType' => $examType,
                                                            'examDate' => $examDate, 'paidUsers' => $paidUserList]);
    }

    public function getChartUserData(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $examCode = trim($request->exam_code);

        $planCode = base64_decode($planCode);
        $examCode = base64_decode($examCode);
        
        $dates     = [];
        $arr       = [];
        $k         = 0;

        $paidUsers = DB::connection($ob->db)->select("SELECT created_at FROM prayer_development.log_details 
                                                                b.log_type = 'QUESTIONS'  AND b.log_data = '".$planCode ."-". $examCode ."'
                                                                order by created_at ASC");

        $dateLastThirty = date('Y-m-d H:i:s', strtotime($examDateTime.' - 30 minute'));
     
        $everyMinute = $dateLastThirty."\n";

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

        $categories  = new ExamCategory($ob->db);
        $exams       = new Exam($ob->db);

        $examCategory = $categories->get();
        $subCategory  = $exams->get();

        return view('aspirant.plan.not_reg_user.view_one',  ['role' => $ob, 'v' => '7', 'pageName' => 'Exam Not Registered Users', 
            'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function notRegisterTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $examId   = trim($request->exam_date);
        $examType = trim($request->exam_type);

        $scheduleexams = new PlanScheduleExam($ob->db);
        $onlineexams   = new PlanOnlineExam($ob->db);
        $dailytasks    = new PlanDailyTask($ob->db);
        $modelexams    = new PlanModelExam($ob->db);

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

        return view('aspirant.plan.not_reg_user.view_two',  ['role' => $ob, 'v' => '7', 'pageName' => 'Exam Registered Users List', 
                                                            'planCode' => $planCode, 'examName' => $examName, 'examCode' => $examCode,
                                                            'usersCount' => $totalCount, 'examType' => $examType,
                                                            'examDate' => $examDate, 'paidUsers' => $paidUserList]);
    }
}