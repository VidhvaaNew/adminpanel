<?php

namespace App\Http\Controllers\School;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\ImageUpload;

use App\Models\School\Exam\OnlineExam;
use App\Models\School\Exam\OnlineExamQuestion;
use App\Models\School\BoardDetail;
use App\Models\School\StandardDetail;
use App\Models\School\GroupDetail;
use App\Models\School\SubjectDetail;
use App\Models\School\LanguageDetail;

use DB;

class OnlineQuestionController extends Controller
{
    //
    public $version = '7';
    public $title   = 'Online Exam Question';
    public function __construct()
    {
        $this->middleware('validSchool');
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $br = new BoardDetail($ob->db);
        $st = new StandardDetail($ob->db);
        $ln = new LanguageDetail($ob->db);

        $board    = $br->get();
        $standard = $st->get();
        $language = $ln->get();
        
        return view('school.online_exam.question.view_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->title,   
                                                            'board' => $board, 'standard' => $standard, 
                                                            'languages' => $language ]);
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $daily    = new OnlineExam($ob->db);
        $question = new OnlineExamQuestion($ob->db);
        $br       = new BoardDetail($ob->db);
        $st       = new StandardDetail($ob->db);
        $gr       = new GroupDetail($ob->db);
        $sb       = new SubjectDetail($ob->db);
        $ln       = new LanguageDetail($ob->db);

        $boardCode    = trim($request->board_code);
        $standardCode = trim($request->standard_code);
        $languageCode = trim($request->language_code);
        $groupCode    = trim($request->group_code);
        $examCode     = trim($request->exam_code);

        ///echo $boardCode."---".$standardCode;

        $dailyTasks     = $daily->where('board_code', $boardCode)->where('standard_code', $standardCode)
                                ->where('language_code', $languageCode)
                                ->where('online_code', $examCode)
                                ->get();

        $boardDetail    = $br->where('board_code', $boardCode)->first();
        $standardDetail = $st->where('standard_code', $standardCode)->first();
        $language       = $ln->where('language_code', $languageCode)->first();
        $group          = $gr->get();
        $subject        = $sb->get();

        $dailyTaskQuestion = $question->where('exam_code', $examCode)
                            ->orderByRaw('CAST(qs_order as UNSIGNED) ASC')
                            ->get();
       

        if(empty($boardDetail)){
            return "Empty Board Detail";
        }

        if(empty($standardDetail)){
            return "Empty Standard Detail";
        }

        if(empty($dailyTasks)){
            return "Empty Daily Task Codes";
        }

        if(empty($dailyTaskQuestion)){
            return "Empty Daily Task Question";
        }
  
