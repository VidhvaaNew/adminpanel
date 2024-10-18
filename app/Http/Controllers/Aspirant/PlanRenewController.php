<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendSms;
use App\Libraries\SendPushNotification;
use App\Libraries\PaytmChecksum;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamSubcategory;
use App\Models\Aspirant\Staging\UserCompaignDetail;
use App\Models\Aspirant\Staging\UserDetail;

use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;
use App\Models\Aspirant\Staging\UserPaymentDetail;
use App\Models\Aspirant\Staging\UserPlanDetail;
use App\Models\Aspirant\Staging\UserPlanHistoryDetail;

use App\Models\Aspirant\Staging\PushNotification;
use App\Models\Aspirant\Staging\UserNotification;

use DB;
use Session;
use Razorpay\Api\Api;

class PlanRenewController extends Controller
{
    public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        // $plans = new PlanDetail($ob->db);

        $planDetail =  DB::connection($ob->db)->table('plan_details')->whereIn('plan_status', ['0','1','2'])->orderBy('id', 'DESC')->get();

        return view('aspirant.plan.renew.entry',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Renew Users', 'plans' => $planDetail]);
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $userMobile   = trim($request->user_mobile);
        $planCode     = trim($request->plan_code);
        $planDuration = trim($request->plan_duration);
        $planAmount   = trim($request->plan_amount);
        $payMode      = trim($request->pay_mode);
        $payId        = trim($request->payment_id);
        $passWord     = trim($request->user_pwd);

        $db = $ob->db;

        if($passWord != "dMark@2022"){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Invalid Key Value...']);
        }

        $users        = DB::connection($ob->db)->table('user_details');
        $userplans    = DB::connection($ob->db)->table('user_plan_details');
        $userpayments = DB::connection($ob->db)->table('user_payment_details');
        $plans        = DB::connection($ob->db)->table('plan_details');
        $userhistory  = DB::connection($ob->db)->table('user_plan_history_details');

        $userDetail  = $users->where('user_mobile', $userMobile)->first();

        if(empty($userDetail)) {
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'User is not Signin in Android Application']);
        }

        $userMpin   = $userDetail->user_mpin;
        $userCode   = $userDetail->user_code;
        $userName   = $userDetail->user_name;
        $userEmail  = $userDetail->user_email;
        $userMobile = $userDetail->user_mobile;
        $userType   = $userDetail->user_type;
        $firebaseToken = $userDetail->firebase_token;
        $dateTime   = date('Y-m-d H:i:s');

        $userPlans     = $userplans->where('user_code', $userCode)->where('plan_code', $planCode)->first();
        $userPayments  = $userpayments->where('user_code', $userCode)->where('plan_code', $planCode)->first();
        $planDetails   = $plans->where('plan_code', $planCode)->where('plan_status', '2')->first();

        if(empty($userPlans)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'User is not Subscribed this Plan! Please Subscribe!']);
        }

        if(empty($userPayments)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'User is not Subscribed this Plan! Please Subscribe!']);
        }

        if(empty($planDetails)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Sorry! Plan is Expired!']);
        }

        if($userPlans->plan_status == "1"){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'User is already Active this plan! No Need to Renew!']);
        }

        $insertStatus = $userhistory->insert(['user_code' => $userPlans->user_code,
                                            'pack_code' => $userPlans->pack_code,
                                            'plan_code' => $userPlans->plan_code,
                                            'amount'    => $userPlans->amount,
                                            'quantity'  => $userPlans->quantity,
                                            'plan_registered_date' => $userPlans->plan_registered_date,
                                            'no_of_days'  => $userPlans->no_of_days,
                                            'plan_expired_date' => $userPlans->plan_expired_date,
                                            'plan_status' => $userPlans->plan_status,
                                            'created_at'  => $userPlans->created_at,
                                            'updated_at'  => $userPlans->updated_at,
                                            ]);

        if(!$insertStatus){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Sorry! Please Try again after some time!']);
        }

        //Updation
        $registerNo = $userPayments->register_no;
        $planName   = $planDetails->plan_name;
        $examType   = "schedule";
        $today      = date('Y-m-d');
        $noOfDays   = "360";
        switch ($planDuration) {
            case 'ONE_MONTH':
                $noOfDays = "30";
                break;
            case 'THREE_MONTH':
                $noOfDays = "90";
                break;
            case 'SIX_MONTH':
                $noOfDays = "180";
                break;
            case 'ONE_YEAR':
                $noOfDays = "360";
                break;
        }

        if($planDetails->online_exam_status == "1") {
            $examType = "online";
        }
        else if($planDetails->daily_exam_status == "1") {
            $examType = "daily";
        }
        else if($planDetails->schedule_exam_status == "1") {
            $examType = "schedule";
        }

        $expireDate = $this->getExpiryDate($noOfDays);

        $updateStatus = $userplans->where('user_code', $userCode)->where('plan_code', $planCode)
                                                ->update(['plan_registered_date' => $today,
                                                            'no_of_days'         => $noOfDays,
                                                            'plan_expired_date'  => $expireDate,
                                                            'plan_status'        => '1',
                                                    ]);

        if($updateStatus){
            if($userType == "GUEST"){
                $updateStatus1 = $users->where('user_mobile', $userMobile)->where('user_code', $userCode)
                                                ->update(['user_type' => "PAID"]);
            }

            //Push Notification
            $title    = "Plan Renewal";
            $pushMessage  = "Thank you for renewing to ".$planName."<br>";
            $pushMessage .= "Your Registration Number :<b>".$registerNo."</b> ";
            $pushMessage .= "and M-PIN : <b>".$userMpin."</b> ";
            $this->sendNotification($userCode, $planCode, $title, $pushMessage, $registerNo, $userMpin, $firebaseToken, $db, $examType);

            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan is renewed successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Plan is not renewed.."]);
        
    }

    public function getExpiryDate($noOfDays)
    {
        $nowDate = date("Y-m-d");
        $newDate = date('Y-m-d', strtotime($nowDate. ' + '.$noOfDays.' days'));
        $newDay  = date('l', strtotime($newDate));
        
        switch($newDay) {
            case "Monday": 
                $finalDate = date('Y-m-d', strtotime($newDate. ' + 6 days'));
                break;
            case "Tuesday": 
                $finalDate = date('Y-m-d', strtotime($newDate. ' + 5 days'));
                break;
            case "Wednesday": 
                $finalDate = date('Y-m-d', strtotime($newDate. ' + 4 days'));
                break;
            case "Thursday": 
                $finalDate = date('Y-m-d', strtotime($newDate. ' + 3 days'));
              break;
            case "Friday": 
                $finalDate = date('Y-m-d', strtotime($newDate. ' + 2 days'));
                break;
            case "Saturday": 
                $finalDate = date('Y-m-d', strtotime($newDate. ' + 1 days'));
                break;
            case "Sunday": 
                $finalDate = date('Y-m-d', strtotime($newDate));
                break;
            default:
                $finalDate = date('Y-m-d', strtotime($newDate));
              break;
        }

        return $finalDate;
    }

    public function sendNotification($userCode, $planCode, $title, $message, $registerNo, $mpin, $firebaseToken, $db, $examType)
    {
        $nyDate   = date("Y-m-d");
        $nyTime   = date("H:i:s");
        $dateTime = date("Y-m-d H:i:s");
        $nyCode   = "NY".rand(100000,999999);
        
        $dataNotification = array (
                    'title'                   => $title, 
                    'message'                 => $message,
                    "background_color"        => "#E6EE9C",
                    "title_color"             => "#000000",
                    "message_color"           => "#000000",
                    "title_size"              => "18",
                    "message_size"            => "16",
                    "open_direct"             => "0",
                    'flag'                    => 'subscription',
                    'type'                    => $examType,
                    'user_type'               => 'PAID',
                    'mpin'                    => "M-PIN :".$mpin,
                    'action'                  => 'okay',
                    'open_direct'             => '1',
                    'reg_no'                  => "REGISTER NO :".$registerNo,
                    'notification_design_type'=> '4'
            );


        $data = ['ny_code' => $nyCode, 'ny_type' => $planCode,  'ur_type' => "USER", 
                        'ny_date' => $dateTime, 'ny_time' => $nyTime, 'ny_title' => $title, 'ny_data' => $message, 
                        'data_notification' => json_encode($dataNotification),
                        'ny_status' => '1', 'created_at' => $dateTime, 'updated_at' => $dateTime];

        $push       = new PushNotification($db);
        $usernotify = new UserNotification($db);

        $insertStatus = $push->insert($data);

        $data1 = ['ur_code' => $userCode, 'ny_code' => $nyCode,  'ny_status' => '1', 
                    'ur_status' => '1', 'created_at' => $dateTime, 'updated_at' => $dateTime];

        $newInsertStatus = $usernotify->insert($data1);

        $result = SendPushNotification::sendSubscriptionNotification($firebaseToken, $dataNotification);

    }
}