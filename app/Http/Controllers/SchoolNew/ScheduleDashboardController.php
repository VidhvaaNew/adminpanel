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

use DB;

use Session;


class ScheduleDashboardController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchoolV2');
        $this->middleware('validRole:ADMIN,TYPING,WFH');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$fromDate = Date('Y-m-d')." 00:00:00";
    	$toDate   = Date('Y-m-d')." 23:59:59";

    	// $users  = DB::connection($ob->db)->select("SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, b.registered_date
		// 											 FROM classmate_development.free_user_exam_details as b
		// 											 left join classmate_development.user_details as a ON a.user_code = b.user_code
		// 											 order by b.registered_date DESC limit 5;");


    	

    	return view('newschool.schedule.dashboard',  ['role' => $ob, 'v' => '3', 'pageName' => 'Scheduled Exam', 'lastUsers' => []]);
    }


    public function getFreeUsersData(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$dateLast = date('Y-m-d', strtotime('-7 days'));

    	$fromDate = $dateLast." 00:00:00";
    	$toDate   = Date('Y-m-d')." 23:59:59";

    	$users  = new FreeUserExamDetail($ob->db);

    	$newUsers  = $users->whereBetween('registered_date', [$fromDate, $toDate])->get();
    	$result    = [];
    	$dates     = [];
    	$arr       = [];
    	$k         = 0;

    	for($i = 9;$i >= 0; $i--)
		{
			$eachDate     = date('Y-m-d', strtotime('-'.$i.' days'));
			$eachFromDate = $eachDate." 00:00:00";
			$eachToDate   = $eachDate." 23:59:59";
			$count        = 0;

			foreach($newUsers as $user)
	    	{
	    		$tempDate = $user->registered_date;

	    		if (strtotime($tempDate) >= strtotime($eachFromDate)  && strtotime($tempDate) <= strtotime($eachToDate) )
	    		{
	    			$count++;
	    		}
	    	}

	    	$result[$k] = $count;
	    	$dates[$k]  = $eachDate;

	    	$k++;
		}

       
		$arr[0] = $result;
	    $arr[1] = $dates;

		return response()->json($arr, 200);
    }
}