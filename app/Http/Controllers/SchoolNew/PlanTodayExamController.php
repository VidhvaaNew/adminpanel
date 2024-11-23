<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\SchoolV2\ScheduleExam;
use App\Models\SchoolV2\ScheduleExamQuestion;
use App\Models\SchoolV2\ScheduleExamResult;

use App\Models\SchoolV2\DailyTask;
use App\Models\SchoolV2\DailyTaskQuestion;
use App\Models\SchoolV2\DailyTaskResult;

use App\Models\SchoolV2\OnlineExam;
use App\Models\SchoolV2\OnlineExamQuestion;
use App\Models\SchoolV2\OnlineExamResult;

use App\Models\SchoolV2\ModelExam;
use App\Models\SchoolV2\ModelExamQuestion;
use App\Models\SchoolV2\ModelExamResult;

use App\Models\SchoolV2\Exam;
use App\Models\SchoolV2\ExamCategory;
use App\Models\SchoolV2\PlanDetail;
use App\Models\SchoolV2\PlanExamDetail;

use App\Models\SchoolV2\PlanDailyTask;
use App\Models\SchoolV2\PlanModelExam;
use App\Models\SchoolV2\PlanOnlineExam;
use App\Models\SchoolV2\PlanScheduleExam;

use DB;
use Session;


class PlanTodayExamController extends Controller
{
	public function __construct() {
        $this->middleware('validSchoolV2');
    }

	public function index(Request $request) {
    	$ob = GetCommon::getUserDetails($request);
    	return view('newschool.plan.exam.today_view_one',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Exams']);
    }

    public function viewTwo(Request $request) {
        $ob = GetCommon::getUserDetails($request);
        $examDate = trim($request->exam_date);

        $examDetails  = DB::connection($ob->db)->table('plan_schedule_exams')->select('id', 'plan_code', 'schedule_exam_code', 'ct_code', 'ex_code', 'exam_time', 'exam_language')
                                                            ->where('exam_date', $examDate)->orderBy('ct_code', 'ASC')->get();

        $planDetail  = DB::connection($ob->db)->table('plan_details')->get();

        $planDetails = array();
        foreach($planDetail as $pln){
            array_push($planDetails, ['plCode' => $pln->plan_code, 'plName' => $pln->plan_name ]);
        }

        $cateGories = DB::connection($ob->db)->table('exam_categories')->select('ct_code','ct_name')->get();
        $exCates = array();
        if(count($cateGories) > 0){
            foreach($cateGories as $up){
                $exCates[$up->ct_code] = $up->ct_name;
            }
        }

        $subCategories = DB::connection($ob->db)->table('exams')->select('ex_code','ex_name')->get();
        $subCates = array();
        if(count($subCategories) > 0){
            foreach($subCategories as $up){
                $subCates[$up->ex_code] = $up->ex_name;
            }
        }

        return view('newschool.plan.exam.today_view_two',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Exams', 'examDate' => $examDate, 
                                'examDetails' => $examDetails, 'planDetails' => $planDetails, 'exCates' => $exCates, 'subCates' => $subCates]);
    }
}
