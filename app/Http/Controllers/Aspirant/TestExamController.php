<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\DailyTask;
use App\Models\Aspirant\Staging\DailyTaskQuestion;
use App\Models\Aspirant\Staging\DailyTaskResult;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;
use App\Models\Aspirant\Staging\PlanScheduleExam;
use App\Models\Aspirant\Staging\UserPlanDetail;

use DB;
use Session;


class TestExamController extends Controller
{
	

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$db = "prod-asp-db";

    	$dailyQuestion  = new DailyTaskQuestion($db);

    	$languageCode = "LN01";
    	$data = array();
    	$firstArray  = array();
    	$secondArray = array();
    	$data['examQuestions'] = array();

        $dailyTaskQuestions = $dailyQuestion->where('dy_code', 'DY10005')->where('ln_code', $languageCode)->orderBy('id', 'DESC')->get();

        $qCount = 1;
        $indivShuffle = false;

        if(count($dailyTaskQuestions) > 50){
        	$indivShuffle = true;
        }

        if(count($dailyTaskQuestions) > 0)
        {                    
            foreach($dailyTaskQuestions as $question)
            {
                $options = array();
                $option = array(
                    'id'     => 1,
                    'option' => $question->dy_ans_1,
                    );
                array_push($options, $option);
                $option = array(
                    'id'     => 2,
                    'option' => $question->dy_ans_2,
                    );
                array_push($options, $option);
                $option = array(
                    'id'     => 3,
                    'option' => $question->dy_ans_3,
                    );
                array_push($options, $option);
                $option = array(
                    'id'     => 4,
                    'option' => $question->dy_ans_4
                    );
                array_push($options, $option);

                $data1 = array(
                    'questionCode'      => $question->dy_ques_id, 
                    'languageCode'      => $languageCode, 
                    'questionOrder'     => $question->dy_order, 
                    'question'          => $question->dy_question, 
                    'questionPattern'   => $question->dy_pattern,
                    'questionSeconds'   => $question->dy_seconds,
                    'options'           => $options,
                    'correctAnswer'     => $question->dy_correct_ans,
                    'explanation'       => $question->dy_explain
                );


                if($indivShuffle)
                {
                	if(floatval($question->dy_order) < 50)
	                {
	                	array_push($firstArray, $data1);    
	                	         
	                }
	                
	                if(floatval($question->dy_order) > 50)
	                {
	                	array_push($secondArray, $data1);    
	                	
	                }
                }
                else
                {
                	array_push($data['examQuestions'], $data1);
                }
                

                
            }      

            if($indivShuffle)
            {
            	shuffle($firstArray);
            	shuffle($secondArray);

	           	foreach($firstArray as $arr1) {
	            	 array_push($data['examQuestions'], $arr1); 
	            }

	            foreach($secondArray as $arr2) {
	            	 array_push($data['examQuestions'], $arr2); 
	            }
            }
          

            $data['serverTime'] = date("Y-m-d H:i:s");
            return response()->json(['Status' => true, 'Message' => 'Exams Available', 'data' => $data, 'firstArray' => $firstArray, 'secondArray' => $secondArray], 200);
        }
       
    }


    public function changePlanDate(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$db = "prod-asp-db";

    	$userplans = new UserPlanDetail($db);

    	$userPlans = $userplans->where('plan_code', 'PLA202110D48')->get();


   		if(empty($userPlans)){
   			return "No Plans Found...";
   		}

   		$str = "<!doctype html>
					<html lang='en'>
					  <head>
					    <!-- Required meta tags -->
					    <meta charset='utf-8'>
					    <meta name='viewport' content='width=device-width, initial-scale=1'>
					    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin='anonymous'>
					    <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js' integrity='sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM' crossorigin='anonymous'></script>

					    <title>Vidhvaa</title>
					  </head>
					  <body>";


		$str .= "<br><br><div class ='container'>";
		$str .= "<table class = 'table table-striped'>";

   		foreach($userPlans as $plan)
   		{

   			$userCode = $plan->user_code;
   			$userId   = $plan->id;
   			$regDate  = $plan->plan_registered_date;
   			$noOfDays = $plan->no_of_days;
   			$addDays  = date('Y-m-d H:i:s', strtotime($regDate. ' + '.$noOfDays.' days'));

   			$str .= "<tr><td>".$userId."</td>";
   			$str .= "<td>".$userCode."</td>";
			$str .= "<td>".$plan->amount."</td>";   
			$str .= "<td>".$plan->plan_registered_date."</td>";
			$str .= "<td>".$plan->no_of_days."</td>"; 
			$str .= "<td>".$plan->plan_expired_date."</td>";   			
			$str .= "<td>".$addDays."</td>";

			/*$updateStatus = $userplans->where('plan_code', 'PLA202110D48')
									  	->where('id', $userId)
									  	->where('user_code', $userCode)
									  	->update([ 'plan_expired_date' => $addDays, 'updated_at' => date('Y-m-d H:i:s')]);

			$str .= "<td>".($updateStatus) ? "UPDATED" : "NOT UPDATED" ."</td>";*/

			
   		}

   		$str .= "</tr></table>";
		$str .= "</div>";
		
		echo $str;


    }

    public function getData(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	//$data = $request->all();

    	//$mode = $request->hub_mode;
        //$challenge = $request->hub_challenge;
        //$token = $request->hub_verify_token;
        //$message = $request->message;

        //file_put_contents("whatsapp.txt", print_r($data, true));

        //echo "success";
        //file_put_contents("whatsapp.txt", "hello", FILE_APPEND);

        file_put_contents("whatsapp.txt", print_r($request->getContent(), true).PHP_EOL, FILE_APPEND);

        /*$entry   = $request->entry;
        $enData  = $entry[0];
        $changes = $enData['changes'];
        $chData  = $changes[0];
        $cnValue = $chData['value'];
        $cnData  = $cnValue['contacts'];
        $contacts = $cnData[0];
        $cnProfile = $contacts['profile'];
        $cusName    = $cnProfile['name'];
        $cusMobile  = $contacts['wa_id'];

        //messages
        $mesArray = $cnValue['messages'];
        $mesData  = $mesArray[0];
        $text     = $mesData['text'];
        $message  = $text['body'];
        $timeStamp = $mesData['timestamp'];
        $cusDate   = date('Y-m-d H:i:s', $timeStamp);

        //Message Text
        $message = "";
        $msgType = $mesData['type'];
        if($msgType == "text") 
        {
            $text     = $mesData['text'];
            $message  = $text['body'];
        }



        $str = $cusName."\n".$cusMobile."\n".$message."\n".$cusDate;

        file_put_contents("whatsapp.txt", $str."---".PHP_EOL, FILE_APPEND);*/


        //file_put_contents("whatsapp.txt", print_r($request->all(), true), FILE_APPEND);
        //echo "success";
    	

        

    }
}