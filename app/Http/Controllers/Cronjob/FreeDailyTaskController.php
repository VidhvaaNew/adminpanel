<?php

namespace App\Http\Controllers\Cronjob;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendPushNotification;

use App\Models\Aspirant\Staging\DailyTask;
use App\Models\Aspirant\Staging\PlanDailyTask;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;

use App\Models\Aspirant\Staging\UserDetail;
use App\Models\Aspirant\Staging\UserPaymentDetail;
use App\Models\Aspirant\Staging\PushNotification;
use App\Models\Aspirant\Staging\UserNotification;

use DB;
use Session;

class FreeDailyTaskController extends Controller
{
	public function changeDate(Request $request)
	{
		$planCode  = "PLA202110D42";			// Careermate Free Daily Task
		$examDate  = date('Y-m-d')." 20:00:00";
		$todayDate = date('Y-m-d');

		$db = 'prod-asp-db';

		$dailyTasks = new DailyTask($db);
		$planDaily  = new PlanDailyTask($db);

		$taskDetail = $dailyTasks->where('dy_date', $examDate)->where('ct_code', 'EXCT01')->where('ex_code', 'EX02')->first();

		if(empty($taskDetail)) {
			file_put_contents("free_daily.txt", 'No code found--->'.date('Y-m-d H:i:s'). PHP_EOL, FILE_APPEND);
			return "No Task Found...";
		}

		$dailyCode = $taskDetail->dy_code;

		$updateStatus = $planDaily->where('plan_code', $planCode)->where('ct_code', 'EXCT01')->where('ex_code', 'EX02')
								  ->update(['daily_task_code' => $dailyCode,  
								  			'exam_date'       => $todayDate, 
								  			'publish_date'    => $todayDate, 
								  			'updated_at'      => date('Y-m-d H:i:s')]);

		if($updateStatus){
			file_put_contents("free_daily.txt", 'updated--->'.date('Y-m-d H:i:s'). PHP_EOL, FILE_APPEND);
			echo "updated";
		}
		else {
			echo "no action has done";
		}

		

	}
}