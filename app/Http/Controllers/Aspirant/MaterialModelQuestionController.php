<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\MaterialModel;
use App\Models\Aspirant\Staging\MaterialModelQuestion;
use App\Models\Aspirant\Staging\DailyTaskResult;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;
use App\Models\Aspirant\Staging\PlanScheduleExam;

use DB;
use Session;


class MaterialModelQuestionController extends Controller
{
    public $version = '8';
    public $title   = 'Material Model Question';
	public function __construct()
    {
        $this->middleware('validAspirant');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$schedules  = new MaterialModel($ob->db);
        $categories = new ExamCategory($ob->db);
        $exams      = new Exam($ob->db);

        $scheduleExams = $schedules->orderBy('id', 'DESC')->get();
        $examCategory  = $categories->get();
        $subCategory   = $exams->get();
    	
    	return view('aspirant.material.model.question.view_question_one',  ['role' => $ob, 'v' => $this->version, 
                                                                'pageName' => $this->title, 
                                                                'schedules' => $scheduleExams,
                                                                'category' => $examCategory, 'subCategory' =>$subCategory
                                                                ]);
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode  = trim($request->cat_code);
        $subCode  = trim($request->ex_code);
        $examCode = trim($request->exam_code);
        $langCode = trim($request->ln_code);

        $schedules  = new MaterialModelQuestion($ob->db);
        $categories = new ExamCategory($ob->db);
        $exams      = new Exam($ob->db);

        $scheduleQuestions = $schedules->where('mm_code', $examCode)->where('ln_code', $langCode)->orderByRaw("CAST(mm_order as UNSIGNED) ASC")->get();
        $examCategory      = $categories->get();
        $subCategory       = $exams->get();
        
        return view('aspirant.material.model.question.view_question_two',  ['role' => $ob, 'v' => $this->version, 
                                                                'pageName' => $this->title, 
                                                                'scheduleQuestions' => $scheduleQuestions, 'examCode' => $examCode, 'langCode' => $langCode,
                                                                'category' => $examCategory, 'subCategory' => $subCategory
                                                                ]);
    }

    public function viewPrint(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode  = trim($request->cat_code);
        $subCode  = trim($request->ex_code);
        $examCode = trim($request->exam_code);
        $langCode = trim($request->ln_code);

        $schedules  = new MaterialModelQuestion($ob->db);
        $categories = new ExamCategory($ob->db);
        $exams      = new Exam($ob->db);

        $scheduleQuestions = $schedules->where('mm_code', $examCode)->where('ln_code', $langCode)->orderByRaw("CAST(mm_order as UNSIGNED) ASC")->get();
        $examCategory      = $categories->get();
        $subCategory       = $exams->get();
        
        return view('aspirant.material.model.question.view_question_print',  ['role' => $ob, 'v' => $this->version, 
                                                                'pageName' => $this->title, 
                                                                'scheduleQuestions' => $scheduleQuestions, 'examCode' => $examCode, 'langCode' => $langCode,
                                                                'category' => $examCategory, 'subCategory' => $subCategory
                                                                ]);
    }

    public function getExamCodes(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode = trim($request->cat_code);
        $exCode  = trim($request->ex_code);

        $schedules  = new MaterialModel($ob->db);

        $scheduleExams = $schedules->where('ex_type', $catCode)->where('ex_code', $exCode)->orderBy('id', 'DESC')->get();

    
        $str = "<option value = '-'>-----Select Plan-----</option>";
        foreach($scheduleExams as $shed)
        {
            $str .= "<option value ='".$shed->mm_code."'>".$shed->mm_code."--".$shed->mm_date."</option>";
        }

        echo $str;
    }