        return view('school.online_exam.question.view_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->title,  
                                                                'board' => $boardDetail, 'standard' => $standardDetail, 
                                                                'group' => $group, 'subject' => $subject, 'languages' => $language,
                                                                'boardCode' => $boardCode, 'langCode' =>$languageCode, 
                                                                'standardCode' => $standardCode, 'examCode' => $examCode,
                                                                'dailyTasks' => $dailyTasks, 'dailyTaskQuestion' => $dailyTaskQuestion]);
    }

    public function edit(Request $request, $examCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $questionCode = base64_decode($examCode);
       

        $dailyQuestion     = new OnlineExamQuestion($ob->db);
        $dailys            = new OnlineExam($ob->db);
        $br                = new BoardDetail($ob->db);
        $st                = new StandardDetail($ob->db);
        $gr                = new GroupDetail($ob->db);
        $sb                = new SubjectDetail($ob->db);
        $ln                = new LanguageDetail($ob->db);

        $examQuestions    = $dailyQuestion->where('qs_code', $questionCode)->first();
        
        $boardCode    = "";
        $boardName    = "";
        $standardCode = "";
        $standardName = "";
        $languageCode = "";
        $languageName = "";
        $groupCode    = "";
        $groupName    = "";

        if(empty($examQuestions)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Online Exam Code is Not Found..."]);
        }

        $examCode      = $examQuestions->exam_code;
        $examOrder     = $examQuestions->qs_order;
        $examDetails   = $dailys->where('online_code', $examCode)->first();

        if(empty($examDetails)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Online Exam Code is Not Found..."]);
        }

        if(!empty($examDetails)) {
            $boardCode    = $examDetails->board_code;
            $standardCode = $examDetails->standard_code;
            $languageCode = $examDetails->language_code;
            $groupCode    = $examDetails->group_code;

            $boardDetail    = $br->where('board_code', $boardCode)->first();
            $standardDetail = $st->where('standard_code', $standardCode)->first();
            $groupDetail    = $gr->where('group_code', $groupCode)->first();
            $languageDetail = $ln->where('language_code', $languageCode)->first();

            if(!empty($boardDetail)) {
                $boardName   = $boardDetail->board_name;
            }

            if(!empty($standardDetail)) {
                $standardName   = $standardDetail->standard_name;
            }

            if(!empty($groupDetail)) {
                $groupName   = $groupDetail->group_name;
            }

            if(!empty($languageDetail)) {
                $languageName   = $languageDetail->language_name;
            }
        }


        return view('school.online_exam.question.edit_question',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->title,  
                                                                    'Questions'     => $examQuestions, 
                                                                    'questionCode'  => base64_encode($questionCode),
                                                                    'examCode' => $examCode, 'ln_code' => $languageCode, 
                                                                    'examName' => $examDetails->exam_name, 'examOrder' => $examOrder,
                                                                    'boardCode' => $boardCode, 'boardName' => $boardName,
                                                                    'standardCode' => $standardCode, 'standardName' => $standardName,
                                                                    'languageCode' => $languageCode, 'languageName' => $languageName,
                                                                    'groupCode' => $groupCode, 'groupCode' => $groupName,
                                                                    ]);

    }

    public function update(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCode      = trim($request->exam_code);
        $qsCode        = trim($request->ques_code);
        $qsOrder       = trim($request->ques_order);
        $qsPattern     = trim($request->ques_pattern);
        $qsSeconds     = trim($request->ques_seconds);
        $qsQuestion    = trim($request->ques_question);
        $qsAnsOne      = trim($request->ans_1);
        $qsAnstwo      = trim($request->ans_2);
        $qsAnsThree    = trim($request->ans_3);
        $qsAnsFour     = trim($request->ans_4);
        $qsCorrect     = trim($request->correct_ans);
        $qsExplain     = trim($request->ques_explain);
        $qsCode        = base64_decode($qsCode);

        $dailyQuestion     = new OnlineExamQuestion($ob->db);
        $dailyTask         = new OnlineExam($ob->db);
        $br                = new BoardDetail($ob->db);
        $st                = new StandardDetail($ob->db);
        $gr                = new GroupDetail($ob->db);
        $sb                = new SubjectDetail($ob->db);
        $ln                = new LanguageDetail($ob->db);

        $examDetail = $dailyTask->where('online_code', $examCode)->first();

        if(!$examDetail) {
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Online Exam Code is not added..."]);
        }

        $questionStatus = $dailyQuestion->where('exam_code', $examCode)->where('qs_code', $qsCode)->first();

        if(!$questionStatus) {
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "No Question Found..."]);
        }

        $qsImageUrl    = $questionStatus->qs_image_url;
        $ansOneUrl     = $questionStatus->ans_1_image;
        $ansTwoUrl     = $questionStatus->ans_2_image;
        $ansTeeUrl     = $questionStatus->ans_3_image;
        $ansForUrl     = $questionStatus->ans_4_image;
        $explainUrl    = $questionStatus->qs_explain_image;

        if(is_file($request->file('ques_image_url')) )
        {
            $file       = $request->file('ques_image_url');
            $qsImageUrl = ImageUpload::addS3QuestionUpload($qsCode, $file, '/questions_Images/classmate/onlineexams/');
        }

        if(is_file($request->file('ans_1_url')) )
        {
            $file       = $request->file('ans_1_url');
            $ansOneUrl  = ImageUpload::addS3QuestionUpload($qsCode, $file, '/questions_Images/classmate/onlineexams/');
        }

        if(is_file($request->file('ans_2_url')) )
        {
            $file       = $request->file('ans_2_url');
            $ansTwoUrl  = ImageUpload::addS3QuestionUpload($qsCode, $file, '/questions_Images/classmate/onlineexams/');
        }

        if(is_file($request->file('ans_3_url')) )
        {
            $file       = $request->file('ans_3_url');
            $ansTeeUrl  = ImageUpload::addS3QuestionUpload($qsCode, $file, '/questions_Images/classmate/onlineexams/');
        }

        if(is_file($request->file('ans_4_url')) )
        {
            $file       = $request->file('ans_4_url');
            $ansForUrl  = ImageUpload::addS3QuestionUpload($qsCode, $file, '/questions_Images/classmate/onlineexams/');
        }

        if(is_file($request->file('ques_explain_url')) )
        {
            $file       = $request->file('ques_explain_url');
            $explainUrl = ImageUpload::addS3QuestionUpload($qsCode, $file, '/questions_Images/classmate/onlineexams/');
        }


        $updateStatus = $dailyQuestion->where('exam_code', $examCode)->where('qs_code', $qsCode)->update([
                                                        'qs_pattern'  => $qsPattern,
                                                        'qs_seconds'  => $qsSeconds,
                                                        'qs_image_url' => $qsImageUrl,
                                                        'qs_question' => $qsQuestion,
                                                        'ans_1'       => $qsAnsOne,
                                                        'ans_1_image' => $ansOneUrl,
                                                        'ans_2'       => $qsAnstwo,
                                                        'ans_2_image' => $ansTwoUrl,
                                                        'ans_3'       => $qsAnsThree,
                                                        'ans_3_image' => $ansTeeUrl,
                                                        'ans_4'       => $qsAnsFour,
                                                        'ans_4_image' => $ansForUrl,
                                                        'correct_ans' => $qsCorrect,
                                                        'qs_explain'  => $qsExplain,
                                                        'qs_explain_image'  => $explainUrl,
                                                        'updated_at'  => date('Y-m-d H:i:s')
                                                        ]);

        if($updateStatus)
        {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Online Exam Question is updated successfully.."]);
        }
        else 
        {
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Question is not updated..."]);
        }

    }

    public function create(Request $request, $examCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCode = base64_decode($examCode);

        $dailyQuestion     = new OnlineExamQuestion($ob->db);
        $dailys            = new OnlineExam($ob->db);
        $br                = new BoardDetail($ob->db);
        $st                = new StandardDetail($ob->db);
        $gr                = new GroupDetail($ob->db);
        $sb                = new SubjectDetail($ob->db);
        $ln                = new LanguageDetail($ob->db);
        
        $boardCode    = "";
        $boardName    = "";
        $standardCode = "";
        $standardName = "";
        $languageCode = "";
        $languageName = "";
        $groupCode    = "";
        $groupName    = "";
        $examDetails  = $dailys->where('online_code', $examCode)->first();

        if(empty($examDetails)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Online Exam Code is Not Found..."]);
        }

        $boardCode    = $examDetails->board_code;
        $standardCode = $examDetails->standard_code;
        $languageCode = $examDetails->language_code;
        $groupCode    = $examDetails->group_code;

        $boardDetail    = $br->where('board_code', $boardCode)->first();
        $standardDetail = $st->where('standard_code', $standardCode)->first();
        $groupDetail    = $gr->where('group_code', $groupCode)->first();
        $languageDetail = $ln->where('language_code', $languageCode)->first();

        if(!empty($boardDetail)) {
            $boardName   = $boardDetail->board_name;
        }

        if(!empty($standardDetail)) {
            $standardName   = $standardDetail->standard_name;
        }

        if(!empty($groupDetail)) {
            $groupName   = $groupDetail->group_name;
        }

        if(!empty($languageDetail)) {
            $languageName   = $languageDetail->language_name;
        }

        $qsOrders         = array();
        $questionDetails  = $dailyQuestion->where('exam_code', $examCode)->get();

        if(!empty($questionDetails))
        {
            $j = 0;
            foreach($questionDetails as $qs)
            {
                $qsOrders[$j] = $qs->qs_order;
                $j++;
            }
        }

        return view('school.online_exam.question.create_question',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->title,  
                                                                    'examCode' => $examCode, 'ln_code' => $languageCode, 
                                                                    'examName' => $examDetails->exam_name, 
                                                                    'boardCode' => $boardCode, 'boardName' => $boardName,
                                                                    'standardCode' => $standardCode, 'standardName' => $standardName,
                                                                    'languageCode' => $languageCode, 'languageName' => $languageName,
                                                                    'groupCode' => $groupCode, 'groupCode' => $groupName,
                                                                    'orders' => $qsOrders
                                                                    ]);

    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCode      = trim($request->exam_code);
        $qsOrder       = trim($request->ques_order);
        $qsPattern     = trim($request->ques_pattern);
        $qsSeconds     = trim($request->ques_seconds);
        $qsQuestion    = trim($request->ques_question);
        $qsAnsOne      = trim($request->ans_1);
        $qsAnstwo      = trim($request->ans_2);
        $qsAnsThree    = trim($request->ans_3);
        $qsAnsFour     = trim($request->ans_4);
        $qsCorrect     = trim($request->correct_ans);
        $qsExplain     = trim($request->ques_explain);
       
        $qsCode        = "-";
        $qsImageUrl    = "";
        $ansOneUrl     = "";
        $ansTwoUrl     = "";
        $ansTeeUrl     = "";
        $ansForUrl     = "";
        $explainUrl    = "";

        $dailyQuestion     = new OnlineExamQuestion($ob->db);
        $dailyTask         = new OnlineExam($ob->db);
        $br                = new BoardDetail($ob->db);
        $st                = new StandardDetail($ob->db);
        $gr                = new GroupDetail($ob->db);
        $sb                = new SubjectDetail($ob->db);
        $ln                = new LanguageDetail($ob->db);

        $examDetail = $dailyTask->where('online_code', $examCode)->first();

        if(!$examDetail) {
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Online Exam Code is not added..."]);
        }

        $getExamId  = $dailyQuestion->orderBy('id', 'DESC')->limit(1)->get();

        if(!empty($getExamId))
        {
            $examId   = $getExamId[0]->id;
            $id       = floatval($examId) +1;
            $qsCode = "OE".$id;
        }

        $questionStatus = $dailyQuestion->where('exam_code', $examCode)->where('qs_code', $qsCode)->first();

        if($questionStatus) {
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Question Code is Already Found..."]);
        }

        if(is_file($request->file('ques_image_url')) )
        {
            $file       = $request->file('ques_image_url');
            $qsImageUrl = ImageUpload::addS3QuestionUpload($qsCode, $file, '/questions_Images/classmate/onlineexams/');
        }

        if(is_file($request->file('ans_1_url')) )
        {
            $file       = $request->file('ans_1_url');
            $ansOneUrl  = ImageUpload::addS3QuestionUpload($qsCode, $file, '/questions_Images/classmate/onlineexams/');
        }

        if(is_file($request->file('ans_2_url')) )
        {
            $file       = $request->file('ans_2_url');
            $ansTwoUrl  = ImageUpload::addS3QuestionUpload($qsCode, $file, '/questions_Images/classmate/onlineexams/');
        }

        if(is_file($request->file('ans_3_url')) )
        {
            $file       = $request->file('ans_3_url');
            $ansTeeUrl  = ImageUpload::addS3QuestionUpload($qsCode, $file, '/questions_Images/classmate/onlineexams/');
        }

        if(is_file($request->file('ans_4_url')) )
        {
            $file       = $request->file('ans_4_url');
            $ansForUrl  = ImageUpload::addS3QuestionUpload($qsCode, $file, '/questions_Images/classmate/onlineexams/');
        }

        if(is_file($request->file('ques_explain_url')) )
        {
            $file       = $request->file('ques_explain_url');
            $explainUrl = ImageUpload::addS3QuestionUpload($qsCode, $file, '/questions_Images/classmate/onlineexams/');
        }

        $insertStatus = $dailyQuestion->insert([
                                                'qs_code'     => $qsCode,
                                                'exam_code'   => $examCode,
                                                'qs_order'    => $qsOrder,
                                                'qs_pattern'  => $qsPattern,
                                                'qs_seconds'  => $qsSeconds,
                                                'qs_image_url' => $qsImageUrl,
                                                'qs_question' => $qsQuestion,
                                                'ans_1'       => $qsAnsOne,
                                                'ans_1_image' => $ansOneUrl,
                                                'ans_2'       => $qsAnstwo,
                                                'ans_2_image' => $ansTwoUrl,
                                                'ans_3'       => $qsAnsThree,
                                                'ans_3_image' => $ansTeeUrl,
                                                'ans_4'       => $qsAnsFour,
                                                'ans_4_image' => $ansForUrl,
                                                'correct_ans' => $qsCorrect,
                                                'qs_explain'  => $qsExplain,
                                                'qs_explain_image'  => $explainUrl,
                                                'qs_status'   => "1",
                                                'created_at'  => date('Y-m-d H:i:s'),
                                                'updated_at'  => date('Y-m-d H:i:s')
                                                ]);

        if($insertStatus)
        {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Online Exam Question is added successfully.."]);
        }
        else 
        {
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Question is not updated..."]);
        }

    }
}