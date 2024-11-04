<?php

namespace App\Http\Controllers\Qbank\Move;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\ImageUpload;

use App\Models\QuestionBank\SubjectDetail;
use App\Models\QuestionBank\ChapterDetail;
use App\Models\QuestionBank\QuestionBankDetail;
use App\Models\QuestionBank\QuestionDetail;
use App\Models\QuestionBank\QuestionMoveDetail;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;

use App\Models\Aspirant\Staging\DailyTask;
use App\Models\Aspirant\Staging\OnlineExam;
use App\Models\Aspirant\Staging\ModelExam;
use App\Models\Aspirant\Staging\ScheduleExam;

use App\Models\Aspirant\Staging\DailyTaskQuestion;
use App\Models\Aspirant\Staging\OnlineExamQuestion;
use App\Models\Aspirant\Staging\ModelExamQuestion;
use App\Models\Aspirant\Staging\ScheduleExamQuestion;

class QuestionMoveController extends Controller
{
    //
    private $prodDB  = "prod-asp-db";
    private $classDB = "neet-sch-db";
    private $scholDB = "prod-sch-db";

    public function __construct()
    {
        $this->middleware('validQbank');
        $this->middleware('validRole:ADMIN,DMARKETING,TYPING');
    }

    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$categories = new ExamCategory($this->prodDB);
        $exams      = new Exam($this->prodDB);

        $examCategory  = $categories->where('ct_status', '1')->get();
        $subCategory   = $exams->get();
        $subDetail     = SubjectDetail::on($ob->db)->select('subject_code', 'subject_name')->where('subject_status', '1')->get(); 

        if(empty($subDetail)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Subject Name is already found...']);
        }
       
