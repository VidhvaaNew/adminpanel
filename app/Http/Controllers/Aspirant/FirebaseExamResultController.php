<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendPushNotification;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;

use App\Models\Aspirant\Staging\UserDetail;
use App\Models\Aspirant\Staging\UserPaymentDetail;
use App\Models\Aspirant\Staging\PushNotification;
use App\Models\Aspirant\Staging\UserNotification;

use DB;
use Session;
use Google\Client;

use Kreait\Firebase;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;
use Kreait\Firebase\Database;


class FirebaseExamResultController extends Controller
{   
    public $version = '9';
    public $pageName = "Find User";
    public $pageType = "Find User";
   
    public function __construct(){
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function selectPlan(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);
        $db = "prod-asp-db";
        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

        return view('aspirant.examresults.firebase_view.view_one',['role' => $ob, 'v' => '11', 'pageName' => 'Exam Results', 'category' => $examCategory, 'subCategory' =>$subCategory]);


    }

    public function viewTwo(Request $request)
    {
        set_time_limit(600); //10mins For execution time limit
        
        if($request->exam_type == 1){
 
            $getExamDate = DB::connection("prod-asp-db")->table("plan_schedule_exams")->where('plan_code',$request->plan_code)->where('schedule_exam_code',$request->exam_code)->select('exam_date','question_count','plan_code')->first();
            if ($getExamDate) {
                   $getQuestionCount = $getExamDate->question_count;
               } else {
                   return response()->json(['error' => 'No exam found for the provided plan_code and exam_code in schedule exams.'], 404);
            }

        }else if($request->exam_type == 2){

             $getExamDate = DB::connection("prod-asp-db")->table("plan_online_exams")->where('plan_code',$request->plan_code)->where('online_exam_code',$request->exam_code)->select('exam_date','total_question','plan_code')->first();
               if ($getExamDate) {
                      $getQuestionCount = $getExamDate->total_question;
                  } else {
                      return response()->json(['error' => 'No exam found for the provided plan_code and exam_code in online exams.'], 404);
                }
        }else if($request->exam_type == 3){
            $getExamDate = DB::connection("prod-asp-db")->table("model_exams")->where('plan_code',$request->plan_code)->where('mq_code',$request->exam_code)->select('mq_date','total_question','plan_code')->first();
              if ($getExamDate) {
                     $getQuestionCount = $getExamDate->total_question;
                    
                 } else {
                     return response()->json(['error' => 'No exam found for the provided plan_code and exam_code in online exams.'], 404);
               }
        }

        $schedule_exam_code = $request->plan_code . '_' . $request->exam_code; # TO GET PLANCODE AND EXAMCODE
        $examDate           = $getExamDate->exam_date ?? $getExamDate->mq_date;
        $planCode           = $getExamDate->plan_code;
        $examCode           = $request->exam_code;

        $ob = GetCommon::getUserDetails($request);

        $path = resource_path() . '/certificates/nbmedia-d6c7b-5b217888db72.json';
        

        $factory = (new Factory)
                         ->withServiceAccount($path)
                        ->withDatabaseUri('https://nbmedia-d6c7b-default-rtdb.firebaseio.com/');

        $database = $factory->createDatabase();
        $newPost  = $database->getReference($schedule_exam_code);
        $userData = $newPost->getvalue();


        $i = 1;
        $data1 = array();
        foreach($userData as $key => $data){
            $correct = 0;
            $wrong   = 0;
            $not     = $getQuestionCount;
            $tiTaken = 0;
            foreach($data as $d){
                $cAns = (array_key_exists("ca", $d)) ? $d['ca'] : "";
                if($cAns == ""){
                    $cAns = (array_key_exists("CA", $d)) ? $d['CA'] : "";
                }
                if($cAns != ""){
                    if($cAns == "1"){
                        $correct++;

                        $cTim = (array_key_exists("tt", $d)) ? $d['tt'] : "";
                        if($cTim == ""){
                            $cTim = (array_key_exists("TT", $d)) ? $d['TT'] : "";
                        }

                        $tiTaken = floatval($tiTaken) + floatval($cTim);
                    }
                    else if($cAns == "0"){
                        $wrong++;
                    }
                }
            }

            $not = $not - (floatval($correct) + floatval($wrong));

            array_push($data1, ['user_code' => $key, 'exam_code' => $examCode, 'plan_code' => $planCode, 'exam_date' => @$examDate,
                                'correct_answer' => $correct, 'wrong_answer' => $wrong, 'not_answer' => $not,
                                'time_taken' => $tiTaken, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
            
        }



        if($request->insert_status == 1){

           $check_exam = DB::connection("prod-asp-db")->table("firebase_exam_results")->where('plan_code',$request->plan_code)->where('exam_code',$request->exam_code)->first();

           if (empty($check_exam)){

            /* DB::connection("prod-asp-db")->table('firebase_exam_results')->updateOrInsert(
                [
                    'user_code' => $key, // assumes user_code is the key for the user
                ],
                [
                    'exam_code'     => $examCode, 
                    'plan_code'     => $planCode,
                    'exam_date'     => $examDate,
                    'correct_answer'=> $correct,
                    'wrong_answer'  => $wrong,
                    'not_answer'    => $not,
                    'time_taken'    => $tiTaken,
                    'created_at'    => now(),
                    'updated_at'    => now() 
                ]);*/
               $iStatus = DB::connection("prod-asp-db")->table("firebase_exam_results")->insert($data1);
            }


        }

         return view('aspirant.examresults.firebase_view.view_two',['role' => $ob, 'v' => '11', 'pageName' => 'Exam Results', 'results' => $data1,'planCode' => $planCode,'examDate'=>$examDate]);


       
    }


    public function getExamDate(Request $request)

    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);

        $examDates   = DB::connection($ob->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->get();
        $onlineDates = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->get();
        $dailyDates  = DB::connection($ob->db)->table('plan_daily_tasks')->where('plan_code', $planCode)->get();
        $modelDates  = DB::connection($ob->db)->table('model_exams')->where('plan_code', $planCode)->get();

        $str = "<option value = ''>-----Select Date-----</option>";

        foreach($examDates as $dates)
        {
            $dateAndTime = $dates->exam_date." ".$dates->exam_time;
            $currentDate = date('Y-m-d H:i:s');

            $str .= "<option value ='".$dates->schedule_exam_code."'>Schedule-".$dates->exam_name."-".$dateAndTime."</option>";

        }

        foreach($onlineDates as $dates)
        {
            $dateAndTime = $dates->exam_date." ".$dates->exam_time;
            $currentDate = date('Y-m-d H:i:s');

            $str .= "<option value ='".$dates->online_exam_code."'>Online-".$dates->exam_name."-".$dateAndTime."</option>";

        }

        foreach($dailyDates as $dates)
        {
            $dateAndTime = $dates->exam_date." ".$dates->exam_time;
            $currentDate = date('Y-m-d H:i:s');

            $str .= "<option value ='".$dates->id."'>DailyTask-".$dates->exam_name."-".$dateAndTime."</option>";

        }

        foreach($modelDates as $dates)
        {
          //  $dateAndTime = $dates->exam_date." ".$dates->exam_time;
            $currentDate = date('Y-m-d H:i:s');

            $str .= "<option value ='".$dates->mq_code."'>Model Exam-".$dates->mq_name."</option>";

        }

        echo $str;
    }

}