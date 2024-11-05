<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\ScheduleExam;
use App\Models\Aspirant\Staging\ScheduleExamQuestion;
use App\Models\Aspirant\Staging\ScheduleExamResult;

use App\Models\Aspirant\Staging\OnlineExam;
use App\Models\Aspirant\Staging\OnlineExamQuestion;
use App\Models\Aspirant\Staging\OnlineExamResult;

use App\Models\Aspirant\Staging\DailyTask;
use App\Models\Aspirant\Staging\DailyTaskQuestion;
use App\Models\Aspirant\Staging\DailyTaskResult;

use App\Models\Aspirant\Staging\ModelExam;
use App\Models\Aspirant\Staging\ModelExamQuestion;
use App\Models\Aspirant\Staging\ModelExamResult;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;
use App\Models\Aspirant\Staging\PlanScheduleExam;
use App\Models\Aspirant\Staging\PlanOnlineExam;
use App\Models\Aspirant\Staging\PlanDailyTask;
use App\Models\Aspirant\Staging\UserCompaignDetail;

use DB;
use Session;


class PlanCreateController extends Controller
{
	public function __construct()
    {
        //$this->middleware('validAspirant');
    }

	public function updatePayment(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $orderId   = trim($request->orderId);
        $payStatus = trim($request->payStatus);

    	$UserCompaignDetail  = new UserCompaignDetail("prod-asp-db");

        $updateStatus = $UserCompaignDetail->where('order_id', $orderId)->update(['pay_status' => $payStatus, 'updated_at' => date('Y-m-d H:i:s')]);

    	if($updateStatus){
            echo "success";
        }
        else{
            echo "Sorry Failed...";
        }
    }

    public function viewPayment(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

       

        $UserCompaignDetail  = new UserCompaignDetail("prod-asp-db");

        $userDetail = $UserCompaignDetail->select('id', 'trans_id', 'user_name', 'user_mobile', 'order_id', 'pay_status')
                                        ->where('page_type', 'PLA202110D70')
                                        ->where('pay_status', 'PENDING')->get();

        echo "<table border = '1' cell_spacing = '0' cell_padding = '4'>";
                                        
        foreach($userDetail as $user){
            echo "<tr><td>" . $user->user_name . "</td><td>" . $user->user_mobile. "</td><td>" . $user->order_id. "</td><td>". $user->pay_status. "</td></tr>";
        }
    }
}
