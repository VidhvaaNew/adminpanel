<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;
use Session;
use Google\Client;


use Kreait\Firebase;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;
use Kreait\Firebase\Database;

class PlanExamController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
    }

    const API_KEY = 'AAAAlUyHTRE:APA91bHjKlc1Ts2IzGGGU3HJ95o1rraredHVY33R6Kp4KalDVSY0uaMwxhulT5dEX7S7RmmybogzRZWwD7aO_uuqoxBGpZ-09Puc9E2tApBgwsLpvPLngC2XJawWdE3KX9z7x8b_VHJT';
    const API_URL = 'https://fcm.googleapis.com/fcm/send';

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

    	return view('aspirant.plan.exam.view_one',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Exams', 'category' => $examCategory, 
                                                'subCategory' =>$subCategory]);
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $ctCode   = trim($request->cat_code);
        $exCode   = trim($request->ex_code);

        $planDetail = DB::connection($ob->db)->table('plan_details')->where('plan_code',$planCode)->first();

        if(empty($planDetail)) {
            return "No Plan Found...";
        }

        $examsArray        = [];

        $planName          = $planDetail->plan_name;
        $planStartDate     = $planDetail->plan_start_date;
        $planEndDate       = $planDetail->plan_end_date;
        $planSubscribeDate = $planDetail->plan_subscribe_date;
    
        $scheduleCodes = DB::connection($ob->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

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

        $dailyCodes = DB::connection($ob->db)->table('plan_daily_tasks')->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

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

        $onlineCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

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


        $modelCodes = DB::connection($ob->db)->table('plan_model_exams')->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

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
                                                            'examCodes' => $examsArray]);
    }


    public function viewTwoDirect(Request $request, $code)
    {
        //Direct view from Plan View Details
        $ob   = GetCommon::getUserDetails($request);
        $code = base64_decode($code);
        $planDetail = DB::connection($ob->db)->table('plan_details')->where('id',$code)->first();
        if(empty($planDetail)) {
            return "No Plan Found...";
        }

        $examsArray        = [];
        $planCode          = $planDetail->plan_code;
        $planName          = $planDetail->plan_name;
        $planStartDate     = $planDetail->plan_start_date;
        $planEndDate       = $planDetail->plan_end_date;
        $planSubscribeDate = $planDetail->plan_subscribe_date;
    
        $scheduleCodes = DB::connection($ob->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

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
                                        'languagePair'      => $exam->exam_language
                                        ]);
            }
        }

        $dailyCodes = DB::connection($ob->db)->table('plan_daily_tasks')->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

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
                                        'languagePair'      => '-'
                                        ]);
            }
        }

        $onlineCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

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
                                        'languagePair'      => '-'
                                        ]);
            }
        }


        $modelCodes = DB::connection($ob->db)->table('plan_model_exams')->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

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
                                        'languagePair'      => '-'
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
        $planDetail     = DB::connection($ob->db)->table('plan_details')->where('plan_code', $planCode)->first();
        $planExamDetail = DB::connection($ob->db)->table('plan_exam_details')->where('plan_code', $planCode)->first();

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

        $ctCode = $planExamDetail->ct_code;
        $exCode = $planExamDetail->ex_code;


        return view('aspirant.plan.exam.add',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Exams', 'ctCode' => $ctCode, 'exCode' => $exCode,
                                                            'planCode'  => $planCode,
                                                            'planTypes' => $typeArray]);
    }

    public function edit(Request $request, $planCode, $examType, $examId)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$planCode   = base64_decode($planCode);
    	$planDetail = DB::connection($ob->db)->table('plan_details')->where('plan_code',$planCode)->first();
    	$examDetail = DB::connection($ob->db)->table('plan_exam_details')->where('plan_code',$planCode)->first();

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

        $ctCode  = $examDetail->ct_code;
        $exCode  = $examDetail->ex_code;
       

        if($examType == "SCHEDULE")
        {
        	$scheduleCodes = DB::connection($ob->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->where('id', $examId)->first();
        	$examCodes     = DB::connection($ob->db)->table('schedule_exams')->where('ct_code', $ctCode)->where('ex_code', $exCode)->get();

        	$examsArray['type']              = 'SCHEDULE';
        	$examsArray['id']                = $scheduleCodes->id;
        	$examsArray['code']              = $scheduleCodes->schedule_exam_code;
        	$examsArray['name']              = $scheduleCodes->exam_name;
        	$examsArray['subTitle']          = $scheduleCodes->sub_title;
        	$examsArray['subTitleTamil']     = $scheduleCodes->sub_title_tamil;
        	$examsArray['examDate']          = $scheduleCodes->exam_date;
        	$examsArray['examTime']          = $scheduleCodes->exam_time;
        	$examsArray['endTime']           = $scheduleCodes->exam_end_time;
        	$examsArray['publishDate']       = $scheduleCodes->publish_date;
        	$examsArray['publishTime']       = $scheduleCodes->publish_time;
        	$examsArray['delayResult']       = $scheduleCodes->delay_exam_store_result;
        	$examsArray['retestStatus']      = $scheduleCodes->retest_allow_status;
        	$examsArray['missedMsgStatus']   = $scheduleCodes->missed_message_alert_status;
        	$examsArray['missedMsg']         = $scheduleCodes->missed_message_alert_message;
        	$examsArray['leaderBoardAction'] = $scheduleCodes->leader_board_action_name;
        	$examsArray['suffleQuestion']    = $scheduleCodes->shuffle_question;
        	$examsArray['starCount']         = $scheduleCodes->star_count;
        	$examsArray['questionCount']     = $scheduleCodes->question_count;
            $examsArray['languagePair']      = $scheduleCodes->exam_language;
            $examsArray['newStatus']         = "";
            $examsArray['publishStatus']     = $scheduleCodes->publish_status;
        }

        if($examType == "DAILY")
        {
            $dailyCodes = DB::connection($ob->db)->table('plan_daily_tasks')->where('plan_code', $planCode)->where('id', $examId)->first();
            $examCodes  = DB::connection($ob->db)->table('daily_tasks')->where('ct_code', $ctCode)->where('ex_code', $exCode)->get();

            $examsArray['type']              = 'DAILY';
            $examsArray['id']                = $dailyCodes->id;
            $examsArray['code']              = $dailyCodes->daily_task_code;
            $examsArray['name']              = $dailyCodes->exam_name;
            $examsArray['subTitle']          = '-';
            $examsArray['subTitleTamil']     = '-';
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
            $examsArray['starCount']         = '0';
            $examsArray['questionCount']     = '0';
            $examsArray['languagePair']      = '-';
            $examsArray['newStatus']         = "";
            $examsArray['publishStatus']     = $dailyCodes->publish_status;
        }

        if($examType == "ONLINE")
        {
            $onlineCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)->first();
            $examCodes   = DB::connection($ob->db)->table('online_exams')->where('ct_code', $ctCode)->where('ex_code', $exCode)->get();

            $examsArray['type']              = 'ONLINE';
            $examsArray['id']                = $onlineCodes->id;
            $examsArray['code']              = $onlineCodes->online_exam_code;
            $examsArray['name']              = $onlineCodes->exam_name;
            $examsArray['subTitle']          = '-';
            $examsArray['subTitleTamil']     = '-';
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
            $examsArray['starCount']         = '0';
            $examsArray['questionCount']     = $onlineCodes->total_question;
            $examsArray['languagePair']      = '-';
            $examsArray['newStatus']         = $onlineCodes->exam_status;
            $examsArray['publishStatus']     = $onlineCodes->publish_status;
        }

        if($examType == "MODEL")
        {
            $modelCodes = DB::connection($ob->db)->table('plan_model_exams')->where('plan_code', $planCode)->where('id', $examId)->first();
            $examCodes   =DB::connection($ob->db)->table('model_exams')->where('ct_code', $ctCode)->where('ex_code', $exCode)->get();

            $examsArray['type']              = 'MODEL';
            $examsArray['id']                = $modelCodes->id;
            $examsArray['code']              = $modelCodes->model_exam_code;
            $examsArray['name']              = $modelCodes->exam_name;
            $examsArray['subTitle']          = '-';
            $examsArray['subTitleTamil']     = '-';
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
            $examsArray['starCount']         = '0';
            $examsArray['questionCount']     = '0';
            $examsArray['languagePair']      = '-';
            $examsArray['newStatus']         = "";
            $examsArray['publishStatus']     = $modelCodes->publish_status;
        }

        return view('aspirant.plan.exam.edit',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Exam', 
                                                            'planCode' => $planCode, 'planName' => $planName, 'planStartDate' => $planStartDate,
                                                            'planEndDate' => $planEndDate, 'planSubscribeDate' => $planSubscribeDate,
                                                            'ctCode' => $ctCode, 'exCode' => $exCode,
                                                            'exams' => $examsArray, 'examCodes' => $examCodes]);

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
            'publish_status'               => 'required',
        ],[
            'planCode.requied'                     => 'Plan planCode Field required',           
            'examId.requied'                       => 'Exam Id required',
            'exam_code.requied'                    => 'Exam Id required',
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
            'publish_status.requied'               => 'Publish Status required',
        ]);

        $planCode                  = trim($request->planCode);
        $examId                    = trim($request->examId);
        $examType                  = trim($request->examType);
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
        $languagePair              = trim($request->language_pair);
        $activityRestart           = trim($request->activity_restart);
        $publishStatus             = trim($request->publish_status);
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


        if($examType == "SCHEDULE")
        {

            $updateStatus = DB::connection($ob->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->where('id', $examId)
                                            ->update([  'exam_name'                    => $examName,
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
                                                        'exam_language'                => $languagePair,
                                                        'publish_status'               => $publishStatus,
                                                        'updated_at'                   => date('Y-m-d H:i:s')]);
                                                    
            $this->callNotification($planCode, $examCode);

            if($updateStatus){
                $this->firebaseQustionUpdate($planCode, $examCode, $examDate, $examTime, $activityRestart);
            	return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan Schedule Exam updated Successfully......"]);
            }
            else {
            	return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Plan Schedule Exam is not updated......"]);
            }
        }

        if($examType == "DAILY")
        {
            $updateStatus = DB::connection($ob->db)->table('plan_daily_tasks')->where('plan_code', $planCode)->where('id', $examId)
                                            ->update([  'exam_name'                    => $examName,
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
                                                        'publish_status'               => $publishStatus,
                                                        'updated_at'                   => date('Y-m-d H:i:s')]);

            $this->callNotification($planCode, $examCode);

            if($updateStatus){
                //Firebase Question Count Update
                $this->firebaseQustionUpdate($planCode, $examCode, $examDate, $examTime, $activityRestart);
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan Daily Task updated Successfully......"]);
            }
            else {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Plan Daily Task is not updated......"]);
            }
        }

        if($examType == "ONLINE")
        {
            $updateStatus = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)
                                            ->update([  'exam_name'                    => $examName,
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
                                                        'exam_language'                => $languagePair,
                                                        'total_question'               => $questionCount,
                                                        'publish_status'               => $publishStatus,
                                                        'updated_at'                   => date('Y-m-d H:i:s')]);

            $this->callNotification($planCode, $examCode);

            if($updateStatus){
                //Firebase Question Count Update
                $this->firebaseQustionUpdate($planCode, $examCode, $examDate, $examTime, $activityRestart);
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan Online Exam is updated Successfully......"]);
            }
            else {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Plan Online Exam is not updated......"]);
            }
        }

        if($examType == "MODEL")
        {
            $updateStatus = DB::connection($ob->db)->table('plan_model_exams')->where('plan_code', $planCode)->where('id', $examId)
                                            ->update([  'exam_name'                    => $examName,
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
                                                        'publish_status'               => $publishStatus,
                                                        'updated_at'                   => date('Y-m-d H:i:s')]);
 
           $title = "Demo";
           $message = "Exam Time Change";
           $firebaseToken = "dQW50kfxQduZ3XX-8jvhd9:APA91bGDHm1JLaJlPCMDuLjS3qpWe1VTaskYHRGhocpeYjmxfOgNGaCFk9A3nvd6HUQH8J9CznIFwiTwKKpZWiQJL4ZayGfZjnyMWHQ7DuUxkwNGPwgVFYQ";
           


           $this->callNotification($planCode, $examCode);

            if($updateStatus){
                $this->firebaseQustionUpdate($planCode, $examCode, $examDate, $examTime, $activityRestart);
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan Model Exam is updated Successfully......"]);
            }
            else {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Plan Model Exam is not updated......"]);
            }
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "No Action has done......"]);

    }

    public function firebaseQustionUpdate($planCode, $examCode, $examDate, $examTime, $activityRestart){
        //Firebase Question Count Update Configuration
        $path       = resource_path() . '/certificates/nbmedia-d6c7b-5b217888db72.json';
        $factory    = (new Factory)
                         ->withServiceAccount($path)
                        ->withDatabaseUri('https://nbmedia-d6c7b-default-rtdb.firebaseio.com/');

        $database   = $factory->createDatabase();
        $nodePath   = "/question_time/details/{$planCode}_{$examCode}";
        $newPost    = $database->getReference($nodePath);
        $userData   = $newPost->getvalue();
        $updateData = ['planCode' => $planCode, 'examCode' => $examCode,  'examDate' => $examDate, 'examTime' => $examTime, 'activity_restart' => $activityRestart];
        if(!empty($userData)){
            $database->getReference($nodePath)->update($updateData);
        }
        else {
            $database->getReference($nodePath)->set($updateData);
        }

        //For IOS
        $factory1    = (new Factory)
                         ->withServiceAccount($path)
                        ->withDatabaseUri('https://nbmedia-d6c7b.asia-southeast1.firebasedatabase.app/');

        $database1   = $factory1->createDatabase();
        $newPost1    = $database1->getReference($nodePath);
        $userData1   = $newPost1->getvalue();
        if(!empty($userData1)){
            $database1->getReference($nodePath)->update($updateData);
        }
        else {
            $database1->getReference($nodePath)->set($updateData);
        }

        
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
            'publish_status'               => 'required',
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
            'publish_status.requied'               => 'Publish Status required',
           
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
        $languagePair              = trim($request->language_pair);
        $activityRestart           = trim($request->activity_restart);
        $publishStatus             = trim($request->publish_status);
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

        if($examType == "SCHEDULE_EXAM")
        {
            
            $updateStatus = DB::connection($ob->db)->table('plan_schedule_exams')->insert([    'plan_code'                    => $planCode,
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
                                                        'exam_language'                => $languagePair,
                                                        'publish_status'               => $publishStatus,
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
            $updateStatus = DB::connection($ob->db)->table('plan_daily_tasks')->insert([       'plan_code'                    => $planCode,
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
            $updateStatus = DB::connection($ob->db)->table('plan_online_exams')->insert([      'plan_code'                    => $planCode,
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
                                                        'total_question'               => $questionCount,
                                                        'leader_board_action_name'     => $leaderBoardActionName,
                                                        'exam_language'                => $languagePair,
                                                        'exam_status'                  => $examStatus,
                                                        'publish_status'               => $publishStatus,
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
            $updateStatus = DB::connection($ob->db)->table('plan_model_exams')->insert([       'plan_code'                    => $planCode,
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
                                                        'total_question'               => $questionCount,
                                                        'exam_language'                => $languagePair,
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


    function callNotification($planCode, $examCode) {

        $platform = strtolower($request->device_type ?? 'android');
        $fireBase = "cJfOI4ZqTv-rky_dJGv22J:APA91bF6ly_3MsmnV31oqWYhJO1AxMBk3_gef6wNy6df6YF9yFQ_CkJjDeEF1z5--UeRstq8CJgwqVmMQrOyRnkrRMznX_fmVQZxdlbwGMYR-tFn3gqsmSM";
        
        // $platform = strtolower($request->device_type ?? 'ios');
        // $fireBase = "eKQL4gIuuU4vuajdUzaipD:APA91bE-hK79azViy-EmQdZM1dWGf_j7yh-jzzPAneF-ZPS78VgkXJvUz-zBiRffZ5bAbLwJneJwMjuz4pxiOPnpNcyjV74hf-vRgRLKDQtBRE30heoAa0U";

        $path     = resource_path() . '/certificates/nbmedia-d6c7b-5b217888db72.json';
        $token    = $this->getAccessToken($path);

        $planDetails  = DB::table('plan_details')->select('daily_exam_status','model_exam_status','online_exam_status')->where('plan_code',$planCode)->where('plan_status', '2')->first();

        if($planDetails->daily_exam_status){

            $examType = "daily";

        }elseif($planDetails->model_exam_status){

            $examType = "model";

        }else{

            $examType = "online";

        }


        $userDetail = DB::table('user_details')
        ->leftJoin('user_payment_details','user_payment_details.user_code','user_details.user_code')
        ->select('user_details.user_code','user_name','user_mobile','auth_token','firebase_token')
        ->where('user_type', 'PAID')
        ->where('plan_code', $planCode)
        ->get()->take(1);

        // Common custom data payload
        $dataPayload = [
            'title'                    => "Demo",
            'message'                  => "For Testing Purpose",
            'background_color'         => "#f8c471",
            'title_color'              => "#000000",
            'message_color'            => '#000000',
            'title_size'               => '18',
            'message_size'             => '16',
            'open_direct'              => "1",
            'flag'                     => "time_change",
            'type'                     => "",
            'show_action'              => '1',
            'for'                      => 'careermate',
            'notification_design_type' => '7',
            'action'                   => $examType,
            'exam_code'                => $examCode,

        ];
        
        // Base message
        $message = [
            'token' => $fireBase,
        ];
        
        if ($platform === 'ios') {
            // Notification visible in iOS
            $message['notification'] = [
                'title' => 'Demo',
                'body'  => 'For Testing Purpose',
            ];
        
            // APNs configuration
            $message['apns'] = [
                'headers' => [
                    'apns-priority' => '10',
                ],
                'payload' => [
                    'aps' => [
                        'alert' => [
                            'title' => 'Demo',
                            'body'  => 'For Testing Purpose',
                        ],
                        'sound'             => 'default',
                        'badge'             => 1,
                        'category'          => 'customNotification',
                        'mutable-content'   => 1,
                        'content-available' => 1,
                        'action'            => $examType,
                        'exam_code'         => $examCode,
                        'flag'              => "time_change"

                    ]
                ]
            ];
        
            // iOS expects 'data' values to be strings
            $message['data'] = array_map('strval', $dataPayload);
        
        } else {
            // Android uses only 'data'
            $message['data'] = array_merge($dataPayload, [
                'title' => 'Demo',
                'body'  => 'For Testing Purpose',
            ]);
        }
        
        try {
            $client = new \GuzzleHttp\Client();
            $response = $client->post('https://fcm.googleapis.com/v1/projects/nbmedia-d6c7b/messages:send', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token, // OAuth 2.0 token, not legacy server key
                    'Content-Type'  => 'application/json',
                ],
                'json' => ['message' => $message],
            ]);
        
            $responseBody = json_decode((string) $response->getBody(), true);
            \Log::info('Notification sent successfully', $responseBody);
        
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $response = $e->getResponse();
            $responseBody = $response ? $response->getBody()->getContents() : '';
            \Log::error('Push Notification Failed: ' . $e->getMessage());
            \Log::error('FCM Response Body: ' . $responseBody);
        } catch (\Exception $e) {
            \Log::error('Push Notification Failed (General): ' . $e->getMessage());
        }

        return;
    }

    public function getAccessToken($serviceAccountPath) {
        $client = new Client();
        $client->setAuthConfig($serviceAccountPath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
        $client->useApplicationDefaultCredentials();
        $token = $client->fetchAccessTokenWithAssertion();
        return $token['access_token'];
     }
}