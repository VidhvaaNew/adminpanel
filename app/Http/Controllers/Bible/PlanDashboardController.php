<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;
use Session;

class PlanDashboardController extends Controller
{
	private $db = "prayer-db";
	public function __construct() {
        $this->middleware('validBible');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$fromDate = Date('Y-m-d')." 00:00:00";
    	$toDate   = Date('Y-m-d')." 23:59:59";
    	$planDetail = DB::connection($this->db)->table('plan_details')->orderBy('id', 'DESC')->limit(5)->get();
    	return view('bible.plan.dashboard',  ['role' => $ob, 'v' => '5', 'pageName' => 'plans', 'lastUsers' => $planDetail]);
    }


    public function getPlanData(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$dateLast = date('Y-m-d', strtotime('-100 days'));

    	$fromDate  = $dateLast." 00:00:00";
    	$toDate    = Date('Y-m-d')." 23:59:59";
    	$payUsers  = DB::connection($this->db)->table('plan_details')->whereBetween('created_at', [$fromDate, $toDate])->get();
    	$result1   = [];
    	$result2   = [];
    	$result3   = [];
    	$dates     = [];
    	$arr       = [];
    	$k         = 0;

    	for($i = 100;$i >= 0; $i--)
		{
			$eachDate     = date('Y-m-d', strtotime('-'.$i.' days'));
			$eachFromDate = $eachDate." 00:00:00";
			$eachToDate   = $eachDate." 23:59:59";
			$count1       = 0;
			$count2       = 0;
			$count3       = 0;

			foreach($payUsers as $user)
	    	{
	    		$tempDate = $user->created_at;
	    		$status   = $user->plan_status;

	    		if (strtotime($tempDate) >= strtotime($eachFromDate)  && strtotime($tempDate) <= strtotime($eachToDate) )
	    		{
	    			if($status == "2")
	    				$count1++;
	    			elseif($status == "3")
	    				$count2++;
	    			elseif($status == "0")
	    				$count3++;
	    		}
	    	}

	    	$result1[$k] = $count1;
	    	$result2[$k] = $count2;
	    	$result3[$k] = $count3;
	    	$dates[$k]   = $eachDate;

	    	$k++;
		}

       
		$arr[0] = $result1;
		$arr[1] = $result2;
		$arr[2] = $result3;
	    $arr[3] = $dates;

		return response()->json($arr, 200);
    }
}