    	return view('qbank.move.index_1',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Question Move',
    											'category' => $examCategory, 'subCategory' =>$subCategory, 
                                                'subDetail' => $subDetail ]);
    }

    public function getExam(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode = trim($request->cat_code);
        $trCode = trim($request->tar_cat);

        if($trCode == "PROD_ASP"){
            $exams   = new Exam($this->prodDB);
        }
        else if($trCode == "SCHOOL-V2"){
            $exams   = new Exam($this->classDB);
        }
        
        $subCategory  = $exams->where('ct_code', $catCode)->get();

        $str = "<option value =''>---Select sub Category--</option>";
        if(!empty($subCategory))
        {
            foreach($subCategory as $ext)
            {
                $str .= "<option value ='".$ext->ex_code."'>".$ext->ex_code."--".$ext->ex_name."</option>";
            }
        }
        
        echo $str;
    }

    public function getTargetCategory(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $trCode = trim($request->tar_cat);
        $examCategory = array();

        if($trCode == "PROD_ASP"){
            $examCategory   = new ExamCategory($this->prodDB);
        }
        else if($trCode == "SCHOOL-V2"){
            $examCategory   = new ExamCategory($this->classDB);
        }
        
        $examCategories  = $examCategory->where('ct_status', '1')->get();

        $str = "<option value =''>---Select Category--</option>";
        if(!empty($examCategories))
        {
            foreach($examCategories as $ext)
            {
                $str .= "<option value ='".$ext->ct_code."'>".$ext->ct_code."--".$ext->ct_name."</option>";
            }
        }
        
        echo $str;
    }

    public function getExamCodes(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode = trim($request->cat_code);
        $exCode  = trim($request->ex_code);
        $exType  = trim($request->ex_type);
        $trCode = trim($request->tar_cat);
        $str     = "<option value =''>---Select Exam Code--</option>";

        if($exType == "DAILY_TASK")
        {
            if($trCode == "PROD_ASP"){
                $exams     = new DailyTask($this->prodDB);
            }
            else if($trCode == "SCHOOL-V2") {
                $exams     = new DailyTask($this->classDB);
            }
            $examCodes = $exams->where('ct_code', $catCode)->where('ex_code', $exCode)->orderby('dy_code', 'DESC')->get();

            if(!empty($examCodes)) {
                foreach($examCodes as $ext) {
                    $str .= "<option value ='".$ext->dy_code."'>".$ext->dy_code."-".$ext->dy_name."</option>";
                }
            }
        }
        else if($exType == "MODEL_EXAM")
        {
            if($trCode == "PROD_ASP"){
                $exams = new ModelExam($this->prodDB);
            }
            else if($trCode == "SCHOOL-V2") {
                $exams = new ModelExam($this->classDB);
            }
            $examCodes = $exams->where('ct_code', $catCode)->where('ex_code', $exCode)->orderby('mq_code', 'DESC')->get();

            if(!empty($examCodes)) {
                foreach($examCodes as $ext) {
                    $str .= "<option value ='".$ext->mq_code."'>".$ext->mq_code."-".$ext->mq_name."</option>";
                }
            }
        }
        else if($exType == "ONLINE_EXAM")
        {
            if($trCode == "PROD_ASP"){
                $exams = new OnlineExam($this->prodDB);
            }
            else if($trCode == "SCHOOL-V2") {
                $exams = new OnlineExam($this->classDB);
            }
            $examCodes = $exams->where('ct_code', $catCode)->where('ex_code', $exCode)->orderby('on_code', 'DESC')->get();

            if(!empty($examCodes)) {
                foreach($examCodes as $ext) {
                    $str .= "<option value ='".$ext->on_code."'>".$ext->on_code."-".$ext->on_name."</option>";
                }
            }
        }
        else if($exType == "SCHEDULE_EXAM")
        {
            if($trCode == "PROD_ASP"){
                $exams = new ScheduleExam($this->prodDB);
            }
            else if($trCode == "SCHOOL-V2") {
                $exams = new ScheduleExam($this->classDB);
            }
            $examCodes = $exams->where('ct_code', $catCode)->where('ex_code', $exCode)->orderby('sh_code', 'DESC')->get();

            if(!empty($examCodes)) {
                foreach($examCodes as $ext) {
                    $str .= "<option value ='".$ext->sh_code."'>".$ext->sh_code."-".$ext->exam_name."</option>";
                }
            }
        }
        

        echo $str;
    }

    public function moveTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examPattern = trim($request->exam_pattern);
        $lnCode      = trim($request->target_lncode);
        $examCode    = trim($request->exam_code);
        $startOrder  = trim($request->start_no);

        $bankCode    = trim($request->bank_code);
        $fromNo      = trim($request->from_no);
        $toNo        = trim($request->to_no);

        $request->session()->put('examPattern', $examPattern);
        $request->session()->put('lnCode', $lnCode);
        $request->session()->put('examCode', $examCode);
        $request->session()->put('startOrder', $startOrder);

        $request->session()->put('bankCode', $bankCode);
        $request->session()->put('fromNo', $fromNo);
        $request->session()->put('toNo', $toNo);

        return redirect('qbank/question/move/three');

    }

    public function moveThree(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examPattern = $request->session()->get('examPattern');
        $lnCode      = $request->session()->get('lnCode');
        $examCode    = $request->session()->get('examCode');
        $startOrder  = $request->session()->get('startOrder');

        $bankCode    = $request->session()->get('bankCode');
        $fromNo      = $request->session()->get('fromNo');
        $toNo        = $request->session()->get('toNo');

        $QuesDetail = QuestionDetail::on($ob->db)
                            ->select('qu_pattern', 'qu_seconds', 'qu_question', 'answer_1','answer_2','answer_3','answer_4',
                                'correct_answer', 'qu_explain')
                            ->where('bank_code', $bankCode)
                            ->whereBetween('qu_code', [$fromNo, $toNo])->get();

        if(empty($QuesDetail)){
            return "No Questions found..";
        }

        return view('qbank.move.index_2',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Question Move',
                                                'examPattern' => $examPattern, 'lnCode' =>$lnCode, 
                                                'examCode' => $examCode, 'startOrder' => $startOrder,
                                                'bankCode' => $bankCode, 'fromNo' => $fromNo, 'toNo' => $toNo, 
                                                'QuesDetail' => $QuesDetail ]);

    }

    public function moveFour(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examPattern = trim($request->examPattern);
        $lnCode      = trim($request->lnCode);
        $examCode    = trim($request->examCode);
        $startOrder  = trim($request->startOrder);

        $bankCode    = trim($request->bankCode);
        $fromNo      = trim($request->fromNo);
        $toNo        = trim($request->toNo);

        $dateTime    = date("Y-m-d H:i:s");

        $QuesDetail = QuestionDetail::on($ob->db)
                            ->select('qu_pattern', 'qu_seconds', 'qu_question', 'answer_1','answer_2','answer_3','answer_4',
                                'correct_answer', 'qu_explain')
                            ->where('bank_code', $bankCode)
                            ->whereBetween('qu_code', [$fromNo, $toNo])->get();

        $k      = 0;
        $status = false;
        $output = "No Questions move...";

        foreach($QuesDetail as $ques)
        {
            $quCode     = rand(100000, 999999);
            $quPattern  = $ques->qu_pattern;
            $quSeconds  = $ques->qu_seconds;
            $quQuestion = $ques->qu_question;
            $ansOne     = $ques->answer_1;
            $ansTwo     = $ques->answer_2;
            $ansThree   = $ques->answer_3;
            $ansFour    = $ques->answer_4;
            $correctAns = $ques->correct_answer;
            $quExplain  = $ques->qu_explain;

            switch ($examPattern) {
                case 'SCHEDULE_EXAM':
                    $exams        = new ScheduleExamQuestion($this->prodDB);

                    $qsDetail1 = $exams->select('id')->where('sh_code', $examCode)
                                                            ->where('ln_code', $lnCode)->where('sh_order', $startOrder)->first();

                    if(!empty($qsDetail1)){
                        continue;
                    }

                    $insertStatus = $exams->insert(['sh_ques_id' => $quCode,
                                                    'sh_code'    => $examCode,
                                                    'ln_code'    => $lnCode,
                                                    'sh_order'   => $startOrder,
                                                    'sh_pattern' => $quPattern,
                                                    'sh_seconds' => $quSeconds,
                                                    'sh_question' => $quQuestion,
                                                    'sh_ans_1'    => $ansOne,
                                                    'sh_ans_2'    => $ansTwo,
                                                    'sh_ans_3'    => $ansThree,
                                                    'sh_ans_4'    => $ansFour,
                                                    'sh_correct_ans' => $correctAns,
                                                    'sh_explain'     => $quExplain,
                                                    'created_at'     => $dateTime,
                                                    'updated_at'     => $dateTime
                                            ]);
                    if($insertStatus)
                    {
                        $qsDetail = $exams->select('id')->where('sh_ques_id', $quCode)->where('sh_code', $examCode)
                                                            ->where('ln_code', $lnCode)->where('sh_order', $startOrder)->first();

                        $updateStatus = $exams->where('sh_ques_id', $quCode)->where('sh_code', $examCode)
                                                            ->where('ln_code', $lnCode)->where('sh_order', $startOrder)
                                                            ->update(['sh_ques_id' => 'QBK'.$qsDetail->id]);
                        $k++;
                    }
                    break;
                case 'DAILY_TASK':
                    // code...
                    break;
                case 'MODEL_EXAM':
                    // code...
                    break;
                case 'ONLINE_EXAM':
                    // code...
                    break;
            }

            $startOrder = intval($startOrder) + 1;

        }

        if(intval($k) > 0) {
            $insDetail = QuestionMoveDetail::on($ob->db)->insert(['exam_type'      => $examPattern,
                                                                    'exam_code'    => $examCode,
                                                                    'ln_code'      => $lnCode,
                                                                    'bank_code'    => $bankCode,
                                                                    'from_number'  => $fromNo,
                                                                    'to_number'    => $toNo,
                                                                    'move_user'    => $ob->user,
                                                                    'exam_comment' => '-',
                                                                    'created_at'   => $dateTime,
                                                                    'updated_at'   => $dateTime
                                                                ]);
            $status = true;
            $output = $k . "- Questions Moved Successfully...";
        }

        return view('qbank.move.index_3',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Question Move',
                                                'status' => $status, 'output' => $output ]);
    }

    public function moveDetail(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $moveDetail1 = QuestionMoveDetail::on($ob->db)->orderby('id', 'DESC')->get();
        $subDetail   = SubjectDetail::on($ob->db)->select('subject_code', 'subject_name')->get(); 
        $bankDetail  = QuestionBankDetail::on($ob->db)->select('bank_code', 'subject_code')->get(); 

        $subjects = array();
        $banks    = array();

        foreach($subDetail as $sub){
            $subjects[$sub->subject_code] = $sub->subject_name;
        }

        foreach($bankDetail as $sub){
            $banks[$sub->bank_code] = $sub->subject_code;
        }

        return view('qbank.move.move_detail',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Question Move',
                                                'moveDetail1' => $moveDetail1, 'subjects' => $subjects, 'banks' => $banks
                                                ]);

    }


}