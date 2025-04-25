<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\ImageUpload;
use App\Libraries\Util;
use DB;
use Session;


class ModelQuestionController extends Controller
{
	public function __construct() {
        $this->middleware('validAspirant');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $scheduleExams = DB::connection($ob->db)->table('model_exams')->orderBy('id', 'DESC')->get();
        $examCategory  = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory   = DB::connection($ob->db)->table('exams')->get();
    	
    	return view('aspirant.model.question.view_question_one',  ['role' => $ob, 'v' => '81', 'pageName' => 'Model Exam Question', 'schedules' => $scheduleExams,
                                                                'category' => $examCategory, 'subCategory' =>$subCategory ]);
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode  = trim($request->cat_code);
        $subCode  = trim($request->ex_code);
        $examCode = trim($request->exam_code);
        $langCode = trim($request->ln_code);

        $scheduleQuestions = DB::connection($ob->db)->table('model_exam_questions')->where('mq_code', $examCode)->where('ln_code', $langCode)->orderByRaw("CAST(mq_order as UNSIGNED) ASC")->get();
        $examCategory      = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory       = DB::connection($ob->db)->table('exams')->get();

        $utilData = ['user_name' => $ob->user."-".$ob->role."-".$ob->mode, 'user_task' => 'MOD_QUES_VIEW', 'ref_id' => $examCode, 'user_agent' => GetCommon::getAgent($request),
                        'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];
        $irStatus = Util::addLog($utilData);
        
        return view('aspirant.model.question.view_question_two',  ['role' => $ob, 'v' => '81', 'pageName' => 'Model Exam Question', 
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

        $scheduleQuestions = DB::connection($ob->db)->table('model_exam_questions')->where('on_code',$examCode)
                                        ->where('ln_code',$langCode)->orderByRaw("CAST(on_order as UNSIGNED) ASC")->get();
        $examCategory      = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory       = DB::connection($ob->db)->table('exams')->get();

        $utilData = ['user_name' => $ob->user."-".$ob->role."-".$ob->mode, 'user_task' => 'MOD_QUES_PRINT', 'ref_id' => $examCode, 'user_agent' => GetCommon::getAgent($request),
                        'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];
        $irStatus = Util::addLog($utilData);
        
        return view('aspirant.model.question.view_question_print',  ['role' => $ob, 'v' => '3', 
                                                                'pageName' => 'Model Exam Question', 
                                                                'scheduleQuestions' => $scheduleQuestions, 'examCode' => $examCode, 'langCode' => $langCode,
                                                                'category' => $examCategory, 'subCategory' =>$subCategory
                                                                ]);
    }


    public function getExamCodes(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode = trim($request->cat_code);
        $exCode  = trim($request->ex_code);

        $scheduleExams = DB::connection($ob->db)->table('model_exams')->where('ct_code', $catCode)->where('ex_code', $exCode)->orderBy('id', 'DESC')->get();

        $str = "<option value = '-'>-----Select Plan-----</option>";
        if(count($scheduleExams) > 0) {
            foreach($scheduleExams as $shed) {
                $str .= "<option value ='".$shed->mq_code."'>".$shed->mq_name."</option>";
            }
        }
        
        echo $str;
    }


    public function create(Request $request, $code, $langCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCode    = base64_decode($code);
        $langCode    = base64_decode($langCode);

        $scheduleExams = DB::connection($ob->db)->table('model_exams')->where('mq_code', $examCode)->first();
        if(empty($scheduleExams)) {
            return "Invalid Exam Code...";
        }

        $exCode   = $scheduleExams->ex_code;
        $ctCode   = $scheduleExams->ct_code;
        $examName = $scheduleExams->mq_name;

        $examCategory = DB::connection($ob->db)->table('exam_categories')->where('ct_code', $ctCode)->first();
        $subCategory  = DB::connection($ob->db)->table('exams')->where('ex_code', $exCode)->first();

        $exName = $subCategory->ex_name;
        $ctName = $examCategory->ct_name;

        return view('aspirant.model.question.create_question',  ['role' => $ob, 'v' => '81', 'pageName' => 'Model Exam Question', 'examCode' => $examCode, 'examName' => $examName, 
                                                                                'ln_code' => $langCode, 'exCode' => $exCode, 'exName' => $exName,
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

        $getExamId  = DB::connection($ob->db)->table('model_exam_questions')->orderBy('id', 'DESC')->limit(1)->get();

        if(!empty($getExamId))
        {
            $examId   = $getExamId[0]->id;
            $idValue  = 10000;
            $id       = floatval($idValue) + floatval($examId);
            $quesCode = "MQM".$id;
        }

        $scheduleQuestions = DB::connection($ob->db)->table('model_exam_questions')->where('mq_ques_id', $quesCode)->first();
        if(!empty($scheduleExams)) {
           $quesCode = "MQM".$id."1";
        }

        $scheduleQuestionOrder = DB::connection($ob->db)->table('model_exam_questions')->where('mq_code', $examCode)->where('ln_code', $langCode)->where('mq_order', $examOrder)->first();

        if(!empty($scheduleQuestionOrder)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Model Exam Question Order is already added..."]);
        }

        $utilData = ['user_name' => $ob->user."-".$ob->role."-".$ob->mode, 'user_task' => 'MOD_QUES_STORE', 'ref_id' => $examCode."-".$quesCode, 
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
            $qsImageUrl = ImageUpload::addS3QuestionUpload($quesCode, $file, '/questions_Images/careermate/modelexams/');

            $imgSrc     = '<img src = "'.$qsImageUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsQuestion = str_replace("*image*", $imgSrc, $qsQuestion);
        }

        if(is_file($request->file('ans_1_url')) )
        {
            $file       = $request->file('ans_1_url');
            $ansOneUrl  = ImageUpload::addS3QuestionUpload($quesCode, $file, '/questions_Images/careermate/modelexams/');

            $imgSrc     = '<img src = "'.$ansOneUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsOne   = str_replace("*image*", $imgSrc, $qsAnsOne);
        }

        if(is_file($request->file('ans_2_url')) )
        {
            $file       = $request->file('ans_2_url');
            $ansTwoUrl  = ImageUpload::addS3QuestionUpload($quesCode, $file, '/questions_Images/careermate/modelexams/');

            $imgSrc     = '<img src = "'.$ansTwoUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsTwo   = str_replace("*image*", $imgSrc, $qsAnsTwo);
        }

        if(is_file($request->file('ans_3_url')) )
        {
            $file       = $request->file('ans_3_url');
            $ansTeeUrl  = ImageUpload::addS3QuestionUpload($quesCode, $file, '/questions_Images/careermate/modelexams/');

            $imgSrc     = '<img src = "'.$ansTeeUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsThree = str_replace("*image*", $imgSrc, $qsAnsThree);
        }

        if(is_file($request->file('ans_4_url')) )
        {
            $file       = $request->file('ans_4_url');
            $ansForUrl  = ImageUpload::addS3QuestionUpload($quesCode, $file, '/questions_Images/careermate/modelexams/');

            $imgSrc     = '<img src = "'.$ansForUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsFour  = str_replace("*image*", $imgSrc, $qsAnsFour);
        }

        if(is_file($request->file('ques_explain_url')) )
        {
            $file       = $request->file('ques_explain_url');
            $explainUrl = ImageUpload::addS3QuestionUpload($quesCode, $file, '/questions_Images/careermate/modelexams/');

            $imgSrc     = '<img src = "'.$explainUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsExplain  = str_replace("*image*", $imgSrc, $qsExplain);
        }

        $insertStatus = DB::connection($ob->db)->table('model_exam_questions')->insert(['mq_ques_id'     => $quesCode,
                                            'mq_code'        => $examCode,
                                            'ln_code'        => $langCode,
                                            'mq_order'       => $examOrder,
                                            'mq_pattern'     => $qsPattern,
                                            'mq_seconds'     => $qsSeconds,
                                            'mq_question'    => $qsQuestion,
                                            'mq_ans_1'       => $qsAnsOne,
                                            'mq_ans_2'       => $qsAnsTwo,
                                            'mq_ans_3'       => $qsAnsThree,
                                            'mq_ans_4'       => $qsAnsFour,
                                            'mq_correct_ans' => $qsCorrect,
                                            'mq_explain'     => $qsExplain,
                                            'created_at'     => date('Y-m-d H:i:s'),
                                            'updated_at'     => date('Y-m-d H:i:s')
                                            ]);

        if($insertStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Model Exam Question is added successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Model Exam Question not is added..."]);


    }

    public function edit(Request $request, $code)
    {
        $ob = GetCommon::getUserDetails($request);

        $questionCode = base64_decode($code);
        $scheduleQuestions = DB::connection($ob->db)->table('model_exam_questions')->where('mq_ques_id', $questionCode)->first();
        
        $exCode = "-";
        $ctCode = "-";
        $exName = "-";
        $ctName = "-";
        $examName ="-";

        if(empty($scheduleQuestions)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Model Exam Code is Not Found..."]);
        }

        $examCode      = $scheduleQuestions->mq_code;
        $examOrder     = $scheduleQuestions->mq_order;
        $langCode      = $scheduleQuestions->ln_code;
        $scheduleExams = DB::connection($ob->db)->table('model_exams')->where('mq_code', $examCode)->first();

        if(!empty($scheduleExams)) {
            $exCode   = $scheduleExams->ex_code;
            $ctCode   = $scheduleExams->ct_code;
            $examName = $scheduleExams->mq_name;

            $examCategory    = DB::connection($ob->db)->table('exam_categories')->where('ct_code', $ctCode)->first();
            $subCategory     = DB::connection($ob->db)->table('exams')->where('ex_code', $exCode)->first();

            $exName = $subCategory->ex_name;
            $ctName = $examCategory->ct_name;
        }

        $utilData = ['user_name' => $ob->user."-".$ob->role."-".$ob->mode, 'user_task' => 'MOD_QUES_EDIT', 'ref_id' => $examCode."-".$questionCode, 
                            'user_agent' => GetCommon::getAgent($request), 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];
        $irStatus = Util::addLog($utilData);


        return view('aspirant.model.question.edit_question',  ['role' => $ob, 'v' => '81', 'pageName' => 'Model Exam Question', 'Questions'     => $scheduleQuestions, 
                                                                    'scheduleCode'  => base64_encode($questionCode), 'examCode' => $examCode, 'ln_code' => $langCode, 
                                                                    'examName' => $examName, 'examOrder' => $examOrder, 'exCode' => $exCode, 'exName' => $exName,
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

    
        $examQuestion = DB::connection($ob->db)->table('model_exam_questions')->where('mq_ques_id', $quesCode)->where('mq_code', $examCode)->where('mq_order', $examOrder)->first();

        if(empty($examQuestion)){
             return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "No Question Found..."]);
        }

        $utilData = ['user_name' => $ob->user."-".$ob->role."-".$ob->mode, 'user_task' => 'MOD_QUES_UPDATE', 'ref_id' => $examCode."-".$quesCode, 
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
            $qsImageUrl = ImageUpload::addS3QuestionUpload($quesCode, $file, '/questions_Images/careermate/onlineexams/');

            $imgSrc     = '<img src = "'.$qsImageUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsQuestion = str_replace("*image*", $imgSrc, $qsQuestion);
        }
        else 
        {
            if (str_contains($examQuestion->mq_question, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->mq_question, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsQuestion = str_replace("*image*", $imgSrc, $qsQuestion);
            }  
        }

        if(is_file($request->file('ans_1_url')) )
        {
            $file       = $request->file('ans_1_url');
            $ansOneUrl  = ImageUpload::addS3QuestionUpload($quesCode, $file, '/questions_Images/careermate/onlineexams/');

            $imgSrc     = '<img src = "'.$ansOneUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsOne   = str_replace("*image*", $imgSrc, $qsAnsOne);
        }
        else
        {
            if (str_contains($examQuestion->mq_ans_1, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->mq_ans_1, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsAnsOne   = str_replace("*image*", $imgSrc, $qsAnsOne);
            }  
        }

        if(is_file($request->file('ans_2_url')) )
        {
            $file       = $request->file('ans_2_url');
            $ansTwoUrl  = ImageUpload::addS3QuestionUpload($quesCode, $file, '/questions_Images/careermate/onlineexams/');

            $imgSrc     = '<img src = "'.$ansTwoUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsTwo   = str_replace("*image*", $imgSrc, $qsAnsTwo);
        }
        else
        {
            if (str_contains($examQuestion->mq_ans_2, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->mq_ans_2, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsAnsTwo   = str_replace("*image*", $imgSrc, $qsAnsTwo);
            }  
        }

        if(is_file($request->file('ans_3_url')) )
        {
            $file       = $request->file('ans_3_url');
            $ansTeeUrl  = ImageUpload::addS3QuestionUpload($quesCode, $file, '/questions_Images/careermate/onlineexams/');

            $imgSrc     = '<img src = "'.$ansTeeUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsThree = str_replace("*image*", $imgSrc, $qsAnsThree);
        }
        else
        {
            if (str_contains($examQuestion->mq_ans_3, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->mq_ans_3, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsAnsThree = str_replace("*image*", $imgSrc, $qsAnsThree);
            }  
        }

        if(is_file($request->file('ans_4_url')) )
        {
            $file       = $request->file('ans_4_url');
            $ansForUrl  = ImageUpload::addS3QuestionUpload($quesCode, $file, '/questions_Images/careermate/onlineexams/');

            $imgSrc     = '<img src = "'.$ansForUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsFour  = str_replace("*image*", $imgSrc, $qsAnsFour);
        }
        else
        {
            if (str_contains($examQuestion->mq_ans_4, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->mq_ans_4, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsAnsFour  = str_replace("*image*", $imgSrc, $qsAnsFour);
            }  
        }

        if(is_file($request->file('ques_explain_url')) )
        {
            $file       = $request->file('ques_explain_url');
            $explainUrl = ImageUpload::addS3QuestionUpload($quesCode, $file, '/questions_Images/careermate/onlineexams/');

            $imgSrc     = '<img src = "'.$explainUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsExplain  = str_replace("*image*", $imgSrc, $qsExplain);
        }
        else
        {
            if (str_contains($examQuestion->mq_explain, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->mq_explain, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsExplain  = str_replace("*image*", $imgSrc, $qsExplain);
            }  
        }


        $updateStatus = DB::connection($ob->db)->table('model_exam_questions')->where('mq_ques_id', $quesCode)->update([
                                            'mq_pattern'      => $qsPattern,
                                            'mq_seconds'     => $qsSeconds,
                                            'mq_question'    => $qsQuestion,
                                            'mq_ans_1'       => $qsAnsOne,
                                            'mq_ans_2'       => $qsAnsTwo,
                                            'mq_ans_3'       => $qsAnsThree,
                                            'mq_ans_4'       => $qsAnsFour,
                                            'mq_correct_ans' => $qsCorrect,
                                            'mq_explain'     => $qsExplain,
                                            'updated_at'     => date('Y-m-d H:i:s')
                                            ]);

        if($updateStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Model Exam Question is updated successfully.."]);
        }
        else
        {
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Model Exam Question not is updated..."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Model Exam Question not is Found..."]);
    }
}