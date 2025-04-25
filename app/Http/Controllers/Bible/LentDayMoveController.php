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

class LentDayMoveController extends Controller
{
    public $version = '9';
    public $pageName = "DM Enquiry";
    private $db = "prayer-db";
    private $mdb = "mongodb";
    public function __construct()
    {
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        
        $planCode   = "PLA2025BIBLE26";
        $examDate   = date("Y-m-d");
        //$examDate   = "2025-03-05";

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
            array_push($data1, ['user_code' => $key, 'exam_code' => $examCode, 'plan_code' => $planCode, 'exam_date' => @$examDate, 'rech_answer' => 0,
                                'correct_answer' => $correct, 'wrong_answer' => $wrong, 'not_answer' => $not,
                                'time_taken' => $tiTaken, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
        }

        if(!empty($data1)){
            $iStatus = DB::connection($db)->table("firebase_exam_results")->insert($data1);
        }

        
    }

}