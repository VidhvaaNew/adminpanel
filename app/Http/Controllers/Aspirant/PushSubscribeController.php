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

class PushSubscribeController extends Controller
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

       	return view('aspirant.notification.indiv.one',  ['role' => $ob, 'v' => '8', 'pageName'    => 'Individual', 'planDetail' => $planDetail]);    
    }

    public function sendIndividual(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $users     = new UserDetail($ob->db);
        $push      = new PushNotification($ob->db);
        $unotes    = new UserNotification($ob->db);
        $payments  = new UserPaymentDetail($ob->db);
        $plans     = new PlanDetail($ob->db);

        $userMobile  = trim($request->mobile);
        $planCode    = trim($request->planCode);
        $userDetails = $users->where('user_mobile', $userMobile)->first();

        if(empty($userDetails)){
            return "Invalid Mobile No!";
        }

        $firebaseToken = $userDetails->firebase_token;
        $userCode      = $userDetails->user_code;
        $userName      = $userDetails->user_name;
        $userEmail     = $userDetails->user_email;
        $userDistrict  = $userDetails->user_district;
        $userState     = $userDetails->user_state;
        $userMpin      = $userDetails->user_mpin;

        $userPayments = $payments->where('user_code', $userCode)->where('plan_code', $planCode)->first();

        if(empty($userPayments)){
            return "User is not Subscribed!";
        }

        $planDetail = $plans->where('plan_code', $planCode)->where('plan_status', '2')->first();

        if(empty($planDetail)){
            return "Plan is not Available!";
        }

        $registerNo  = $userPayments->register_no;
        $planName    = $planDetail->plan_name;
        $noteResult  = "";


        $title        = $planName;
        $pushMessage  = "Dear ".$userName.", <br>";
        $pushMessage .= "Thank you for subscribing".$planName."<br>";
        $pushMessage .= "Your Registration Number : <b>".$registerNo."</b> ";
        $pushMessage .= "and M-PIN :<b> ".$userMpin."</b> ";
        

        $nyDate   = date("Y-m-d");
        $nyTime   = date("H:i:s");
        $dateTime = date("Y-m-d H:i:s");
        $nyCode   = "NY".rand(100000,999999);
        $noteKey  = $planCode;

        $dataNotfication = array (
                                'title'               => $title, 
                                'message'             => $pushMessage,
                                'background_color'    => "#d9ead3",
                                'title_color'         => "#274e13",
                                'message_color'       => '#000000',
                                'title_size'          => '18',
                                'message_size'        => '16',
                                "open_direct"         => "0",
                                'flag'                => "subscription",
                                'type'                => 'daily',
                                'action'              => 'okay',
                                'show_action'         => '1',
                                'notification_design_type' => '3');

        $pushStatus = $push->insert(['ny_code'  => $nyCode, 
                                     'ny_type'  => $noteKey,  
                                     'ur_type'  => "USER", 
                                     'ny_date'  => $dateTime, 
                                     'ny_time'  => $nyTime, 
                                     'ny_title' => $title, 
                                     'ny_data'  => $pushMessage, 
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

        $noteResult   = SendPushNotification::sendNotificationWithoutImage($pushMessage, $title, $firebaseToken, $dataNotfication);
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


        echo $userCode."<br>";
        echo $userName."<br>";
        echo $userEmail."<br>";
        echo $userDistrict."<br>"; 
        echo $userState."<br>";  
        echo $title."<br>";
        echo $pushMessage."<br>";
        echo $noteResult."<br>";


        
    }
}