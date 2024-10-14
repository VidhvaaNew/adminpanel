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
        // dd(132);
        $ob = GetCommon::getUserDetails($request);
        $db = "prod-asp-db";
        // $plans = DB::connection($db)->table('plan_details')->where("plan_status",2)->get();
        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

        return view('aspirant.firebaseresult.firebaseresult',['role' => $ob, 'v' => '5', 'pageName' => 'Exam Results', 'category' => $examCategory, 'subCategory' =>$subCategory]);


    }


    public function viewTwo(Request $request)
    {
         set_time_limit(600); //10mins For execution time limit
 
        $schedule_exam_code = $request->plan_code . '_' . $request->exam_date;

        $ob = GetCommon::getUserDetails($request);

        $path = resource_path() . '/certificates/nbmedia-d6c7b-5b217888db72.json';
        

        $factory = (new Factory)
                         ->withServiceAccount($path)
                        ->withDatabaseUri('https://nbmedia-d6c7b-default-rtdb.firebaseio.com/');

        $planCode = "PLA202409D94";
        $examCode = "SE50014";
        $examDate = "2024-10-14";
        $table    = $planCode ."_" . $examCode;

        $database = $factory->createDatabase();
        $newPost  = $database->getReference($schedule_exam_code);
        $newPost  = $database->getReference($table);
        $userData = $newPost->getvalue();

        $str = "<!doctype html>
        <html lang='en'>
        <head>
        <meta charset='utf-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1'>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin='anonymous'>
        <title>Vidhvaa</title>
        </head>
        <body><div class = 'container'><table class='table table-bordered'><tr><th>No</th><th>Code</th><th>Correct Answer</th><th>Wrong Answer</th><th>Not Answer</th><th>Time Taken</th>";
        $i = 1;

        foreach($userData as $key => $data){
            $correct = 0;
            $wrong   = 0;
            $timeTaken = 0;
            $notAnswered = 0;
        $data1 = array();
        foreach($userData as $key => $data){
            $correct = 0;
            $wrong   = 0;
            $not     = 30;
            $tiTaken = 0;
            foreach($data as $d){

                if ( array_key_exists("cdt", $d)) {
                            $examDate = $d['cdt']; // Extract the 'cdt' as exam date
                }
                $cAns = (array_key_exists("ca", $d)) ? $d['ca'] : "";
                if($cAns == ""){
                    $cAns = (array_key_exists("CA", $d)) ? $d['CA'] : "";
                }
                if($cAns != ""){
                    if($cAns == "1"){
                        $correct++;
                        if (array_key_exists("tt", $d)) {
                         $timeTaken += $d['tt'];
                        } elseif (array_key_exists("TT", $d)) {
                                $timeTaken += $d['TT'];
                        }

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

                      $notAnswered = 29 - ($correct + $wrong) ;
                      $notAnswered++;                 
            }

            $str .= "<tr><td>" . ($i++) . "</td><td>" . $key . "</td><td>" . $correct . "</td><td>" . $wrong . "</td><td>" . $notAnswered . "</td><td>" . $timeTaken . "</td></tr>";

                 DB::connection($ob->db)->table('firebase_exam_results')->updateOrInsert(
                [
                    'user_code' => $key, // This assumes user_code is the key for the user
                ],
                [
                    'exam_code'     => $request->exam_date, //exam code
                    'plan_code'     => $request->plan_code,
                    'exam_date'     => $examDate,
                    'correct_answer'=> $correct,
                    'wrong_answer'  => $wrong,
                    'not_answer'    => $notAnswered,
                    'time_taken'    => $timeTaken,
                    'created_at'    => now(),
                    'updated_at'    => now() // update timestamp
                ]);
        }
            echo $str;
    }

    public function getExamDate(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);

        $examDates   = DB::connection($ob->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->get();
        $onlineDates = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->get();
        $dailyDates  = DB::connection($ob->db)->table('plan_daily_tasks')->where('plan_code', $planCode)->get();
        $modelDates  = DB::connection($ob->db)->table('plan_model_exams')->where('plan_code', $planCode)->get();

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

            $str .= "<option value ='".$dates->id."'>Online-".$dates->exam_name."-".$dateAndTime."</option>";

        }

        foreach($dailyDates as $dates)
        {
            $dateAndTime = $dates->exam_date." ".$dates->exam_time;
            $currentDate = date('Y-m-d H:i:s');

            $str .= "<option value ='".$dates->id."'>DailyTask-".$dates->exam_name."-".$dateAndTime."</option>";

        }

        foreach($modelDates as $dates)
        {
            $dateAndTime = $dates->exam_date." ".$dates->exam_time;
            $currentDate = date('Y-m-d H:i:s');

            $str .= "<option value ='".$dates->id."'>Model Exam-".$dates->exam_name."-".$dateAndTime."</option>";

            $not = $not - (floatval($correct) + floatval($wrong));

            array_push($data1, ['user_code' => $key, 'exam_code' => $examCode, 'plan_code' => $planCode, 'exam_date' => $examDate,
                                'correct_answer' => $correct, 'wrong_answer' => $wrong, 'not_answer' => $not,
                                'time_taken' => $tiTaken, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);

            $str .= "<tr><td>" . ($i++) . "</td><td>" . $key . "</td><td>" . $correct . "</td><td>" . $wrong . "</td><td>" . $not . "</td><td>" . $tiTaken . "</td></tr>";
        }

        //$iStatus = DB::connection("prod-asp-db")->table("firebase_exam_results")->insert($data1);

        echo $iStatus ."-Inserted...";
        echo $str;
    }

    
}