<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;
use Session;

class QuestionMoveSameController extends Controller
{
    public function __construct() {
        $this->middleware('validAspirant');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.question_same.view_one',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Exams']);
    }

    public function getExamCodes(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $exType    = trim($request->exam_type);
        $str       = "<option value =''>---Select Exam Code--</option>";
        $examCodes = array();
        switch($exType)
        {
            case "ONLINE_EXAM":
                $examCodes = DB::connection($ob->db)->table('online_exams')->select('on_code as exam_code', 'on_name as exam_name')->orderby('id', 'DESC')->get();
                break;
            case "SCHEDULE_EXAM":
                $examCodes = DB::connection($ob->db)->table('schedule_exams')->select('sh_code as exam_code', 'exam_name')->orderby('id', 'DESC')->get();
                break;
            case "DAILY_TASK":
                $examCodes = DB::connection($ob->db)->table('daily_tasks')->select('dy_code as exam_code', 'dy_name as exam_name')->orderby('id', 'DESC')->get();
                break;
            case "MODEL_EXAM":
                $examCodes = DB::connection($ob->db)->table('model_exams')->select('mq_code as exam_code', 'mq_name as exam_name')->orderby('id', 'DESC')->get();
                break;
        }
        if(count($examCodes) > 0) {
            foreach($examCodes as $ext) {
                $str .= "<option value ='".$ext->exam_code."'>".$ext->exam_code."-".$ext->exam_name."</option>";
            }
        }

        echo $str;
    }

    public function moveOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $fromExamType = trim($request->from_exam_type);
        $fromExamCode = trim($request->from_exam_code);
        $moveType     = trim($request->move_type);
        $toExamType   = trim($request->to_exam_type);
        $toExamCode   = trim($request->to_exam_code);

        //echo $fromExamType."----".$fromExamCode."---".$moveType."---".$toExamType."----".$toExamCode;
        
        if($fromExamType == $toExamType){
            if($fromExamCode == $toExamCode){
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Same Exam Codes......"]);
            }
        }

        //Check Questions are already Move
        $questionsCount = 0;
        switch($toExamType)
        {
            case "ONLINE_EXAM":
                $questionsCount = DB::connection($ob->db)->table('online_exam_questions')->where('on_code', $toExamCode)->count();
                break;
            case "SCHEDULE_EXAM":
                $questionsCount = DB::connection($ob->db)->table('schedule_exam_questions')->where('sh_code', $toExamCode)->count();
                break;
            case "DAILY_TASK":
                $questionsCount = DB::connection($ob->db)->table('daily_task_questions')->where('dy_code', $toExamCode)->count();
                break;
            case "MODEL_EXAM":
                $questionsCount = DB::connection($ob->db)->table('model_exam_questions')->where('mq_code', $toExamCode)->count();
                break;
        }

        if($questionsCount > 0){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Questions are already inserted......"]);
        }

        //Get From Exam Questions
        $examQuestions = array();
        switch($fromExamType)
        {
            case "ONLINE_EXAM":
                if($moveType == "all"){
                    $examQuestions = DB::connection($ob->db)->table('online_exam_questions')->where('on_code', $fromExamCode)
                                                            ->select('on_ques_id as ques_code', 'ln_code', 'on_order as qs_order', 'on_pattern as qs_pattern',
                                                                        'on_seconds as qs_seconds', 'on_question as qs_question' , 'on_ans_1 as ans_1',
                                                                        'on_ans_2 as ans_2', 'on_ans_3 as ans_3', 'on_ans_4 as ans_4', 
                                                                        'on_correct_ans as correct_ans', 'on_explain as qs_explain', 'created_at', 'updated_at')
                                                            ->get();
                }
                
                break;
            case "SCHEDULE_EXAM":
                if($moveType == "all"){
                    $examQuestions = DB::connection($ob->db)->table('schedule_exam_questions')->where('sh_code', $fromExamCode)
                                                            ->select('sh_ques_id as ques_code', 'ln_code', 'sh_order as qs_order', 'sh_pattern as qs_pattern',
                                                                        'sh_seconds as qs_seconds', 'sh_question as qs_question' , 'sh_ans_1 as ans_1',
                                                                        'sh_ans_2 as ans_2', 'sh_ans_3 as ans_3', 'sh_ans_4 as ans_4', 
                                                                        'sh_correct_ans as correct_ans', 'sh_explain as qs_explain', 'created_at', 'updated_at')
                                                            ->get();
                }
                break;
            case "DAILY_TASK":
                if($moveType == "all"){
                    $examQuestions = DB::connection($ob->db)->table('daily_task_questions')->where('dy_code', $fromExamCode)
                                                            ->select('dy_ques_id as ques_code', 'ln_code', 'dy_order as qs_order', 'dy_pattern as qs_pattern',
                                                                        'dy_seconds as qs_seconds', 'dy_question as qs_question' , 'dy_ans_1 as ans_1',
                                                                        'dy_ans_2 as ans_2', 'dy_ans_3 as ans_3', 'dy_ans_4 as ans_4', 
                                                                        'dy_correct_ans as correct_ans', 'dy_explain as qs_explain', 'created_at', 'updated_at')
                                                            ->get();
                }
                break;
            case "MODEL_EXAM":
                if($moveType == "all"){
                    $examQuestions = DB::connection($ob->db)->table('model_exam_questions')->where('mq_code', $fromExamCode)
                                                            ->select('mq_ques_id as ques_code', 'ln_code', 'mq_order as qs_order', 'mq_pattern as qs_pattern',
                                                                        'mq_seconds as qs_seconds', 'mq_question as qs_question' , 'mq_ans_1 as ans_1',
                                                                        'mq_ans_2 as ans_2', 'mq_ans_3 as ans_3', 'mq_ans_4 as ans_4', 
                                                                        'mq_correct_ans as correct_ans', 'mq_explain as qs_explain', 'created_at', 'updated_at')
                                                            ->get();
                }
                break;
        }

        if(count($examQuestions) <= 0){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "No Questions Found......"]);
        }

        //Store questions in array
        $resultQuestions = array();
        $resultQuestions['online']   = array();
        $resultQuestions['schedule'] = array();
        $resultQuestions['model']    = array();
        $resultQuestions['daily']    = array();

        foreach($examQuestions as $ques)
        {
            $temp = array();
            if($toExamType == "ONLINE_EXAM"){
                array_push($resultQuestions['online'], ['on_ques_id' => "MVO".$ques->ques_code,   'on_code' => $toExamCode,     'ln_code' => $ques->ln_code,
                                'on_order' => $ques->qs_order,          'on_pattern' => $ques->qs_pattern,      'on_seconds' => $ques->qs_seconds,
                                'on_question' => $ques->qs_question,    'on_ans_1' => $ques->ans_1,             'on_ans_2' => $ques->ans_2,
                                'on_ans_3'    => $ques->ans_3,          'on_ans_4' => $ques->ans_4,             'on_correct_ans' => $ques->correct_ans,
                                'on_explain'   => $ques->qs_explain,    'created_at' => $ques->created_at,      'updated_at' => $ques->updated_at
                            ]);
            }
            else if($toExamType == "SCHEDULE_EXAM"){
                array_push($resultQuestions['schedule'], ['sh_ques_id' => "MVS".$ques->ques_code,   'sh_code' => $toExamCode,     'ln_code' => $ques->ln_code,
                                'sh_order' => $ques->qs_order,          'sh_pattern' => $ques->qs_pattern,      'sh_seconds' => $ques->qs_seconds,
                                'sh_question' => $ques->qs_question,    'sh_ans_1' => $ques->ans_1,             'sh_ans_2' => $ques->ans_2,
                                'sh_ans_3'    => $ques->ans_3,          'sh_ans_4' => $ques->ans_4,             'sh_correct_ans' => $ques->correct_ans,
                                'sh_explain'   => $ques->qs_explain,    'created_at' => $ques->created_at,      'updated_at' => $ques->updated_at
                            ]);
            }
            else if($toExamType == "DAILY_TASK"){
                array_push($resultQuestions['daily'], ['dy_ques_id' => "MVD".$ques->ques_code,   'dy_code' => $toExamCode,     'ln_code' => $ques->ln_code,
                                'dy_order' => $ques->qs_order,          'dy_pattern' => $ques->qs_pattern,      'dy_seconds' => $ques->qs_seconds,
                                'dy_question' => $ques->qs_question,    'dy_ans_1' => $ques->ans_1,             'dy_ans_2' => $ques->ans_2,
                                'dy_ans_3'    => $ques->ans_3,          'dy_ans_4' => $ques->ans_4,             'dy_correct_ans' => $ques->correct_ans,
                                'dy_explain'   => $ques->qs_explain,    'created_at' => $ques->created_at,      'updated_at' => $ques->updated_at
                            ]);
            }
            else if($toExamType == "MODEL_EXAM"){
                array_push($resultQuestions['model'], ['mq_ques_id' => "MVM".$ques->ques_code,   'mq_code' => $toExamCode,     'ln_code' => $ques->ln_code,
                                'mq_order' => $ques->qs_order,          'mq_pattern' => $ques->qs_pattern,      'mq_seconds' => $ques->qs_seconds,
                                'mq_question' => $ques->qs_question,    'mq_ans_1' => $ques->ans_1,             'mq_ans_2' => $ques->ans_2,
                                'mq_ans_3'    => $ques->ans_3,          'mq_ans_4' => $ques->ans_4,             'mq_correct_ans' => $ques->correct_ans,
                                'mq_explain'   => $ques->qs_explain,    'created_at' => $ques->created_at,      'updated_at' => $ques->updated_at
                            ]);
            }
        }

        //Insert Questions
        $irStatus = 0;
        switch($toExamType)
        {
            case "ONLINE_EXAM":
                if(count($resultQuestions['online']) > 0){
                    $irStatus = DB::connection($ob->db)->table('online_exam_questions')->insert($resultQuestions['online']);
                }
                break;
            case "SCHEDULE_EXAM":
                if(count($resultQuestions['schedule']) > 0){
                    $irStatus = DB::connection($ob->db)->table('schedule_exam_questions')->insert($resultQuestions['schedule']);
                }
                break;
            case "DAILY_TASK":
                if(count($resultQuestions['daily']) > 0){
                    $irStatus = DB::connection($ob->db)->table('daily_task_questions')->insert($resultQuestions['daily']);
                }
                break;
            case "MODEL_EXAM":
                if(count($resultQuestions['model']) > 0){
                    $irStatus = DB::connection($ob->db)->table('model_exam_questions')->insert($resultQuestions['model']);
                }
                break;
        }

        if($irStatus){
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Questions are Moved Successfully......"]);
        }
      
        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Sorry! Questions is not moved......"]);
    }
}