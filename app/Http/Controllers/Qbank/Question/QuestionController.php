<?php

namespace App\Http\Controllers\Qbank\Question;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\ImageUpload;

use App\Models\QuestionBank\SubjectDetail;
use App\Models\QuestionBank\ChapterDetail;
use App\Models\QuestionBank\QuestionBankDetail;
use App\Models\QuestionBank\QuestionDetail;

class QuestionController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('validQbank');
        $this->middleware('validRole:ADMIN,DMARKETING,TYPING');
    }


    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $data = SubjectDetail::on($ob->db)->get();
        
        return view('qbank.question.entry_1',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Question Entry', 'subDetail' => $data]);
    }

    public function getCodes(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $bkYear    = trim($request->bank_year);
        $bkMonth   = trim($request->bank_month);
        $lnCode    = trim($request->ln_code);
        $sbCode    = trim($request->subject_code);

        $bkDetail = QuestionBankDetail::on($ob->db)->where('bank_year', $bkYear)
                                                    ->where('bank_month', $bkMonth)
                                                    ->where('ln_code', $lnCode)
                                                    ->where('subject_code', $sbCode)->get();

        $str = "<option value = '-'>-----Select Codes-----</option>";

        if(!empty($bkDetail)){
            foreach($bkDetail as $shed) {
                $str .= "<option value ='".$shed->bank_code."'>".$shed->bank_code."--".$shed->bank_year."--".$shed->bank_month."-".$shed->bank_title."</option>";
            }
        }
        

        echo $str;
    }

    public function indexOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $bkYear  = trim($request->bank_year);
        $bkMonth = trim($request->bank_month);
        $lnCode  = trim($request->ln_code);
        $sbCode  = trim($request->subject_code);
        $bkCode  = trim($request->bank_code);

        $data = SubjectDetail::on($ob->db)->where('subject_code', $sbCode)->first();

        if(empty($data)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Error No Subject Found!...']);
        }

        $data1 = ChapterDetail::on($ob->db)->select('chapter_code', 'chapter_name')->where('subject_code', $sbCode)->get();

        if(empty($data1)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Error No Chapter Found!...']);
        }

        return view('qbank.question.entry_2',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Question Entry', 
                                                'bkYear' => $bkYear, 'bkMonth' => $bkMonth, 'sbCode' => $sbCode, 'chapters' => $data1,
                                                'sbName' => $data->subject_name, 'lnCode' => $lnCode, 'bkCode' => $bkCode]);
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $bkCode     = trim($request->bank_code);
        $bkYear     = trim($request->bank_year);
        $bkMonth    = trim($request->bank_month);
        $lnCode     = trim($request->ln_code);
        $sbCode     = trim($request->subject_code);
        $chCode     = trim($request->ch_code);
        $qsOrder    = trim($request->ques_order);
        $qsPattern  = trim($request->ques_pattern);
        $qsSeconds  = trim($request->ques_seconds);
        $qsLevel    = trim($request->diff_level);
        $qsQuestion = trim($request->ques_question);
        $qsAnsOne   = trim($request->ans_1);
        $qsAnsTwo   = trim($request->ans_2);
        $qsAnsThree = trim($request->ans_3);
        $qsAnsFour  = trim($request->ans_4);
        $qsCorrect  = trim($request->ques_correct_ans);
        $qsExplain  = trim($request->ques_explain);

        $checkOrder = QuestionDetail::on($ob->db)->where('bank_code', $bkCode)->where('qu_order', $qsOrder)->first();

        if(!empty($checkOrder)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Question Order is already Added...']);
        }

        $insertStatus = QuestionDetail::on($ob->db)->insert(['bank_code'     => $bkCode,
                                                            'qu_order'       => $qsOrder,
                                                            'qu_pattern'     => $qsPattern,
                                                            'qu_seconds'     => $qsSeconds,
                                                            'qu_level'       => $qsLevel,
                                                            'ch_code'        => $chCode,
                                                            'qu_question'    => $qsQuestion,
                                                            'answer_1'       => $qsAnsOne,
                                                            'answer_2'       => $qsAnsTwo,
                                                            'answer_3'       => $qsAnsThree,
                                                            'answer_4'       => $qsAnsFour,
                                                            'correct_answer' => $qsCorrect,
                                                            'qu_explain'     => $qsExplain,
                                                            'qu_status'      => "1",
                                                            'created_at' => date('Y-m-d H:i:s'),
                                                            'updated_at' => date('Y-m-d H:i:s')
                                                            ]);

        if($insertStatus)
        {
            $QuesDetail = QuestionDetail::on($ob->db)->where('bank_code', $bkCode)
                                                        ->where('qu_order', $qsOrder)
                                                        ->where('qu_pattern', $qsPattern)->first();

            $quesCode   = $QuesDetail->qu_code;
            $qsImageUrl = "";
            $ansOneUrl  = "";
            $ansTwoUrl  = "";
            $ansTeeUrl  = "";
            $ansForUrl  = "";
            $explainUrl = "";

            if(is_file($request->file('ques_image_url')) )
            {
                $file       = $request->file('ques_image_url');
                $qsImageUrl = ImageUpload::addGcsQuestionUpload($quesCode, $file, '/questions_Images/questionbank/');

                $imgSrc     = '<img src = "'.$qsImageUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
                $qsQuestion = str_replace("*image*", $imgSrc, $qsQuestion);

                $updateStatus = QuestionDetail::on($ob->db)->where('qu_code', $quesCode)
                                                            ->where('bank_code', $bkCode)
                                                            ->where('qu_order', $qsOrder)
                                                            ->update(['qu_question' => $qsQuestion]);
            }

            if(is_file($request->file('ans_1_url')) )
            {
                $file       = $request->file('ans_1_url');
                $ansOneUrl  = ImageUpload::addGcsQuestionUpload($quesCode, $file, '/questions_Images/questionbank/');

                $imgSrc     = '<img src = "'.$ansOneUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
                $qsAnsOne   = str_replace("*image*", $imgSrc, $qsAnsOne);

                $updateStatus = QuestionDetail::on($ob->db)->where('qu_code', $quesCode)
                                                            ->where('bank_code', $bkCode)
                                                            ->where('qu_order', $qsOrder)
                                                            ->update(['answer_1' => $qsAnsOne]);
            }

            if(is_file($request->file('ans_2_url')) )
            {
                $file       = $request->file('ans_2_url');
                $ansTwoUrl  = ImageUpload::addGcsQuestionUpload($quesCode, $file, '/questions_Images/questionbank/');

                $imgSrc     = '<img src = "'.$ansTwoUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
                $qsAnsTwo   = str_replace("*image*", $imgSrc, $qsAnsTwo);

                $updateStatus = QuestionDetail::on($ob->db)->where('qu_code', $quesCode)
                                                            ->where('bank_code', $bkCode)
                                                            ->where('qu_order', $qsOrder)
                                                            ->update(['answer_2' => $qsAnsTwo]);
            }

            if(is_file($request->file('ans_3_url')) )
            {
                $file       = $request->file('ans_3_url');
                $ansTeeUrl  = ImageUpload::addGcsQuestionUpload($quesCode, $file, '/questions_Images/questionbank/');

                $imgSrc     = '<img src = "'.$ansTeeUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
                $qsAnsThree = str_replace("*image*", $imgSrc, $qsAnsThree);

                $updateStatus = QuestionDetail::on($ob->db)->where('qu_code', $quesCode)
                                                            ->where('bank_code', $bkCode)
                                                            ->where('qu_order', $qsOrder)
                                                            ->update(['answer_3' => $qsAnsThree]);
            }

            if(is_file($request->file('ans_4_url')) )
            {
                $file       = $request->file('ans_4_url');
                $ansForUrl  = ImageUpload::addGcsQuestionUpload($quesCode, $file, '/questions_Images/questionbank/');

                $imgSrc     = '<img src = "'.$ansForUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
                $qsAnsFour  = str_replace("*image*", $imgSrc, $qsAnsFour);

                $updateStatus = QuestionDetail::on($ob->db)->where('qu_code', $quesCode)
                                                            ->where('bank_code', $bkCode)
                                                            ->where('qu_order', $qsOrder)
                                                            ->update(['answer_4' => $qsAnsFour]);
            }

            if(is_file($request->file('ques_explain_url')) )
            {
                $file       = $request->file('ques_explain_url');
                $explainUrl = ImageUpload::addGcsQuestionUpload($quesCode, $file, '/questions_Images/questionbank/');

                $imgSrc     = '<img src = "'.$explainUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
                $qsExplain  = str_replace("*image*", $imgSrc, $qsExplain);

                $updateStatus = QuestionDetail::on($ob->db)->where('qu_code', $quesCode)
                                                            ->where('bank_code', $bkCode)
                                                            ->where('qu_order', $qsOrder)
                                                            ->update(['qu_explain' => $qsExplain]);
            }

            return redirect()->back()->with('Result', ['Status' => true, 'Message' => 'Entry is added Successfully...']);
        }
        
        return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'No Action has done...']);
    }

    public function viewOne(Request $request)
    {
        $ob   = GetCommon::getUserDetails($request);
        $data = SubjectDetail::on($ob->db)->get();
        
        return view('qbank.question.view_one', ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Question view', 'subDetail' => $data]);
    }

    public function viewTwo(Request $request)
    {
        $ob   = GetCommon::getUserDetails($request);
        $bkYear  = trim($request->bank_year);
        $bkMonth = trim($request->bank_month);
        $lnCode  = trim($request->ln_code);
        $sbCode  = trim($request->subject_code);
        $bkCode  = trim($request->bank_code);

        $data = SubjectDetail::on($ob->db)->where('subject_code', $sbCode)->first();

        if(empty($data)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Error No Subject Found!...']);
        }

        $chapters = array();
        $data1 = ChapterDetail::on($ob->db)->select('chapter_code', 'chapter_name')->where('subject_code', $sbCode)->get();

        if(empty($data1)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Error No Chapter Found!...']);
        }

        foreach($data1 as $ch){
            $chapters[$ch->chapter_code] = $ch->chapter_name;
        }

        $quDetail = QuestionDetail::on($ob->db)->where('bank_code', $bkCode)->orderByRaw("CAST(qu_order as UNSIGNED) ASC")->get();
        
        return view('qbank.question.view_two',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Question Entry', 
                                                'bkYear' => $bkYear, 'bkMonth' => $bkMonth, 'sbCode' => $sbCode, 'chapters' => $chapters,
                                                'sbName' => $data->subject_name, 'lnCode' => $lnCode, 'bkCode' => $bkCode,
                                                'quDetail' => $quDetail]);
    }

    public function edit(Request $request, $code)
    {
        $ob = GetCommon::getUserDetails($request);

        $questionCode = base64_decode($code);

        $examQuestion = QuestionDetail::on($ob->db)->where('qu_code', $questionCode)->first();
        
        $exCode = "-";
        $ctCode = "-";
        $exName = "-";
        $ctName = "-";
        $examName ="-";

        if(empty($examQuestion)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Exam Code is Not Found..."]);
        }

        $bkCode      = $examQuestion->bank_code;
        $questionBank  = QuestionBankDetail::on($ob->db)->where('bank_code', $bkCode)->first();

        if(!empty($questionBank)) {
            $examName = $questionBank->bank_title;
            $bkYear   = $questionBank->bank_year;
            $bkMonth  = $questionBank->bank_month;
            $sbCode   = $questionBank->subject_code;
            $lnCode   = $questionBank->ln_code;

            /*$examCategory    = $categories->where('ct_code', $ctCode)->first();
            $subCategory     = $exams->where('ex_code', $exCode)->first();

            $exName = $subCategory->ex_name;
            $ctName = $examCategory->ct_name;*/
        }

        $qsOrder    = $examQuestion->qu_order;
        $qsPattern  = $examQuestion->qu_pattern;
        $qsSeconds  = $examQuestion->qu_seconds;
        $qsLevel    = $examQuestion->qu_level;
        $chCode     = $examQuestion->ch_code;
        $correctAns = $examQuestion->correct_answer;

        list($qsQustion, $qsImg) = $this->checkImage($examQuestion->qu_question);
        list($ans1, $ans1Img)    = $this->checkImage($examQuestion->answer_1);
        list($ans2, $ans2Img)    = $this->checkImage($examQuestion->answer_2);
        list($ans3, $ans3Img)    = $this->checkImage($examQuestion->answer_3);
        list($ans4, $ans4Img)    = $this->checkImage($examQuestion->answer_4);
        list($qsExp, $qsExpImg)  = $this->checkImage($examQuestion->qu_explain);

        $data1 = ChapterDetail::on($ob->db)->select('chapter_code', 'chapter_name')->where('subject_code', $sbCode)->get();

        if(empty($data1)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Error No Chapter Found!...']);
        }
        

        return view('qbank.question.edit',  ['role' => $ob, 'v' => '3', 'pageName' => 'Edit Question', 
                                                                    'Questions'     => $examQuestion, 
                                                                    'questionCode'  => base64_encode($questionCode),
                                                                    'bkCode' => $bkCode, 'bkYear' => $bkYear,
                                                                    'bkMonth' => $bkMonth, 'sbCode' => $sbCode, 'examName' => $examName,
                                                                    'lnCode' => $lnCode, 'qsOrder' => $qsOrder,
                                                                    'qsPattern' => $qsPattern, 'qsSeconds' => $qsSeconds,
                                                                    'qsLevel' => $qsLevel, 'chCode' => $chCode,
                                                                    'correctAns' => $correctAns,
                                                                    'qsQustion' => $qsQustion, 'qsImg' => $qsImg,
                                                                    'ans1' => $ans1, 'ans1Img' => $ans1Img,
                                                                    'ans2' => $ans2, 'ans2Img' => $ans2Img,
                                                                    'ans3' => $ans3, 'ans3Img' => $ans3Img,
                                                                    'ans4' => $ans4, 'ans4Img' => $ans4Img,
                                                                    'qsExp' => $qsExp, 'qsExpImg' => $qsExpImg,
                                                                    'chapters' => $data1
                                                                     ]);
    }

   

    public function update(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $quesCode   = trim($request->ques_code);
        $bankCode   = trim($request->bank_code);
        $qsOrder    = trim($request->ques_order);
        $langCode   = trim($request->ln_code);
        $qsPattern  = trim($request->ques_pattern);
        $qsLevel    = trim($request->diff_level);
        $chCode     = trim($request->ch_code);
        $qsSeconds  = trim($request->ques_seconds);
        $qsQuestion = trim($request->ques_question);
        $qsAnsOne   = trim($request->ans_1);
        $qsAnsTwo   = trim($request->ans_2);
        $qsAnsThree = trim($request->ans_3);
        $qsAnsFour  = trim($request->ans_4);
        $qsCorrect  = trim($request->ques_correct_ans);
        $qsExplain  = trim($request->ques_explain);
        $quesCode   = base64_decode($quesCode);

        $examQuestion = QuestionDetail::on($ob->db)->where('qu_code', $quesCode)->where('qu_order', $qsOrder)->where('bank_code', $bankCode)->first();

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
            $qsImageUrl = ImageUpload::addGcsQuestionUpload($quesCode, $file, '/questions_Images/questionbank/');

            $imgSrc     = '<img src = "'.$qsImageUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsQuestion = str_replace("*image*", $imgSrc, $qsQuestion);
        }
        else 
        {
            if (str_contains($examQuestion->qu_question, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->qu_question, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsQuestion = str_replace("*image*", $imgSrc, $qsQuestion);
            }  
        }

        if(is_file($request->file('ans_1_url')) )
        {
            $file       = $request->file('ans_1_url');
            $ansOneUrl  = ImageUpload::addGcsQuestionUpload($quesCode, $file, '/questions_Images/questionbank/');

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
            $ansTwoUrl  = ImageUpload::addGcsQuestionUpload($quesCode, $file, '/questions_Images/questionbank/');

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
            $ansTeeUrl  = ImageUpload::addGcsQuestionUpload($quesCode, $file, '/questions_Images/questionbank/');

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
            $ansForUrl  = ImageUpload::addGcsQuestionUpload($quesCode, $file, '/questions_Images/questionbank/');

            $imgSrc     = '<img src = "'.$ansForUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsAnsFour  = str_replace("*image*", $imgSrc, $qsAnsFour);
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

                $qsAnsFour  = str_replace("*image*", $imgSrc, $qsAnsFour);
            }  
        }

        if(is_file($request->file('ques_explain_url')) )
        {
            $file       = $request->file('ques_explain_url');
            $explainUrl = ImageUpload::addGcsQuestionUpload($quesCode, $file, '/questions_Images/questionbank/');

            $imgSrc     = '<img src = "'.$explainUrl.'" style = "max-width:100%;height:auto;" alt = "image" />';
            $qsExplain  = str_replace("*image*", $imgSrc, $qsExplain);
        }
        else
        {
            if (str_contains($examQuestion->qu_explain, '<img ')) 
            {
                $matches = array();
                $imgSrc  = "";

                preg_match('/(<)([img])(\w+)([^>]*>)/', $examQuestion->qu_explain, $matches);

                if(sizeof($matches) > 0){
                    $imgSrc = $matches[0];
                }

                $qsExplain  = str_replace("*image*", $imgSrc, $qsExplain);
            }  
        }

        $updateStatus = QuestionDetail::on($ob->db)->where('qu_code', $quesCode)->where('qu_order', $qsOrder)->where('bank_code', $bankCode)
                                    ->update([
                                            'qu_pattern'     => $qsPattern,
                                            'qu_seconds'     => $qsSeconds,
                                            'qu_level'       => $qsLevel,
                                            'ch_code'        => $chCode,
                                            'qu_question'    => $qsQuestion,
                                            'answer_1'       => $qsAnsOne,
                                            'answer_2'       => $qsAnsTwo,
                                            'answer_3'       => $qsAnsThree,
                                            'answer_4'       => $qsAnsFour,
                                            'correct_answer' => $qsCorrect,
                                            'qu_explain'     => $qsExplain,
                                            'updated_at'     => date('Y-m-d H:i:s')
                                            ]);

        if($updateStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Question is updated successfully.."]);
        }
        else
        {
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Question not is updated..."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Question not is Found..."]);
    }


    public function checkImage($content)
    {
        $matches = array();
        $imgSrc  = "<img src = '".url('assets/img/placeholder.jpg')."' style = 'height:50px; width:100px;' alt = 'No Image' />";
        $string  = $content;
        if (str_contains($content, '<img ')) 
        { 
          $string =  preg_replace('/(<)([img])(\w+)([^>]*>)/', '*image*', $content); 
          preg_match('/(<)([img])(\w+)([^>]*>)/', $content, $matches);

          if(sizeof($matches) > 0){
            $imgSrc = $matches[0];
          }
        }
        
        return array($string, $imgSrc);

    }
}