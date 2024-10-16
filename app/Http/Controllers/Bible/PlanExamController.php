<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class PlanExamController extends Controller
{
	private $db = "prayer-db";
    public function __construct() {
        $this->middleware('validBible');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
        $examCategory = DB::connection($this->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($this->db)->table('exams')->get();

    	return view('bible.plan.exam.view_one',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Exams', 'category' => $examCategory, 
                                                        'subCategory' =>$subCategory]);
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $ctCode   = trim($request->cat_code);
        $exCode   = trim($request->ex_code);
        $planDetail = DB::connection($this->db)->table('plan_details')->where('plan_code',$planCode)->first();

        if(empty($planDetail)) {
            return "No Plan Found...";
        }

        $examsArray        = [];
        $planName          = $planDetail->plan_name;
        $planStartDate     = $planDetail->plan_start_date;
        $planEndDate       = $planDetail->plan_end_date;
        $planSubscribeDate = $planDetail->plan_subscribe_date;

        if($planDetail->online_exam_status == "1")
        {
            $examCodes = DB::connection($this->db)->table('plan_online_exams')->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

            if(count($examCodes) > 0){
                foreach($examCodes as $exam)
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
                                        'languagePair'      => $exam->exam_language,
                                        ]);
                }

            }
        }
        else if($planDetail->schedule_exam_status == "1")
        {
            $examCodes = DB::connection($this->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

            if(count($examCodes) > 0){
                foreach($examCodes as $exam)
                {
                    array_push($examsArray, ['type'         => 'SCHEDULE',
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
                                        'languagePair'      => $exam->exam_language,
                                        ]);
                }

            }
        }
    
        usort($examsArray, function ($item1, $item2) {
            return $item1['examDate'] <=> $item2['examDate'];
        });


        return view('bible.plan.exam.view_two',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Exam', 
                                                            'planCode' => $planCode, 'planName' => $planName, 'planStartDate' => $planStartDate,
                                                            'planEndDate' => $planEndDate, 'planSubscribeDate' => $planSubscribeDate,
                                                            'examCodes' => $examsArray]);
    }


    public function viewTwoDirect(Request $request, $code)
    {
        //Direct view from Plan View Details
        $ob = GetCommon::getUserDetails($request);
        $code = base64_decode($code);
        $planDetail = DB::connection($this->db)->table('plan_details')->where('id',$code)->first();

        if(empty($planDetail)) {
            return "No Plan Found...";
        }

        $examsArray        = [];

        $planCode          = $planDetail->plan_code;
        $planName          = $planDetail->plan_name;
        $planStartDate     = $planDetail->plan_start_date;
        $planEndDate       = $planDetail->plan_end_date;
        $planSubscribeDate = $planDetail->plan_subscribe_date;

        if($planDetail->online_exam_status == "1")
        {
            $examCodes = DB::connection($this->db)->table('plan_online_exams')->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

            if(count($examCodes) > 0){
                foreach($examCodes as $exam)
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
                                        'languagePair'      => $exam->exam_language,
                                        ]);
                }

            }
        }
        else if($planDetail->schedule_exam_status == "1")
        {
            $examCodes = DB::connection($this->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();

            if(count($examCodes) > 0){
                foreach($examCodes as $exam)
                {
                    array_push($examsArray, ['type'         => 'SCHEDULE',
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
        }
    
        usort($examsArray, function ($item1, $item2) {
            return $item1['examDate'] <=> $item2['examDate'];
        });


        return view('bible.plan.exam.view_two_direct',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Exam', 
                                                            'planCode' => $planCode, 'planName' => $planName, 'planStartDate' => $planStartDate,
                                                            'planEndDate' => $planEndDate, 'planSubscribeDate' => $planSubscribeDate,
                                                            'examCodes' => $examsArray]);
    }

    public function add(Request $request, $planCode)
    {
        $ob = GetCommon::getUserDetails($request);
        $planDetail     = DB::connection($this->db)->table('plan_details')->where('plan_code', $planCode)->first();
        $planExamDetail = DB::connection($this->db)->table('plan_exam_details')->where('plan_code', $planCode)->first();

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


        return view('bible.plan.exam.add',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Exams', 'ctCode' => $ctCode, 'exCode' => $exCode,
                                                            'planCode'  => $planCode, 'planTypes' => $typeArray]);
    }

    public function edit(Request $request, $planCode, $examType, $examId)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$planCode = base64_decode($planCode);

    	$planDetail = DB::connection($this->db)->table('plan_details')->where('plan_code',$planCode)->first();
    	$examDetail = DB::connection($this->db)->table('plan_exam_details')->where('plan_code',$planCode)->first();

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

        switch ($examType) {
            case 'ONLINE':
                $onlineCodes = DB::connection($this->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)->first();
                $examCodes   = DB::connection($this->db)->table('online_exams')->where('ct_code', $ctCode)->where('ex_code', $exCode)->get();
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
                $examsArray['questionCount']     = $onlineCodes->question_count;
                $examsArray['languagePair']      = $onlineCodes->exam_language;
                break;
            case 'SCHEDULE':
                // code...
                $scheduleCodes = DB::connection($this->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->where('id', $examId)->first();
                $examCodes     = DB::connection($this->db)->table('schedule_exams')->where('ct_code', $ctCode)->where('ex_code', $exCode)->get();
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
                break;
            
            default:
                // code...
                break;
        }
          

        return view('bible.plan.exam.edit',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Exam', 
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
            'examId.requied'                       => 'Exam Id required',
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

        switch ($examType) {
            case 'SCHEDULE':
                // code...
                $updateStatus = DB::connection($this->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->where('id', $examId)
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
                                                                'updated_at'                   => date('Y-m-d H:i:s')]);
                if($updateStatus){
                    return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan Schedule Exam updated Successfully......"]);
                }
                else {
                    return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Plan Schedule Exam is not updated......"]);
                }
                break;
            case 'ONLINE':
                // code...
                $updateStatus = DB::connection($this->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)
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
                                                        'question_count'               => $questionCount,
                                                        'updated_at'                   => date('Y-m-d H:i:s')]);
                if($updateStatus){
                    return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan Online Exam updated Successfully......"]);
                }
                else {
                    return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Plan Online Exam is not updated......"]);
                }
                break;
            
            default:
                // code...
                break;
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "No Action has done......"]);

    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $validatedData = request()->validate([
            'planCode'                     => 'required',           
            'exam_type'                    => 'required',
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
        $languagePair              = trim($request->language_pair);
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

        switch ($examType) {
            case 'SCHEDULE_EXAM':
                // code...
                $updateStatus = DB::connection($this->db)->table('plan_schedule_exams')->insert(['plan_code' => $planCode,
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
                                                        'created_at'                   => date('Y-m-d H:i:s'),
                                                        'updated_at'                   => date('Y-m-d H:i:s')]);

                if($updateStatus){
                    return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan Schedule Exam created Successfully......"]);
                }
                else {
                    return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Plan Schedule Exam is not created......"]);
                }
                break;
            case 'ONLINE_EXAM':
                $updateStatus = DB::connection($this->db)->table('plan_online_exams')->insert([  'plan_code'   => $planCode,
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
                                                        'exam_language'                => $languagePair,
                                                        'question_count'               => $questionCount,
                                                        'leader_board_action_name'     => $leaderBoardActionName,
                                                        'created_at'                   => date('Y-m-d H:i:s'),
                                                        'updated_at'                   => date('Y-m-d H:i:s')]);

                if($updateStatus){
                    return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan Online Exam is created Successfully......"]);
                }
                else {
                    return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Plan Online Exam is not created......"]);
                }
                break;
            
            default:
                // code...
                break;
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "No Action has done......"]);


    }
}