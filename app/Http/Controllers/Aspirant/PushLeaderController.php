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

class PushLeaderController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $plans     = new PlanDetail($ob->db);
        $planDetail = $plans->get();

       	return view('aspirant.notification.leader.one',  ['role' => $ob, 'v' => '8', 'pageName'    => 'Leader Board Notification', 'planDetail' => $planDetail]);    
    }


     public function sendTop100(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $users     = new UserDetail($ob->db);
        $push      = new PushNotification($ob->db);
        $unotes    = new UserNotification($ob->db);
        $payments  = new UserPaymentDetail($ob->db);

        $userDetail = DB::connection($ob->db)->select("SELECT a.id, a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, 
                                                            a.user_state, a.firebase_token,
                                                            b.correct_answer, b.time_taken FROM admin_development.online_exam_results as b
                                                          left join user_details as a on a.user_code = b.user_code
                                                          where b.on_code = 'ON10002' order by b.correct_answer DESC, b.time_taken ASC limit 100;");



       
      

        $str = "";
        $str .= "<table border ='1' cellspacing = '0' cellpadding = '6'>";

        $j = 1;
        foreach($userDetail as $user)
        {

            $userCode      = $user->user_code;
            $firebaseToken = $user->firebase_token;

            $title    = "TNPSC State Level Live Online Exam";
            $message  = "Congratulations! You are Among the Top 100 Ranks in TNPSC State Level Live Online Exam -17th April 2022. Now you can view all your study materials.";
            $message1 = "Congratulations!<br> You are Among the <big><b>Top 100 Ranks</b></big> in TNPSC State Level Live Online Exam -17th April 2022. <br>Now you can view all your study materials.";
            

            $nyDate   = date("Y-m-d");
            $nyTime   = date("H:i:s");
            $dateTime = date("Y-m-d H:i:s");
            $nyCode   = "NY".rand(100000,999999);
            $noteKey  = "LEADER_RANK";
            $resultStatus = "PENDING";
            $nyStat       = 0;
            $totalCount   = 0;

            $dataNotfication = array (
                                     'title'               => $title, 
                                    'message'             => $message1,
                                    'background_color'    => "#d9ead3",
                                    'title_color'         => "#274e13",
                                    'message_color'       => '#000000',
                                    'title_size'          => '18',
                                    'message_size'        => '16',
                                    "open_direct"         => "0",
                                    'flag'                => "leaderboard_list",
                                    'type'                => 'online',
                                    'action'              => 'okay',
                                    'show_action'         => '1',
                                    'notification_design_type' => '3');


            $pushDetail = DB::connection($ob->db)->select("SELECT b.ur_code, b.ny_code, a.ny_type, a.ny_data FROM admin_development.user_notifications as b
                                                            LEFT JOIN push_notifications as a on a.ny_code = b.ny_code
                                                            WHERE b.ur_code = '".$userCode."' and a.ny_type = '".$noteKey."'");

            if(empty($pushDetail))
            {
                

                $pushStatus = $push->insert(['ny_code'  => $nyCode, 
                                             'ny_type'  => $noteKey,  
                                             'ur_type'  => "USER", 
                                             'ny_date'  => $dateTime, 
                                             'ny_time'  => $nyTime, 
                                             'ny_title' => $title, 
                                             'ny_data'  => $message1, 
                                             'data_notification' => json_encode($dataNotfication),
                                             'ny_status'  => '1', 
                                             'created_at' => $dateTime, 
                                             'updated_at' => $dateTime]);

                $insertStatus = $unotes->insert(['ur_code'   => $userCode, 
                                                'ny_code'    => $nyCode,  
                                                'ny_status'  => '1', 
                                                'ur_status'  => '1', 
                                                'created_at' => $dateTime, 
                                                'updated_at' => $dateTime]);

                 $noteResult   = SendPushNotification::sendNotificationWithoutImage($message1, $title, $firebaseToken, $dataNotfication);

                 echo $noteResult."---<br>";
                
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
            $str .= "<td>".$user->correct_answer."</td>";
            $str .= "<td>".$user->time_taken."</td>";
            $str .= "<td>".$resultStatus."</td>";
           
            $str .= "</tr>";
            $j++;

        }

        echo $str;  
    }

    public function sendIndividual(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $users     = new UserDetail($ob->db);
        $push      = new PushNotification($ob->db);
        $unotes    = new UserNotification($ob->db);
        $payments  = new UserPaymentDetail($ob->db);

        $userCode      = "UR55760";
        $firebaseToken = "eLXmYbv6RKq1LLA4xIuuC3:APA91bEtOfg64XnwoQOM3fZ1YKIuXzGXlZD3VgdYv2ne7XshEcW9BAMr_tFH_61biO7Z_9gGpF_cbruNF0cVIjL9YE4pk9ULuBn_4RlezZnYUMxwGf9nSuzVus6-SMMg3lSterxG6hpv";

        $title    = "TNPSC State Level Live Online Exam";
        $message  = "Congratulations! You are Among the Top 100 Ranks in TNPSC State Level Live Online Exam -17th April 2022. Now you can view all your study materials.";
        $message1 = "Congratulations!<br> You are Among the <big><b>Top 100 Ranks</b></big> in TNPSC State Level Live Online Exam -17th April 2022. <br>Now you can view all your study materials.";
        

        $nyDate   = date("Y-m-d");
        $nyTime   = date("H:i:s");
        $dateTime = date("Y-m-d H:i:s");
        $nyCode   = "NY".rand(100000,999999);
        $noteKey  = "LEADER_RARK";

        $dataNotfication = array (
                                'title'               => $title, 
                                'message'             => $message1,
                                'background_color'    => "#d9ead3",
                                'title_color'         => "#274e13",
                                'message_color'       => '#000000',
                                'title_size'          => '18',
                                'message_size'        => '16',
                                "open_direct"         => "0",
                                'flag'                => "leaderboard_list",
                                'type'                => 'online',
                                'action'              => 'okay',
                                'show_action'         => '1',
                                'notification_design_type' => '3');



        $data = ['ny_code' => $nyCode, 
                     'ny_type' => $noteKey, 
                     'ur_type' => "USER", 
                     'ny_date' => $dateTime, 
                     'ny_time' => $nyTime, 'ny_title' => $title, 'ny_data' => $message1, 'data_notification' => json_encode($dataNotfication),
                     'ny_status' => '1', 'created_at' => $dateTime, 'updated_at' => $dateTime];

        $pushStatus = $push->insert(['ny_code'  => $nyCode, 
                                     'ny_type'  => $noteKey,  
                                     'ur_type'  => "USER", 
                                     'ny_date'  => $dateTime, 
                                     'ny_time'  => $nyTime, 
                                     'ny_title' => $title, 
                                     'ny_data'  => $message1, 
                                     'data_notification' => json_encode($dataNotfication),
                                     'ny_status'  => '1', 
                                     'created_at' => $dateTime, 
                                     'updated_at' => $dateTime]);

        $insertStatus = $unotes->insert(['ur_code'   => $userCode, 
                                        'ny_code'    => $nyCode,  
                                        'ny_status'  => '1', 
                                        'ur_status'  => '1', 
                                        'created_at' => $dateTime, 
                                        'updated_at' => $dateTime]);

        $noteResult   = SendPushNotification::sendNotificationWithoutImage($message1, $title, $firebaseToken, $dataNotfication);
        $resultStatus = "PENDING";
        $nyStat       = 0;
        $totalCount   = 0;
        $jsonArray    = json_decode($noteResult, true);  

        if($jsonArray['success'] == 1) {
            $resultStatus = "SUCCESS";
            $nyStat       = 1;
        }

        if($jsonArray['failure'] == 1) {
            $resultStatus = "FAILURE";
            $nyStat       = 2;
        }

        echo $noteResult;


        
    }
}