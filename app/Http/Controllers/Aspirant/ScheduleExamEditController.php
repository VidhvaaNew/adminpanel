<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\ImageUpload;

use App\Models\Aspirant\Staging\ScheduleExam;
use App\Models\Aspirant\Staging\ScheduleExamQuestion;
use App\Models\Aspirant\Staging\ScheduleExamResult;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;
use App\Models\Aspirant\Staging\PlanScheduleExam;

use DB;
use Session;


class ScheduleExamEditController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$schedules  = new ScheduleExam($ob->db);
        $categories = new ExamCategory($ob->db);
        $exams      = new Exam($ob->db);

        $examCategory  = $categories->get();
        $subCategory   = $exams->get();
    	
    	return view('aspirant.schedule.question.edit_one',  ['role' => $ob, 'v' => '3', 
                                                                'pageName' => 'Schedule Exam Edit', 
                                                                 'category' => $examCategory, 'subCategory' =>$subCategory
                                                                ]);
    }

    public function editTow(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode  = trim($request->cat_code);
        $subCode  = trim($request->ex_code);
        $examCode = trim($request->exam_code);
        $langCode = trim($request->ln_code);
        $qsOrder  = trim($request->qs_order);
        $ctName   = "-";
        $exName   = "-";
        $examName = "-";

        $scheduleQuestion  = new ScheduleExamQuestion($ob->db);
        $schedules         = new ScheduleExam($ob->db);
        $categories        = new ExamCategory($ob->db);
        $exams             = new Exam($ob->db);

        $scheduleQuestions = $scheduleQuestion->where('sh_code', $examCode)
                                                ->where('ln_code', $langCode)
                                                ->where('sh_order', $qsOrder)
                                                ->first();

        if(empty($scheduleQuestions)){
            return "Question is not found...";
        }

        $questionCode  = $scheduleQuestions->sh_ques_id;
        $scheduleExams = $schedules->where('sh_code', $examCode)->first();

        if(!empty($scheduleExams)) {
            $examName = $scheduleExams->exam_name;

            $examCategory    = $categories->where('ct_code', $ctCode)->first();
            $subCategory     = $exams->where('ex_code', $exCode)->first();

            $exName = $subCategory->ex_name;
            $ctName = $examCategory->ct_name;
        }
        
       return view('aspirant.schedule.question.edit_two',  ['role' => $ob, 'v' => '3', 'pageName' => 'Schedule Exam Question', 
                                                                    'Questions'     => $scheduleQuestions, 
                                                                    'scheduleCode'  => base64_encode($questionCode),
                                                                    'examCode' => $examCode, 'ln_code' => $langCode, 
                                                                    'examName' => $examName, 'examOrder' => $examOrder,
                                                                    'exCode' => $exCode, 'exName' => $exName,
                                                                    'ctCode' => $ctCode, 'ctName' => $ctName]);
    }
}