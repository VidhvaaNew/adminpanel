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

use App\Models\Aspirant\Staging\UserDetail;
use App\Models\Aspirant\Staging\UserPaymentDetail;
use App\Models\Aspirant\Staging\PushNotification;
use App\Models\Aspirant\Staging\UserNotification;

use DB;
use Session;

class AutoNotificationController extends Controller
{
	
    public function sendOne(Request $request)
    {
        $noteCate    = "PLAN_ONLY";
        $noteType    = "dashboard";
        $examType    = "";
        $backColor   = "#FFE599";
        $textColor   = "#073763";
        $noteKey     = "GRIV_".date("Y-m-d");
      	$openDirect  = "0";
        $noteTitle   = "TNPSC GROUP IV";
        $planCode    = "PLA202110D48";			// Careermate TNPSC Group 4
        $fromId      = "3241";
        $toId        = "13229";

        $noteHtmlContent  = "Dear <username>,<br>Enter your <br> Registration Number :<b><big><regnumber></big></b><br>";
        $noteHtmlContent .= "Exam Date : <b><big>".date("d-m-Y")."</big></b> <br>";
        $noteHtmlContent .= "Exam Time : <b><big>07.45 P.M</big></b>";

        $db = 'prod-asp-db';

        $users     = new UserDetail($db);
        $push      = new PushNotification($db);
        $unotes    = new UserNotification($db);
        $payments  = new UserPaymentDetail($db);

        $userDetail = DB::connection($db)->select("SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, a.user_mpin,
                                                            a.firebase_token, b.register_no
                                                            FROM admin_development.user_payment_details as b
                                                            left join user_details as a on a.user_code = b.user_code
                                                            where b.plan_code = '".$planCode."' and (a.id between '".$fromId."' AND '".$toId."') 
                                                            order by b.user_code ASC;");


        foreach ($userDetail as $detail) 
        {
			# code...
			$userCode  = $detail->user_code;
			$userName  = $detail->user_name;
			$fireBase  = $detail->firebase_token;
			$demoNum   = $detail->register_no;
			$userMpin  = $detail->user_mpin;
			$tmContent = $noteHtmlContent;
			$tmHtml    = $noteHtmlContent;

			//User Name
			if (strpos($tmContent, '<username>') !== false) {
			  $tmContent = str_replace("<username>", $userName, $tmContent);
			}

			if (strpos($tmContent, '<regnumber>') !== false) {
			  $tmContent = str_replace("<regnumber>", $demoNum, $tmContent);
			}

			//Register Number
			if (strpos($tmHtml, '<username>') !== false) {
			  $tmHtml = str_replace("<username>", $userName, $tmHtml);
			}

			if (strpos($noteHtmlContent, '<regnumber>') !== false) {
			  $tmHtml = str_replace("<regnumber>", $demoNum, $tmHtml);
			}

			if (strpos($noteHtmlContent, '<usermpin>') !== false) {
			  $tmHtml = str_replace("<usermpin>", $userMpin, $tmHtml);
			}

			$nyDate   = date("Y-m-d");
			$nyTime   = date("H:i:s");
			$dateTime = date("Y-m-d H:i:s");
			$nyCode   = "NY".rand(100000,999999);
			$resultArray = array();

			$dataNotfication = array (
			                  'title'               => $noteTitle, 
			                  'message'             => $tmHtml,
			                  'background_color'    => $backColor,
			                  'title_color'         => $textColor,
			                  'message_color'       => '#000000',
			                  'title_size'          => '18',
			                  'message_size'        => '16',
			                  "open_direct"         => $openDirect,
			                  'flag'                => $noteType,
			                  'type'                => $examType,
			                  'action'              => 'okay',
			                  'show_action'         => '1',
			                  'for'                 => 'careermate',
			                  'notification_design_type' => '3');

          	

			if($fireBase != "" && $fireBase != null)
			{
				$insertStatus = $unotes->insert(['ur_code' => $userCode, 
				                    'ny_code' => $nyCode,  
				                    'ny_status' => '1', 
				                                'ur_status' => '1', 
				                                'created_at' => $dateTime, 
				                                'updated_at' => $dateTime]);

				$userNoteDetail = $unotes->select('id')->where('ur_code', $userCode)->where('ny_code', $nyCode)->first();

				if(!empty($userNoteDetail))
				{
					$nyCode = "NY".$userNoteDetail->id;
					$uStatus = $unotes->where('id', $userNoteDetail->id)->update(['ny_code' => $nyCode]);
				}



				$pushStatus = $push->insert(['ny_code'  => $nyCode, 
				                 'ny_type'  => $noteKey,  
				                 'ur_type'  => "USER", 
				                           'ny_date'  => $dateTime, 
				                           'ny_time'  => $nyTime, 
				                           'ny_title' => $noteTitle, 
				                           'ny_data'  => $tmHtml, 
				                           'data_notification' => json_encode($dataNotfication),
				                           'ny_status'  => '1', 
				                           'created_at' => $dateTime, 
				                           'updated_at' => $dateTime]);

				

				if($pushStatus && $insertStatus)
				{
				  //Success--->send Notification

				  $noteResult   = SendPushNotification::sendNotificationWithoutImage($tmContent, $noteTitle, $fireBase, $dataNotfication);
				  $resultStatus = "PENDING";
				  $nyStat       = 0;
				  $jsonArray    = json_decode($noteResult, true);  

				  if($jsonArray['success'] == 1) {
				    $resultStatus = "SUCCESS";
				    $nyStat       = 1;
				   
				  }

				  if($jsonArray['failure'] == 1) {
				    $resultStatus = "FAILURE";
				    $nyStat       = 2;
				  }

				  array_push($resultArray, ['id'   => '-',
				            'code'   => $detail->user_code, 
				            'name'   => $detail->user_name,
				            'mobile' => $detail->user_mobile,
				            'email'  => $detail->user_email,
				            'dist'   => $detail->user_district,
				            'state'  => $detail->user_state,
				            'status' => $resultStatus,
				            'reply'  => "-"
				        ]);

				  file_put_contents("cron.txt", print_r($resultArray, true). PHP_EOL, FILE_APPEND);
				  file_put_contents("cron.txt", "---".date('Y-m-d H:i:s'). PHP_EOL, FILE_APPEND);



				  $updateStatus1 = $unotes->where('ur_code', $userCode)->update(['ny_status' => $nyStat]);


				}
				else {
					array_push($resultArray, ['id'   => "-", 
				                            'code'   => $detail->user_code, 
				                            'name'   => $detail->user_name,
				                            'mobile' => $detail->user_mobile,
				                            'email'  => $detail->user_email,
				                            'dist'   => $detail->user_district,
				                            'state'  => $detail->user_state,
				                            'status' => "FAILURE",
				                            'reply'  => "Already Sent.."
				                      ]);

					file_put_contents("cron.txt", print_r($resultArray, true). PHP_EOL, FILE_APPEND);
					file_put_contents("cron.txt", "---".date('Y-m-d H:i:s'). PHP_EOL, FILE_APPEND);
				}
			}
			else
			{
				array_push($resultArray, ['id'   => "-", 
			                            'code'   => $detail->user_code, 
			                            'name'   => $detail->user_name,
			                            'mobile' => $detail->user_mobile,
			                            'email'  => $detail->user_email,
			                            'dist'   => $detail->user_district,
			                            'state'  => $detail->user_state,
			                            'status' => "FAILURE",
			                            'reply'  => "Invalid Firebase Id.."
			                      ]);

				file_put_contents("cron.txt", print_r($resultArray, true). PHP_EOL, FILE_APPEND);
				file_put_contents("cron.txt", "---".date('Y-m-d H:i:s'). PHP_EOL, FILE_APPEND);
			}






        }

        

    }

    public function sendAptitude(Request $request)
    {
        $noteCate    = "PLAN_ONLY";
        $noteType    = "dashboard";
        $examType    = "";
        $backColor   = "#e7db3b";
        $textColor   = "#20124d";
        $noteKey     = "LDC_APT_".date("Y-m-d");
      	$openDirect  = "0";
        $noteTitle   = "Aptitude & Reasoning Exam";
        $planCode    = "PLA202209D61";			// LDC Aptitude Notification
        $fromId      = "3242";
        $toId        = "14195";

        $noteHtmlContent  = "<b>30 DAYS CHALLENGE</b><br>";
        $noteHtmlContent .= "Are you ready for the 30 days challenge<br>";
        $noteHtmlContent .= "Enter your <b>register number :<b><big><regnumber></big></b></b><br>";
        $noteHtmlContent .= "Exam Date : <b><big>".date("d-m-Y")."</big></b> <br>";
        $noteHtmlContent .= "Exam Time : <b><big>06.45 P.M</big></b>";


        $db = 'prod-asp-db';

        $users     = new UserDetail($db);
        $push      = new PushNotification($db);
        $unotes    = new UserNotification($db);
        $payments  = new UserPaymentDetail($db);

        $userDetail = DB::connection($db)->select("SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, a.user_mpin,
                                                            a.firebase_token, b.register_no
                                                            FROM admin_development.user_payment_details as b
                                                            left join user_details as a on a.user_code = b.user_code
                                                            where b.plan_code = '".$planCode."' and (a.id between '".$fromId."' AND '".$toId."') 
                                                            order by b.user_code ASC;");


        foreach ($userDetail as $detail) 
        {
			# code...
			$userCode  = $detail->user_code;
			$userName  = $detail->user_name;
			$fireBase  = $detail->firebase_token;
			$demoNum   = $detail->register_no;
			$userMpin  = $detail->user_mpin;
			$tmContent = $noteHtmlContent;
			$tmHtml    = $noteHtmlContent;

			//User Name
			if (strpos($tmContent, '<username>') !== false) {
			  $tmContent = str_replace("<username>", $userName, $tmContent);
			}

			if (strpos($tmContent, '<regnumber>') !== false) {
			  $tmContent = str_replace("<regnumber>", $demoNum, $tmContent);
			}

			//Register Number
			if (strpos($tmHtml, '<username>') !== false) {
			  $tmHtml = str_replace("<username>", $userName, $tmHtml);
			}

			if (strpos($noteHtmlContent, '<regnumber>') !== false) {
			  $tmHtml = str_replace("<regnumber>", $demoNum, $tmHtml);
			}

			if (strpos($noteHtmlContent, '<usermpin>') !== false) {
			  $tmHtml = str_replace("<usermpin>", $userMpin, $tmHtml);
			}

			$nyDate   = date("Y-m-d");
			$nyTime   = date("H:i:s");
			$dateTime = date("Y-m-d H:i:s");
			$nyCode   = "NYAP".rand(100000,999999);
			$resultArray = array();

			$dataNotfication = array (
			                  'title'               => $noteTitle, 
			                  'message'             => $tmHtml,
			                  'background_color'    => $backColor,
			                  'title_color'         => $textColor,
			                  'message_color'       => '#000000',
			                  'title_size'          => '18',
			                  'message_size'        => '16',
			                  "open_direct"         => $openDirect,
			                  'flag'                => $noteType,
			                  'type'                => $examType,
			                  'action'              => 'okay',
			                  'show_action'         => '1',
			                  'for'                 => 'careermate',
			                  'notification_design_type' => '3');

          	

			if($fireBase != "" && $fireBase != null)
			{
				$insertStatus = $unotes->insert(['ur_code' => $userCode, 
				                    'ny_code' => $nyCode,  
				                    'ny_status' => '1', 
				                                'ur_status' => '1', 
				                                'created_at' => $dateTime, 
				                                'updated_at' => $dateTime]);

				$userNoteDetail = $unotes->select('id')->where('ur_code', $userCode)->where('ny_code', $nyCode)->first();

				if(!empty($userNoteDetail))
				{
					$nyCode = "NYAP".$userNoteDetail->id;
					$uStatus = $unotes->where('id', $userNoteDetail->id)->update(['ny_code' => $nyCode]);
				}



				$pushStatus = $push->insert(['ny_code'  => $nyCode, 
				                 'ny_type'  => $noteKey,  
				                 'ur_type'  => "USER", 
				                           'ny_date'  => $dateTime, 
				                           'ny_time'  => $nyTime, 
				                           'ny_title' => $noteTitle, 
				                           'ny_data'  => $tmHtml, 
				                           'data_notification' => json_encode($dataNotfication),
				                           'ny_status'  => '1', 
				                           'created_at' => $dateTime, 
				                           'updated_at' => $dateTime]);

				

				if($pushStatus && $insertStatus)
				{
				  //Success--->send Notification

				  $noteResult   = SendPushNotification::sendNotificationWithoutImage($tmContent, $noteTitle, $fireBase, $dataNotfication);
				  $resultStatus = "PENDING";
				  $nyStat       = 0;
				  $jsonArray    = json_decode($noteResult, true);  

				  if($jsonArray['success'] == 1) {
				    $resultStatus = "SUCCESS";
				    $nyStat       = 1;
				   
				  }

				  if($jsonArray['failure'] == 1) {
				    $resultStatus = "FAILURE";
				    $nyStat       = 2;
				  }

				  array_push($resultArray, ['id'   => '-',
				            'code'   => $detail->user_code, 
				            'name'   => $detail->user_name,
				            'mobile' => $detail->user_mobile,
				            'email'  => $detail->user_email,
				            'dist'   => $detail->user_district,
				            'state'  => $detail->user_state,
				            'status' => $resultStatus,
				            'reply'  => "-"
				        ]);

				  file_put_contents("cron.txt", print_r($resultArray, true). PHP_EOL, FILE_APPEND);
				  file_put_contents("cron.txt", "---".date('Y-m-d H:i:s'). PHP_EOL, FILE_APPEND);



				  $updateStatus1 = $unotes->where('ur_code', $userCode)->update(['ny_status' => $nyStat]);


				}
				else {
					array_push($resultArray, ['id'   => "-", 
				                            'code'   => $detail->user_code, 
				                            'name'   => $detail->user_name,
				                            'mobile' => $detail->user_mobile,
				                            'email'  => $detail->user_email,
				                            'dist'   => $detail->user_district,
				                            'state'  => $detail->user_state,
				                            'status' => "FAILURE",
				                            'reply'  => "Already Sent.."
				                      ]);

					file_put_contents("cron.txt", print_r($resultArray, true). PHP_EOL, FILE_APPEND);
					file_put_contents("cron.txt", "---".date('Y-m-d H:i:s'). PHP_EOL, FILE_APPEND);
				}
			}
			else
			{
				array_push($resultArray, ['id'   => "-", 
			                            'code'   => $detail->user_code, 
			                            'name'   => $detail->user_name,
			                            'mobile' => $detail->user_mobile,
			                            'email'  => $detail->user_email,
			                            'dist'   => $detail->user_district,
			                            'state'  => $detail->user_state,
			                            'status' => "FAILURE",
			                            'reply'  => "Invalid Firebase Id.."
			                      ]);

				file_put_contents("cron.txt", print_r($resultArray, true). PHP_EOL, FILE_APPEND);
				file_put_contents("cron.txt", "---".date('Y-m-d H:i:s'). PHP_EOL, FILE_APPEND);
			}






        }

        

    }

    public function sendAwareness(Request $request)
    {
        $noteCate    = "PLAN_ONLY";
        $noteType    = "dashboard";
        $examType    = "";
        $backColor   = "#ffd966";
        $textColor   = "#0c343d";
        $noteKey     = "LDC_GA_".date("Y-m-d");
      	$openDirect  = "0";
        $noteTitle   = "General Awareness & Mental Ability Exam";
        $planCode    = "PLA202209D60";			// LDC Aptitude Notification
        $fromId      = "3242";
        $toId        = "14195";

        $noteHtmlContent  = "<b>30 DAYS CHALLENGE</b><br>";
        $noteHtmlContent .= "Are you ready for the 30 days challenge<br>";
        $noteHtmlContent .= "Enter your <b>register number :<b><big><regnumber></big></b></b><br>";
        $noteHtmlContent .= "Exam Date : <b><big>".date("d-m-Y")."</big></b> <br>";
        $noteHtmlContent .= "Exam Time : <b><big>07.45 P.M</big></b>";


        $db = 'prod-asp-db';

        $users     = new UserDetail($db);
        $push      = new PushNotification($db);
        $unotes    = new UserNotification($db);
        $payments  = new UserPaymentDetail($db);

        $userDetail = DB::connection($db)->select("SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, a.user_mpin,
                                                            a.firebase_token, b.register_no
                                                            FROM admin_development.user_payment_details as b
                                                            left join user_details as a on a.user_code = b.user_code
                                                            where b.plan_code = '".$planCode."' and (a.id between '".$fromId."' AND '".$toId."') 
                                                            order by b.user_code ASC;");


        foreach ($userDetail as $detail) 
        {
			# code...
			$userCode  = $detail->user_code;
			$userName  = $detail->user_name;
			$fireBase  = $detail->firebase_token;
			$demoNum   = $detail->register_no;
			$userMpin  = $detail->user_mpin;
			$tmContent = $noteHtmlContent;
			$tmHtml    = $noteHtmlContent;

			//User Name
			if (strpos($tmContent, '<username>') !== false) {
			  $tmContent = str_replace("<username>", $userName, $tmContent);
			}

			if (strpos($tmContent, '<regnumber>') !== false) {
			  $tmContent = str_replace("<regnumber>", $demoNum, $tmContent);
			}

			//Register Number
			if (strpos($tmHtml, '<username>') !== false) {
			  $tmHtml = str_replace("<username>", $userName, $tmHtml);
			}

			if (strpos($noteHtmlContent, '<regnumber>') !== false) {
			  $tmHtml = str_replace("<regnumber>", $demoNum, $tmHtml);
			}

			if (strpos($noteHtmlContent, '<usermpin>') !== false) {
			  $tmHtml = str_replace("<usermpin>", $userMpin, $tmHtml);
			}

			$nyDate   = date("Y-m-d");
			$nyTime   = date("H:i:s");
			$dateTime = date("Y-m-d H:i:s");
			$nyCode   = "NYGA".rand(100000,999999);
			$resultArray = array();

			$dataNotfication = array (
			                  'title'               => $noteTitle, 
			                  'message'             => $tmHtml,
			                  'background_color'    => $backColor,
			                  'title_color'         => $textColor,
			                  'message_color'       => '#000000',
			                  'title_size'          => '18',
			                  'message_size'        => '16',
			                  "open_direct"         => $openDirect,
			                  'flag'                => $noteType,
			                  'type'                => $examType,
			                  'action'              => 'okay',
			                  'show_action'         => '1',
			                  'for'                 => 'careermate',
			                  'notification_design_type' => '3');

          	

			if($fireBase != "" && $fireBase != null)
			{
				$insertStatus = $unotes->insert(['ur_code' => $userCode, 
				                    'ny_code' => $nyCode,  
				                    'ny_status' => '1', 
				                                'ur_status' => '1', 
				                                'created_at' => $dateTime, 
				                                'updated_at' => $dateTime]);

				$userNoteDetail = $unotes->select('id')->where('ur_code', $userCode)->where('ny_code', $nyCode)->first();

				if(!empty($userNoteDetail))
				{
					$nyCode = "NYGA".$userNoteDetail->id;
					$uStatus = $unotes->where('id', $userNoteDetail->id)->update(['ny_code' => $nyCode]);
				}



				$pushStatus = $push->insert(['ny_code'  => $nyCode, 
				                 'ny_type'  => $noteKey,  
				                 'ur_type'  => "USER", 
				                           'ny_date'  => $dateTime, 
				                           'ny_time'  => $nyTime, 
				                           'ny_title' => $noteTitle, 
				                           'ny_data'  => $tmHtml, 
				                           'data_notification' => json_encode($dataNotfication),
				                           'ny_status'  => '1', 
				                           'created_at' => $dateTime, 
				                           'updated_at' => $dateTime]);

				

				if($pushStatus && $insertStatus)
				{
				  //Success--->send Notification

				  $noteResult   = SendPushNotification::sendNotificationWithoutImage($tmContent, $noteTitle, $fireBase, $dataNotfication);
				  $resultStatus = "PENDING";
				  $nyStat       = 0;
				  $jsonArray    = json_decode($noteResult, true);  

				  if($jsonArray['success'] == 1) {
				    $resultStatus = "SUCCESS";
				    $nyStat       = 1;
				   
				  }

				  if($jsonArray['failure'] == 1) {
				    $resultStatus = "FAILURE";
				    $nyStat       = 2;
				  }

				  array_push($resultArray, ['id'   => '-',
				            'code'   => $detail->user_code, 
				            'name'   => $detail->user_name,
				            'mobile' => $detail->user_mobile,
				            'email'  => $detail->user_email,
				            'dist'   => $detail->user_district,
				            'state'  => $detail->user_state,
				            'status' => $resultStatus,
				            'reply'  => "-"
				        ]);

				  file_put_contents("cron.txt", print_r($resultArray, true). PHP_EOL, FILE_APPEND);
				  file_put_contents("cron.txt", "---".date('Y-m-d H:i:s'). PHP_EOL, FILE_APPEND);



				  $updateStatus1 = $unotes->where('ur_code', $userCode)->update(['ny_status' => $nyStat]);


				}
				else {
					array_push($resultArray, ['id'   => "-", 
				                            'code'   => $detail->user_code, 
				                            'name'   => $detail->user_name,
				                            'mobile' => $detail->user_mobile,
				                            'email'  => $detail->user_email,
				                            'dist'   => $detail->user_district,
				                            'state'  => $detail->user_state,
				                            'status' => "FAILURE",
				                            'reply'  => "Already Sent.."
				                      ]);

					file_put_contents("cron.txt", print_r($resultArray, true). PHP_EOL, FILE_APPEND);
					file_put_contents("cron.txt", "---".date('Y-m-d H:i:s'). PHP_EOL, FILE_APPEND);
				}
			}
			else
			{
				array_push($resultArray, ['id'   => "-", 
			                            'code'   => $detail->user_code, 
			                            'name'   => $detail->user_name,
			                            'mobile' => $detail->user_mobile,
			                            'email'  => $detail->user_email,
			                            'dist'   => $detail->user_district,
			                            'state'  => $detail->user_state,
			                            'status' => "FAILURE",
			                            'reply'  => "Invalid Firebase Id.."
			                      ]);

				file_put_contents("cron.txt", print_r($resultArray, true). PHP_EOL, FILE_APPEND);
				file_put_contents("cron.txt", "---".date('Y-m-d H:i:s'). PHP_EOL, FILE_APPEND);
			}






        }

        

    }
}