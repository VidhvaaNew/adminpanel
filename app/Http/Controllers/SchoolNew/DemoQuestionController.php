<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\ImageUpload;
use DB;
use Session;


class DemoQuestionController extends Controller
{
    public $version = '81';
    public $title   = 'Demo Exam Question';
	public function __construct()
    {
        $this->middleware('validSchoolV2');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
        $scheduleExams = DB::connection($ob->db)->table('demo_exams')->orderBy('id', 'DESC')->get();
    	return view('newschool.demo.question.view_question_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->title, 'schedules' => $scheduleExams ]);
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCode = trim($request->exam_code);
        $langCode = trim($request->ln_code);

        $scheduleQuestions = DB::connection($ob->db)->table('demo_exam_questions')->where('exam_code', $examCode)
                                                        ->orderByRaw("CAST(qs_order as UNSIGNED) ASC")->get();
        
        return view('newschool.demo.question.view_question_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->title, 
                                                                'scheduleQuestions' => $scheduleQuestions, 'examCode' => $examCode, 'langCode' => $langCode ]);
    }

    public function viewPrint(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCode = trim($request->exam_code);
        $langCode = trim($request->ln_code);

        $scheduleQuestions = DB::connection($ob->db)->table('demo_exam_questions')
                                        ->where('exam_code', $examCode)->where('ln_code', $langCode)->orderByRaw("CAST(qs_order as UNSIGNED) ASC")->get();
        
        return view('newschool.demo.question.view_question_print',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->title, 
                                                                'scheduleQuestions' => $scheduleQuestions, 'examCode' => $examCode, 'langCode' => $langCode,
                                                                ]);
    }

    public function getExamCodes(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode = trim($request->cat_code);
        $exCode  = trim($request->ex_code);
        $scheduleExams = DB::connection($ob->db)->table('demo_exams')->where('ct_code', $catCode)->where('ex_code', $exCode)->orderBy('id', 'DESC')->get();

        $str = "<option value = '-'>-----Select Plan-----</option>";
        foreach($scheduleExams as $shed) {
            $str .= "<option value ='".$shed->exam_code."'>".$shed->exam_code."--".$shed->dy_name."</option>";
        }

        echo $str;
    }


    public function create(Request $request, $code, $langCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCode = base64_decode($code);
        $langCode = base64_decode($langCode);
        $exCode   = "-";
        $ctCode   = "-";
        $exName   = "-";
        $ctName   = "-";
        $examName ="-";

        $scheduleExams = DB::connection($ob->db)->table('demo_exams')->where('dem_code', $examCode)->first();

        if(!empty($scheduleExams)) {
            $examName = $scheduleExams->dem_name;
        }
        return view('newschool.demo.question.create_question',  ['role' => $ob, 'v' => $this->version, 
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

        $getExamId  = DB::connection($ob->db)->table('demo_exam_questions')->orderBy('id', 'DESC')->limit(1)->get();;

        if(!empty($getExamId))
        {
            $examId   = $getExamId[0]->id;
            $idValue  = 10000;
            $id       = floatval($idValue) + floatval($examId);
            $quesCode = "DM".$id;
        }

        $scheduleQuestions = DB::connection($ob->db)->table('demo_exam_questions')->where('qs_code', $quesCode)->first();

        if(!empty($scheduleExams)) {
           $quesCode = "DM".$id."1";
        }

        $scheduleQuestionOrder = DB::connection($ob->db)->table('demo_exam_questions')->where('exam_code', $examCode)->where('ln_code', $langCode)
        								->where('qs_order', $examOrder)->first();

        if(!empty($scheduleQuestionOrder)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Demo Exam Question Order is already added..."]);
        }

        //Add Image for Questions
        $qsImageUrl    = "";
        $ansOneUrl     = "";
        $ansTwoUrl     = "";
        $ansTeeUrl     = "";
        $ansForUrl     = "";
        $explainUrl    = "";

        if(is_file($request->file('ques_image_url')) )
        {
            $file       = $request->file('ques_image_url');
            $qsImageUrl = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/demoexam/');

            $imgSrc     = '<img src = "'.$qsImageUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsQuestion = str_replace("*image*", $imgSrc, $qsQuestion);
        }

        if(is_file($request->file('ans_1_url')) )
        {
            $file       = $request->file('ans_1_url');
            $ansOneUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/demoexam/');

            $imgSrc     = '<img src = "'.$ansOneUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsOne   = str_replace("*image*", $imgSrc, $qsAnsOne);
        }

        if(is_file($request->file('ans_2_url')) )
        {
            $file       = $request->file('ans_2_url');
            $ansTwoUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/demoexam/');

            $imgSrc     = '<img src = "'.$ansTwoUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsTwo   = str_replace("*image*", $imgSrc, $qsAnsTwo);
        }

        if(is_file($request->file('ans_3_url')) )
        {
            $file       = $request->file('ans_3_url');
            $ansTeeUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/demoexam/');

            $imgSrc     = '<img src = "'.$ansTeeUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsThree = str_replace("*image*", $imgSrc, $qsAnsThree);
        }

        if(is_file($request->file('ans_4_url')) )
        {
            $file       = $request->file('ans_4_url');
            $ansForUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/demoexam/');

            $imgSrc     = '<img src = "'.$ansForUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsFour  = str_replace("*image*", $imgSrc, $qsAnsFour);
        }

        if(is_file($request->file('ques_explain_url')) )
        {
            $file       = $request->file('ques_explain_url');
            $explainUrl = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/demoexam/');

            $imgSrc     = '<img src = "'.$explainUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsExplain  = str_replace("*image*", $imgSrc, $qsExplain);
        }

        $insertStatus = DB::connection($ob->db)->table('demo_exam_questions')->insert(['qs_code'     => $quesCode,
                                            'exam_code'        => $examCode,
                                            'ln_code'        => $langCode,
                                            'qs_order'       => $examOrder,
                                            'qs_pattern'     => $qsPattern,
                                            'qs_seconds'     => $qsSeconds,
                                            'qs_question'    => $qsQuestion,
                                            'answer_1'       => $qsAnsOne,
                                            'answer_2'       => $qsAnsTwo,
                                            'answer_3'       => $qsAnsThree,
                                            'answer_4'       => $qsAnsFour,
                                            'correct_ans'    => $qsCorrect,
                                            'qs_explain'     => $qsExplain,
                                            'created_at'     => date('Y-m-d H:i:s'),
                                            'updated_at'     => date('Y-m-d H:i:s')
                                            ]);

        if($insertStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Demo Exam Question is added successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Demo Exam Question not is added..."]);


    }

    public function edit(Request $request, $code)
    {
        $ob = GetCommon::getUserDetails($request);

        $questionCode = base64_decode($code);
        $scheduleQuestions = DB::connection($ob->db)->table('demo_exam_questions')->where('qs_code', $questionCode)->first();
        
        $exCode = "-";
        $ctCode = "-";
        $exName = "-";
        $ctName = "-";
        $examName ="-";

        if(empty($scheduleQuestions)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Demo Exam Code is Not Found..."]);
        }

        $examCode      = $scheduleQuestions->exam_code;
        $examOrder     = $scheduleQuestions->qs_order;
        $langCode      = $scheduleQuestions->ln_code;
        $scheduleExams = DB::connection($ob->db)->table('demo_exams')->where('dem_code', $examCode)->first();

        if(!empty($scheduleExams)) {
            $examName = $scheduleExams->dem_name;
        }


        return view('newschool.demo.question.edit_question',  ['role' => $ob, 'v' => $this->version, 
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

        $examQuestion = DB::connection($ob->db)->table('demo_exam_questions')->where('qs_code', $quesCode)->where('exam_code', $examCode)->where('qs_order', $examOrder)->first();

        if(empty($examQuestion)){
             return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "No Question Found..."]);
        }

        $qsImageUrl    = "";
        $ansOneUrl     = "";
        $ansTwoUrl     = "";
        $ansTeeUrl     = "";
        $ansForUrl     = "";
        $explainUrl    = "";

        if(is_file($request->file('ques_image_url')) )
        {
            $file       = $request->file('ques_image_url');
            $qsImageUrl = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/demoexam/');

            $imgSrc     = '<img src = "'.$qsImageUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsQuestion = str_replace("*image*", $imgSrc, $qsQuestion);
        }
        else 
        {
            if (str_contains($examQuestion->qs_question, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->qs_question, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsQuestion = str_replace("*image*", $imgSrc, $qsQuestion);
            }  
        }

        if(is_file($request->file('ans_1_url')) )
        {
            $file       = $request->file('ans_1_url');
            $ansOneUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/demoexam/');

            $imgSrc     = '<img src = "'.$ansOneUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsOne   = str_replace("*image*", $imgSrc, $qsAnsOne);
        }
        else
        {
            if (str_contains($examQuestion->answer_1, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->answer_1, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsAnsOne   = str_replace("*image*", $imgSrc, $qsAnsOne);
            }  
        }

        if(is_file($request->file('ans_2_url')) )
        {
            $file       = $request->file('ans_2_url');
            $ansTwoUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/demoexam/');

            $imgSrc     = '<img src = "'.$ansTwoUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsTwo   = str_replace("*image*", $imgSrc, $qsAnsTwo);
        }
        else
        {
            if (str_contains($examQuestion->answer_2, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->answer_2, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsAnsTwo   = str_replace("*image*", $imgSrc, $qsAnsTwo);
            }  
        }

        if(is_file($request->file('ans_3_url')) )
        {
            $file       = $request->file('ans_3_url');
            $ansTeeUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/demoexam/');

            $imgSrc     = '<img src = "'.$ansTeeUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsThree = str_replace("*image*", $imgSrc, $qsAnsThree);
        }
        else
        {
            if (str_contains($examQuestion->answer_3, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->answer_3, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsAnsThree = str_replace("*image*", $imgSrc, $qsAnsThree);
            }  
        }

        if(is_file($request->file('ans_4_url')) )
        {
            $file       = $request->file('ans_4_url');
            $ansForUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/demoexam/');

            $imgSrc     = '<img src = "'.$ansForUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsFour  = str_replace("*image*", $imgSrc, $qsAnsFour);
        }
        else
        {
            if (str_contains($examQuestion->answer_4, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->answer_4, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsAnsFour  = str_replace("*image*", $imgSrc, $qsAnsFour);
            }  
        }

        if(is_file($request->file('ques_explain_url')) )
        {
            $file       = $request->file('ques_explain_url');
            $explainUrl = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/demoexam/');

            $imgSrc     = '<img src = "'.$explainUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsExplain  = str_replace("*image*", $imgSrc, $qsExplain);
        }
        else
        {
            if (str_contains($examQuestion->qs_explain, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->qs_explain, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsExplain  = str_replace("*image*", $imgSrc, $qs_explain);
            }  
        }

        $updateStatus = DB::connection($ob->db)->table('demo_exam_questions')->where('qs_code', $quesCode)
                                ->where('exam_code', $examCode)->where('qs_order', $examOrder)
                                        ->update([
                                            'qs_pattern'      => $qsPattern,
                                            'qs_seconds'     => $qsSeconds,
                                            'qs_question'    => $qsQuestion,
                                            'answer_1'       => $qsAnsOne,
                                            'answer_2'       => $qsAnsTwo,
                                            'answer_3'       => $qsAnsThree,
                                            'answer_4'       => $qsAnsFour,
                                            'correct_ans' => $qsCorrect,
                                            'qs_explain'     => $qsExplain,
                                            'updated_at'     => date('Y-m-d H:i:s')
                                            ]);

            if($updateStatus) {
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Demo Exam Question is updated successfully.."]);
            }
            else
            {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Demo Exam Question not is updated..."]);
            }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Demo Exam Question not is Found..."]);
    }
}