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
   
    public function __construct(){
    }

    public function viewTwo(Request $request)
    {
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
  <body><div class = 'container'><table class='table table-bordered'><tr><th>No</th><th>Code</th><th>Correct Answer</th><th>Wrong Answer</th>";

        $i = 1;
        $data1 = array();
        foreach($userData as $key => $data){
            $correct = 0;
            $wrong   = 0;
            $not     = 30;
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