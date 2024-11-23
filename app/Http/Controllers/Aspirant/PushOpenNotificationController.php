<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendPushNotification;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;

use App\Models\Aspirant\Staging\UserDetail;
use App\Models\Aspirant\Staging\PushNotification;
use App\Models\Aspirant\Staging\UserNotification;

use DB;
use Session;

class PushOpenNotificationController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

      	$push    = new PushNotification($ob->db);

      	$pushDetail = DB::connection($ob->db)->select("SELECT  distinct(ny_type) FROM push_notifications ");

       	return view('aspirant.notification.open.one',  ['role' => $ob, 'v' => '6', 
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

    	return view('aspirant.notification.open.two',  ['role' => $ob, 'v' => '6', 
       														'pageName' => 'Opened Notification Notification', 
       														'nyType' => $nyType,
       														'pushDetail' => $pushDetail]);    

    }
}