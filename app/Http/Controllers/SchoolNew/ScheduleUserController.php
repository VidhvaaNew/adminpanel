<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\SchoolV2\UserDetail;
use App\Models\SchoolV2\UserPaymentDetail;
use App\Models\SchoolV2\UserPlanDetail;
use App\Models\SchoolV2\FreeUserExamDetail;

use App\Models\SchoolV2\PlanDetail;
use App\Models\SchoolV2\PlanScheduleExam;
use App\Models\SchoolV2\ScheduleExamResult;

use DB;

use Session;


class ScheduleUserController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchoolV2');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	return view('newschool.schedule.user.view_one',  ['role' => $ob, 'v' => '5', 'pageName' => 'Scheduled User']);
    }

    public function changeDateView(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $userMobile = trim($request->user_mobile);
        $userCode   = "";
        $regDate    = "";
        $userType   = "Old User";
        $examDates  = [];
        $str        = "";


        $users       = DB::connection($ob->db)->table('user_details');
        $freeUsers   = DB::connection($ob->db)->table('free_user_exam_details');
        $plans       = DB::connection($ob->db)->table('plan_details');
        $planexams   = DB::connection($ob->db)->table('plan_schedule_exams');
        $results     = DB::connection($ob->db)->table('schedule_exam_results');


        $userDetail = $users->where('user_mobile', $userMobile)->first();

        if($userDetail) 
        {
            $userCode = $userDetail->user_code;

            $freeUserDetail = $freeUsers->where('user_code', $userCode)->first();

            if($freeUserDetail)
            {
                $regDate  = $freeUserDetail->registered_date;
                $userType = "Current User";
            }

        }
        else
        {
            return redirect()->back()->with('result', [ 'output' => false, 'msg' => "Error! App is not Installed..."]);
        }

        $planDetail = $plans->where('schedule_exam_status', '1')->where('plan_status', '2')->get();

        foreach($planDetail as $plan)
        {
            $scheduleExams = $planexams->where('plan_code', $plan->plan_code)->get();
            $freeDates     = $this->getFreeDates($scheduleExams, $regDate);

            //Results
            $examResults = $results->where('plan_code', $plan->plan_code)->where('user_code', $userCode)->where('all_answer', '!=', '-')->get();


            foreach($examResults as $exam)
            {
                $str .= "<tr><th>".$exam->exam_date."</th><td>".$exam->correct_answer."</td></tr>";
            }


            array_push($examDates, ['planCode' => $plan->plan_code, 'dates1' => $freeDates]);

        }



        return view('newschool.schedule.user.view_two',  ['role' => $ob, 'v' => '3', 'pageName' => 'Scheduled User',
                                        'userDetail' => $userDetail, 'userCode' => $userCode,
                                        'regDate' => $regDate, 'userType' => $userType, 'examDates' => $examDates, 'results' => $str]);
    }

    public function changeDate(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $userCode = trim($request->user_code);
        $newDate  = trim($request->new_date);
        $newTime  = trim($request->new_time);

        $newDateTime = $newDate." ".$newTime;

        echo $newDateTime;

        $freeExams   = new FreeUserExamDetail($ob->db);
        $results     = DB::connection($ob->db)->table('schedule_exam_results');

        $userDetail = $freeExams->where('user_code', $userCode)->first();

        if(!empty($userDetail))
        {
             $updateStatus = $freeExams->where('user_code', $userCode)->update(['registered_date' => $newDateTime, 'updated_at' => date('Y-m-d H:i:s')]);

              return redirect()->back()->with('result', [ 'output' => true, 'msg' => "Registered Date updated Successfully..."]);
        }
        else
        {
            $insertStatus = $freeExams->insert(['user_code' => $userCode, 'registered_date' => $newDateTime, 
                                                    'user_status' => '1', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s') ]);

            return redirect()->back()->with('result', [ 'output' => true, 'msg' => "Registered Date created Successfully..."]);
        }

         return redirect()->back()->with('result', [ 'output' => false, 'msg' => "Error! Old User Not Registered..."]);

    }


    public function viewDateOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('newschool.schedule.user.date_one',  ['role' => $ob, 'v' => '5', 'pageName' => 'Schedule Exam User']);
    }

    public function viewDateTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $from = trim($request->from_date);
        $to   = trim($request->to_date);

        $fromTime = trim($request->from_time);
        $toTime   = trim($request->to_time);

        $fromDate = $from." ".$fromTime;
        $toDate   = $to." ".$toTime;

        $newFrom = date('Y-m-d H:i:s', strtotime($fromDate));
        $newTo = date('Y-m-d H:i:s', strtotime($toDate));

    
        $query = "SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, b.registered_date
                                                     FROM admin_development.free_user_exam_details as b
                                                     left join admin_development.user_details as a ON a.user_code = b.user_code
                                                     where b.registered_date between '".$newFrom."' AND '".$newTo."' order by b.registered_date DESC;";

        //echo $query;

        $users    = DB::connection($ob->db)->select($query);

        Session::put('fromDate', $fromDate);
        Session::put('toDate', $toDate);

        return view('newschool.schedule.user.date_two',  ['role' => $ob, 'v' => '3', 'pageName' => 'User', 'userDetail' => $users]);
    }


    public function viewExamOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('newschool.schedule.user.exam_date_one',  ['role' => $ob, 'v' => '3', 'pageName' => 'Schedule Exam User']);
    }

    public function getFreeDates($schduleExams, $regDate)
    {
       
        $freeDates = [];

        
        $k = 0;
        foreach($schduleExams as $shed)
        {
            $temExDate = $shed->exam_date." ".$shed->exam_time;
            $examDate = date('Y-m-d H:i:s', strtotime($temExDate));
            $regDate  = date('Y-m-d H:i:s', strtotime($regDate));

            //echo $regDate."------".$examDate."---".$k."--<br>";
        
            if($k == 0)
            {
                if(strtotime($regDate) <= strtotime($examDate))
                {
                    array_push($freeDates, ['dates' => $shed->exam_date]);
                    $k++;
                }
            }
            else
            {
                if($k < 3)
                {
                    array_push($freeDates, ['dates' => $shed->exam_date]);
                    $k++;
                }
                else
                {
                    break;
                }
            }
        }

        return $freeDates;
      
    }
}