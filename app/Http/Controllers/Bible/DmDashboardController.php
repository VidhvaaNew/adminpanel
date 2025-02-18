<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;
use Session;


class DmDashboardController extends Controller
{
	private $db = "prayer-db";
	private $mdb = "mongodb";
	public function __construct()
    {
        $this->middleware('validBible');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$fromDate = Date('Y-m-d')." 00:00:00";
    	$toDate   = Date('Y-m-d')." 23:59:59";

    	$users  = DB::connection($this->db)->select("SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, b.created_at, b.payment_status, b.plan_code
													 FROM prayer_development.payment_transactions as b
													 left join prayer_development.user_details as a ON a.user_code = b.user_code
													 order by b.created_at DESC limit 14;");

    	$countOne = DB::connection($this->mdb)->table('bible_enquiry')->count();
    	$countTwo = DB::connection($this->mdb)->table('bible_enquiry_details')->count();

    	$totEnqCount = floatval($countOne) + floatval($countTwo);

    	return view('bible.dmarketing.dashboard',  ['role' => $ob, 'v' => '9', 'pageName' => 'Digital Marketing', 'lastUsers' => $users,
    												'totEnqCount' => $totEnqCount]);
    }


    public function getAccountUsersData(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$dateLast = date('Y-m-d', strtotime('-10 days'));

    	$fromDate = $dateLast." 00:00:00";
    	$toDate   = Date('Y-m-d')." 23:59:59";

    	$payUsers  = DB::connection($this->db)->table('payment_transactions')->whereBetween('created_at', [$fromDate, $toDate])->get();
    	$result1   = [];
    	$result2   = [];
    	$result3   = [];
    	$dates     = [];
    	$arr       = [];
    	$k         = 0;

    	for($i = 9;$i >= 0; $i--)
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
	    		$status   = $user->payment_status;

	    		if (strtotime($tempDate) >= strtotime($eachFromDate)  && strtotime($tempDate) <= strtotime($eachToDate) )
	    		{
	    			if($status == "true")
	    				$count1++;
	    			elseif($status == "false")
	    				$count2++;
	    			elseif($status == "PENDING")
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
    public function get30DaysRecords(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    }
}