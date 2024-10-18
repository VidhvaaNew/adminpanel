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

use DB;
use Session;


class ScheduleRegUserController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$categories  = new ExamCategory($ob->db);
    	$exams       = new Exam($ob->db);

        $examCategory = $categories->get();
        $subCategory  = $exams->get();

    	return view('aspirant.schedule.reg_user.view_one',  ['role' => $ob, 'v' => '3', 'pageName' => 'Schedule Exams', 'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function viewUser(Request $request)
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
       

        $query = "SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, a.user_reg_no, b.created_at
                            FROM admin_development.user_free_registration_details as b
                            LEFT JOIN user_details as a on a.user_code = b.user_code
                            WHERE b.exam_code = '".$examCode."' order by b.created_at ASC";


        $query1 = "SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district,
                                a.user_state, a.user_mpin, b.created_at
                               FROM admin_development.user_registration_details as b
                              left join user_details as a on a.user_code = b.user_code
                             
                              where b.exam_code = '".$examCode."' order by b.created_at ASC";

        

        $examResults = DB::connection($ob->db)->select($query);


        $paidUserList = DB::connection($ob->db)->select($query1);

        $guestCount = count($examResults);
        $paidCount  = count($paidUserList);
        $totalCount = floatval($guestCount) + floatval($paidCount);



        return view('aspirant.schedule.reg_user.view_two',  ['role' => $ob, 'v' => '3', 'pageName' => 'Schedule Exams Result', 
                                                            'planCode' => $planCode, 'examName' => $examName, 'examCode' => $examCode,
                                                            'usersCount' => $totalCount,
                                                            'examDate' => $examDate, 'examUsers' => $examResults, 'paidUsers' => $paidUserList]);
    }

    public function getChartUserData(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $examId   = trim($request->exam_code);

        $planCode = base64_decode($planCode);
        $examId   = base64_decode($examId);

        $exams     = new PlanScheduleExam($ob->db);
        $results   = new ScheduleExamResult($ob->db);
        $examCodes = $exams->where('plan_code', $planCode)->where('schedule_exam_code', $examId)->first();

        if(!$examCodes){
            return "No Record Found..";
        }

        $examCode     = $examCodes->schedule_exam_code;
        $examDate     = $examCodes->exam_date;
        $examTime     = $examCodes->exam_time;
        $examDateTime = $examDate." ".$examTime;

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
}