<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\ScheduleExam;
use App\Models\Aspirant\Staging\ScheduleExamQuestion;
use App\Models\Aspirant\Staging\ScheduleExamResult;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\Language;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;

use App\Models\Aspirant\Staging\PlanDailyTask;
use App\Models\Aspirant\Staging\PlanModelExam;
use App\Models\Aspirant\Staging\PlanOnlineExam;
use App\Models\Aspirant\Staging\PlanScheduleExam;

use DB;
use Session;
use Log;
class PlanResultMoveController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $plans       = new PlanDetail($ob->db);
        $planDetails = $plans->orderby('plan_code', 'DESC')->get();

        return view('aspirant.plan.result_move.view_1',  ['role' => $ob, 'v' => '5', 'pageName'    => 'Plan Result Move', 'planDetails' => $planDetails]);      
    }