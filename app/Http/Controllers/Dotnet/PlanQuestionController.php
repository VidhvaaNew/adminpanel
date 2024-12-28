<?php

namespace App\Http\Controllers\Dotnet;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use DB;

class PlanQuestionController extends Controller
{
    private $db = "school-db";
    public function getQuestionDetail(Request $request)
    {
        $authToken = $request->bearerToken();
        if(empty($authToken)) {
            return response()->json(['Status' => false, 'Message' => 'Authentication Failure'], 401);
        }
        $userDetail = DB::connection($this->db)->table('user_details')->where('auth_token', $authToken)->first();
        if(empty($userDetail)){
            return response()->json(['Status' => false, 'Message' => 'Authentication Failure'], 401);
        }   

        $validator = Validator::make($request->all(), [ 'plan_code' => 'required', 'exam_code' => 'required', 'lang_code' => 'required']);
        if($validator->fails()){  
            $errors = $validator->errors();
            $message = '';
            foreach ($errors->all() as $error) {
               $message .= $error . ' ';
            }       
            return response()->json(['Status' => false, 'Message' => $message], 200);
        }
 

        $planCode  = trim($request->plan_code);
        $examCode  = trim($request->exam_code);
        $langCode  = trim($request->lang_code);
        $planonlineexam = DB::connection($this->db)->table('plan_exams')->where('plan_code', $planCode)->where('exam_code', $examCode)->first();

        if(empty($planonlineexam)){
            return response()->json(['Status' => false, 'Message' => 'No Question Code is set...'], 200);
        }
       
        $data              = array();     
        $currentDate       = date("Y-m-d");;
        $currentTime       = "00:00:00";            
        $previousDate      = date('Y-m-d',strtotime("-1 days"));
        $previousTime      = "00:00:00";
        $currentDateStatus = false;
        $isTimerLoad       = false;
        $taskTime          = "";
        $examType          = "schedule";

        $data['planCode']       = $planCode;
        $data['examCode']       = $examCode;
        $data['examDate']       = $planonlineexam->exam_date;
        $data['examTime']       = $planonlineexam->exam_time;
        $data['examEndDate']    = date('Y-m-d H:i:s', strtotime('+'.$planonlineexam->exam_end_time.' minutes', 
                                                        strtotime($planonlineexam->exam_date. " ".$planonlineexam->exam_time)));
        $data['shuffleStatus']  = $planonlineexam->shuffle_question;
        $data['taskTime']       = '';
        $data['diffSeconds']    = "";
        $data['currentStatus']  = false;
        $data['isTimerLoad']    = false;
        $examDateTime           = $planonlineexam->exam_date . ' ' . $planonlineexam->exam_time;
        $taskDateTime           = date("Y-m-d H:i:s", strtotime($currentDate .' '. $planonlineexam->exam_time));
        $currentDateTime        = date("Y-m-d H:i:s");

        if(strtotime(date('Y-m-d H:i:s', strtotime($examDateTime))) >= strtotime(date("Y-m-d H:i:s"))) {
            $data['currentStatus'] = true;
            if(strtotime(date('Y-m-d H:i:s', strtotime($examDateTime))) > strtotime(date('Y-m-d H:i:s'))) {                      
                $data['isTimerLoad'] = true;
                $data['taskTime'] = date('Y-m-d H:i:s', strtotime($examDateTime));
                $data['diffSeconds'] = strtotime($examDateTime) - strtotime(date('Y-m-d H:i:s'));
            }
        } 

        $data['examQuestions'] = array();
        $onlineExamQuestions = DB::connection($this->db)->table('exam_question_details')->where('exam_code', $examCode)
                                                    ->where('ln_code', $langCode)->orderByRaw("CAST(qs_order as UNSIGNED) ASC")->get();

        if(count($onlineExamQuestions) <= 0){
            return response()->json(['status' => false, 'Message' => 'No Questions available...'], 200);
        }

        foreach ($onlineExamQuestions as $question) 
        {
            $options = array();
            array_push($options, array('id' => 1, 'option' => $question->answer_1 ));
            array_push($options, array('id' => 2, 'option' => $question->answer_2 ));
            array_push($options, array('id' => 3, 'option' => $question->answer_3 ));
            array_push($options, array('id' => 4, 'option' => $question->answer_4 ));
            array_push($data['examQuestions'], ['questionCode'      => $question->ques_id, 
                                                'languageCode'      => $langCode, 
                                                'questionOrder'     => $question->qs_order, 
                                                'question'          => $question->qs_question, 
                                                'questionPattern'   => $question->qs_pattern,
                                                'questionSeconds'   => $question->qs_seconds,
                                                'options'           => $options,
                                                'correctAnswer'     => $question->correct_ans,
                                                'explanation'       => $question->qs_explain  ]); 
        }

        $data1 = array();
        array_push($data1, $data);
        $data['serverTime'] = date("Y-m-d H:i:s");

        return response()->json(['Status' => true, 'Message' => 'Exams Available', 'Data' => $data], 200);
    }
}