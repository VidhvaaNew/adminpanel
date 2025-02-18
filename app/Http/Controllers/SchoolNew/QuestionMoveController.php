<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\SchoolV2\ScheduleExam;
use App\Models\SchoolV2\ScheduleExamQuestion;
use App\Models\SchoolV2\ScheduleExamResult;

use App\Models\SchoolV2\Exam;
use App\Models\SchoolV2\ExamCategory;
use App\Models\SchoolV2\PlanDetail;
use App\Models\SchoolV2\PlanExamDetail;
use App\Models\SchoolV2\PlanScheduleExam;

use App\Models\SchoolV2\DailyTask;
use App\Models\SchoolV2\ModelExam;
use App\Models\SchoolV2\OnlineExam;

use App\Models\SchoolV2\DailyTaskQuestion;
use App\Models\SchoolV2\ModelExamQuestion;
use App\Models\SchoolV2\OnlineExamQuestion;

use DB;
use Session;

class QuestionMoveController extends Controller
{
	private $oldAspirantDB;
	public function __construct()
    {
        $this->middleware('validSchoolV2');
        $this->oldAspirantDB = "prod-asp-db";
    }

    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $examCategory  = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory   = DB::connection($ob->db)->table('exams')->get();

    	
    	return view('newschool.exam.question_move.index',  ['role' => $ob, 'v' => '3', 'pageName' => 'Schedule Exam Question',  
    														'category' => $examCategory, 'subCategory' =>$subCategory ]);
    }


    public function getExamCode(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);
        $examType = trim($request->ex_type);
        $catCode  = trim($request->cat_code);
        $exCode   = trim($request->ex_code);

        $dailytasks  = DB::connection($ob->db)->table('daily_tasks');
        $modelexams   = DB::connection($ob->db)->table('model_exams');
        $onlineexams   = DB::connection($ob->db)->table('online_exams');
        $schedulexams   = DB::connection($ob->db)->table('schedule_exams');

        $result       = "";

        if($examType == "DAILY")
        {
            $dailyDetails = $dailytasks->where('ct_code', $catCode)->where('ex_code', $exCode)->orderby('id','DESC')->get();
                                            
            foreach($dailyDetails as $det){
                $dyDate = explode(" ", $det->dy_date);
                $result .= "<option value ='".$det->dy_code."'>".$det->dy_code."--".$det->dy_name."--".$dyDate[0]." ".$det->dy_time."</option>";
            }
        }
        else if($examType == "MODEL")
        {
            $modelDetails = $modelexams->where('ct_code', $catCode)->where('ex_code', $exCode)->orderby('id','DESC')->get();

            foreach($modelDetails as $det){
                $dyDate  = explode(" ", $det->mq_date);
                $result .= "<option value ='".$det->mq_code."'>".$det->mq_code."--".$det->mq_name."--".$dyDate[0]." ".$det->mq_time."</option>";
            }
        }
        else if($examType == "ONLINE")
        {
            $onlineDetails = $onlineexams->where('ct_code', $catCode)->where('ex_code', $exCode)->orderby('id','DESC')->get();

            foreach($onlineDetails as $det){
                $dyDate = explode(" ", $det->on_date);
                $result .= "<option value ='".$det->on_code."'>".$det->on_code."--".$det->on_name."--".$dyDate[0]." ".$det->on_time."</option>";
            }
        }
         else if($examType == "SCHEDULE")
        {
            $scheduleDetails = $schedulexams->where('ct_code', $catCode)->where('ex_code', $exCode)->orderby('id','DESC')->get();

            foreach($scheduleDetails as $det) {
                $dyDate = explode(" ", $det->sh_date);
                $result .= "<option value ='".$det->sh_code."'>".$det->sh_code."--".$det->sh_name."--".$dyDate[0]." ".$det->sh_time."</option>";
            }
        }


        return $result;
    }


    public function viewOne(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $catCode  = trim($request->cat_code);
        $subCode  = trim($request->ex_code);
        $examType = trim($request->exam_type);
        $examCode = trim($request->exam_code);
        $lnCode   = trim($request->from_ln_code);
        $fromNo   = trim($request->from_start_order);
        $toNo     = trim($request->from_end_order);

        $questionDetails  = [];

        $examCategory  = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory   = DB::connection($ob->db)->table('exams')->get();
        $dailytaskquestions   = DB::connection($ob->db)->table('daily_task_questions');
        $modelexamquestions   = DB::connection($ob->db)->table('model_exam_questions');
        $onlineexamquestions   = DB::connection($ob->db)->table('online_exam_questions');
        $scheduleexamquestions   = DB::connection($ob->db)->table('schedule_exam_questions');
       
        if($examType == "DAILY")
        {
            $questionDetails = $dailytaskquestions->where('dy_code', $examCode)->where('ln_code', $lnCode)
                            ->whereBetween('dy_order', [$fromNo, $toNo])->orderByRaw("CAST(dy_order as UNSIGNED) ASC")->get();
        }
        else if($examType == "MODEL")
        {
            $questionDetails = $modelexamquestions->where('mq_code', $examCode)->where('ln_code', $lnCode)
                            ->whereBetween('mq_order', [$fromNo, $toNo])->orderByRaw("CAST(mq_order as UNSIGNED) ASC")->get();
        }
        else if($examType == "ONLINE")
        {
            $questionDetails = $onlineexamquestions->where('on_code', $examCode)->where('ln_code', $lnCode)
                            ->whereBetween('on_order', [$fromNo, $toNo])->orderByRaw("CAST(on_order as UNSIGNED) ASC")->get();
        }
        else if($examType == "SCHEDULE")
        {
            $questionDetails = $scheduleexamquestions->where('sh_code', $examCode)->where('ln_code', $lnCode)
                            ->whereBetween('sh_order', [$fromNo, $toNo])->orderByRaw("CAST(sh_order as UNSIGNED) ASC")->get();
        }

        return view('newschool.exam.question_move.view_one', ['role' => $ob, 'v' => '3', 'pageName' => 'Schedule Exam Question',
                                                                'questionDetails' =>  $questionDetails, 'cateCode' => $catCode, 
                                                                'subCode' => $subCode, 'examType' => $examType, 
                                                                'examCode' => $examCode, 'lnCode' => $lnCode,
                                                                'fromNo' => $fromNo, 'toNo' => $toNo,
                                                                'category' => $examCategory, 'subCategory' =>$subCategory
                                                            ]); 
    }

    public function moveQuestion(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $catCode    = trim($request->cat_code);
        $subCode    = trim($request->sub_code);
        $examType   = trim($request->exam_type);
        $examCode   = trim($request->exam_code);
        $moveTo     = trim($request->move_to);

        $otpNumber = "-";
        $dateTime  = date("Y-m-d H:i:s");
        $resValue  = "0";
        $resMsg    = "No Process has been done...";
        $resStatus = false;


        if(!$this->checkAlreadyAvailable($moveTo, $examCode, $ob->db))
        {
            $insertStatus = $this->preInsertTask($examCode, $catCode, $subCode, $examType, $moveTo, $ob->db);

            if($insertStatus)
            {
                $insertCount = $this->preInsertQuestion($examCode, $catCode, $subCode, $examType, $moveTo, $ob->db);

                if($insertCount >= 1)
                {
                    $resMsg    = "$insertCount Entries are transfered Successfully...";
                    $resStatus = true;
                }
            }
        }

        

        return view('newschool.exam.question_move.view_three', ['role' => $ob, 'v' => '3', 'pageName' => 'Question Move',
                                                                'resMsg' => $resMsg, 'resStatus' => $resStatus]);     
    }


    public function checkAlreadyAvailable($moveTo, $examCode, $db)
    {
        $alreadyAvailable = false;

        $dailytasks   = DB::connection($db)->table('daily_tasks');
        $modelexams   = DB::connection($db)->table('model_exam');
        $onlineexams   = DB::connection($db)->table('online_exam');
        $scheduleexams   = DB::connection($db)->table('schedule_exam');

        if($moveTo == "DAILY")
        {
            $newDetails      = $dailytasks->where('dy_code', $examCode)->first();

            if($newDetails) {
                $alreadyAvailable = true;
            }
        }
        else if($moveTo == "MODEL")
        {
            $newDetails      = $modelexams->where('mq_code', $examCode)->first();

            if($newDetails) {
                $alreadyAvailable = true;
            }
        }
        else if($moveTo == "ONLINE")
        {
            $newDetails      = $onlineexams->where('on_code', $examCode)->first();

            if($newDetails) {
                $alreadyAvailable = true;
            }
        }
        else if($moveTo == "SCHEDULE")
        {
            $newDetails      = $scheduleexams->where('sh_code', $examCode)->first();

            if($newDetails) {
                $alreadyAvailable = true;
            }
        }
        
        return $alreadyAvailable;
    }


    public function preInsertTask($examCode, $catCode, $subCode, $examType, $moveTo, $newDB)
    {


        $dailytasks   = DB::connection($this->oldAspirantDB)->table('daily_tasks');
        $modelexams   = DB::connection($this->oldAspirantDB)->table('model_exams');
        $onlineexams   = DB::connection($this->oldAspirantDB)->table('online_exams');

        $newdailytasks   = DB::connection($newDB)->table('daily_tasks');
        $newmodelexams   = DB::connection($newDB)->table('model_exams');
        $newonlineexams   = DB::connection($newDB)->table('online_exams');
        $newscheduleexams   = DB::connection($newDB)->table('schedule_exams');

        $dateTime  = date("Y-m-d H:i:s");
        $dyName    = "-";
        $dyDate    = "-";
        $dyTime    = "-";
        $dyMinutes = "-";
        $dyStatus  = "-";
        $lanCode   = "-";
        $taskDetails = [];
        $insertResult = false;

        if($examType == "DAILY")
        {
            $oldDetails  = $dailytasks->where('dy_code', $examCode)->first();

            $dyName    = $oldDetails->dy_name;
            $dyDate    = $oldDetails->dy_date;
            $dyTime    = $oldDetails->dy_time;
            $dyMinutes = $oldDetails->dy_minutes;
            $dyStatus  = $oldDetails->dy_status;
            $lanCode   = $oldDetails->ln_code;
        }
        else if($examType == "MODEL")
        {
            $oldDetails  = $modelexams->where('mq_code', $examCode)->first();

            $dyName    = $oldDetails->mq_name;
            $dyDate    = $oldDetails->mq_date;
            $dyTime    = $oldDetails->mq_time;
            $dyStatus  = $oldDetails->mq_status;
            $lanCode   = $oldDetails->ln_code;
        }
        else if($examType == "ONLINE")
        {
            $oldDetails  = $onlineexams->where('on_code', $examCode)->first();

            $dyName    = $oldDetails->on_name;
            $dyDate    = $oldDetails->on_date;
            $dyTime    = $oldDetails->on_time;
            $dyStatus  = $oldDetails->on_status;
        }

        if($moveTo == "DAILY")
        {
            $taskDetails = ['dy_code' => $examCode, 'ct_code' => $catCode, 'ex_code' => $subCode, 'dy_name' => $dyName, 'dy_date' => $dyDate, 'dy_time' => $dyTime, 'dy_minutes' => $dyMinutes,
                                        'dy_status' => $dyStatus, 'ln_code' => $lanCode, 'created_at'=> $dateTime, 'updated_at' =>$dateTime ]; 

            $devResult = $newdailytasks->insert($taskDetails);

            if($devResult){
                $insertResult = true;
            }
        }
        else if($moveTo == "MODEL")
        {
            $taskDetails = ['mq_code' => $examCode, 'ct_code' => $catCode, 'ex_code' => $subCode, 'mq_name' => $dyName, 'mq_date' => $dyDate, 'mq_time' => $dyTime,
                                        'mq_status' => $dyStatus, 'ln_code' => $lanCode, 'created_at'=> $dateTime, 'updated_at' =>$dateTime ];

            $devResult = $newmodelexams->insert($taskDetails);

            if($devResult){
                $insertResult = true;
            }
        }
        else if($moveTo == "ONLINE")
        {
            $taskDetails = ['on_code' => $examCode, 'ct_code' => $catCode, 'ex_code' => $subCode,  'on_name' => $dyName, 'on_date' => $dyDate, 'on_time' => $dyTime,
                                        'on_status' => $dyStatus, 'created_at'=> $dateTime, 'updated_at' =>$dateTime ];

            $devResult = $newonlineexams->insert($taskDetails);

            if($devResult){
                $insertResult = true;
            }
        }
        else if($moveTo == "SCHEDULE")
        {
            $taskDetails = ['sh_code' => $examCode, 'ct_code' => $catCode, 'ex_code' => $subCode,  'exam_name' => $dyName, 'sh_date' => $dyDate, 'sh_time' => $dyTime,
                                        'sh_status' => $dyStatus, 'created_at'=> $dateTime, 'updated_at' =>$dateTime ];

            $devResult = $newscheduleexams->insert($taskDetails);

            if($devResult){
                $insertResult = true;
            }
        }


        return $insertResult;
    }

    public function preInsertQuestion($examCode, $catCode, $subCode, $examType, $moveTo, $newDB)
    {
    	$dailytaskquestions  = new DailyTaskQuestion($this->oldAspirantDB);
        $modelexamquestions  = new ModelExamQuestion($this->oldAspirantDB);
        $onlineexamquestions = new OnlineExamQuestion($this->oldAspirantDB);

        $newdailytaskquestions    = new DailyTaskQuestion($newDB);
        $newmodelexamquestions    = new ModelExamQuestion($newDB);
        $newonlineexamquestions   = new OnlineExamQuestion($newDB);
        $newscheduleexamquestions = new ScheduleExamQuestion($newDB);

        $dateTime     = date("Y-m-d H:i:s");
        $quesCode     = "-";
        $lanCode      = "-";
        $quesOrder    = "-";
        $quesPattern  = "-";
        $quesSeconds  = "-";
        $quesName     = "-";
        $quesAns1     = "-";
        $quesAns2     = "-";
        $quesAns3     = "-";
        $quesAns4     = "-";
        $quesCrrt     = "-";
        $quesExpl     = "-";
        $questionFrom = [];
        $questionTo   = [];

        if($examType == "DAILY")
        {
            $oldQuestions = $dailytaskquestions->where('dy_code', $examCode)->orderby('ln_code','ASC')->orderby('dy_order','ASC')->get();

            foreach($oldQuestions as $old)
            {
                array_push($questionFrom, ['quesId' => $old->dy_ques_id, 'quesOrder' => $old->dy_order,
                                            'languageCode' => $old->ln_code,
                                            'quesPattern' => $old->dy_pattern, 'quesSeconds' => $old->dy_seconds,
                                            'quesQuestion' => $old->dy_question, 'quesAns1' => $old->dy_ans_1,
                                            'quesAns2' => $old->dy_ans_2, 
                                            'quesAns3' => $old->dy_ans_3, 'quesAns4' => $old->dy_ans_4,
                                            'quesCorrect' => $old->dy_correct_ans, 'quesExplain' => $old->dy_explain]);
            }

        }
        else if($examType == "MODEL")
        {
            $oldQuestions = $modelexamquestions->where('mq_code', $examCode)->orderby('ln_code','ASC')->orderby('mq_order','ASC')->get();

            foreach($oldQuestions as $old)
            {
                array_push($questionFrom, ['quesId' => $old->mq_ques_id, 'quesOrder' => $old->mq_order,
                                            'languageCode' => $old->ln_code,
                                            'quesPattern' => $old->mq_pattern, 'quesSeconds' => $old->mq_seconds,
                                            'quesQuestion' => $old->mq_question, 'quesAns1' => $old->mq_ans_1,
                                            'quesAns2' => $old->mq_ans_2, 
                                            'quesAns3' => $old->mq_ans_3, 'quesAns4' => $old->mq_ans_4,
                                            'quesCorrect' => $old->mq_correct_ans, 'quesExplain' => $old->mq_explain]);
            }
        }
        else if($examType == "ONLINE")
        {
            $oldQuestions = $onlineexamquestions->where('on_code', $examCode)->orderby('ln_code','ASC')->orderby('on_order','ASC')->get();

            foreach($oldQuestions as $old)
            {
                array_push($questionFrom, ['quesId' => $old->on_ques_id, 'quesOrder' => $old->on_order,
                                            'languageCode' => $old->ln_code,
                                            'quesPattern' => $old->on_pattern, 'quesSeconds' => $old->on_seconds,
                                            'quesQuestion' => $old->on_question, 'quesAns1' => $old->on_ans_1,
                                            'quesAns2' => $old->on_ans_2, 
                                            'quesAns3' => $old->on_ans_3, 'quesAns4' => $old->on_ans_4,
                                            'quesCorrect' => $old->on_correct_ans, 'quesExplain' => $old->on_explain]);
            }
        }

        $jValue = 0;
        if($moveTo == "DAILY")
        {
            foreach($questionFrom as $old)
            {
                $questionTo = ['dy_ques_id' => $old['quesId'], 
                                            'dy_code' => $examCode,
                                            'ln_code' => $old['languageCode'],
                                            'dy_order' => $old['quesOrder'],
                                            'dy_pattern' => $old['quesPattern'],
                                            'dy_seconds' => $old['quesSeconds'], 
                                            'dy_question' => $old['quesQuestion'],
                                            'dy_image_name' => '',
                                            'dy_ans_1' => $old['quesAns1'],
                                            'dy_ans_2' => $old['quesAns2'], 
                                            'dy_ans_3' => $old['quesAns3'],
                                            'dy_ans_4' => $old['quesAns4'], 
                                            'dy_correct_ans' => $old['quesCorrect'], 
                                            'dy_explain' => $old['quesExplain'],
                                            'dy_explain_image_name' => '',
                                            'created_at'=> $dateTime,
                                            'updated_at' =>$dateTime
                                        ];

                $newQuestion = $newdailytaskquestions->where('dy_code', $examCode)->where('dy_ques_id', $old['quesId'])->first();

                if(!$newQuestion)
                {
                    $devQuesResult = $newdailytaskquestions->insert($questionTo);

                    $jValue = floatval($jValue) + 1;
                }
            }
           
        }
        else if($moveTo == "MODEL")
        {
            foreach($questionFrom as $old)
            {
                $questionTo = ['mq_ques_id' => $old['quesId'], 
                                            'mq_code'     => $examCode,
                                            'ln_code'     => $old['languageCode'],
                                            'mq_order'    => $old['quesOrder'],
                                            'mq_pattern'  => $old['quesPattern'],
                                            'mq_seconds'  => $old['quesSeconds'], 
                                            'mq_question' => $old['quesQuestion'],
                                            'mq_ans_1'    => $old['quesAns1'],
                                            'mq_ans_2'    => $old['quesAns2'], 
                                            'mq_ans_3'    => $old['quesAns3'],
                                            'mq_ans_4'    => $old['quesAns4'], 
                                            'mq_correct_ans' => $old['quesCorrect'], 
                                            'mq_explain' => $old['quesExplain'],
                                            'created_at'=> $dateTime,
                                            'updated_at' =>$dateTime
                                        ];

                $newQuestion = $newmodelexamquestions->where('mq_code', $examCode)->where('mq_ques_id', $old['quesId'])->first();

                if(!$newQuestion)
                {
                    $devQuesResult = $newmodelexamquestions->insert($questionTo);

                    $jValue = floatval($jValue) + 1;
                }
            }
        }
        else if($moveTo == "ONLINE")
        {
            foreach($questionFrom as $old)
            {
                $questionTo = ['on_ques_id' => $old['quesId'], 
                                            'on_code' => $examCode,
                                            'ln_code' => $old['languageCode'],
                                            'on_order' => $old['quesOrder'],
                                            'on_pattern' => $old['quesPattern'],
                                            'on_seconds' => $old['quesSeconds'], 
                                            'on_question' => $old['quesQuestion'],
                                            'on_image_name' => '',
                                            'on_ans_1' => $old['quesAns1'],
                                            'on_ans_2' => $old['quesAns2'], 
                                            'on_ans_3' => $old['quesAns3'],
                                            'on_ans_4' => $old['quesAns4'], 
                                            'on_correct_ans' => $old['quesCorrect'], 
                                            'on_explain' => $old['quesExplain'],
                                            'created_at'=> $dateTime,
                                            'updated_at' =>$dateTime
                                        ];

                $newQuestion = $newonlineexamquestions->where('on_code', $examCode)->where('on_ques_id', $old['quesId'])->first();

                if(!$newQuestion)
                {
                    $devQuesResult = $newonlineexamquestions->insert($questionTo);

                    $jValue = floatval($jValue) + 1;
                }
            }
        }

        else if($moveTo == "SCHEDULE")
        {
            $kValue = 1;
            foreach($questionFrom as $old)
            {
                $quesId = $this->getQuestionId($newscheduleexamquestions, $kValue);

                $questionTo = ['sh_ques_id' => $quesId, 
                                            'sh_code' => $examCode,
                                            'ln_code' => $old['languageCode'],
                                            'sh_order' => $old['quesOrder'],
                                            'sh_pattern' => $old['quesPattern'],
                                            'sh_seconds' => $old['quesSeconds'], 
                                            'sh_question' => $old['quesQuestion'],
                                            'sh_image_name' => '',
                                            'sh_ans_1' => $old['quesAns1'],
                                            'sh_ans_2' => $old['quesAns2'], 
                                            'sh_ans_3' => $old['quesAns3'],
                                            'sh_ans_4' => $old['quesAns4'], 
                                            'sh_correct_ans' => $old['quesCorrect'], 
                                            'sh_explain' => $old['quesExplain'],
                                            'sh_explain_image' => '-',
                                            'created_at'=> $dateTime,
                                            'updated_at' =>$dateTime
                                        ];

                $newQuestion = $newscheduleexamquestions->where('sh_code', $examCode)->where('sh_ques_id', $old['quesId'])->first();

                if(!$newQuestion)
                {
                    $devQuesResult = $newscheduleexamquestions->insert($questionTo);

                    $jValue = floatval($jValue) + 1;
                }
            }
        }


        return $jValue;
    }

    public function getQuestionId($examQuestions, $count)
    {
        $id      = 0;
        $idValue = "-";
        $questions = $examQuestions->select('id')->orderby('id', 'DESC')->limit(1)->get();

        if(!empty($questions))
        {
            $id = $questions[0]->id;
        }

        $id = floatval($id) + floatval($count);

        if(floatval($id) >= 1 && floatval($id) < 10)
        {
            $idValue = "SE"."00000".$id;
        }
        else if(floatval($id) >= 10 && floatval($id) < 100)
        {
            $idValue = "SE"."0000".$id;
        }
        else if(floatval($id) >= 100 && floatval($id) < 1000)
        {
            $idValue = "SE"."000".$id;
        }
        else if(floatval($id) >= 1000 && floatval($id) < 10000)
        {
            $idValue = "SE"."00".$id;
        }
        else if(floatval($id) >= 10000 && floatval($id) < 100000)
        {
            $idValue = "SE"."0".$id;
        }
        else if(floatval($id) >= 100000 )
        {
            $idValue = "SE".$id;
        }

        return $idValue;

    }

}