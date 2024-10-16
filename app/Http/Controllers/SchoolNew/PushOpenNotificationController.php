<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendPushNotification;

use App\Models\SchoolV2\Exam;
use App\Models\SchoolV2\ExamCategory;
use App\Models\SchoolV2\PlanDetail;
use App\Models\SchoolV2\PlanExamDetail;

use App\Models\SchoolV2\UserDetail;
use App\Models\SchoolV2\PushNotification;
use App\Models\SchoolV2\UserNotification;

use DB;
use Session;

class PushOpenNotificationController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchoolV2');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

      	$push    = new PushNotification($ob->db);

      	$pushDetail = DB::connection($ob->db)->select("SELECT  distinct(ny_type) FROM push_notifications ");

       	return view('newschool.notification.open.one',  ['role' => $ob, 'v' => '6', 
       														'pageName' => 'Opened Notification Notification', 
       														'pushDetail' => $pushDetail]);    
    }

    public function view(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$nyType = trim($request->note_type);


    	$pushDetail = DB::connection($ob->db)->select("SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, b.created_at
    													FROM admin_development.user_notifications as b
														LEFT JOIN user_details as a on a.user_code = b.ur_code
														LEFT JOIN push_notifications as c on c.ny_code = b.ny_code
														WHERE c.ny_type = '".$nyType."' and b.ur_status = '2'");

    	return view('newschool.notification.open.two',  ['role' => $ob, 'v' => '6', 
       														'pageName' => 'Opened Notification Notification', 
       														'nyType' => $nyType,
       														'pushDetail' => $pushDetail]);    

    }
}