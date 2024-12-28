<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\UserDetail;

use App\Models\Aspirant\Staging\PushNotification;
use App\Models\Aspirant\Staging\UserNotification;

use DB;

use Session;


class NotificationDashboardController extends Controller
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

    	$users  = DB::connection($this->db)->select("SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district,
    												 a.user_state, b.created_at, b.ur_status
													 FROM prayer_development.user_notifications as b
													 left join prayer_development.user_details as a ON a.user_code = b.ur_code
													 order by b.created_at DESC limit 5;");

    	return view('bible.notification.dashboard',  ['role' => $ob, 'v' => '6', 'pageName' => 'Notification', 'lastUsers' => $users]);
    }


    public function getNotificationUsersData(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$dateLast = date('Y-m-d', strtotime('-10 days'));
    	$fromDate = $dateLast." 00:00:00";
    	$toDate   = Date('Y-m-d')." 23:59:59";

    	$payUsers  = DB::connection($this->db)->table('user_notifications')->whereBetween('created_at', [$fromDate, $toDate])->get();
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
	    		$status   = $user->ny_status;

	    		if (strtotime($tempDate) >= strtotime($eachFromDate)  && strtotime($tempDate) <= strtotime($eachToDate) )
	    		{
	    			if($status == "1")
	    				$count1++;
	    			elseif($status == "2")
	    				$count2++;
	    		}
	    	}

	    	$result1[$k] = $count1;
	    	$result2[$k] = $count2;
	    	$dates[$k]   = $eachDate;

	    	$k++;
		}

		$arr[0] = $result1;
		$arr[1] = $result2;
	    $arr[3] = $dates;

		return response()->json($arr, 200);
    }
}