    public function create(Request $request, $code, $langCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCode    = base64_decode($code);
        $langCode    = base64_decode($langCode);

        $schedules   = new MaterialModel($ob->db);
        $categories  = new ExamCategory($ob->db);
        $exams       = new Exam($ob->db);

        $exCode = "-";
        $ctCode = "-";
        $exName = "-";
        $ctName = "-";
        $examName ="-";

        $scheduleExams = $schedules->where('mm_code', $examCode)->first();

        if(!empty($scheduleExams)) {
            $exCode   = $scheduleExams->ex_code;
            $ctCode   = $scheduleExams->ct_code;
            $examName = $scheduleExams->dy_name;

            $examCategory    = $categories->where('ct_code', $ctCode)->first();
            $subCategory     = $exams->where('ex_code', $exCode)->first();

            $exName = $subCategory->ex_name;
            $ctName = $examCategory->ct_name;
        }

        return view('aspirant.material.model.question.create_question',  ['role' => $ob, 'v' => $this->version, 
                                                                                'pageName' => $this->title,  
                                                                                'examCode' => $examCode, 'examName' => $examName, 'ln_code' => $langCode,
                                                                                'exCode' => $exCode, 'exName' => $exName,
                                                                                'ctCode' => $ctCode, 'ctName' => $ctName]);
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $quesCode   = "-";
        $examCode   = trim($request->exam_code);
        $examOrder  = trim($request->ques_order);
        $langCode   = trim($request->ln_code);
        $qsPattern  = trim($request->ques_pattern);
        $qsSeconds  = trim($request->ques_seconds);
        $qsQuestion = trim($request->ques_question);
        $qsAnsOne   = trim($request->ans_1);
        $qsAnsTwo   = trim($request->ans_2);
        $qsAnsThree = trim($request->ans_3);
        $qsAnsFour  = trim($request->ans_4);
        $qsCorrect  = trim($request->ques_correct_ans);
        $qsExplain  = trim($request->ques_explain);
        $quesCode   = base64_decode($quesCode);

        $questions  = new MaterialModelQuestion($ob->db);

        $getExamId  = $questions->orderBy('id', 'DESC')->limit(1)->get();

        if(!empty($getExamId))
        {
            $examId   = $getExamId[0]->id;
            $idValue  = 10000;
            $id       = floatval($idValue) + floatval($examId);
            $quesCode = "DT".$id;
        }

        $scheduleQuestions = $questions->where('mm_ques_id', $quesCode)->first();

        if(!empty($scheduleExams)) {
           $quesCode = "OL".$id."1";
        }

        $scheduleQuestionOrder = $questions->where('mm_code', $examCode)->where('ln_code', $langCode)->where('mm_order', $examOrder)->first();

        if(!empty($scheduleQuestionOrder)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Material Model Question Order is already added..."]);
        }

        $insertStatus = $questions->insert(['mm_ques_id'     => $quesCode,
                                            'mm_code'        => $examCode,
                                            'ln_code'        => $langCode,
                                            'mm_order'       => $examOrder,
                                            'mm_pattern'     => $qsPattern,
                                            'mm_seconds'     => $qsSeconds,
                                            'mm_question'    => $qsQuestion,
                                            'mm_ans_1'       => $qsAnsOne,
                                            'mm_ans_2'       => $qsAnsTwo,
                                            'mm_ans_3'       => $qsAnsThree,
                                            'mm_ans_4'       => $qsAnsFour,
                                            'mm_correct_ans' => $qsCorrect,
                                            'mm_explain'     => $qsExplain,
                                            'created_at'     => date('Y-m-d H:i:s'),
                                            'updated_at'     => date('Y-m-d H:i:s')
                                            ]);

        if($insertStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Material Model Question is added successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Material Model Question not is added..."]);


    }

    public function edit(Request $request, $code)
    {
        $ob = GetCommon::getUserDetails($request);

        $questionCode = base64_decode($code);

        $scheduleQuestion  = new MaterialModelQuestion($ob->db);
        $schedules         = new MaterialModel($ob->db);
        $categories        = new ExamCategory($ob->db);
        $exams             = new Exam($ob->db);

        $scheduleQuestions = $scheduleQuestion->where('mm_ques_id', $questionCode)->first();
        
        $exCode = "-";
        $ctCode = "-";
        $exName = "-";
        $ctName = "-";
        $examName ="-";

        if(empty($scheduleQuestions)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Material Model Code is Not Found..."]);
        }

        $examCode      = $scheduleQuestions->mm_code;
        $examOrder     = $scheduleQuestions->mm_order;
        $langCode      = $scheduleQuestions->ln_code;
        $scheduleExams = $schedules->where('mm_code', $examCode)->first();

        if(!empty($scheduleExams)) {
            $exCode   = $scheduleExams->ex_code;
            $ctCode   = $scheduleExams->ct_code;
            $examName = $scheduleExams->dy_name;

            $examCategory    = $categories->where('ct_code', $ctCode)->first();
            $subCategory     = $exams->where('ex_code', $exCode)->first();

            $exName = $subCategory->ex_name;
            $ctName = $examCategory->ct_name;
        }


        return view('aspirant.material.model.question.edit_question',  ['role' => $ob, 'v' => $this->version, 
                                                                    'pageName' => $this->title,  
                                                                    'Questions'     => $scheduleQuestions, 
                                                                    'scheduleCode'  => base64_encode($questionCode),
                                                                    'examCode' => $examCode, 'ln_code' => $langCode, 
                                                                    'examName' => $examName, 'examOrder' => $examOrder,
                                                                    'exCode' => $exCode, 'exName' => $exName,
                                                                    'ctCode' => $ctCode, 'ctName' => $ctName]);
    }


    public function update(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $quesCode   = trim($request->ques_code);
        $examCode   = trim($request->exam_code);
        $examOrder  = trim($request->ques_order);
        $langCode   = trim($request->ln_code);
        $qsPattern  = trim($request->ques_pattern);
        $qsSeconds  = trim($request->ques_seconds);
        $qsQuestion = trim($request->ques_question);
        $qsAnsOne   = trim($request->ans_1);
        $qsAnsTwo   = trim($request->ans_2);
        $qsAnsThree = trim($request->ans_3);
        $qsAnsFour  = trim($request->ans_4);
        $qsCorrect  = trim($request->ques_correct_ans);
        $qsExplain  = trim($request->ques_explain);
        $quesCode   = base64_decode($quesCode);

        $questions  = new MaterialModelQuestion($ob->db);
        $examQuestion = $questions->where('mm_ques_id', $quesCode)->where('mm_code', $examCode)->where('mm_order', $examOrder)->first();

        if(!empty($examQuestion)) {
          
            $updateStatus = $questions->where('mm_ques_id', $quesCode)->where('mm_code', $examCode)->where('mm_order', $examOrder)
                                        ->update([
                                            'mm_pattern'      => $qsPattern,
                                            'mm_seconds'     => $qsSeconds,
                                            'mm_question'    => $qsQuestion,
                                            'mm_ans_1'       => $qsAnsOne,
                                            'mm_ans_2'       => $qsAnsTwo,
                                            'mm_ans_3'       => $qsAnsThree,
                                            'mm_ans_4'       => $qsAnsFour,
                                            'mm_correct_ans' => $qsCorrect,
                                            'mm_explain'     => $qsExplain,
                                            'updated_at'     => date('Y-m-d H:i:s')
                                            ]);

            if($updateStatus) {
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Material Model Question is updated successfully.."]);
            }
            else
            {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Material Model Question not is updated..."]);
            }
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Material Model Question not is Found..."]);
    }
}