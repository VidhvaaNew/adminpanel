<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class PlanRegisterUserController extends Controller
{
    public function __construct() {
        //$this->middleware('validAspirant');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

        return view('aspirant.plan.reg_user.view_one',  ['role' => $ob, 'v' => '7', 'pageName' => 'Exam Registered Users', 'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function viewUser(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $examId   = trim($request->exam_date);
        $examType = trim($request->exam_type);

        $examCode     = "";
        $examName     = "";
        $examDate     = "";
        $examTime     = "";
        $examDateTime = "";
        $examResults  = array();
        $guestCount   = 0;

        if($examType == "Schedule")
        {
            $examCodes = DB::connection($ob->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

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
            $examCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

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
            $examCodes = DB::connection($ob->db)->table('plan_model_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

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
            $examCodes = DB::connection($ob->db)->table('plan_daily_tasks')->where('plan_code', $planCode)->where('id', $examId)->first();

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
                            FROM admin_development.user_free_registration_details as b
                            LEFT JOIN user_details as a on a.user_code = b.user_code
                            WHERE b.exam_code = '".$examCode."' order by b.created_at ASC";

            $examResults = DB::connection($ob->db)->select($query);
            $guestCount = count($examResults);
        }


        $query1 = "SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, a.user_mpin, b.created_at
                        FROM admin_development.user_registration_details as b
                        LEFT JOIN admin_development.user_details as a on a.user_code = b.user_code
                        WHERE b.exam_code = '".$examCode."' and plan_code ='".$planCode."' 
                        ORDER BY b.created_at ASC";

        $paidUserList = DB::connection($ob->db)->select($query1);
        
        $paidCount  = count($paidUserList);
        $totalCount = floatval($guestCount) + floatval($paidCount);

        return view('aspirant.plan.reg_user.view_two',  ['role' => $ob, 'v' => '7', 'pageName' => 'Exam Registered Users List', 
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
    
        $result    = [];
        $dates     = [];
        $arr       = [];
        $k         = 0;

        //echo $examDateTime."\n";


        $examUsers = DB::connection($ob->db)->select("SELECT created_at FROM user_free_registration_details 
                                            WHERE exam_code ='".$examCode."' order by created_at ASC");
        $paidUsers = DB::connection($ob->db)->select("SELECT created_at FROM user_registration_details 
                                            WHERE exam_code ='".$examCode."' order by created_at ASC");

        $dateLastThirty = date('Y-m-d H:i:s', strtotime($examDateTime.' - 30 minute'));
        $everyMinute = $dateLastThirty."\n";
         
        for($i = 1; $i <= 30; $i++)
        {
            if($i == 1) {
             $everyMinute = date('Y-m-d H:i', strtotime($dateLastThirty.' +  1 minute'));
            }
            else {
             $everyMinute = date('Y-m-d H:i', strtotime($everyMinute.' +  1 minute'));
            }

            $minute   = $everyMinute = date('H:i', strtotime($everyMinute));
            $dateFrom = $everyMinute.":00";
            $dateTo   = $everyMinute.":59";
            $count    = 0;

            foreach($examUsers as $user)
            {
                $tempDate = $user->created_at;

                if (strtotime($tempDate) >= strtotime($dateFrom)  && strtotime($tempDate) <= strtotime($dateTo) ) {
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

            $minute   = $everyMinute = date('H:i', strtotime($everyMinute));
            $dateFrom = $everyMinute.":00";
            $dateTo   = $everyMinute.":59";
            $count    = 0;

            foreach($paidUsers as $user)
            {
                $tempDate = $user->created_at;
                if (strtotime($tempDate) >= strtotime($dateFrom)  && strtotime($tempDate) <= strtotime($dateTo) ) {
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

        return view('aspirant.plan.not_reg_user.view_one',  ['role' => $ob, 'v' => '7', 'pageName' => 'Exam Not Registered Users', 
            'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function notRegisterTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $examId   = trim($request->exam_date);
        $examType = trim($request->exam_type);

        $examCode     = "";
        $examName     = "";
        $examDate     = "";
        $examTime     = "";
        $examDateTime = "";
        $examResults  = array();
        $guestCount   = 0;

        if($examType == "Schedule")
        {
            $examCodes = DB::connection($ob->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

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
            $examCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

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
            $examCodes = DB::connection($ob->db)->table('plan_model_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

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
            $examCodes = DB::connection($ob->db)->table('plan_daily_tasks')->where('plan_code', $planCode)->where('id', $examId)->first();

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

    public function downloadNotExcel(Request $request, $planCode, $examCode, $examType)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = base64_decode($planCode);
        $examCode = base64_decode($examCode);
        $examType = base64_decode($examType);
        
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

        $filename = $planCode."_".$examCode."_Not_Registered_Users.xls";
        header('Content-type: application/ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename='.$filename);
        
        //echo $contents;

        $contents = "No \t Code \t Name \t Mobile \t Email \t District \t State \t  M-Pin \t Register No \t \n";
        $j = 1;
        foreach ($paidUserList as $user) 
        {

            $contents .= "".$j." \t ";
            $contents .= "".$user->user_code." \t ";
            $contents .= "".$user->user_name." \t ";
            $contents .= "".$user->user_mobile." \t ";
            $contents .= "".$user->user_email." \t ";
            $contents .= "".$user->user_district." \t ";
            $contents .= "".$user->user_state." \t ";
            $contents .= "".$user->user_mpin." \t ";
            $contents .= "".$user->register_no." \t ";
            $contents .= " \n";

            $j++;
        }

        echo $contents;

    }


    public function notRegisterIndOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = "PLA202410D95";
        $examId   = "99";
        $examType = "online";

        $examCode     = "";
        $examName     = "";
        $examDate     = "";
        $examTime     = "";
        $examDateTime = "";
        $examResults  = array();
        $guestCount   = 0;

        $examCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

       
        if(!$examCodes){
            return "No Record Found..";
        }

        $examCode     = $examCodes->online_exam_code;
        $examName     = $examCodes->exam_name;
        $examDate     = $examCodes->exam_date;
        $examTime     = $examCodes->exam_time;
        $examDateTime = $examDate." ".$examTime;

        
        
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
                                c.plan_code = '".$planCode."' AND c.exam_code = '".$examCode."') 

                    order by a.id limit 200";

        $paidUserList = DB::connection($ob->db)->select($query);
        $paidCount    = count($paidUserList);
        $totalCount   = floatval($paidCount);

        return view('aspirant.plan.not_reg_user.view_two',  ['role' => $ob, 'v' => '7', 'pageName' => 'Exam Registered Users List', 
                                                            'planCode' => $planCode, 'examName' => $examName, 'examCode' => $examCode,
                                                            'usersCount' => $totalCount, 'examType' => $examType,
                                                            'examDate' => $examDate, 'paidUsers' => $paidUserList]);
    }

    public function notRegisterIndTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = "PLA202410D95";
        $examId   = "99";
        $examType = "online";

        $examCode     = "";
        $examName     = "";
        $examDate     = "";
        $examTime     = "";
        $examDateTime = "";
        $examResults  = array();
        $guestCount   = 0;

        $examCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

        if(!$examCodes){
            return "No Record Found..";
        }

        $examCode     = $examCodes->online_exam_code;
        $examName     = $examCodes->exam_name;
        $examDate     = $examCodes->exam_date;
        $examTime     = $examCodes->exam_time;
        $examDateTime = $examDate." ".$examTime;

        
        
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
                                c.plan_code = '".$planCode."' AND c.exam_code = '".$examCode."') 

                    order by a.id limit 200 offset 200";

        $paidUserList = DB::connection($ob->db)->select($query);
        $paidCount    = count($paidUserList);
        $totalCount   = floatval($paidCount);

        return view('aspirant.plan.not_reg_user.view_two',  ['role' => $ob, 'v' => '7', 'pageName' => 'Exam Registered Users List', 
                                                            'planCode' => $planCode, 'examName' => $examName, 'examCode' => $examCode,
                                                            'usersCount' => $totalCount, 'examType' => $examType,
                                                            'examDate' => $examDate, 'paidUsers' => $paidUserList]);
    }

    public function notRegisterIndThree(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = "PLA202410D95";
        $examId   = "99";
        $examType = "online";

        $examCode     = "";
        $examName     = "";
        $examDate     = "";
        $examTime     = "";
        $examDateTime = "";
        $examResults  = array();
        $guestCount   = 0;

        $examCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

        if(!$examCodes){
            return "No Record Found..";
        }

        $examCode     = $examCodes->online_exam_code;
        $examName     = $examCodes->exam_name;
        $examDate     = $examCodes->exam_date;
        $examTime     = $examCodes->exam_time;
        $examDateTime = $examDate." ".$examTime;

        
        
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
                                c.plan_code = '".$planCode."' AND c.exam_code = '".$examCode."') 

                    order by a.id limit 200 offset 400";

        $paidUserList = DB::connection($ob->db)->select($query);
        $paidCount    = count($paidUserList);
        $totalCount   = floatval($paidCount);

        return view('aspirant.plan.not_reg_user.view_two',  ['role' => $ob, 'v' => '7', 'pageName' => 'Exam Registered Users List', 
                                                            'planCode' => $planCode, 'examName' => $examName, 'examCode' => $examCode,
                                                            'usersCount' => $totalCount, 'examType' => $examType,
                                                            'examDate' => $examDate, 'paidUsers' => $paidUserList]);
    }

    public function notRegisterIndFour(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = "PLA202410D95";
        $examId   = "99";
        $examType = "online";

        $examCode     = "";
        $examName     = "";
        $examDate     = "";
        $examTime     = "";
        $examDateTime = "";
        $examResults  = array();
        $guestCount   = 0;

        $examCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

        if(!$examCodes){
            return "No Record Found..";
        }

        $examCode     = $examCodes->online_exam_code;
        $examName     = $examCodes->exam_name;
        $examDate     = $examCodes->exam_date;
        $examTime     = $examCodes->exam_time;
        $examDateTime = $examDate." ".$examTime;

        
        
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
                                c.plan_code = '".$planCode."' AND c.exam_code = '".$examCode."') 

                    order by a.id limit 200 offset 600";

        $paidUserList = DB::connection($ob->db)->select($query);
        $paidCount    = count($paidUserList);
        $totalCount   = floatval($paidCount);

        return view('aspirant.plan.not_reg_user.view_two',  ['role' => $ob, 'v' => '7', 'pageName' => 'Exam Registered Users List', 
                                                            'planCode' => $planCode, 'examName' => $examName, 'examCode' => $examCode,
                                                            'usersCount' => $totalCount, 'examType' => $examType,
                                                            'examDate' => $examDate, 'paidUsers' => $paidUserList]);
    }

    public function notRegisterIndFive(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = "PLA202410D95";
        $examId   = "99";
        $examType = "online";

        $examCode     = "";
        $examName     = "";
        $examDate     = "";
        $examTime     = "";
        $examDateTime = "";
        $examResults  = array();
        $guestCount   = 0;

        $examCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

        if(!$examCodes){
            return "No Record Found..";
        }

        $examCode     = $examCodes->online_exam_code;
        $examName     = $examCodes->exam_name;
        $examDate     = $examCodes->exam_date;
        $examTime     = $examCodes->exam_time;
        $examDateTime = $examDate." ".$examTime;

        
        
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
                                c.plan_code = '".$planCode."' AND c.exam_code = '".$examCode."') 

                    order by a.id limit 200 offset 800";

        $paidUserList = DB::connection($ob->db)->select($query);
        $paidCount    = count($paidUserList);
        $totalCount   = floatval($paidCount);

        return view('aspirant.plan.not_reg_user.view_two',  ['role' => $ob, 'v' => '7', 'pageName' => 'Exam Registered Users List', 
                                                            'planCode' => $planCode, 'examName' => $examName, 'examCode' => $examCode,
                                                            'usersCount' => $totalCount, 'examType' => $examType,
                                                            'examDate' => $examDate, 'paidUsers' => $paidUserList]);
    }

    public function notRegisterIndSix(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = "PLA202410D95";
        $examId   = "99";
        $examType = "online";

        $examCode     = "";
        $examName     = "";
        $examDate     = "";
        $examTime     = "";
        $examDateTime = "";
        $examResults  = array();
        $guestCount   = 0;

        $examCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

        if(!$examCodes){
            return "No Record Found..";
        }

        $examCode     = $examCodes->online_exam_code;
        $examName     = $examCodes->exam_name;
        $examDate     = $examCodes->exam_date;
        $examTime     = $examCodes->exam_time;
        $examDateTime = $examDate." ".$examTime;

        
        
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
                                c.plan_code = '".$planCode."' AND c.exam_code = '".$examCode."') 

                    order by a.id limit 200 offset 1000";

        $paidUserList = DB::connection($ob->db)->select($query);
        $paidCount    = count($paidUserList);
        $totalCount   = floatval($paidCount);

        return view('aspirant.plan.not_reg_user.view_two',  ['role' => $ob, 'v' => '7', 'pageName' => 'Exam Registered Users List', 
                                                            'planCode' => $planCode, 'examName' => $examName, 'examCode' => $examCode,
                                                            'usersCount' => $totalCount, 'examType' => $examType,
                                                            'examDate' => $examDate, 'paidUsers' => $paidUserList]);
    }

    public function notRegisterIndSeven(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = "PLA202410D95";
        $examId   = "99";
        $examType = "online";

        $examCode     = "";
        $examName     = "";
        $examDate     = "";
        $examTime     = "";
        $examDateTime = "";
        $examResults  = array();
        $guestCount   = 0;

        $examCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

        if(!$examCodes){
            return "No Record Found..";
        }

        $examCode     = $examCodes->online_exam_code;
        $examName     = $examCodes->exam_name;
        $examDate     = $examCodes->exam_date;
        $examTime     = $examCodes->exam_time;
        $examDateTime = $examDate." ".$examTime;

        
        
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
                                c.plan_code = '".$planCode."' AND c.exam_code = '".$examCode."') 

                    order by a.id limit 200 offset 1200";

        $paidUserList = DB::connection($ob->db)->select($query);
        $paidCount    = count($paidUserList);
        $totalCount   = floatval($paidCount);

        return view('aspirant.plan.not_reg_user.view_two',  ['role' => $ob, 'v' => '7', 'pageName' => 'Exam Registered Users List', 
                                                            'planCode' => $planCode, 'examName' => $examName, 'examCode' => $examCode,
                                                            'usersCount' => $totalCount, 'examType' => $examType,
                                                            'examDate' => $examDate, 'paidUsers' => $paidUserList]);
    }

    public function notRegisterIndEight(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = "PLA202410D95";
        $examId   = "99";
        $examType = "online";

        $examCode     = "";
        $examName     = "";
        $examDate     = "";
        $examTime     = "";
        $examDateTime = "";
        $examResults  = array();
        $guestCount   = 0;

        $examCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

        if(!$examCodes){
            return "No Record Found..";
        }

        $examCode     = $examCodes->online_exam_code;
        $examName     = $examCodes->exam_name;
        $examDate     = $examCodes->exam_date;
        $examTime     = $examCodes->exam_time;
        $examDateTime = $examDate." ".$examTime;

        
        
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
                        -- a.id between 29378 AND 29879 and
                        a.plan_code = '".$planCode."'
                            AND a.user_code NOT IN (SELECT 
                                c.user_code
                            FROM
                                user_registration_details as c
                            WHERE
                                c.plan_code = '".$planCode."' AND c.exam_code = '".$examCode."') 

                    order by a.id limit 200 offset 1400";

        $paidUserList = DB::connection($ob->db)->select($query);
        $paidCount    = count($paidUserList);
        $totalCount   = floatval($paidCount);

        return view('aspirant.plan.not_reg_user.view_two',  ['role' => $ob, 'v' => '7', 'pageName' => 'Exam Registered Users List', 
                                                            'planCode' => $planCode, 'examName' => $examName, 'examCode' => $examCode,
                                                            'usersCount' => $totalCount, 'examType' => $examType,
                                                            'examDate' => $examDate, 'paidUsers' => $paidUserList]);
    }

    public function notRegisterIndNine(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = "PLA202410D95";
        $examId   = "99";
        $examType = "online";

        $examCode     = "";
        $examName     = "";
        $examDate     = "";
        $examTime     = "";
        $examDateTime = "";
        $examResults  = array();
        $guestCount   = 0;

        $examCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

        if(!$examCodes){
            return "No Record Found..";
        }

        $examCode     = $examCodes->online_exam_code;
        $examName     = $examCodes->exam_name;
        $examDate     = $examCodes->exam_date;
        $examTime     = $examCodes->exam_time;
        $examDateTime = $examDate." ".$examTime;

        
        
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
                        -- a.id between 29879 AND 30219 and
                        a.plan_code = '".$planCode."'
                            AND a.user_code NOT IN (SELECT 
                                c.user_code
                            FROM
                                user_registration_details as c
                            WHERE
                                c.plan_code = '".$planCode."' AND c.exam_code = '".$examCode."') 

                    order by a.id limit 200 offset 1600";

        $paidUserList = DB::connection($ob->db)->select($query);
        $paidCount    = count($paidUserList);
        $totalCount   = floatval($paidCount);

        return view('aspirant.plan.not_reg_user.view_two',  ['role' => $ob, 'v' => '7', 'pageName' => 'Exam Registered Users List', 
                                                            'planCode' => $planCode, 'examName' => $examName, 'examCode' => $examCode,
                                                            'usersCount' => $totalCount, 'examType' => $examType,
                                                            'examDate' => $examDate, 'paidUsers' => $paidUserList]);
    }

    public function notRegisterIndTen(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = "PLA202410D95";
        $examId   = "99";
        $examType = "online";

        $examCode     = "";
        $examName     = "";
        $examDate     = "";
        $examTime     = "";
        $examDateTime = "";
        $examResults  = array();
        $guestCount   = 0;

        $examCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

        if(!$examCodes){
            return "No Record Found..";
        }

        $examCode     = $examCodes->online_exam_code;
        $examName     = $examCodes->exam_name;
        $examDate     = $examCodes->exam_date;
        $examTime     = $examCodes->exam_time;
        $examDateTime = $examDate." ".$examTime;

        
        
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
                        a.id > 30219 AND 
                        a.plan_code = '".$planCode."'
                            AND a.user_code NOT IN (SELECT 
                                c.user_code
                            FROM
                                user_registration_details as c
                            WHERE
                                c.plan_code = '".$planCode."' AND c.exam_code = '".$examCode."') 

                    order by a.id limit 200 offset 1800";

        $paidUserList = DB::connection($ob->db)->select($query);
        $paidCount    = count($paidUserList);
        $totalCount   = floatval($paidCount);

        return view('aspirant.plan.not_reg_user.view_two',  ['role' => $ob, 'v' => '7', 'pageName' => 'Exam Registered Users List', 
                                                            'planCode' => $planCode, 'examName' => $examName, 'examCode' => $examCode,
                                                            'usersCount' => $totalCount, 'examType' => $examType,
                                                            'examDate' => $examDate, 'paidUsers' => $paidUserList]);
    }


}