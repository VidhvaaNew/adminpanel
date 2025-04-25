<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;
use Session;

use Kreait\Firebase;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;
use Kreait\Firebase\Database;

class LentDayCompareController extends Controller
{
    public $version = '9';
    public $pageName = "DM Enquiry";
    private $db = "prayer-db";
    private $mdb = "mongodb";
    public function __construct()
    {
        //$this->middleware('validBible');
        //$this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        
        //$userMobile = trim($request->user_mobile);
        $planCode   = trim($request->plan_code);
        $examDate   = trim($request->exam_date);

        /*$userDetail  = DB::connection($this->db)->table('user_details')->where('user_mobile', $userMobile)->first();
        if(empty($userDetail)){
            return "User Mobile is Invalid";
        }
        $userCode = $userDetail->user_code;*/

        $planSchedule = DB::connection($this->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->where('exam_date', $examDate)->first();

        if(empty($planSchedule)){
            return "No Exams Found..";
        }

        $examCode    = $planSchedule->schedule_exam_code;
        $examResults = DB::connection($this->db)->table('schedule_exam_results')->where('plan_code', $planCode)
                                                        ->where('exam_date', $examDate)->where('sh_code', $examCode)->where('all_answer', '!=','-')->get();

        if(count($examResults) <= 0){
            return "No Results found...";
        }

        

        $path = resource_path() . '/certificates/nbmedia-d6c7b-5b217888db72.json';
        $factory = (new Factory)->withServiceAccount($path)->withDatabaseUri('https://nbmedia-d6c7b-default-rtdb.firebaseio.com/');

        $database = $factory->createDatabase();
        $newPost  = $database->getReference($planCode ."_". $examCode);
        $userData = $newPost->getvalue();


        $i = 1;
        $fireData = array();
        $getQuestionCount = 30;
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
            array_push($fireData, ['code' => $key, 'correct' => $correct, 'wrong' => $wrong, 'not' => $not, 'time_taken' => $tiTaken]);
        }

        $j = 1; $k=0;
        echo "<table cellspacing = 0 cellpadding = 4 border=2><tr><th>NO</th><th>CODE</th><th>ANSWER</TH><th>FIREBASE ANSWER</TH><th>TIME</TH><th>FIREBASE TIME</TH><th>CNT</TH></tr>";
        foreach($examResults as $result){

            $object = array_column($fireData, null, 'code')[$result->user_code] ?? false;
            $fireMark = ($object != false) ? $object['correct'] : "-";
            $fireTime = ($object != false) ? $object['time_taken'] : "-";
            $lstCol   = "<td></td>";
            if($fireMark != "-"){
                if(floatval($result->correct_answer) != floatval($fireMark)){
                    echo "<tr style='background-color:yellow'>";
                    $lstCol   = "<td>".($k++)."</td>";
                }
                else{
                    echo "<tr>";
                }
            }
            else{
                echo "<tr>";
            }
            echo "<td>".($j++)."</td><td>".$result->user_code."</td><td>".$result->correct_answer."</td>";
            echo "<td>".$fireMark."</td><td>".$result->time_taken."</td><td>".$fireTime."</td>".$lstCol."</tr>";
        }
    }

