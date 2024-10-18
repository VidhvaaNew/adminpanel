<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\ScheduleExam;
use App\Models\Aspirant\Staging\ScheduleExamQuestion;
use App\Models\Aspirant\Staging\ScheduleExamResult;

use App\Models\Aspirant\Staging\ModelExam;
use App\Models\Aspirant\Staging\ModelExamQuestion;
use App\Models\Aspirant\Staging\ModelExamResult;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;
use App\Models\Aspirant\Staging\PlanScheduleExam;
use App\Models\Aspirant\Staging\PlanModelExam;
use App\Models\Aspirant\Staging\PlanOnlineExam;
use App\Models\Aspirant\Staging\PlanDailyTask;

use DB;
use Session;


class PlanNotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('validAspirant');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $categories  = new ExamCategory($ob->db);
        $exams       = new Exam($ob->db);

        $examCategory = $categories->get();
        $subCategory  = $exams->get();

        return view('aspirant.plan.notify.view_one',  ['role' => $ob, 'v' => '7', 'pageName' => 'Plan Notification', 'category' => $examCategory, 'subCategory' =>$subCategory]);
    }
}