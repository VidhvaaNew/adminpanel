<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\ImageUpload;
use DB;
use Session;


class DailyQuestionController extends Controller
{
    public $version = '8';
    public $title   = 'Daily Task Question';
	public function __construct()
    {
        $this->middleware('validSchoolV2');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $scheduleExams = DB::connection($ob->db)->table('daily_tasks')->orderBy('id', 'DESC')->get();
        $examCategory  = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory   = DB::connection($ob->db)->table('exams')->get();
    	
    	return view('newschool.daily.question.view_question_one',  ['role' => $ob, 'v' => $this->version, 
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

        $scheduleQuestions = DB::connection($ob->db)->table('daily_task_questions')->where('dy_code', $examCode)
                                                        ->orderByRaw("CAST(dy_order as UNSIGNED) ASC")->get();
        $examCategory      = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory       = DB::connection($ob->db)->table('exams')->get();
        
        return view('newschool.daily.question.view_question_two',  ['role' => $ob, 'v' => $this->version, 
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

        $scheduleQuestions = DB::connection($ob->db)->table('daily_task_questions')
                                        ->where('dy_code', $examCode)->where('ln_code', $langCode)->orderByRaw("CAST(dy_order as UNSIGNED) ASC")->get();
        $examCategory      = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory       = DB::connection($ob->db)->table('exams')->get();
        
        return view('newschool.daily.question.view_question_print',  ['role' => $ob, 'v' => $this->version, 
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
        $scheduleExams = DB::connection($ob->db)->table('daily_tasks')->where('ct_code', $catCode)
                                            ->where('ex_code', $exCode)->orderBy('id', 'DESC')->get();

        $str = "<option value = '-'>-----Select Plan-----</option>";
        foreach($scheduleExams as $shed) {
            $str .= "<option value ='".$shed->dy_code."'>".$shed->dy_code."--".$shed->dy_name."</option>";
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

        $scheduleExams = DB::connection($ob->db)->table('daily_tasks')->where('dy_code', $examCode)->first();

        if(!empty($scheduleExams)) {
            $exCode   = $scheduleExams->ex_code;
            $ctCode   = $scheduleExams->ct_code;
            $examName = $scheduleExams->dy_name;

            $examCategory    = DB::connection($ob->db)->table('exam_categories')->where('ct_code', $ctCode)->first();
            $subCategory     = DB::connection($ob->db)->table('exams')->where('ex_code', $exCode)->first();

            $exName = $subCategory->ex_name;
            $ctName = $examCategory->ct_name;
        }
        return view('newschool.daily.question.create_question',  ['role' => $ob, 'v' => $this->version, 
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

        $getExamId  = DB::connection($ob->db)->table('daily_task_questions')->orderBy('id', 'DESC')->limit(1)->get();;

        if(!empty($getExamId))
        {
            $examId   = $getExamId[0]->id;
            $idValue  = 10000;
            $id       = floatval($idValue) + floatval($examId);
            $quesCode = "DT".$id;
        }

        $scheduleQuestions = DB::connection($ob->db)->table('daily_task_questions')->where('dy_ques_id', $quesCode)->first();

        if(!empty($scheduleExams)) {
           $quesCode = "OL".$id."1";
        }

        $scheduleQuestionOrder = DB::connection($ob->db)->table('daily_task_questions')->where('dy_code', $examCode)->where('ln_code', $langCode)
        								->where('dy_order', $examOrder)->first();

        if(!empty($scheduleQuestionOrder)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Daily Task Question Order is already added..."]);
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
            $qsImageUrl = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/dailytask/');

            $imgSrc     = '<img src = "'.$qsImageUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsQuestion = str_replace("*image*", $imgSrc, $qsQuestion);
        }

        if(is_file($request->file('ans_1_url')) )
        {
            $file       = $request->file('ans_1_url');
            $ansOneUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/dailytask/');

            $imgSrc     = '<img src = "'.$ansOneUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsOne   = str_replace("*image*", $imgSrc, $qsAnsOne);
        }

        if(is_file($request->file('ans_2_url')) )
        {
            $file       = $request->file('ans_2_url');
            $ansTwoUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/dailytask/');

            $imgSrc     = '<img src = "'.$ansTwoUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsTwo   = str_replace("*image*", $imgSrc, $qsAnsTwo);
        }

        if(is_file($request->file('ans_3_url')) )
        {
            $file       = $request->file('ans_3_url');
            $ansTeeUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/dailytask/');

            $imgSrc     = '<img src = "'.$ansTeeUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsThree = str_replace("*image*", $imgSrc, $qsAnsThree);
        }

        if(is_file($request->file('ans_4_url')) )
        {
            $file       = $request->file('ans_4_url');
            $ansForUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/dailytask/');

            $imgSrc     = '<img src = "'.$ansForUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsFour  = str_replace("*image*", $imgSrc, $qsAnsFour);
        }

        if(is_file($request->file('ques_explain_url')) )
        {
            $file       = $request->file('ques_explain_url');
            $explainUrl = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/dailytask/');

            $imgSrc     = '<img src = "'.$explainUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsExplain  = str_replace("*image*", $imgSrc, $qsExplain);
        }

        $insertStatus = DB::connection($ob->db)->table('daily_task_questions')->insert(['dy_ques_id'     => $quesCode,
                                            'dy_code'        => $examCode,
                                            'ln_code'        => $langCode,
                                            'dy_order'       => $examOrder,
                                            'dy_pattern'     => $qsPattern,
                                            'dy_seconds'     => $qsSeconds,
                                            'dy_image_name'  => "",
                                            'dy_question'    => $qsQuestion,
                                            'dy_ans_1'       => $qsAnsOne,
                                            'dy_ans_2'       => $qsAnsTwo,
                                            'dy_ans_3'       => $qsAnsThree,
                                            'dy_ans_4'       => $qsAnsFour,
                                            'dy_correct_ans' => $qsCorrect,
                                            'dy_explain'     => $qsExplain,
                                            'dy_explain_image_name' => "",
                                            'created_at'     => date('Y-m-d H:i:s'),
                                            'updated_at'     => date('Y-m-d H:i:s')
                                            ]);

        if($insertStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Daily Task Question is added successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Daily Task Question not is added..."]);


    }

    public function edit(Request $request, $code)
    {
        $ob = GetCommon::getUserDetails($request);

        $questionCode = base64_decode($code);
        $scheduleQuestions = DB::connection($ob->db)->table('daily_task_questions')->where('dy_ques_id', $questionCode)->first();
        
        $exCode = "-";
        $ctCode = "-";
        $exName = "-";
        $ctName = "-";
        $examName ="-";

        if(empty($scheduleQuestions)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Daily Task Code is Not Found..."]);
        }

        $examCode      = $scheduleQuestions->dy_code;
        $examOrder     = $scheduleQuestions->dy_order;
        $langCode      = $scheduleQuestions->ln_code;
        $scheduleExams = DB::connection($ob->db)->table('daily_tasks')->where('dy_code', $examCode)->first();

        if(!empty($scheduleExams)) {
            $exCode   = $scheduleExams->ex_code;
            $ctCode   = $scheduleExams->ct_code;
            $examName = $scheduleExams->dy_name;

            $examCategory    = DB::connection($ob->db)->table('exam_categories')->where('ct_code', $ctCode)->first();
            $subCategory     = DB::connection($ob->db)->table('exams')->where('ex_code', $exCode)->first();

            $exName = $subCategory->ex_name;
            $ctName = $examCategory->ct_name;
        }


        return view('newschool.daily.question.edit_question',  ['role' => $ob, 'v' => $this->version, 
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

        $examQuestion = DB::connection($ob->db)->table('daily_task_questions')->where('dy_ques_id', $quesCode)
        							->where('dy_code', $examCode)->where('dy_order', $examOrder)->first();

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
            $qsImageUrl = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/dailytask/');

            $imgSrc     = '<img src = "'.$qsImageUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsQuestion = str_replace("*image*", $imgSrc, $qsQuestion);
        }
        else 
        {
            if (str_contains($examQuestion->dy_question, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->dy_question, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsQuestion = str_replace("*image*", $imgSrc, $qsQuestion);
            }  
        }

        if(is_file($request->file('ans_1_url')) )
        {
            $file       = $request->file('ans_1_url');
            $ansOneUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/dailytask/');

            $imgSrc     = '<img src = "'.$ansOneUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsOne   = str_replace("*image*", $imgSrc, $qsAnsOne);
        }
        else
        {
            if (str_contains($examQuestion->dy_ans_1, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->dy_ans_1, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsAnsOne   = str_replace("*image*", $imgSrc, $qsAnsOne);
            }  
        }

        if(is_file($request->file('ans_2_url')) )
        {
            $file       = $request->file('ans_2_url');
            $ansTwoUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/dailytask/');

            $imgSrc     = '<img src = "'.$ansTwoUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsTwo   = str_replace("*image*", $imgSrc, $qsAnsTwo);
        }
        else
        {
            if (str_contains($examQuestion->dy_ans_2, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->dy_ans_2, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsAnsTwo   = str_replace("*image*", $imgSrc, $qsAnsTwo);
            }  
        }

        if(is_file($request->file('ans_3_url')) )
        {
            $file       = $request->file('ans_3_url');
            $ansTeeUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/dailytask/');

            $imgSrc     = '<img src = "'.$ansTeeUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsThree = str_replace("*image*", $imgSrc, $qsAnsThree);
        }
        else
        {
            if (str_contains($examQuestion->dy_ans_3, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->dy_ans_3, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsAnsThree = str_replace("*image*", $imgSrc, $qsAnsThree);
            }  
        }

        if(is_file($request->file('ans_4_url')) )
        {
            $file       = $request->file('ans_4_url');
            $ansForUrl  = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/dailytask/');

            $imgSrc     = '<img src = "'.$ansForUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsFour  = str_replace("*image*", $imgSrc, $qsAnsFour);
        }
        else
        {
            if (str_contains($examQuestion->dy_ans_4, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->dy_ans_4, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsAnsFour  = str_replace("*image*", $imgSrc, $qsAnsFour);
            }  
        }

        if(is_file($request->file('ques_explain_url')) )
        {
            $file       = $request->file('ques_explain_url');
            $explainUrl = ImageUpload::addAzureUpload($quesCode, $file, '/questions_Images/classmate/dailytask/');

            $imgSrc     = '<img src = "'.$explainUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsExplain  = str_replace("*image*", $imgSrc, $qsExplain);
        }
        else
        {
            if (str_contains($examQuestion->dy_explain, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->dy_explain, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsExplain  = str_replace("*image*", $imgSrc, $qsExplain);
            }  
        }

        $updateStatus = DB::connection($ob->db)->table('daily_task_questions')->where('dy_ques_id', $quesCode)
                                ->where('dy_code', $examCode)->where('dy_order', $examOrder)
                                        ->update([
                                            'dy_pattern'      => $qsPattern,
                                            'dy_seconds'     => $qsSeconds,
                                            'dy_question'    => $qsQuestion,
                                            'dy_ans_1'       => $qsAnsOne,
                                            'dy_ans_2'       => $qsAnsTwo,
                                            'dy_ans_3'       => $qsAnsThree,
                                            'dy_ans_4'       => $qsAnsFour,
                                            'dy_correct_ans' => $qsCorrect,
                                            'dy_explain'     => $qsExplain,
                                            'updated_at'     => date('Y-m-d H:i:s')
                                            ]);

            if($updateStatus) {
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Daily Task Question is updated successfully.."]);
            }
            else
            {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Daily Task Question not is updated..."]);
            }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Daily Task Question not is Found..."]);
    }
}