    public function changeAnswers(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        
        //$userMobile = trim($request->user_mobile);
        $planCode   = "PLA2025BIBLE26";
        $examDate   = date("Y-m-d");
        //$examDate   = "2025-03-09";

        $planSchedule = DB::connection($this->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->where('exam_date', $examDate)->first();
        if(empty($planSchedule)){
            return "No Exams Found..";
        }

        $examCode    = $planSchedule->schedule_exam_code;
        $examResults = DB::connection($this->db)->table('schedule_exam_results')->where('plan_code', $planCode)
                                                        ->where('exam_date', $examDate)->where('sh_code', $examCode)->where('all_answer', '!=','-')->get();

        if(count($examResults) <= 0){
            return "No Results found...";
        }

        

        $path = resource_path() . '/certificates/nbmedia-d6c7b-5b217888db72.json';
        $factory = (new Factory)->withServiceAccount($path)->withDatabaseUri('https://nbmedia-d6c7b-default-rtdb.firebaseio.com/');

        $database = $factory->createDatabase();
        $newPost  = $database->getReference($planCode ."_". $examCode);
        $userData = $newPost->getvalue();


        $i = 1;
        $fireData = array();
        $getQuestionCount = 30;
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
            array_push($fireData, ['code' => $key, 'correct' => $correct, 'wrong' => $wrong, 'not' => $not, 'time_taken' => $tiTaken]);
        }

        $j = 1; $k=0;
       
        foreach($examResults as $result){

            $object = array_column($fireData, null, 'code')[$result->user_code] ?? false;
            $fireMark = ($object != false) ? $object['correct'] : "-";
            $fireTime = ($object != false) ? $object['time_taken'] : "-";
            if($fireMark != "-"){
                if(floatval($result->correct_answer) != floatval($fireMark)){
                    $k++;
                    $irStatus = DB::connection($this->db)->table('schedule_exam_results')->where('plan_code', $planCode)->where('user_code', $result->user_code)
                                                        ->where('exam_date', $examDate)->where('sh_code', $examCode)->where('all_answer', '!=','-')
                                                        ->update(['correct_answer' => $fireMark, 'time_taken' => $fireTime]);

                    $ixStatus = DB::connection($this->db)->table('log_details')->insert(['user_code' => $result->user_code, 
                                                                                        'log_type' => 'CHANGE_MARKS', 
                                                                                        'log_data' => $planCode."-".$examCode."-".$result->correct_answer."-".$result->time_taken,
                                                                                        'created_at' => date('Y-m-d H:i:s'),
                                                                                        'updated_at' => date('Y-m-d H:i:s')]);
                }
               
            }
        }

        echo $k."-Entries updated..";
    }

    //CSI EXAM
    public function changeAnswersCSI(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        
        //$userMobile = trim($request->user_mobile);
        $planCode   = "PLA2025BIBLE27";
        $examDate   = date("Y-m-d");
        //$examDate   = "2025-03-09";

        $planSchedule = DB::connection($this->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->where('exam_date', $examDate)->first();
        if(empty($planSchedule)){
            return "No Exams Found..";
        }

        $examCode    = $planSchedule->schedule_exam_code;
        $examResults = DB::connection($this->db)->table('schedule_exam_results')->where('plan_code', $planCode)
                                                        ->where('exam_date', $examDate)->where('sh_code', $examCode)->where('all_answer', '!=','-')->get();

        if(count($examResults) <= 0){
            return "No Results found...";
        }

        

        $path = resource_path() . '/certificates/nbmedia-d6c7b-5b217888db72.json';
        $factory = (new Factory)->withServiceAccount($path)->withDatabaseUri('https://nbmedia-d6c7b-default-rtdb.firebaseio.com/');

        $database = $factory->createDatabase();
        $newPost  = $database->getReference($planCode ."_". $examCode);
        $userData = $newPost->getvalue();


        $i = 1;
        $fireData = array();
        $getQuestionCount = 30;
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
            array_push($fireData, ['code' => $key, 'correct' => $correct, 'wrong' => $wrong, 'not' => $not, 'time_taken' => $tiTaken]);
        }

        $j = 1; $k=0;
       
        foreach($examResults as $result){

            $object = array_column($fireData, null, 'code')[$result->user_code] ?? false;
            $fireMark = ($object != false) ? $object['correct'] : "-";
            $fireTime = ($object != false) ? $object['time_taken'] : "-";
            if($fireMark != "-"){
                if(floatval($result->correct_answer) != floatval($fireMark)){
                    $k++;
                    $irStatus = DB::connection($this->db)->table('schedule_exam_results')->where('plan_code', $planCode)->where('user_code', $result->user_code)
                                                        ->where('exam_date', $examDate)->where('sh_code', $examCode)->where('all_answer', '!=','-')
                                                        ->update(['correct_answer' => $fireMark, 'time_taken' => $fireTime]);

                    $ixStatus = DB::connection($this->db)->table('log_details')->insert(['user_code' => $result->user_code, 
                                                                                        'log_type' => 'CHANGE_MARKS', 
                                                                                        'log_data' => $planCode."-".$examCode."-".$result->correct_answer."-".$result->time_taken,
                                                                                        'created_at' => date('Y-m-d H:i:s'),
                                                                                        'updated_at' => date('Y-m-d H:i:s')]);
                }
               
            }
        }

        echo $k."-Entries updated..";
    }

}