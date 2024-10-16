<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\SchoolV2\ScheduleExam;
use App\Models\SchoolV2\ScheduleExamQuestion;
use App\Models\SchoolV2\ScheduleExamResult;

use App\Models\SchoolV2\Exam;
use App\Models\SchoolV2\Language;
use App\Models\SchoolV2\ExamCategory;
use App\Models\SchoolV2\PlanDetail;
use App\Models\SchoolV2\PlanExamDetail;

use App\Models\SchoolV2\PlanDailyTask;
use App\Models\SchoolV2\PlanModelExam;
use App\Models\SchoolV2\PlanOnlineExam;
use App\Models\SchoolV2\PlanScheduleExam;

use DB;
use Session;
use Log;
class PlanResultMoveController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchoolV2');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $plans       = new PlanDetail($ob->db);
        $planDetails = $plans->orderby('plan_code', 'DESC')->get();

        return view('newschool.plan.result_move.view_1',  ['role' => $ob, 'v' => '5', 'pageName'    => 'Plan Result Move', 'planDetails' => $planDetails]);      
    }