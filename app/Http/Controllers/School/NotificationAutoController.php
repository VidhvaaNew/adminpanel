<?php

namespace App\Http\Controllers\School;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendPushNotification;

use App\Models\School\UserDetail;
use App\Models\School\Notification\NotificationDetail;
use App\Models\School\Notification\UserNotification;

use App\Models\School\Plan\PlanDetail;
use App\Models\School\Payment\UserPaymentDetail;

use DB;

class NotificationAutoController extends Controller
{
	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $db = "prod-sch-db";
    	
    	$userdetails  = new UserDetail($db);
        $notifydetail = new NotificationDetail($db);
        $usernotify   = new UserNotification($db);

        //$from = trim($request->from);
        //$to   = trim($request->to);
        //$noteKey = trim($request->key);

        $from    = "810";
        $to      = "812";
        $noteKey = "TEST_".date('Y-m-d');

        $usrDetail = $userdetails->where('board_code', '<>', '')->where('user_type','PAID')->whereBetween('id', [$from, $to])->orderBy('id', 'ASC')->get();

        $str = "";
        $str .= "<table border = '1' cellspacing = '0' cellpadding = '4'>";

        $j = 1;
        $totalCount = 0;
        foreach($usrDetail as $user)
        {
            $userCode      = $user->user_code;
            $regNo         = $user->user_register_no;
            $firebaseToken = $user->firebase_token;
            $resultStatus  = "-";
            $noteResult    = "-";

            $noteTitle = "Daily Task ";
            $tmHtml    = "Dear ".$user->user_name.",<br>";
            $tmHtml   .= "Enter Your<br>";
            $tmHtml   .= "Registration Number :<b><big>".$regNo."</big></b> <br>";
            $tmHtml   .= "Exam Date :<b><big>".date('d-m-Y')."</big></b> <br>";
            $tmHtml   .= "Exam Time :<b><big>06.45 P.M</big></b> <br>";
            $tmContent = "Dear ".$user->user_name.", Enter Your Registration Number :".$regNo." for Today's Exam!";

            $nyDate   = date("Y-m-d");
            $nyTime   = date("H:i:s");
            $dateTime = date("Y-m-d H:i:s");
            $nyCode   = "NY".rand(100000,999999);


            $dataNotfication = array (
                                  'title'               => $noteTitle, 
                                  'message'             => $tmHtml,
                                  'background_color'    => '#F8C471',
                                  'title_color'         => '#A93226',
                                  'message_color'       => '#000000',
                                  'title_size'          => '18',
                                  'message_size'        => '16',
                                  "open_direct"         => '1',
                                  'flag'                => '',
                                  'type'                => '',
                                  'action'              => 'okay',
                                  'show_action'         => '1',
                                  'for'                 => 'classmate',
                                  'notification_design_type' => '3');

            $notifyData = array('ny_code'  => $nyCode, 
                                'ny_type'  => $noteKey,  
                                'ur_type'  => "USER", 
                                'ny_date'  => $dateTime, 
                                'ny_time'  => $nyTime, 
                                'ny_title' => $noteTitle, 
                                'ny_data'  => $tmHtml, 
                                'data_notification' => json_encode($dataNotfication),
                                'ny_status'  => '1', 
                                'created_at' => $dateTime, 
                                'updated_at' => $dateTime);

            $userData   = array('ur_code'    => $userCode, 
                                'ny_code'    => $nyCode,  
                                'ny_status'  => '1', 
                                'ur_status'  => '1', 
                                'created_at' => $dateTime, 
                                'updated_at' => $dateTime);

            if($firebaseToken != "" && $user->board_code != "")
            {

                $noteStatus = $notifydetail->insert($notifyData);
                $userStatus = $usernotify->insert($userData);
                if($noteStatus && $userStatus)
                {
                    $noteResult   = SendPushNotification::sendNotificationWithoutImage($tmContent, $noteTitle, $firebaseToken, $dataNotfication);
                    $resultStatus = "PENDING";
                    $nyStat       = 0;
                    $jsonArray    = json_decode($noteResult, true);  

                    if($jsonArray['success'] == 1) {
                        $resultStatus = "SUCCESS";
                        $nyStat       = 1;
                        $totalCount++;
                    }

                    if($jsonArray['failure'] == 1) {
                        $resultStatus = "FAILURE";
                        $nyStat       = 2;
                    }
                }
                $str .= "<tr><td>".$j."</td>";
                $str .= "<td>".$user->user_code."</td>";
                $str .= "<td>".$user->user_name."</td>";
                $str .= "<td>".$user->user_mobile."</td>";
                $str .= "<td>".$user->user_district."</td>";
                $str .= "<td>".$user->user_state."</td>";
                $str .= "<td>".$user->board_code."</td>";
                $str .= "<td>".$user->standard_code."</td>";
                $str .= "<td>".$regNo."</td>";
                $str .= "<td>".$resultStatus."</td>";
                $str .= "<td>".$noteResult."</td>";
                $str .= "<td>".print_r($dataNotfication, true)."</td>";
                $str .= "<td>".print_r($notifyData, true)."</td>";
                $str .= "<td>".print_r($userData, true)."</td>";
                $str .= "<td>".$firebaseToken."</td>";
                $str .= "</tr>";
                $j++;
            }

    
        }

        echo $str;
    }

}