<?php

namespace App\Http\Controllers\Cronjob;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendPushNotification;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;
use App\Models\Aspirant\Staging\PlanScheduleExam;

use App\Models\Aspirant\Staging\UserDetail;
use App\Models\Aspirant\Staging\UserPaymentDetail;
use App\Models\Aspirant\Staging\ScheduleExamResult;
use App\Models\Aspirant\Staging\UserNotification;

use DB;
use Session;
use Mail;

class GroupFourEmailController extends Controller
{
	
    public function sendOne(Request $request)
    {
    	$db = 'prod-asp-db';

    	$planCode    = "PLA202110D48";
    	//$examDate    = date('Y-m-d');
    	$examDate    = "2022-11-07";

    	$scheduleexams = new PlanScheduleExam($db);
    	$scheduleresults = new ScheduleExamResult($db);


    	$scheduleDetail = $scheduleexams->select('schedule_exam_code')->where('plan_code', $planCode)->where('exam_date', $examDate)->first();

    	if(empty($scheduleDetail)){
    		return "No exams Found..";
    	}

    	$examCode = $scheduleDetail->schedule_exam_code;

    	$query = "SELECT a.user_code, a.user_name, a.user_district, a.user_state, b.correct_answer, b.time_taken
                                                            FROM admin_development.schedule_exam_results as b
                                                            LEFT JOIN user_details AS a ON a.user_code = b.user_code
                                                            WHERE b.sh_code = '".$examCode."' AND b.plan_code = '".$planCode."'  
                                                                    AND b.exam_date = '".$examDate."'  AND b.all_answer != '-'
                                                                    ORDER BY b.correct_answer DESC, b.time_taken ASC Limit 3;";

        $examResults = DB::connection($db)->select($query);
        $resultData = [];

        if(empty($examResults)){
    		return "No results Found..";
    	}

        $i = 1;
        foreach($examResults as $res)
        {
        	$timeTaken = $res->time_taken;

        	if($timeTaken != "0" && $timeTaken != ""){
        		$timeTaken = floatval($timeTaken) / 1000;
        	}

        	array_push($resultData, ['rank' => $i, 
        							'name' => $res->user_name, 
        							'district' => $res->user_district, 
        							'state'    => $res->user_state,
        							'mark'     => $res->correct_answer,
        							'time'     => $timeTaken
        							]);
        }

        $contentData = [ 'data' => $resultData];

        if($this->sendToHTML($contentData, "sbala.nbmedia17@gmail.com", "Group 4 Exam Toppers - 2022-11-07", "1")) {
            $mailResult = "Mail has been sent successfully";
        }
        else {
            $mailResult = "Mail is not sent..";
        }

        echo $mailResult;

        print "<pre>";
        print_r($resultData);



    }

    public function sendToHTML($contentData, $userEmail, $subject, $type)
    {
        $mailData    = ['subject' => $subject, 'userEmail' => $userEmail];
        
        $result = Mail::send('email.exam-topper',$contentData, function($message) use ($mailData)
            {
                $message->to($mailData['userEmail'], 'Vidhvaa');
                $message->subject($mailData['subject']);
                $message->returnPath('Donotreply@vidhvaa.com');
                $message->from('Donotreply@vidhvaa.com','Vidhvaa');
            });

            return $result;
        
    }
}