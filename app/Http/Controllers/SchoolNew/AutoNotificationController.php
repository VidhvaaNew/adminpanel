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
use App\Models\SchoolV2\UserPaymentDetail;
use App\Models\SchoolV2\PushNotification;
use App\Models\SchoolV2\UserNotification;

use DB;
use Session;

class AutoNotificationController extends Controller
{
	public function __construct()
    {
        
    }

    public function index(Request $request)
    {
        file_put_contents("cron.txt", date('Y-m-d H:i:s'));
    }
}