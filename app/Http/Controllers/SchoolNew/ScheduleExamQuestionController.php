<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\ImageUpload;

use App\Models\SchoolV2\ScheduleExam;
use App\Models\SchoolV2\ScheduleExamQuestion;
use App\Models\SchoolV2\ScheduleExamResult;

use App\Models\SchoolV2\Exam;
use App\Models\SchoolV2\ExamCategory;
use App\Models\SchoolV2\PlanDetail;
use App\Models\SchoolV2\PlanExamDetail;
use App\Models\SchoolV2\PlanScheduleExam;
use App\Libraries\Util;
use DB;
use Session;


class ScheduleExamQuestionController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchoolV2');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$scheduleExams = DB::connection($ob->db)->table('schedule_exams')->orderBy('id', 'DESC')->get();
        $examCategory  = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory   = DB::connection($ob->db)->table('exams')->get();
    	
    	return view('newschool.schedule.question.view_question_one',  ['role' => $ob, 'v' => '3', 
                                                                'pageName' => 'Schedule Exam Code', 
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

        $scheduleQuestions = DB::connection($ob->db)->table('schedule_exam_questions')->where('sh_code',$examCode)
                                                        ->where('ln_code',$langCode)->orderByRaw("CAST(sh_order as UNSIGNED) ASC")->get();
        $examCategory      = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory       = DB::connection($ob->db)->table('exams')->get();

        $utilData = ['user_name' => $ob->user."-".$ob->role."-".$ob->mode, 'user_task' => 'SCH_QUES_VIEW', 'ref_id' => $examCode, 'user_agent' => GetCommon::getAgent($request),
                        'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];
        $irStatus = Util::addLog($utilData);
        
        return view('newschool.schedule.question.view_question_two',  ['role' => $ob, 'v' => '3', 
                                                                'pageName' => 'Schedule Exam Question', 
                                                                'scheduleQuestions' => $scheduleQuestions, 'examCode' => $examCode, 'langCode' => $langCode,
                                                                'category' => $examCategory, 'subCategory' =>$subCategory
                                                                ]);
    }

    public function viewPrint(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode  = trim($request->cat_code);
        $subCode  = trim($request->ex_code);
        $examCode = trim($request->exam_code);
        $langCode = trim($request->ln_code);

        $scheduleQuestions = DB::connection($ob->db)->table('schedule_exam_questions')->where('sh_code',$examCode)
                                        ->where('ln_code',$langCode)->orderByRaw("CAST(sh_order as UNSIGNED) ASC")->get();
        $examCategory      = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory       = DB::connection($ob->db)->table('exams')->get();

        $utilData = ['user_name' => $ob->user."-".$ob->role."-".$ob->mode, 'user_task' => 'SCH_QUES_PRINT', 'ref_id' => $examCode, 'user_agent' => GetCommon::getAgent($request),
                        'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];
        $irStatus = Util::addLog($utilData);
        
        return view('newschool.schedule.question.view_question_print',  ['role' => $ob, 'v' => '3', 
                                                                'pageName' => 'Schedule Exam Question', 
                                                                'scheduleQuestions' => $scheduleQuestions, 'examCode' => $examCode, 'langCode' => $langCode,
                                                                'category' => $examCategory, 'subCategory' =>$subCategory
                                                                ]);
    }

    public function getExamCodes(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode = trim($request->cat_code);
        $exCode  = trim($request->ex_code);
        $scheduleExams = DB::connection($ob->db)->table('schedule_exams')->where('ct_code', $catCode)->where('ex_code', $exCode)->orderBy('id', 'DESC')->get();

    
        $str = "<option value = '-'>-----Select Plan-----</option>";
        foreach($scheduleExams as $shed)
        {
            $str .= "<option value ='".$shed->sh_code."'>".$shed->sh_code."--".$shed->exam_name."</option>";
        }

        echo $str;
    }


    public function create(Request $request, $code, $langCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCode    = base64_decode($code);
        $langCode    = base64_decode($langCode);

        $schedules   = new ScheduleExam($ob->db);
        $categories  = new ExamCategory($ob->db);
        $exams       = new Exam($ob->db);

        $exCode = "-";
        $ctCode = "-";
        $exName = "-";
        $ctName = "-";
        $examName ="-";

        $scheduleExams = DB::connection($ob->db)->table('schedule_exams')->where('sh_code', $examCode)->first();

        if(!empty($scheduleExams)) {
            $exCode   = $scheduleExams->ex_code;
            $ctCode   = $scheduleExams->ct_code;
            $examName = $scheduleExams->exam_name;

            $examCategory = DB::connection($ob->db)->table('exam_categories')->where('ct_code', $ctCode)->first();
            $subCategory  = DB::connection($ob->db)->table('exams')->where('ex_code', $exCode)->first();
            $exName = $subCategory->ex_name;
            $ctName = $examCategory->ct_name;
        }

        return view('newschool.schedule.question.create_question',  ['role' => $ob, 'v' => '3', 'pageName' => 'Schedule Exam Question', 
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

        //$questions  = new ScheduleExamQuestion($ob->db);

        $getExamId  = DB::connection($ob->db)->table('schedule_exam_questions')->orderBy('id', 'DESC')->limit(1)->get();

        if(!empty($getExamId))
        {
            $examId   = $getExamId[0]->id;
            $idValue  = 10000;
            $id       = floatval($idValue) + floatval($examId) +1;
            $quesCode = "SEA".$id;
        }

        $scheduleQuestions = DB::connection($ob->db)->table('schedule_exam_questions')->where('sh_ques_id', $quesCode)->first();

        if(!empty($scheduleExams)) {
           $quesCode = "SEA".$id."1";
        }
        

        $scheduleQuestionOrder = DB::connection($ob->db)->table('schedule_exam_questions')->where('sh_code', $examCode)->where('ln_code', $langCode)->where('sh_order', $examOrder)->first();

        if(!empty($scheduleQuestionOrder)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Schedule Exam Question Order is already added..."]);
        }

        $utilData = ['user_name' => $ob->user."-".$ob->role."-".$ob->mode, 'user_task' => 'SCH_QUES_STORE', 'ref_id' => $examCode."-".$quesCode, 
                            'user_agent' => GetCommon::getAgent($request), 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];
        $irStatus = Util::addLog($utilData);

        $qsImageUrl    = "";
        $ansOneUrl     = "";
        $ansTwoUrl     = "";
        $ansTeeUrl     = "";
        $ansForUrl     = "";
        $explainUrl    = "";

        if(is_file($request->file('ques_image_url')) )
        {
            $file       = $request->file('ques_image_url');
            $qsImageUrl = ImageUpload::addAzureUpload($quesCode, $file, '/vidhvaa-careermate/questions_Images/classmate/scheduleexams/');

            $imgSrc     = '<img src = "'.$qsImageUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsQuestion = str_replace("*image*", $imgSrc, $qsQuestion);
        }

        if(is_file($request->file('ans_1_url')) )
        {
            $file       = $request->file('ans_1_url');
            $ansOneUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/vidhvaa-careermate/questions_Images/classmate/scheduleexams/');

            $imgSrc     = '<img src = "'.$ansOneUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsOne   = str_replace("*image*", $imgSrc, $qsAnsOne);
        }

        if(is_file($request->file('ans_2_url')) )
        {
            $file       = $request->file('ans_2_url');
            $ansTwoUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/vidhvaa-careermate/questions_Images/classmate/scheduleexams/');

            $imgSrc     = '<img src = "'.$ansTwoUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsTwo   = str_replace("*image*", $imgSrc, $qsAnsTwo);
        }

        if(is_file($request->file('ans_3_url')) )
        {
            $file       = $request->file('ans_3_url');
            $ansTeeUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/vidhvaa-careermate/questions_Images/classmate/scheduleexams/');

            $imgSrc     = '<img src = "'.$ansTeeUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsThree = str_replace("*image*", $imgSrc, $qsAnsThree);
        }

        if(is_file($request->file('ans_4_url')) )
        {
            $file       = $request->file('ans_4_url');
            $ansForUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/vidhvaa-careermate/questions_Images/classmate/scheduleexams/');

            $imgSrc     = '<img src = "'.$ansForUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsFour  = str_replace("*image*", $imgSrc, $qsAnsFour);
        }

        if(is_file($request->file('ques_explain_url')) )
        {
            $file       = $request->file('ques_explain_url');
            $explainUrl = ImageUpload::addAzureUpload($quesCode, $file, '/vidhvaa-careermate/questions_Images/classmate/scheduleexams/');

            $imgSrc     = '<img src = "'.$explainUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsExplain  = str_replace("*image*", $imgSrc, $qsExplain);
        }

        $insertStatus = DB::connection($ob->db)->table('schedule_exam_questions')->insert(['sh_ques_id'     => $quesCode,
                                            'sh_code'        => $examCode,
                                            'ln_code'        => $langCode,
                                            'sh_order'       => $examOrder,
                                            'sh_pattern'     => $qsPattern,
                                            'sh_seconds'     => $qsSeconds,
                                            'sh_image_name'  => "",
                                            'sh_question'    => $qsQuestion,
                                            'sh_ans_1'       => $qsAnsOne,
                                            'sh_ans_2'       => $qsAnsTwo,
                                            'sh_ans_3'       => $qsAnsThree,
                                            'sh_ans_4'       => $qsAnsFour,
                                            'sh_correct_ans' => $qsCorrect,
                                            'sh_explain'     => $qsExplain,
                                            'created_at' => date('Y-m-d H:i:s'),
                                            'updated_at' => date('Y-m-d H:i:s')
                                            ]);

        if($insertStatus) {
            $scheduleQuestionOne = DB::connection($ob->db)->table('schedule_exam_questions')->select('id')->where('sh_code', $examCode)->where('ln_code', $langCode)->where('sh_order', $examOrder)->first();

            if(!empty($scheduleQuestionOne)) {
               $shId      = $scheduleQuestionOne->id;
               $newCode   = "NSQ".$shId;
               $newStatus = DB::connection($ob->db)->table('schedule_exam_questions')->where('id', $shId)->update(['sh_ques_id' => $newCode]);
            }
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Schedule Exam Question is added successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Schedule Exam Question not is added..."]);


    }

    public function edit(Request $request, $code)
    {
        $ob = GetCommon::getUserDetails($request);

        $questionCode = base64_decode($code);
        $scheduleQuestions = DB::connection($ob->db)->table('schedule_exam_questions')->where('sh_ques_id', $questionCode)->first();
        
        $exCode = "-";
        $ctCode = "-";
        $exName = "-";
        $ctName = "-";
        $examName ="-";

        if(empty($scheduleQuestions)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Schedule Exam Code is Not Found..."]);
        }

        $examCode      = $scheduleQuestions->sh_code;
        $examOrder     = $scheduleQuestions->sh_order;
        $langCode      = $scheduleQuestions->ln_code;
        $scheduleExams = DB::connection($ob->db)->table('schedule_exams')->where('sh_code', $examCode)->first();

        if(!empty($scheduleExams)) {
            $exCode   = $scheduleExams->ex_code;
            $ctCode   = $scheduleExams->ct_code;
            $examName = $scheduleExams->exam_name;

            $examCategory    = DB::connection($ob->db)->table('exam_categories')->where('ct_code', $ctCode)->first();
            $subCategory     = DB::connection($ob->db)->table('exams')->where('ex_code', $exCode)->first();

            $exName = $subCategory->ex_name;
            $ctName = $examCategory->ct_name;
        }

        $utilData = ['user_name' => $ob->user."-".$ob->role."-".$ob->mode, 'user_task' => 'SCH_QUES_EDIT', 'ref_id' => $examCode."-".$questionCode, 
                            'user_agent' => GetCommon::getAgent($request), 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];
        $irStatus = Util::addLog($utilData);


        return view('newschool.schedule.question.edit_question',  ['role' => $ob, 'v' => '3', 'pageName' => 'Schedule Exam Question', 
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

        $questions  = new ScheduleExamQuestion($ob->db);
        $examQuestion = DB::connection($ob->db)->table('schedule_exam_questions')->where('sh_ques_id', $quesCode)
                                                ->where('sh_code', $examCode)->where('sh_order', $examOrder)->first();

        if(empty($examQuestion)){
             return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "No Question Found..."]);
        }

        $utilData = ['user_name' => $ob->user."-".$ob->role."-".$ob->mode, 'user_task' => 'SCH_QUES_UPDATE', 'ref_id' => $examCode."-".$quesCode, 
                                'user_agent' => GetCommon::getAgent($request), 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];
        $irStatus = Util::addLog($utilData);

        $qsImageUrl    = "";
        $ansOneUrl     = "";
        $ansTwoUrl     = "";
        $ansTeeUrl     = "";
        $ansForUrl     = "";
        $explainUrl    = "";

        if(is_file($request->file('ques_image_url')) )
        {
            $file       = $request->file('ques_image_url');
            $qsImageUrl = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/scheduleexams/');

            $imgSrc     = '<img src = "'.$qsImageUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsQuestion = str_replace("*image*", $imgSrc, $qsQuestion);
        }
        else 
        {
            if (str_contains($examQuestion->sh_question, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->sh_question, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsQuestion = str_replace("*image*", $imgSrc, $qsQuestion);
            }  
        }

        if(is_file($request->file('ans_1_url')) )
        {
            $file       = $request->file('ans_1_url');
            $ansOneUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/scheduleexams/');

            $imgSrc     = '<img src = "'.$ansOneUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsOne   = str_replace("*image*", $imgSrc, $qsAnsOne);
        }
        else
        {
            if (str_contains($examQuestion->sh_ans_1, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->sh_ans_1, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsAnsOne   = str_replace("*image*", $imgSrc, $qsAnsOne);
            }  
        }

        if(is_file($request->file('ans_2_url')) )
        {
            $file       = $request->file('ans_2_url');
            $ansTwoUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/scheduleexams/');

            $imgSrc     = '<img src = "'.$ansTwoUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsTwo   = str_replace("*image*", $imgSrc, $qsAnsTwo);
        }
        else
        {
            if (str_contains($examQuestion->sh_ans_2, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->sh_ans_2, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsAnsTwo   = str_replace("*image*", $imgSrc, $qsAnsTwo);
            }  
        }

        if(is_file($request->file('ans_3_url')) )
        {
            $file       = $request->file('ans_3_url');
            $ansTeeUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/scheduleexams/');

            $imgSrc     = '<img src = "'.$ansTeeUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsThree = str_replace("*image*", $imgSrc, $qsAnsThree);
        }
        else
        {
            if (str_contains($examQuestion->sh_ans_3, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->sh_ans_3, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsAnsThree = str_replace("*image*", $imgSrc, $qsAnsThree);
            }  
        }

        if(is_file($request->file('ans_4_url')) )
        {
            $file       = $request->file('ans_4_url');
            $ansForUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/scheduleexams/');

            $imgSrc     = '<img src = "'.$ansForUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsFour  = str_replace("*image*", $imgSrc, $qsAnsFour);
        }
        else
        {
            if (str_contains($examQuestion->sh_ans_4, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->sh_ans_4, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsAnsFour  = str_replace("*image*", $imgSrc, $qsAnsFour);
            }  
        }

        if(is_file($request->file('ques_explain_url')) )
        {
            $file       = $request->file('ques_explain_url');
            $explainUrl = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/scheduleexams/');

            $imgSrc     = '<img src = "'.$explainUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsExplain  = str_replace("*image*", $imgSrc, $qsExplain);
        }
        else
        {
            if (str_contains($examQuestion->sh_explain, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->sh_explain, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsExplain  = str_replace("*image*", $imgSrc, $qsExplain);
            }  
        }

        $updateStatus = DB::connection($ob->db)->table('schedule_exam_questions')->where('sh_ques_id', $quesCode)->update([
                                            'sh_pattern'      => $qsPattern,
                                            'sh_seconds'     => $qsSeconds,
                                            'sh_question'    => $qsQuestion,
                                            'sh_ans_1'       => $qsAnsOne,
                                            'sh_ans_2'       => $qsAnsTwo,
                                            'sh_ans_3'       => $qsAnsThree,
                                            'sh_ans_4'       => $qsAnsFour,
                                            'sh_correct_ans' => $qsCorrect,
                                            'sh_explain'     => $qsExplain,
                                            'updated_at'     => date('Y-m-d H:i:s')
                                            ]);

        if($updateStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Schedule Exam Question is updated successfully.."]);
        }
        else
        {
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Schedule Exam Question not is updated..."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Schedule Exam Question not is Found..."]);
    }
}