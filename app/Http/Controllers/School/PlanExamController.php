<?php

namespace App\Http\Controllers\School;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;


use App\Models\School\Exam\DailyTask;
use App\Models\School\Exam\DailyTaskQuestion;
use App\Models\School\Exam\DailyTaskResult;

use App\Models\School\Exam\OnlineExam;
use App\Models\School\Exam\OnlineExamQuestion;
use App\Models\School\Exam\OnlineExamResult;

use App\Models\School\Exam\ModelExam;
use App\Models\School\Exam\ModelExamQuestion;
use App\Models\School\Exam\ModelExamResult;

use App\Models\School\Plan\PlanDetail;
use App\Models\School\Plan\PlanExamDetail;

use App\Models\School\Plan\PlanDailyTask;
use App\Models\School\Plan\PlanModelExam;
use App\Models\School\Plan\PlanOnlineExam;

use App\Models\School\BoardDetail;
use App\Models\School\StandardDetail;
use App\Models\School\GroupDetail;
use App\Models\School\SubjectDetail;
use App\Models\School\LanguageDetail;

use DB;
use Session;


class PlanExamController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchool');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$br = new BoardDetail($ob->db);
        $st = new StandardDetail($ob->db);
        $ln = new LanguageDetail($ob->db);

        $board    = $br->get();
        $standard = $st->get();
        $language = $ln->get();

    	return view('school.plan.exam.view_one',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Exams', 
                                                        'languages' => $language, 'standard' => $standard, 'board' => $board]);
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $br    = new BoardDetail($ob->db);
        $st    = new StandardDetail($ob->db);
        $gr    = new GroupDetail($ob->db);
        $sb    = new SubjectDetail($ob->db);
        $ln    = new LanguageDetail($ob->db);

        $boardCode    = trim($request->board_code);
        $standardCode = trim($request->standard_code);
        $languageCode = trim($request->language_code);

        $planExamDetail = DB::connection($ob->db)
                        ->select("SELECT 
                                        a.plan_code,
                                        a.board_code,
                                        a.standard_code,
                                        a.group_code,
                                        c.group_name,
                                        b.plan_name,
                                        b.plan_start_date,
                                        b.plan_end_date,
                                        b.plan_subscribe_date,
                                        b.sub_title,
                                        b.tag_one,
                                        b.tag_two
                                    FROM
                                        school_development.plan_exam_details AS a
                                    LEFT JOIN
                                        plan_details AS b ON b.plan_code = a.plan_code
                                    LEFT JOIN
                                        group_details AS c ON c.group_code = a.group_code
                                    WHERE
                                        a.board_code = '".$boardCode."'
                                        AND a.standard_code = '".$standardCode."'
                                        AND language_code = '".$languageCode."' AND b.plan_status = '2'; ");

        

        if(empty($planExamDetail)) {
            return "No Plan Found...";
        }

       /* $examsArray        = [];

        $planName          = $planDetail->plan_name;
        $planStartDate     = $planDetail->plan_start_date;
        $planEndDate       = $planDetail->plan_end_date;
        $planSubscribeDate = $planDetail->plan_subscribe_date;
    
        $scheduleCodes = $scheduleexams->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

        if(!empty($scheduleCodes))
        {
            foreach($scheduleCodes as $exam)
            {
                array_push($examsArray, ['type'             => 'SCHEDULE',
                                        'id'                => $exam->id,
                                        'code'              => $exam->schedule_exam_code,
                                        'name'              => $exam->exam_name,
                                        'subTitle'          => $exam->sub_title,
                                        'subTitleTamil'     => $exam->sub_title_tamil,
                                        'examDate'          => $exam->exam_date." ".$exam->exam_time,
                                        'endTime'           => $exam->exam_end_time,
                                        'publishDate'       => $exam->publish_date." ".$exam->publish_time,
                                        'delayResult'       => ($exam->delay_exam_store_result == 1)?'True':'false',
                                        'retestStatus'      => ($exam->retest_allow_status == 1)?'True':'false',
                                        'missedMsgStatus'   => ($exam->missed_message_alert_status == 1)?'True':'false',
                                        'missedMsg'         => $exam->missed_message_alert_message,
                                        'leaderBoardAction' => $exam->leader_board_action_name,
                                        'suffleQuestion'    => ($exam->shuffle_question == '1')?'True':'false',
                                        ]);
            }
        }

        $dailyCodes = $dailytasks->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

        if(!empty($dailyCodes))
        {
            foreach($dailyCodes as $exam)
            {
                array_push($examsArray, ['type'             => 'DAILY',
                                        'id'                => $exam->id,
                                        'code'              => $exam->daily_task_code,
                                        'name'              => $exam->exam_name,
                                        'subTitle'          => "-",
                                        'subTitleTamil'     => "-",
                                        'examDate'          => $exam->exam_date." ".$exam->exam_time,
                                        'endTime'           => $exam->exam_end_time,
                                        'publishDate'       => $exam->publish_date." ".$exam->publish_time,
                                        'delayResult'       => ($exam->delay_exam_store_result == 1)?'True':'false',
                                        'retestStatus'      => ($exam->retest_allow_status == 1)?'True':'false',
                                        'missedMsgStatus'   => ($exam->missed_message_alert_status == 1)?'True':'false',
                                        'missedMsg'         => $exam->missed_message_alert_message,
                                        'leaderBoardAction' => $exam->leader_board_action_name,
                                        'suffleQuestion'    => ($exam->shuffle_question == '1')?'True':'false',
                                        ]);
            }
        }

        $onlineCodes = $onlineexams->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

        if(!empty($onlineCodes))
        {
            foreach($onlineCodes as $exam)
            {
                array_push($examsArray, ['type'             => 'ONLINE',
                                        'id'                => $exam->id,
                                        'code'              => $exam->online_exam_code,
                                        'name'              => $exam->exam_name,
                                        'subTitle'          => "-",
                                        'subTitleTamil'     => "-",
                                        'examDate'          => $exam->exam_date." ".$exam->exam_time,
                                        'endTime'           => $exam->exam_end_time,
                                        'publishDate'       => $exam->publish_date." ".$exam->publish_time,
                                        'delayResult'       => ($exam->delay_exam_store_result == 1)?'True':'false',
                                        'retestStatus'      => ($exam->retest_allow_status == 1)?'True':'false',
                                        'missedMsgStatus'   => ($exam->missed_message_alert_status == 1)?'True':'false',
                                        'missedMsg'         => $exam->missed_message_alert_message,
                                        'leaderBoardAction' => $exam->leader_board_action_name,
                                        'suffleQuestion'    => ($exam->shuffle_question == '1')?'True':'false',
                                        ]);
            }
        }


        $modelCodes = $modelexams->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

        if(!empty($modelCodes))
        {
            foreach($modelCodes as $exam)
            {
                array_push($examsArray, ['type'             => 'MODEL',
                                        'id'                => $exam->id,
                                        'code'              => $exam->model_exam_code,
                                        'name'              => $exam->exam_name,
                                        'subTitle'          => "-",
                                        'subTitleTamil'     => "-",
                                        'examDate'          => $exam->exam_date." ".$exam->exam_time,
                                        'endTime'           => $exam->exam_end_time,
                                        'publishDate'       => $exam->publish_date." ".$exam->publish_time,
                                        'delayResult'       => ($exam->delay_exam_store_result == 1)?'True':'false',
                                        'retestStatus'      => ($exam->retest_allow_status == 1)?'True':'false',
                                        'missedMsgStatus'   => ($exam->missed_message_alert_status == 1)?'True':'false',
                                        'missedMsg'         => $exam->missed_message_alert_message,
                                        'leaderBoardAction' => $exam->leader_board_action_name,
                                        'suffleQuestion'    => ($exam->shuffle_question == '1')?'True':'false',
                                        ]);
            }
        }



        usort($examsArray, function ($item1, $item2) {
            return $item1['examDate'] <=> $item2['examDate'];
        });


        return view('aspirant.plan.exam.view_two',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Exam', 
                                                            'planCode' => $planCode, 'planName' => $planName, 'planStartDate' => $planStartDate,
                                                            'planEndDate' => $planEndDate, 'planSubscribeDate' => $planSubscribeDate,
                                                            'examCodes' => $examsArray]);*/

        return view('school.plan.exam.view_two',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Exam', 'planExamDetail' =>$planExamDetail ]);


    }

    public function viewThree(Request $request, $planCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $plans         = new PlanDetail($ob->db);
        $planexams     = new PlanExamDetail($ob->db);
        $onlineexams   = new PlanOnlineExam($ob->db);
        $dailytasks    = new PlanDailyTask($ob->db);
        $modelexams    = new PlanModelExam($ob->db);

        $planDetail = $plans->where('plan_code',$planCode)->first();

        if(empty($planDetail)) {
            return "No Plan Found...";
        }

        $planName          = $planDetail->plan_name;
        $planStartDate     = $planDetail->plan_start_date;
        $planEndDate       = $planDetail->plan_end_date;
        $planSubscribeDate = $planDetail->plan_subscribe_date;
        $examsArray        = [];

        $dailyCodes = $dailytasks->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

        if(!empty($dailyCodes))
        {
            foreach($dailyCodes as $exam)
            {
                array_push($examsArray, ['type'             => 'DAILY',
                                        'id'                => $exam->id,
                                        'code'              => $exam->daily_task_code,
                                        'name'              => $exam->exam_name,
                                        'subTitle'          => $exam->sub_title,
                                        'examDate'          => $exam->exam_date." ".$exam->exam_time,
                                        'endTime'           => $exam->exam_end_time,
                                        'publishDate'       => $exam->publish_date." ".$exam->publish_time,
                                        'delayResult'       => ($exam->delay_exam_store_result == 1)?'True':'false',
                                        'retestStatus'      => ($exam->retest_allow_status == 1)?'True':'false',
                                        'missedMsgStatus'   => ($exam->missed_message_alert_status == 1)?'True':'false',
                                        'missedMsg'         => $exam->missed_message_alert_message,
                                        'leaderBoardAction' => $exam->leader_board_action_name,
                                        'suffleQuestion'    => ($exam->shuffle_question == '1')?'True':'false',
                                        'starCount'         => $exam->star_count,
                                        ]);
            }
        }

        $onlineCodes = $onlineexams->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

        if(!empty($onlineCodes))
        {
            foreach($onlineCodes as $exam)
            {
                array_push($examsArray, ['type'             => 'ONLINE',
                                        'id'                => $exam->id,
                                        'code'              => $exam->online_exam_code,
                                        'name'              => $exam->exam_name,
                                        'subTitle'          => $exam->sub_title,
                                        'examDate'          => $exam->exam_date." ".$exam->exam_time,
                                        'endTime'           => $exam->exam_end_time,
                                        'publishDate'       => $exam->publish_date." ".$exam->publish_time,
                                        'delayResult'       => ($exam->delay_exam_store_result == 1)?'True':'false',
                                        'retestStatus'      => ($exam->retest_allow_status == 1)?'True':'false',
                                        'missedMsgStatus'   => ($exam->missed_message_alert_status == 1)?'True':'false',
                                        'missedMsg'         => $exam->missed_message_alert_message,
                                        'leaderBoardAction' => $exam->leader_board_action_name,
                                        'suffleQuestion'    => ($exam->shuffle_question == '1')?'True':'false',
                                        'starCount'         => $exam->star_count,
                                        ]);
            }
        }


        $modelCodes = $modelexams->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

        if(!empty($modelCodes))
        {
            foreach($modelCodes as $exam)
            {
                array_push($examsArray, ['type'             => 'MODEL',
                                        'id'                => $exam->id,
                                        'code'              => $exam->model_exam_code,
                                        'name'              => $exam->exam_name,
                                        'subTitle'          => $exam->sub_title,
                                        'examDate'          => $exam->exam_date." ".$exam->exam_time,
                                        'endTime'           => $exam->exam_end_time,
                                        'publishDate'       => $exam->publish_date." ".$exam->publish_time,
                                        'delayResult'       => ($exam->delay_exam_store_result == 1)?'True':'false',
                                        'retestStatus'      => ($exam->retest_allow_status == 1)?'True':'false',
                                        'missedMsgStatus'   => ($exam->missed_message_alert_status == 1)?'True':'false',
                                        'missedMsg'         => $exam->missed_message_alert_message,
                                        'leaderBoardAction' => $exam->leader_board_action_name,
                                        'suffleQuestion'    => ($exam->shuffle_question == '1')?'True':'false',
                                        'starCount'         => $exam->star_count,
                                        ]);
            }
        }

        usort($examsArray, function ($item1, $item2) {
            return $item1['examDate'] <=> $item2['examDate'];
        });


        return view('school.plan.exam.view_three',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Exam', 
                                                            'planCode' => $planCode, 'planName' => $planName, 'planStartDate' => $planStartDate,
                                                            'planEndDate' => $planEndDate, 'planSubscribeDate' => $planSubscribeDate,
                                                            'examCodes' => $examsArray]);
    }


    public function viewTwoDirect(Request $request, $code)
    {
        //Direct view from Plan View Details
        $ob = GetCommon::getUserDetails($request);

        $code = base64_decode($code);
       
        $plans         = new PlanDetail($ob->db);
        $planexams     = new PlanExamDetail($ob->db);
        $scheduleexams = new PlanScheduleExam($ob->db);
        $onlineexams   = new PlanOnlineExam($ob->db);
        $dailytasks    = new PlanDailyTask($ob->db);
        $modelexams    = new PlanModelExam($ob->db);

        $planDetail = $plans->where('id',$code)->first();

        if(empty($planDetail)) {
            return "No Plan Found...";
        }

        $examsArray        = [];

        $planCode          = $planDetail->plan_code;
        $planName          = $planDetail->plan_name;
        $planStartDate     = $planDetail->plan_start_date;
        $planEndDate       = $planDetail->plan_end_date;
        $planSubscribeDate = $planDetail->plan_subscribe_date;
    
        $scheduleCodes = $scheduleexams->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

        if(!empty($scheduleCodes))
        {
            foreach($scheduleCodes as $exam)
            {
                array_push($examsArray, ['type'             => 'SCHEDULE',
                                        'id'                => $exam->id,
                                        'code'              => $exam->schedule_exam_code,
                                        'name'              => $exam->exam_name,
                                        'subTitle'          => $exam->sub_title,
                                        'subTitleTamil'     => $exam->sub_title_tamil,
                                        'examDate'          => $exam->exam_date." ".$exam->exam_time,
                                        'endTime'           => $exam->exam_end_time,
                                        'publishDate'       => $exam->publish_date." ".$exam->publish_time,
                                        'delayResult'       => ($exam->delay_exam_store_result == 1)?'True':'false',
                                        'retestStatus'      => ($exam->retest_allow_status == 1)?'True':'false',
                                        'missedMsgStatus'   => ($exam->missed_message_alert_status == 1)?'True':'false',
                                        'missedMsg'         => $exam->missed_message_alert_message,
                                        'leaderBoardAction' => $exam->leader_board_action_name,
                                        'suffleQuestion'    => ($exam->shuffle_question == '1')?'True':'false',
                                        ]);
            }
        }

        $dailyCodes = $dailytasks->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

        if(!empty($dailyCodes))
        {
            foreach($dailyCodes as $exam)
            {
                array_push($examsArray, ['type'             => 'DAILY',
                                        'id'                => $exam->id,
                                        'code'              => $exam->daily_task_code,
                                        'name'              => $exam->exam_name,
                                        'subTitle'          => "-",
                                        'subTitleTamil'     => "-",
                                        'examDate'          => $exam->exam_date." ".$exam->exam_time,
                                        'endTime'           => $exam->exam_end_time,
                                        'publishDate'       => $exam->publish_date." ".$exam->publish_time,
                                        'delayResult'       => ($exam->delay_exam_store_result == 1)?'True':'false',
                                        'retestStatus'      => ($exam->retest_allow_status == 1)?'True':'false',
                                        'missedMsgStatus'   => ($exam->missed_message_alert_status == 1)?'True':'false',
                                        'missedMsg'         => $exam->missed_message_alert_message,
                                        'leaderBoardAction' => $exam->leader_board_action_name,
                                        'suffleQuestion'    => ($exam->shuffle_question == '1')?'True':'false',
                                        ]);
            }
        }

        $onlineCodes = $onlineexams->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

        if(!empty($onlineCodes))
        {
            foreach($onlineCodes as $exam)
            {
                array_push($examsArray, ['type'             => 'ONLINE',
                                        'id'                => $exam->id,
                                        'code'              => $exam->online_exam_code,
                                        'name'              => $exam->exam_name,
                                        'subTitle'          => "-",
                                        'subTitleTamil'     => "-",
                                        'examDate'          => $exam->exam_date." ".$exam->exam_time,
                                        'endTime'           => $exam->exam_end_time,
                                        'publishDate'       => $exam->publish_date." ".$exam->publish_time,
                                        'delayResult'       => ($exam->delay_exam_store_result == 1)?'True':'false',
                                        'retestStatus'      => ($exam->retest_allow_status == 1)?'True':'false',
                                        'missedMsgStatus'   => ($exam->missed_message_alert_status == 1)?'True':'false',
                                        'missedMsg'         => $exam->missed_message_alert_message,
                                        'leaderBoardAction' => $exam->leader_board_action_name,
                                        'suffleQuestion'    => ($exam->shuffle_question == '1')?'True':'false',
                                        ]);
            }
        }


        $modelCodes = $modelexams->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

        if(!empty($modelCodes))
        {
            foreach($modelCodes as $exam)
            {
                array_push($examsArray, ['type'             => 'MODEL',
                                        'id'                => $exam->id,
                                        'code'              => $exam->model_exam_code,
                                        'name'              => $exam->exam_name,
                                        'subTitle'          => "-",
                                        'subTitleTamil'     => "-",
                                        'examDate'          => $exam->exam_date." ".$exam->exam_time,
                                        'endTime'           => $exam->exam_end_time,
                                        'publishDate'       => $exam->publish_date." ".$exam->publish_time,
                                        'delayResult'       => ($exam->delay_exam_store_result == 1)?'True':'false',
                                        'retestStatus'      => ($exam->retest_allow_status == 1)?'True':'false',
                                        'missedMsgStatus'   => ($exam->missed_message_alert_status == 1)?'True':'false',
                                        'missedMsg'         => $exam->missed_message_alert_message,
                                        'leaderBoardAction' => $exam->leader_board_action_name,
                                        'suffleQuestion'    => ($exam->shuffle_question == '1')?'True':'false',
                                        ]);
            }
        }



        usort($examsArray, function ($item1, $item2) {
            return $item1['examDate'] <=> $item2['examDate'];
        });


        return view('aspirant.plan.exam.view_two_direct',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Exam', 
                                                            'planCode' => $planCode, 'planName' => $planName, 'planStartDate' => $planStartDate,
                                                            'planEndDate' => $planEndDate, 'planSubscribeDate' => $planSubscribeDate,
                                                            'examCodes' => $examsArray]);
    }

    public function add(Request $request, $planCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $plans          = new PlanDetail($ob->db);
        $planexamss     = new PlanExamDetail($ob->db);
        $sbDetails      = new SubjectDetail($ob->db);
        $planDetail     = $plans->where('plan_code', $planCode)->first();
        $planExamDetail = $planexamss->where('plan_code', $planCode)->first();
        $subDetail      = $sbDetails->select('subject_code', 'subject_name')->get();

        if(empty($planDetail)){
            return "Plan Details are not found this plan....";
        }

        if(empty($planExamDetail)){
            return "Plan Category Details are not found this plan....";
        }

        $typeArray = [];
        $i = 0;

        if($planDetail->daily_exam_status == "1"){
            $typeArray[$i++] = "DAILY_TASK";
        }

        if($planDetail->model_exam_status == "1"){
            $typeArray[$i++] = "MODEL_EXAM";
        }

        if($planDetail->online_exam_status == "1"){
            $typeArray[$i++] = "ONLINE_EXAM";
        }

        if($planDetail->live_exam_status == "1"){
            $typeArray[$i++] = "LIVE_EXAM";
        }

        if($planDetail->schedule_exam_status == "1"){
            $typeArray[$i++] = "SCHEDULE_EXAM";
        }


        return view('school.plan.exam.add',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Exams', 
                                                            'planCode'  => $planCode, 'planTypes' => $typeArray, 'subDetail' => $subDetail]);
    }

    public function edit(Request $request, $planCode, $examType, $examId)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$planCode = base64_decode($planCode);
    	//$examId   = base64_decode($examId);

    	$plans         = new PlanDetail($ob->db);
        $planexams     = new PlanExamDetail($ob->db);
        $stDetails     = new StandardDetail($ob->db);
        $sbDetails     = new SubjectDetail($ob->db);
        
        $dailytasks    = new PlanDailyTask($ob->db);
        $daily         = new DailyTask($ob->db);

        $onlineexams   = new PlanOnlineExam($ob->db);
        $online        = new OnlineExam($ob->db);

        $modelexams    = new PlanModelExam($ob->db);
        $model         = new ModelExam($ob->db);


    	$planDetail = $plans->where('plan_code',$planCode)->first();
    	$examDetail = $planexams->where('plan_code',$planCode)->first();
        $subDetail  = $sbDetails->select('subject_code', 'subject_name')->get();

    	if(empty($planDetail)) {
            return "No Plan Found...";
        }

        if(empty($examDetail)) {
            return "No Plan Found...";
        }

    	$examsArray        = [];

        $planName          = $planDetail->plan_name;
        $planStartDate     = $planDetail->plan_start_date;
        $planEndDate       = $planDetail->plan_end_date;
        $planSubscribeDate = $planDetail->plan_subscribe_date;

        $boardCode     = $examDetail->board_code;
        $standardCode  = $examDetail->standard_code;
        $languageCode  = $examDetail->language_code;
        $groupCode     = $examDetail->group_code;

        $standardDetail = $stDetails->where('standard_code',$standardCode)->first();

        if(empty($standardDetail)) {
            return "No Standard is selected...";
        }

        $standardNumeric = $standardDetail->standard_numeric;
        $isHsc = (floatval($standardNumeric) > 10) ? true : false;

        if($examType == "DAILY")
        {
            $dailyCodes = $dailytasks->where('plan_code', $planCode)->where('id', $examId)->first();
            $examCodes  = array();

            if($isHsc && ($dailyCodes->subject_code == "SB0002" || $dailyCodes->subject_code == "SB0001"))
            {
                //Higer studies and English
                $examCodes  = $daily->where('board_code', $boardCode)->where('standard_code', $standardCode)
                                    ->where('group_code', $groupCode)->where('subject_code', $dailyCodes->subject_code)->get();
            }
            else if($isHsc && ($dailyCodes->subject_code != "SB0002" && $dailyCodes->subject_code != "SB0001"))
            {
                //Higer studies and English
                $examCodes  = $daily->where('board_code', $boardCode)->where('standard_code', $standardCode)
                                    ->where('language_code', $languageCode)
                                    ->where('group_code', $groupCode)->where('subject_code', $dailyCodes->subject_code)->get();
            }
            else if(!$isHsc && ($dailyCodes->subject_code == "SB0002" || $dailyCodes->subject_code == "SB0001"))
            {
                //High studies and English
                $examCodes  = $daily->where('board_code', $boardCode)->where('standard_code', $standardCode)
                                    ->where('subject_code', $dailyCodes->subject_code)->get();
            }
            else if(!$isHsc && ($dailyCodes->subject_code != "SB0002" && $dailyCodes->subject_code != "SB0001"))
            {
                //High studies and English
                $examCodes  = $daily->where('board_code', $boardCode)->where('standard_code', $standardCode)
                                    ->where('language_code', $languageCode)->where('subject_code', $dailyCodes->subject_code)->get();
            }
            

            $examsArray['type']              = 'DAILY';
            $examsArray['id']                = $dailyCodes->id;
            $examsArray['code']              = $dailyCodes->daily_task_code;
            $examsArray['name']              = $dailyCodes->exam_name;
            $examsArray['subTitle']          = $dailyCodes->sub_title;
            $examsArray['subjectCode']       = $dailyCodes->subject_code;
            $examsArray['examDate']          = $dailyCodes->exam_date;
            $examsArray['examTime']          = $dailyCodes->exam_time;
            $examsArray['endTime']           = $dailyCodes->exam_end_time;
            $examsArray['publishDate']       = $dailyCodes->publish_date;
            $examsArray['publishTime']       = $dailyCodes->publish_time;
            $examsArray['delayResult']       = $dailyCodes->delay_exam_store_result;
            $examsArray['retestStatus']      = $dailyCodes->retest_allow_status;
            $examsArray['missedMsgStatus']   = $dailyCodes->missed_message_alert_status;
            $examsArray['missedMsg']         = $dailyCodes->missed_message_alert_message;
            $examsArray['leaderBoardAction'] = $dailyCodes->leader_board_action_name;
            $examsArray['suffleQuestion']    = $dailyCodes->shuffle_question;
            $examsArray['starCount']         = $dailyCodes->star_count;
            $examsArray['questionCount']     = '0';
            $examsArray['status']            = $dailyCodes->status;

        }

        if($examType == "ONLINE")
        {
            $onlineCodes = $onlineexams->where('plan_code', $planCode)->where('id', $examId)->first();
            $examCodes  = array();

            if($isHsc && $onlineCodes->subject_code == "SB0002")
            {
                //Higer studies and English
                $examCodes  = $online->where('board_code', $boardCode)->where('standard_code', $standardCode)
                                    ->where('group_code', $groupCode)->where('subject_code', $onlineCodes->subject_code)->get();
            }
            else if($isHsc && $onlineCodes->subject_code != "SB0002")
            {
                //Higer studies and English
                $examCodes  = $online->where('board_code', $boardCode)->where('standard_code', $standardCode)
                                    ->where('language_code', $languageCode)
                                    ->where('group_code', $groupCode)->where('subject_code', $onlineCodes->subject_code)->get();
            }
            else if(!$isHsc && $onlineCodes->subject_code == "SB0002")
            {
                //High studies and English
                $examCodes  = $online->where('board_code', $boardCode)->where('standard_code', $standardCode)
                                    ->where('subject_code', $onlineCodes->subject_code)->get();
            }
            else if(!$isHsc && $onlineCodes->subject_code != "SB0002")
            {
                //High studies and English
                $examCodes  = $online->where('board_code', $boardCode)->where('standard_code', $standardCode)
                                    ->where('language_code', $languageCode)->where('subject_code', $onlineCodes->subject_code)->get();
            }
            

            $examsArray['type']              = 'ONLINE';
            $examsArray['id']                = $onlineCodes->id;
            $examsArray['code']              = $onlineCodes->online_exam_code;
            $examsArray['name']              = $onlineCodes->exam_name;
            $examsArray['subTitle']          = $onlineCodes->sub_title;
            $examsArray['subjectCode']       = $onlineCodes->subject_code;
            $examsArray['examDate']          = $onlineCodes->exam_date;
            $examsArray['examTime']          = $onlineCodes->exam_time;
            $examsArray['endTime']           = $onlineCodes->exam_end_time;
            $examsArray['publishDate']       = $onlineCodes->publish_date;
            $examsArray['publishTime']       = $onlineCodes->publish_time;
            $examsArray['delayResult']       = $onlineCodes->delay_exam_store_result;
            $examsArray['retestStatus']      = $onlineCodes->retest_allow_status;
            $examsArray['missedMsgStatus']   = $onlineCodes->missed_message_alert_status;
            $examsArray['missedMsg']         = $onlineCodes->missed_message_alert_message;
            $examsArray['leaderBoardAction'] = $onlineCodes->leader_board_action_name;
            $examsArray['suffleQuestion']    = $onlineCodes->shuffle_question;
            $examsArray['starCount']         = $onlineCodes->star_count;
            $examsArray['questionCount']     = '0';
            $examsArray['status']            = $onlineCodes->status;
        }

        if($examType == "MODEL")
        {
            $modelCodes = $modelexams->where('plan_code', $planCode)->where('id', $examId)->first();
            $examCodes  = array();

            if($isHsc && $modelCodes->subject_code == "SB0002")
            {
                //Higer studies and English
                $examCodes  = $model->where('board_code', $boardCode)->where('standard_code', $standardCode)
                                    ->where('group_code', $groupCode)->where('subject_code', $modelCodes->subject_code)->get();
            }
            else if($isHsc && $modelCodes->subject_code != "SB0002")
            {
                //Higer studies and English
                $examCodes  = $model->where('board_code', $boardCode)->where('standard_code', $standardCode)
                                    ->where('language_code', $languageCode)
                                    ->where('group_code', $groupCode)->where('subject_code', $modelCodes->subject_code)->get();
            }
            else if(!$isHsc && $modelCodes->subject_code == "SB0002")
            {
                //High studies and English
                $examCodes  = $model->where('board_code', $boardCode)->where('standard_code', $standardCode)
                                    ->where('subject_code', $modelCodes->subject_code)->get();
            }
            else if(!$isHsc && $modelCodes->subject_code != "SB0002")
            {
                //High studies and English
                $examCodes  = $model->where('board_code', $boardCode)->where('standard_code', $standardCode)
                                    ->where('language_code', $languageCode)->where('subject_code', $modelCodes->subject_code)->get();
            }

            $examsArray['type']              = 'MODEL';
            $examsArray['id']                = $modelCodes->id;
            $examsArray['code']              = $modelCodes->model_exam_code;
            $examsArray['name']              = $modelCodes->exam_name;
            $examsArray['subTitle']          = $modelCodes->sub_title;
            $examsArray['subjectCode']       = $modelCodes->subject_code;
            $examsArray['examDate']          = $modelCodes->exam_date;
            $examsArray['examTime']          = $modelCodes->exam_time;
            $examsArray['endTime']           = $modelCodes->exam_end_time;
            $examsArray['publishDate']       = $modelCodes->publish_date;
            $examsArray['publishTime']       = $modelCodes->publish_time;
            $examsArray['delayResult']       = $modelCodes->delay_exam_store_result;
            $examsArray['retestStatus']      = $modelCodes->retest_allow_status;
            $examsArray['missedMsgStatus']   = $modelCodes->missed_message_alert_status;
            $examsArray['missedMsg']         = $modelCodes->missed_message_alert_message;
            $examsArray['leaderBoardAction'] = $modelCodes->leader_board_action_name;
            $examsArray['suffleQuestion']    = $modelCodes->shuffle_question;
            $examsArray['starCount']         = $modelCodes->star_count;
            $examsArray['questionCount']     = '0';
            $examsArray['status']            = $modelCodes->status;
        }

        return view('school.plan.exam.edit',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Exam', 
                                                            'planCode' => $planCode, 'planName' => $planName, 'planStartDate' => $planStartDate,
                                                            'planEndDate' => $planEndDate, 'planSubscribeDate' => $planSubscribeDate,
                                                            'exams' => $examsArray, 'examCodes' => $examCodes, 'subDetail' => $subDetail]);

    }

    public function update(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$validatedData = request()->validate([
            'planCode'                     => 'required',           
            'examId'                       => 'required',
            'exam_code'                    => 'required',
            'exam_name'                    => 'required',
            'sub_title'                    => 'required',
            'subject_code'                 => 'required',
            'exam_date'                    => 'required',
            'exam_time'                    => 'required',
            'publish_date'                 => 'required',
            'publish_time'                 => 'required',
            'exam_end_time'                => 'required', 
            'delay_exam_store_result'      => 'required',          
            'retest_allow_status'          => 'required',
            'shuffle_question'             => 'required',
            'leader_board_action_name'     => 'required',
            'star_count'                   => 'required',
            'exam_status'                  => 'required',
        ],[
            'planCode.requied'                     => 'Plan planCode Field required',           
            'examId.requied'                       => 'Exam Id required',
            'exam_code.requied'                    => 'Exam Id required',
            'exam_name.requied'                    => 'Exam Name required',
            'sub_title.requied'                    => 'Sub Title required',
            'subject_code.required'                => 'Subject Code is required',
            'exam_date.requied'                    => 'Exam Date required',
            'exam_time.requied'                    => 'Exam Time required',
            'publish_date.requied'                 => 'Publish Date required',
            'publish_time.requied'                 => 'Publish Time required',
            'exam_end_time.requied'                => 'Exam End Time required',  
            'delay_exam_store_result.requied'      => 'Retest Allow Status required',         
            'retest_allow_status.requied'          => 'Retest Allow Status required',
            'shuffle_question.requied'             => 'Shuffle Quetion required',
            'leader_board_action_name.requied'     => 'Leader Board Action Name required',
            'star_count.requied'                   => 'Star Count required',
            'exam_status.requied'                  => 'Exam Status required',
           
        ]);

        $planCode                  = trim($request->planCode);
        $examId                    = trim($request->examId);
        $examType                  = trim($request->examType);
        $examCode                  = trim($request->exam_code);
        $examName                  = trim($request->exam_name);
        $subTitle                  = trim($request->sub_title);
        $subjectCode               = trim($request->subject_code);
        $examDate                  = trim($request->exam_date);
        $examTime                  = trim($request->exam_time);
        $publishDate               = trim($request->publish_date);
        $publishTime               = trim($request->publish_time);
        $examEndTime               = trim($request->exam_end_time);
        $delayExamStoreResult      = trim($request->delay_exam_store_result);
        $retestAllowStatus         = trim($request->retest_allow_status);
        $missedMessageAlertStatus  = trim($request->missed_message_alert_status);
        $missedMessageAlertMessage = trim($request->missed_message_alert_message);
        $shuffleQuestion           = trim($request->shuffle_question);
        $leaderBoardActionName     = trim($request->leader_board_action_name);
        $starCount                 = trim($request->star_count);
        $examStatus                = trim($request->exam_status);
        $updateStatus              = false;

        /*echo $planCode."<br>";
        echo $examId."<br>";
        echo $examType."<br>";
        echo $examCode."<br>";
        echo $examName."<br>";
        echo $subTitle."<br>";
        echo $subTitleTamil."<br>";
        echo $examDate."<br>";
        echo $examTime."<br>";
        echo $publishDate."<br>";
        echo $publishTime."<br>";
        echo $examEndTime."<br>";
        echo $delayExamStoreResult."<br>";
        echo $retestAllowStatus."<br>";
        echo $missedMessageAlertStatus."<br>";
        echo $missedMessageAlertMessage."<br>";
        echo $shuffleQuestion."<br>";
        echo $leaderBoardActionName."<br>";
        echo $starCount."<br>";
        echo $questionCount."<br>";*/

        if($examType == "DAILY")
        {
            $dailytasks = new PlanDailyTask($ob->db);

            $updateStatus = $dailytasks->where('plan_code', $planCode)->where('id', $examId)
                                            ->update([  'exam_name'                    => $examName,
                                                        'daily_task_code'              => $examCode,
                                                        'sub_title'                    => $subTitle,
                                                        'subject_code'                 => $subjectCode,
                                                        'exam_date'                    => $examDate,
                                                        'exam_time'                    => $examTime,
                                                        'publish_date'                 => $publishDate,
                                                        'publish_time'                 => $publishTime,
                                                        'exam_end_time'                => $examEndTime,
                                                        'delay_exam_store_result'      => $delayExamStoreResult,
                                                        'retest_allow_status'          => $retestAllowStatus,
                                                        'missed_message_alert_status'  => $missedMessageAlertStatus,
                                                        'missed_message_alert_message' => $missedMessageAlertMessage,
                                                        'shuffle_question'             => $shuffleQuestion,
                                                        'leader_board_action_name'     => $leaderBoardActionName,
                                                        'star_count'                   => $starCount,
                                                        'status'                       => $examStatus,
                                                        'updated_at'                   => date('Y-m-d H:i:s')]);

            if($updateStatus){
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan Daily Task updated Successfully......"]);
            }
            else {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Plan Daily Task is not updated......"]);
            }
        }

        if($examType == "ONLINE")
        {
            $onlineexams = new PlanOnlineExam($ob->db);

            $updateStatus = $onlineexams->where('plan_code', $planCode)->where('id', $examId)
                                            ->update([  'exam_name'                    => $examName,
                                                        'online_exam_code'             => $examCode,
                                                        'sub_title'                    => $subTitle,
                                                        'subject_code'                 => $subjectCode,
                                                        'exam_date'                    => $examDate,
                                                        'exam_time'                    => $examTime,
                                                        'publish_date'                 => $publishDate,
                                                        'publish_time'                 => $publishTime,
                                                        'exam_end_time'                => $examEndTime,
                                                        'delay_exam_store_result'      => $delayExamStoreResult,
                                                        'retest_allow_status'          => $retestAllowStatus,
                                                        'missed_message_alert_status'  => $missedMessageAlertStatus,
                                                        'missed_message_alert_message' => $missedMessageAlertMessage,
                                                        'shuffle_question'             => $shuffleQuestion,
                                                        'leader_board_action_name'     => $leaderBoardActionName,
                                                        'star_count'                   => $starCount,
                                                        'status'                       => $examStatus,
                                                        'updated_at'                   => date('Y-m-d H:i:s')]);

            if($updateStatus){
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan Online Exam is updated Successfully......"]);
            }
            else {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Plan Online Exam is not updated......"]);
            }
        }

        if($examType == "MODEL")
        {
            $modelexams = new PlanModelExam($ob->db);

            $updateStatus = $modelexams->where('plan_code', $planCode)->where('id', $examId)
                                            ->update([  'exam_name'                    => $examName,
                                                        'model_exam_code'              => $examCode,
                                                        'sub_title'                    => $subTitle,
                                                        'subject_code'                 => $subjectCode,
                                                        'exam_date'                    => $examDate,
                                                        'exam_time'                    => $examTime,
                                                        'publish_date'                 => $publishDate,
                                                        'publish_time'                 => $publishTime,
                                                        'exam_end_time'                => $examEndTime,
                                                        'delay_exam_store_result'      => $delayExamStoreResult,
                                                        'retest_allow_status'          => $retestAllowStatus,
                                                        'missed_message_alert_status'  => $missedMessageAlertStatus,
                                                        'missed_message_alert_message' => $missedMessageAlertMessage,
                                                        'shuffle_question'             => $shuffleQuestion,
                                                        'leader_board_action_name'     => $leaderBoardActionName,
                                                        'star_count'                   => $starCount,
                                                        'status'                       => $examStatus,
                                                        'updated_at'                   => date('Y-m-d H:i:s')]);

            if($updateStatus){
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan Model Exam is updated Successfully......"]);
            }
            else {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Plan Model Exam is not updated......"]);
            }
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "No Action has done......"]);

    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $validatedData = request()->validate([
            'planCode'                     => 'required',           
            'exam_type'                    => 'required',
            'exam_code'                    => 'required',
            'exam_name'                    => 'required',
            'sub_title'                    => 'required',
            'sub_title_tamil'              => 'required',
            'exam_date'                    => 'required',
            'exam_time'                    => 'required',
            'publish_date'                 => 'required',
            'publish_time'                 => 'required',
            'exam_end_time'                => 'required', 
            'delay_exam_store_result'      => 'required',          
            'retest_allow_status'          => 'required',
            'shuffle_question'             => 'required',
            'leader_board_action_name'     => 'required',
            'star_count'                   => 'required',
            'question_count'               => 'required',
        ],[
            'planCode.requied'                     => 'Plan planCode Field required',           
            'exam_type.requied'                    => 'Exam Type required',
            'exam_code.requied'                    => 'Exam Code required',
            'exam_name.requied'                    => 'Exam Name required',
            'sub_title.requied'                    => 'Sub Title required',
            'sub_title_tamil.requied'              => 'Sub Title Tamil is required',
            'exam_date.requied'                    => 'Exam Date required',
            'exam_time.requied'                    => 'Exam Time required',
            'publish_date.requied'                 => 'Publish Date required',
            'publish_time.requied'                 => 'Publish Time required',
            'exam_end_time.requied'                => 'Exam End Time required',  
            'delay_exam_store_result.requied'      => 'Retest Allow Status required',         
            'retest_allow_status.requied'          => 'Retest Allow Status required',
            'shuffle_question.requied'             => 'Shuffle Quetion required',
            'leader_board_action_name.requied'     => 'Leader Board Action Name required',
            'star_count.requied'                   => 'Star Count required',
            'question_count.requied'               => 'question Count required',
           
        ]);

        $planCode                  = trim($request->planCode);
        $ctCode                    = trim($request->ctCode);
        $exCode                    = trim($request->exCode);
        $examType                  = trim($request->exam_type);
        $examCode                  = trim($request->exam_code);
        $examName                  = trim($request->exam_name);
        $subTitle                  = trim($request->sub_title);
        $subTitleTamil             = trim($request->sub_title_tamil);
        $examDate                  = trim($request->exam_date);
        $examTime                  = trim($request->exam_time);
        $publishDate               = trim($request->publish_date);
        $publishTime               = trim($request->publish_time);
        $examEndTime               = trim($request->exam_end_time);
        $delayExamStoreResult      = trim($request->delay_exam_store_result);
        $retestAllowStatus         = trim($request->retest_allow_status);
        $missedMessageAlertStatus  = trim($request->missed_message_alert_status);
        $missedMessageAlertMessage = trim($request->missed_message_alert_message);
        $shuffleQuestion           = trim($request->shuffle_question);
        $leaderBoardActionName     = trim($request->leader_board_action_name);
        $starCount                 = trim($request->star_count);
        $questionCount             = trim($request->question_count);
        $updateStatus              = false;

        /*echo $planCode."<br>";
        echo $examId."<br>";
        echo $examType."<br>";
        echo $examCode."<br>";
        echo $examName."<br>";
        echo $subTitle."<br>";
        echo $subTitleTamil."<br>";
        echo $examDate."<br>";
        echo $examTime."<br>";
        echo $publishDate."<br>";
        echo $publishTime."<br>";
        echo $examEndTime."<br>";
        echo $delayExamStoreResult."<br>";
        echo $retestAllowStatus."<br>";
        echo $missedMessageAlertStatus."<br>";
        echo $missedMessageAlertMessage."<br>";
        echo $shuffleQuestion."<br>";
        echo $leaderBoardActionName."<br>";
        echo $starCount."<br>";
        echo $questionCount."<br>";*/

        if($examType == "SCHEDULE_EXAM")
        {
            $scheduleexams = new PlanScheduleExam($ob->db);

            $updateStatus = $scheduleexams->insert([    'plan_code'                    => $planCode,
                                                        'ct_code'                      => $ctCode,
                                                        'ex_code'                      => $exCode,
                                                        'exam_name'                    => $examName,
                                                        'schedule_exam_code'           => $examCode,
                                                        'exam_date'                    => $examDate,
                                                        'exam_time'                    => $examTime,
                                                        'sub_title'                    => $subTitle,
                                                        'sub_title_tamil'              => $subTitleTamil,
                                                        'publish_date'                 => $publishDate,
                                                        'publish_time'                 => $publishTime,
                                                        'exam_end_time'                => $examEndTime,
                                                        'delay_exam_store_result'      => $delayExamStoreResult,
                                                        'retest_allow_status'          => $retestAllowStatus,
                                                        'missed_message_alert_status'  => $missedMessageAlertStatus,
                                                        'missed_message_alert_message' => $missedMessageAlertMessage,
                                                        'shuffle_question'             => $shuffleQuestion,
                                                        'leader_board_action_name'     => $leaderBoardActionName,
                                                        'star_count'                   => $starCount,
                                                        'question_count'               => $questionCount,
                                                        'created_at'                   => date('Y-m-d H:i:s'),
                                                        'updated_at'                   => date('Y-m-d H:i:s')]);

            if($updateStatus){
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan Schedule Exam created Successfully......"]);
            }
            else {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Plan Schedule Exam is not created......"]);
            }
        }

        if($examType == "DAILY_TASK")
        {
            $dailytasks = new PlanDailyTask($ob->db);

            $updateStatus = $dailytasks->insert([       'plan_code'                    => $planCode,
                                                        'ct_code'                      => $ctCode,
                                                        'ex_code'                      => $exCode,
                                                        'exam_name'                    => $examName,
                                                        'daily_task_code'              => $examCode,
                                                        'exam_date'                    => $examDate,
                                                        'exam_time'                    => $examTime,
                                                        'publish_date'                 => $publishDate,
                                                        'publish_time'                 => $publishTime,
                                                        'exam_end_time'                => $examEndTime,
                                                        'delay_exam_store_result'      => $delayExamStoreResult,
                                                        'retest_allow_status'          => $retestAllowStatus,
                                                        'missed_message_alert_status'  => $missedMessageAlertStatus,
                                                        'missed_message_alert_message' => $missedMessageAlertMessage,
                                                        'shuffle_question'             => $shuffleQuestion,
                                                        'leader_board_action_name'     => $leaderBoardActionName,
                                                        'created_at'                   => date('Y-m-d H:i:s'),
                                                        'updated_at'                   => date('Y-m-d H:i:s')]);

            if($updateStatus){
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan Daily Task created Successfully......"]);
            }
            else {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Plan Daily Task is not created......"]);
            }
        }

        if($examType == "ONLINE_EXAM")
        {
            $onlineexams = new PlanOnlineExam($ob->db);

            $updateStatus = $onlineexams->insert([      'plan_code'                    => $planCode,
                                                        'ct_code'                      => $ctCode,
                                                        'ex_code'                      => $exCode,
                                                        'exam_name'                    => $examName,
                                                        'online_exam_code'             => $examCode,
                                                        'exam_date'                    => $examDate,
                                                        'exam_time'                    => $examTime,
                                                        'publish_date'                 => $publishDate,
                                                        'publish_time'                 => $publishTime,
                                                        'exam_end_time'                => $examEndTime,
                                                        'delay_exam_store_result'      => $delayExamStoreResult,
                                                        'retest_allow_status'          => $retestAllowStatus,
                                                        'missed_message_alert_status'  => $missedMessageAlertStatus,
                                                        'missed_message_alert_message' => $missedMessageAlertMessage,
                                                        'shuffle_question'             => $shuffleQuestion,
                                                        'leader_board_action_name'     => $leaderBoardActionName,
                                                        'created_at'                   => date('Y-m-d H:i:s'),
                                                        'updated_at'                   => date('Y-m-d H:i:s')]);

            if($updateStatus){
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan Online Exam is created Successfully......"]);
            }
            else {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Plan Online Exam is not created......"]);
            }
        }

        if($examType == "MODEL_EXAM")
        {
            $modelexams = new PlanModelExam($ob->db);

            $updateStatus = $modelexams->insert([       'plan_code'                    => $planCode,
                                                        'ct_code'                      => $ctCode,
                                                        'ex_code'                      => $exCode,
                                                        'exam_name'                    => $examName,
                                                        'model_exam_code'              => $examCode,
                                                        'exam_date'                    => $examDate,
                                                        'exam_time'                    => $examTime,
                                                        'publish_date'                 => $publishDate,
                                                        'publish_time'                 => $publishTime,
                                                        'exam_end_time'                => $examEndTime,
                                                        'delay_exam_store_result'      => $delayExamStoreResult,
                                                        'retest_allow_status'          => $retestAllowStatus,
                                                        'missed_message_alert_status'  => $missedMessageAlertStatus,
                                                        'missed_message_alert_message' => $missedMessageAlertMessage,
                                                        'shuffle_question'             => $shuffleQuestion,
                                                        'leader_board_action_name'     => $leaderBoardActionName,
                                                        'created_at'                   => date('Y-m-d H:i:s'),
                                                        'updated_at'                   => date('Y-m-d H:i:s')]);

            if($updateStatus){
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan Model Exam is created Successfully......"]);
            }
            else {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Plan Model Exam is not created......"]);
            }
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "No Action has done......"]);


    }
}