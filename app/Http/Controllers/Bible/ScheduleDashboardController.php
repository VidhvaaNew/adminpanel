<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class ScheduleDashboardController extends Controller
{
	private $db = "prayer-db";
    public function __construct() {
         $this->middleware('validBible');
         $this->middleware('validRole:ADMIN,TYPING,MATERIAL');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$fromDate = Date('Y-m-d')." 00:00:00";
    	$toDate   = Date('Y-m-d')." 23:59:59";

    	$users  = DB::connection($this->db)->select("SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, 
    													a.user_state, b.registered_date
													 FROM prayer_development.free_user_exam_details as b
													 left join prayer_development.user_details as a ON a.user_code = b.user_code
													 order by b.registered_date DESC limit 5;");


    	

    	return view('bible.schedule.dashboard',  ['role' => $ob, 'v' => '3', 'pageName' => 'Scheduled Exam', 'lastUsers' => $users]);
    }


    public function getFreeUsersData(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$dateLast = date('Y-m-d', strtotime('-7 days'));

    	$fromDate = $dateLast." 00:00:00";
    	$toDate   = Date('Y-m-d')." 23:59:59";

    	$newUsers  = DB::connection($this->db)->table('free_user_exam_details')->whereBetween('registered_date', [$fromDate, $toDate])->get();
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