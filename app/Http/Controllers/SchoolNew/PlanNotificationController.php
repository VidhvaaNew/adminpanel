<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\SchoolV2\ScheduleExam;
use App\Models\SchoolV2\ScheduleExamQuestion;
use App\Models\SchoolV2\ScheduleExamResult;

use App\Models\SchoolV2\ModelExam;
use App\Models\SchoolV2\ModelExamQuestion;
use App\Models\SchoolV2\ModelExamResult;

use App\Models\SchoolV2\Exam;
use App\Models\SchoolV2\ExamCategory;
use App\Models\SchoolV2\PlanDetail;
use App\Models\SchoolV2\PlanExamDetail;
use App\Models\SchoolV2\PlanScheduleExam;
use App\Models\SchoolV2\PlanModelExam;
use App\Models\SchoolV2\PlanOnlineExam;
use App\Models\SchoolV2\PlanDailyTask;

use DB;
use Session;


class PlanNotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('validSchoolV2');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $categories  = new ExamCategory($ob->db);
        $exams       = new Exam($ob->db);

        $examCategory = $categories->get();
        $subCategory  = $exams->get();

        return view('newschool.plan.notify.view_one',  ['role' => $ob, 'v' => '7', 'pageName' => 'Plan Notification', 'category' => $examCategory, 'subCategory' =>$subCategory]);
    }
}