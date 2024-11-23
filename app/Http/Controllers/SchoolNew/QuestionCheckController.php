<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendPushNotification;

use App\Models\SchoolV2\Exam;
use App\Models\SchoolV2\ExamCategory;
use App\Models\SchoolV2\PlanDetail;
use App\Models\SchoolV2\PlanExamDetail;

use App\Models\SchoolV2\UserDetail;
use App\Models\SchoolV2\UserPaymentDetail;
use App\Models\SchoolV2\PushNotification;
use App\Models\SchoolV2\UserNotification;

use DB;
use Session;

class QuestionCheckController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchoolV2');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

       	return view('newschool.qcheck.view_one',  ['role' => $ob, 'v' => '8', 'pageName'    => 'Question Check']);    
    }

    public function check(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $quesText = trim($request->ques_text);
        $examType = trim($request->ex_type);
        $patType = trim($request->pat_type);
        $questionDetail = array();


        if($patType == "Q")
        {
            if($examType == "ONLINE")
            {
                 $questionDetail = DB::connection($ob->db)->select("SELECT * FROM admin_development.online_exam_questions
                                                                         where on_question like  '%".$quesText."%' ");
            }
            else if($examType == "SCHEDULE")
            {
                 $questionDetail = DB::connection($ob->db)->select("SELECT * FROM admin_development.schedule_exam_questions
                                                                         where sh_question like  '%".$quesText."%' ");

            }
            else if($examType == "DAILY")
            {
                 $questionDetail = DB::connection($ob->db)->select("SELECT * FROM admin_development.daily_task_questions
                                                                         where dy_question like  '%".$quesText."%' ");
            }
        }
        else if($patType == "A")
        {
            if($examType == "ONLINE")
            {
                 $questionDetail = DB::connection($ob->db)->select("SELECT * FROM admin_development.online_exam_questions
                                                                         where on_ans_1 like  '%".$quesText."%' OR
                                                                                on_ans_2 like  '%".$quesText."%' OR 
                                                                                on_ans_3 like  '%".$quesText."%' OR
                                                                                on_ans_4 like  '%".$quesText."%'
                                                                          ");
            }
            else if($examType == "SCHEDULE")
            {
                 $questionDetail = DB::connection($ob->db)->select("SELECT * FROM admin_development.schedule_exam_questions
                                                                         where sh_ans_1 like  '%".$quesText."%' OR
                                                                                sh_ans_2 like  '%".$quesText."%' OR 
                                                                                sh_ans_3 like  '%".$quesText."%' OR
                                                                                sh_ans_4 like  '%".$quesText."%'
                                                                          ");
            }
            else if($examType == "DAILY")
            {
                 $questionDetail = DB::connection($ob->db)->select("SELECT * FROM admin_development.daily_task_questions
                                                                         where dy_ans_1 like  '%".$quesText."%' OR
                                                                                dy_ans_2 like  '%".$quesText."%' OR 
                                                                                dy_ans_3 like  '%".$quesText."%' OR
                                                                                dy_ans_4 like  '%".$quesText."%'
                                                                          ");
            }
        }

        

        return view('newschool.qcheck.view_two',  ['role' => $ob, 'v' => '8', 'pageName'    => 'Question Check', 'questions' => $questionDetail,
                                                    'examType' => $examType]);    
    }
}