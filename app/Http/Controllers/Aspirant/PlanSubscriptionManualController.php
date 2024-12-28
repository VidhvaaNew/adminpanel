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

use App\Models\Aspirant\Staging\PushNotification;
use App\Models\Aspirant\Staging\UserNotification;

use DB;
use Session;
use Razorpay\Api\Api;

class PlanSubscriptionManualController extends Controller
{
    public function __construct()
    {
        $this->middleware('validAspirant');
    }
    
	public function view(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $pageType = trim($request->type);

        $db = "prod-asp-db";
        
        $compaign    = new UserCompaignDetail($db);
        $users       = new UserDetail($db);
        $planDetails = new PlanDetail($db);

        $planCode = "";
        $compaignDetail = "";
        $planName       = "";
        $grStatus       = true;
        $totalCount     = 0;

        if($pageType == "GROUP4")
        {
            $planCode = "PLA202110D37";

            $compaignDetail = DB::connection($db)->select("SELECT a.trans_id, a.user_name, a.user_mobile, a.user_email, a.user_board, a.user_grade, a.user_interest, a.created_at, b.user_mpin, b.user_code, c.register_no FROM admin_development.user_compaign_details as a
                left join user_details as b on b.user_mobile = a.user_mobile
                left join user_payment_details as c on c.user_code = b.user_code AND c.plan_code = 'PLA202110D37'
                 where a.user_grade = 'PAID' and a.page_type = 'GROUP4' and b.created_at
                 order by b.created_at DESC;");

            $planName = "TNPSC Group IV பொதுத் தமிழ்";
             $dataArray = $compaignDetail;
        }
        else if($pageType == "GSTUDIES")
        {
            $planCode = "PLA202110D38";

            $compaignDetail = DB::connection($db)->select("SELECT a.trans_id, a.user_name, a.user_mobile, a.user_email, a.user_board, a.user_grade, a.user_interest, a.created_at, b.user_mpin, b.user_code, c.register_no FROM admin_development.user_compaign_details as a
                left join user_details as b on b.user_mobile = a.user_mobile
                left join user_payment_details as c on c.user_code = b.user_code AND c.plan_code = 'PLA202110D38'
                 where a.user_grade = 'PAID' and a.page_type = 'GSTUDIES' and b.created_at
                 order by b.created_at DESC;");

            $planName = "TNPSC Group IV General Studies";
             $dataArray = $compaignDetail;
        }
        else if($pageType == "FULLMOCK")
        {
            $planCode = "PLA202110D39";

            $compaignDetail = DB::connection($db)->select("SELECT a.trans_id, a.user_name, a.user_mobile, a.user_email, a.user_board, a.user_grade, a.user_interest, a.created_at, b.user_mpin, b.user_code, c.register_no FROM admin_development.user_compaign_details as a
                left join user_details as b on b.user_mobile = a.user_mobile
                left join user_payment_details as c on c.user_code = b.user_code AND c.plan_code = 'PLA202110D39'
                 where a.user_grade = 'PAID' and a.page_type = 'FULLMOCK' and b.created_at
                 order by b.created_at DESC;");

            $planName = "TNPSC Group IV Full Mock Test";
            $dataArray = $compaignDetail;
        }
        else if($pageType == "COMBO")
        {
             $compaignDetail = DB::connection($db)->select("SELECT a.trans_id, a.user_name, a.user_mobile, a.user_email, a.user_board, a.user_grade, a.user_interest, a.created_at, b.user_mpin, b.user_code, c.register_no FROM admin_development.user_compaign_details as a
                left join user_details as b on b.user_mobile = a.user_mobile
                left join user_payment_details as c on c.user_code = b.user_code AND (c.plan_code = 'PLA202110D40' )
                 where a.user_grade = 'PAID' and a.page_type = 'COMBO' and b.created_at
                 order by b.created_at DESC;");

            $planName = "TNPSC Group IV Combo Package";
            $dataArray = $compaignDetail;
        }
        else if($pageType == "PLA202110D70")
        {
             $compaignDetail = DB::connection($db)->select("SELECT a.trans_id, a.user_name, a.user_mobile, a.user_email, a.user_board, a.user_grade, a.user_interest, a.created_at, b.user_mpin, b.user_code, c.register_no FROM admin_development.user_compaign_details as a
                left join user_details as b on b.user_mobile = a.user_mobile
                left join user_payment_details as c on c.user_code = b.user_code AND (c.plan_code = 'PLA202110D70' )
                 where a.user_grade = 'PAID' and a.page_type = 'PLA202110D70' and b.created_at
                 order by b.created_at DESC;");

            $planName = "TNPSC Group IV Combo Package";
            $dataArray = $compaignDetail;
        }
        else 
        {
             $compaignDetail = DB::connection($db)->select("SELECT a.trans_id, a.user_name, a.user_mobile, a.user_email, a.order_id, a.pay_type, a.reply_id, a.pay_status, a.user_interest, a.updated_at, b.user_mpin, b.user_code, c.register_no FROM admin_development.user_compaign_details as a
                left join user_details as b on b.user_mobile = a.user_mobile
                left join user_payment_details as c on c.user_code = b.user_code AND (c.plan_code = '".$pageType."' )
                 where a.page_type = '".$pageType."' and (a.pay_status = 'PAID' OR a.pay_status = 'PENDING') 
                 order by b.created_at DESC;");

            $planDetail = $planDetails->where('plan_code', $pageType)->first();

            if(!empty($planDetail)){
                $planName = $planDetail->plan_name;
            }
            else {
                $planName = $pageType;
            }

            $api = new Api('rzp_live_7jKaQkFtxBaDEY', 'kssZZFr4xBIhR7MCEhFdLIM4');
            $dataArray = array();

            foreach($compaignDetail as $user)
            {
            	if($user->pay_type == "RAZOR")
            	{
                    if($user->order_id != "")
                    {
                        $apiResonse = $api->order->fetch($user->order_id)->payments();
                        $data1      = $apiResonse['items'];

                        foreach($data1 as $data)
                        {
                            

                            array_push($dataArray, [ 'trans_id'     => $user->trans_id,
                                                     'user_name'    => $user->user_name,
                                                     'user_mobile'  => $user->user_mobile,
                                                     'user_email'   => $user->user_email,
                                                     'order_id'     => $user->order_id,
                                                     'reply_id'     => $user->reply_id,
                                                     'pay_status'   => $data['status'],
                                                     'created_at'   => $user->updated_at,
                                                     'user_mpin'    => $user->user_mpin,
                                                     'user_code'    => $user->user_code,
                                                     'register_no'  => $user->register_no,
                                                ]);
                            $totalCount++;
                            
                        }
                    }
            		
            	}
            	else if($user->pay_type == "PAYTM")
            	{
            		// Paytm Order status checking
            		
                    if($user->order_id != "")
                    {
                        $paytmParams = array();
                        $paytmParams["body"] = array("mid" => "dNZZYa10109660991183", "orderId" => $user->order_id);
                        $checksum = PaytmChecksum::generateSignature(json_encode($paytmParams["body"], JSON_UNESCAPED_SLASHES), "ypv_TEl5#Tav@qg#");

                        $paytmParams["head"] = array("signature" => $checksum);

                        $post_data = json_encode($paytmParams, JSON_UNESCAPED_SLASHES);

                        /* for Production */
                        $url = "https://securegw.paytm.in/v3/order/status";

                        $ch = curl_init($url);
                        curl_setopt($ch, CURLOPT_POST, 1);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
                        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));  
                        $response = curl_exec($ch);

                        if ($errno = curl_errno($ch)) {
                            $response= $errno;
                        }
                                
                        curl_close ($ch);
                        
                        $jsonResponse = json_decode($response);

                        $jsonBody   = $jsonResponse->body;
                        $resultInfo = $jsonBody->resultInfo;
                        $orderStatus = $resultInfo->resultStatus;

                        array_push($dataArray, [ 'trans_id'     => $user->trans_id,
                                                     'user_name'    => $user->user_name,
                                                     'user_mobile'  => $user->user_mobile,
                                                     'user_email'   => $user->user_email,
                                                     'order_id'     => $user->order_id,
                                                     'reply_id'     => $user->reply_id,
                                                     'pay_status'   => $orderStatus,
                                                     'created_at'   => $user->updated_at,
                                                     'user_mpin'    => $user->user_mpin,
                                                     'user_code'    => $user->user_code,
                                                     'register_no'  => $user->register_no,
                                                ]);
                        $totalCount++;
                    }
            	}

            }

            $grStatus       = false;

            
        }


        if(empty($compaignDetail)) {
            return "No Users Registered..";
        }

        
       
        //$totalCount = count($compaignDetail);

        //$payments  = new UserPaymentDetail($db);


        return view('aspirant.plan.subscription.store_campaign',  ['role' => $ob, 'v' => '5', 'pageName' => 'Enquired Users',                                      
                                                                    'payments' => $dataArray, 'totalCount' => $totalCount, 'grStatus' => $grStatus,
                                                                    'planName' => $planName]);
    }



    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.plan.subscription.en_one',  ['role' => $ob, 'v' => '5', 'pageName' => 'Enquired Users']);
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $db = $ob->db;

        $userMobile  = trim($request->user_mobile);

        $users        = new UserDetail($db);
        $userplans    = new UserPlanDetail($db);
        $userpayments = new UserPaymentDetail($db);

        $userDetail  = $users->where('user_mobile', $userMobile)->first();

        if(!empty($userDetail))
        {
            $userMpin = $userDetail->user_mpin;
            $userCode = $userDetail->user_code;
            $planCode = "PLA202110D35";
            $packCode = "PS";
            $dateTime = date('Y-m-d H:i:s');
            $mPin     = "1020";

            $getExamId  = $userpayments->orderBy('id', 'DESC')->limit(1)->get();

            if(!empty($getExamId))
            {
                $examId   = $getExamId[0]->id;
                $idValue  = 0;
                $id       = floatval($idValue) + floatval($examId);
                $packCode = "PS".$id;
            }

            $updateStatus = false;

            if($userMpin == "-")
            {
                $mPin     = '1020';
                $updateStatus = $users->where('user_mobile', $userMobile)->update(['user_type' => 'PAID', 'user_mpin' => '1020']);
            }
            else
            {
                $mPin     = $userMpin;
                $updateStatus = $users->where('user_mobile', $userMobile)->update(['user_type' => 'PAID']);
            }

            if($updateStatus)
            {
                $userPaymentDetail  = $userpayments->where('user_code', $userCode)->where('plan_code', $planCode)->first();

                if(empty($userPaymentDetail))
                {
                    $resultStatus = $userpayments->insert([ 'user_code'     => $userCode, 
                                                        'plan_code'         => $planCode, 
                                                        'pack_code'         => $packCode, 
                                                        'pack_status'       => '1',
                                                        'register_no'       => $packCode,
                                                        'plan_amount'       => "100",
                                                        'payment_type'      => "RAZOR-WEB", 
                                                        'coupon_code'       => "-",
                                                        'net_amount'        => "100",
                                                        'order_id'          => "-",
                                                        'payment_id'        => "-" , 
                                                        'payment_signature' => "-" ,
                                                        'payment_status'    => 'CAPTURED', 
                                                        'created_at'        => $dateTime , 
                                                        'updated_at'        => $dateTime ]);

                    $resultOneStatus = $userplans->insert(['user_code'          => $userCode,
                                                        'pack_code'             => $packCode, 
                                                        'plan_code'             => $planCode,
                                                        'amount'                => "100",
                                                        'quantity'              => '1',
                                                        'plan_registered_date'  => $dateTime, 
                                                        'plan_expired_date'     => "2022-05-15 20:00:00",
                                                        'plan_status'           => '1', 
                                                        'created_at'            => $dateTime, 
                                                        'updated_at'            => $dateTime]);


                    $url = "https://vidhvaa.co.in/adminnew/subscribe?code=".$userCode."&registerno=".$packCode."&mpin=".$mPin;

                    //  Initiate curl
                    $ch = curl_init();
                    // Disable SSL verification
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    // Will return the response, if false it print the response
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    // Set the url
                    curl_setopt($ch, CURLOPT_URL,$url);
                    // Execute
                    $result=curl_exec($ch);
                    // Closing
                    curl_close($ch);

                    return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "User is updated successfully.."]);
                }
                else
                {
                     return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! User Details is already updated...."]);
                }

                
            }

             
        }
        else
        {
        	return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "User is not Signup in Application.."]);
        }

        
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $plans = new PlanDetail($ob->db);

        $planDetail = $plans->whereIn('plan_status', ['0','1','2'])->orderBy('id', 'DESC')->get();

        return view('aspirant.plan.subscription.en_all_one',  ['role' => $ob, 'v' => '5', 'pageName' => 'Enquired Users', 'plans' => $planDetail]);
    }

     public function viewStore(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $db = $ob->db;

        $userMobile  = trim($request->user_mobile);
        $planCode    = trim($request->plan_code);
        $planAmount  = trim($request->plan_amount);


        $users        = new UserDetail($db);
        $userplans    = new UserPlanDetail($db);
        $userpayments = new UserPaymentDetail($db);
        $plans        = new PlanDetail($ob->db);

        $userDetail  = $users->where('user_mobile', $userMobile)->first();

        if(!empty($userDetail))
        {
            $userMpin   = $userDetail->user_mpin;
            $userCode   = $userDetail->user_code;
            $userName   = $userDetail->user_name;
            $userEmail  = $userDetail->user_email;
            $userMobile = $userDetail->user_mobile;
            $firebaseToken = $userDetail->firebase_token;
            $packCode = "SE";
            $dateTime = date('Y-m-d H:i:s');
            $mPin     = "1020";

            $packCode     = "W".$this->getPackCode($userCode, $planCode);
            $registerNo   = $this->generateRegisterNo($planCode, $db);
            $planExamName = $this->getTitle($registerNo);
           

            $updateStatus = false;

            if($userMpin == "-")
            {
                $mPin     = '1020';
                $updateStatus = $users->where('user_mobile', $userMobile)->update(['user_type' => 'PAID', 'user_mpin' => '1020']);
            }
            else
            {
                $mPin     = $userMpin;
                $updateStatus = $users->where('user_mobile', $userMobile)->update(['user_type' => 'PAID']);
            }

            if($updateStatus)
            {
                $userPaymentDetail  = $userpayments->where('user_code', $userCode)->where('plan_code', $planCode)->first();

                $planDetails = $plans->where('plan_code', $planCode)->whereIn('plan_status', [1,2])->first();

                if(!$planDetails) {
                    return response()->json(['Status' => false, 'Message' => 'Invalid Plan'], 200);
                }

                $expireDate  = date('Y-m-d', strtotime($planDetails->plan_end_date));
                $examType    = "online";
                $planName    = $planDetails->plan_name;

                if($planDetails->online_exam_status == "1") {
                    $examType = "online";
                }
                else if($planDetails->daily_exam_status == "1") {
                    $examType = "daily";
                }
                else if($planDetails->schedule_exam_status == "1") {
                    $examType = "schedule";
                }

                if(empty($userPaymentDetail))
                {
                    $resultStatus = $userpayments->insert([ 'user_code'     => $userCode, 
                                                        'plan_code'         => $planCode, 
                                                        'pack_code'         => $packCode, 
                                                        'pack_status'       => '1',
                                                        'register_no'       => $registerNo,
                                                        'plan_amount'       => $planAmount,
                                                        'payment_type'      => "RAZOR-WEB", 
                                                        'coupon_code'       => "-",
                                                        'net_amount'        => $planAmount,
                                                        'order_id'          => "-",
                                                        'payment_id'        => "-" , 
                                                        'payment_signature' => "-" ,
                                                        'payment_status'    => 'CAPTURED', 
                                                        'created_at'        => $dateTime , 
                                                        'updated_at'        => $dateTime ]);

                    $resultOneStatus = $userplans->insert(['user_code'          => $userCode,
                                                        'pack_code'             => $packCode, 
                                                        'plan_code'             => $planCode,
                                                        'amount'                => $planAmount,
                                                        'quantity'              => '1',
                                                        'plan_registered_date'  => $dateTime, 
                                                        'plan_expired_date'     => $expireDate,
                                                        'plan_status'           => '1', 
                                                        'created_at'            => $dateTime, 
                                                        'updated_at'            => $dateTime]);


                    //Push Notification
                    $title    = "Subscription";
                    $pushMessage  = "Thank you for subscribing to ".$planName."<br>";
                    $pushMessage .= "Your Registration Number :<b>".$registerNo."</b> ";
                    $pushMessage .= "and M-PIN : <b>".$mPin."</b> ";

                    $this->sendNotification($userCode, $planCode, $title, $pushMessage, $registerNo, $mPin, $firebaseToken, $ob->db, $examType);

                     //Sending SMS Process
                    $msgContent = "Hello $userName, Thanks for subscribing ".strip_tags($planName)."%0a Register No : ".$registerNo."%0a ";
                    $msgContent .= "M-Pin : ".$userMpin."%0a -VIDHVAA";
                    $smsResult = SendSms::sendSpringEdgeSms($msgContent, $userMobile);
                    //$smsResult = SendSms::sendCustomSubscriptionSms($userName, strip_tags($planName), $registerNo, $userMpin, $userMobile, $ob->db);

                    //Sending Email
                    $emailResult = $this->sendExternalMail($userEmail, $userName, $registerNo, $planExamName, "2021-07-30", $planCode, $userMpin, $planName);

                    return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "User is updated successfully.."]);
                }
                else
                {
                     return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! User Details is already updated...."]);
                }

                
            }

             
        }
        else
        {
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "User is not Signup in Application.."]);
        }

        
    }

    public function getPackCode($userCode, $planCode)
    {
        $newUserCode = substr($userCode, 2);
        $newPlanCode = substr($planCode, 3);
        $newPlanCode = str_replace('D', '', $newPlanCode);
        $packCode = 'PCK'.$newUserCode.$newPlanCode;
        return $packCode;
    }

    public function generateRegisterNo($planCode, $db)
    {
        $userplans     = new UserPlanDetail($db);
        $userpayments  = new UserPaymentDetail($db);
        $plans         = new PlanDetail($db);
        $planexams     = new PlanExamDetail($db);
        $subcategories = new ExamSubcategory($db);


        $planDetails     = $plans->where('plan_code', $planCode)->where('plan_status', 2)->first();
        $planExamDetails = $planexams->select('ct_code', 'ex_code')->where('plan_code', $planCode)->first();
        $examDetails     = $subcategories->select('ex_short_name', 'ex_code')->get();
        $prefixCode      = "D";
        $prefixExamCode  = "G4";
        $prefixLetter    = "A";
        $prefixNumber    = "001";
        if($planDetails)
        {
            //Get Prefix Exam Code
            $dailyStatus    = $planDetails->daily_exam_status;
            $onlineStatus   = $planDetails->online_exam_status;
            $scheduleStatus = $planDetails->schedule_exam_status;

            if($dailyStatus == "1") {
                $prefixCode = "D";
            }
            else if($onlineStatus == "1") {
                $prefixCode = "L";
            }
            else if($scheduleStatus == "1") {
                $prefixCode = "S";
            }
            //Get Competative Exam Code
            if($planExamDetails)
            {
                $examCode = $planExamDetails->ex_code;

                foreach($examDetails as $exam)
                {
                    if(trim($exam->ex_code) == trim($examCode))
                    {
                        $prefixExamCode = $exam->ex_short_name;
                    }
                }
            }
        }
        $prefix = $prefixCode.$prefixExamCode;
        $onCodes = $userpayments->select('register_no')->where('register_no', 'LIKE', '%'.$prefix.'%')->orderBy('id', 'DESC')->first();
        if($onCodes)
        {
            $temp = explode($prefix, $onCodes->register_no);

            if(sizeof($temp) >= 2)
            {
                $regLetter = substr($temp[1], 0, 1);    // Letter may be A, B...
                $regNumber = substr($temp[1], 1);       // Number may 1,2...

                $regNumber = floatval($regNumber) + 1;
                $prefixLetter = $this->getLetter($regNumber);

                if(floatval($regNumber) < 10) {
                     $prefixNumber = '00'.$regNumber;
                }
                else if(floatval($regNumber) < 100) {
                     $prefixNumber = '0'.$regNumber;
                }
                else {
                    $prefixNumber = $regNumber;
                }
            }
        }
        return $prefix.$prefixLetter.$prefixNumber;
    }

    public function getTitle($registerNo)
    {
        $examName = "Vidhvaa";
        if (strpos($registerNo, 'DG') !== false) {
            $examName = "Daily Task Exam";
        }
        else if (strpos($registerNo, 'LG') !== false) {
            $examName = "Live Online Exam";
        }
        return $examName;
    }

    public function getLetter($regNumber)
    {
        $regLetter = "A";
        $fromValue = 1;
        $toValue   = 0;
        $midRange  = 1000;

        if(floatval($regNumber) >= 1 && floatval($regNumber) <= 1000 ) {
            $regLetter = "A";
        }
        else if(floatval($regNumber) >= 1001 && floatval($regNumber) <= 2000 ) {
            $regLetter = "B";
        }
        else if(floatval($regNumber) >= 2001 && floatval($regNumber) <= 3000 ) {
            $regLetter = "C";
        }
        else if(floatval($regNumber) >= 3001 && floatval($regNumber) <= 4000 ) {
            $regLetter = "D";
        }
        else if(floatval($regNumber) >= 4001 && floatval($regNumber) <= 5000 ) {
            $regLetter = "E";
        }
        else if(floatval($regNumber) >= 5001 && floatval($regNumber) <= 6000 ) {
            $regLetter = "F";
        }
        else if(floatval($regNumber) >= 6001 && floatval($regNumber) <= 7000 ) {
            $regLetter = "G";
        }
        else if(floatval($regNumber) >= 7001 && floatval($regNumber) <= 8000 ) {
            $regLetter = "H";
        }
        else if(floatval($regNumber) >= 8001 && floatval($regNumber) <= 9000 ) {
            $regLetter = "I";
        }
        else if(floatval($regNumber) >= 9001 && floatval($regNumber) <= 10000 ) {
            $regLetter = "J";
        }
        else if(floatval($regNumber) >= 10001 && floatval($regNumber) <= 11000 ) {
            $regLetter = "K";
        }
        else if(floatval($regNumber) >= 11001 && floatval($regNumber) <= 12000 ) {
            $regLetter = "L";
        }
        else if(floatval($regNumber) >= 12001 && floatval($regNumber) <= 13000 ) {
            $regLetter = "M";
        }
        else if(floatval($regNumber) >= 13001 && floatval($regNumber) <= 14000 ) {
            $regLetter = "N";
        }
        else if(floatval($regNumber) >= 14001 && floatval($regNumber) <= 15000 ) {
            $regLetter = "O";
        }
        else if(floatval($regNumber) >= 15001 && floatval($regNumber) <= 16000 ) {
            $regLetter = "P";
        }
        else if(floatval($regNumber) >= 16001 && floatval($regNumber) <= 17000 ) {
            $regLetter = "Q";
        }
        else if(floatval($regNumber) >= 17001 && floatval($regNumber) <= 18000 ) {
            $regLetter = "R";
        }
        else if(floatval($regNumber) >= 18001 && floatval($regNumber) <= 19000 ) {
            $regLetter = "S";
        }
        else if(floatval($regNumber) >= 19001 && floatval($regNumber) <= 20000 ) {
            $regLetter = "T";
        }
        else if(floatval($regNumber) >= 20001 && floatval($regNumber) <= 21000 ) {
            $regLetter = "U";
        }
        else if(floatval($regNumber) >= 21001 && floatval($regNumber) <= 22000 ) {
            $regLetter = "V";
        }
        else if(floatval($regNumber) >= 22001 && floatval($regNumber) <= 23000 ) {
            $regLetter = "W";
        }
        else if(floatval($regNumber) >= 23001 && floatval($regNumber) <= 24000 ) {
            $regLetter = "X";
        }
        else if(floatval($regNumber) >= 24001 && floatval($regNumber) <= 25000 ) {
            $regLetter = "Y";
        }
        else if(floatval($regNumber) >= 25001 && floatval($regNumber) <= 26000 ) {
            $regLetter = "Z";
        }
        else {
            $regLetter = "A";
        }
        return $regLetter;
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

    public function sendExternalMail($userEmail, $userName, $registerNo, $examName, $examDate, $planCode, $mpin, $planName)
    {
        $ch = curl_init();
  
        $url = "https://vidhvaa.in/api/send-mail-only";
        $contentData = ['userEmail'   => $userEmail,
                        'userName'    => $userName, 
                        'registerNo'  => $registerNo, 
                        'examName'    => $examName,
                        'packageName' => $planName,
                        'mpin'        => $mpin,
                        'examDate'    => $examDate];
      
        $data = http_build_query($contentData);
      
        $getUrl = $url."?".$data;
      
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_URL, $getUrl);
        curl_setopt($ch, CURLOPT_TIMEOUT, 80);
           
        $response = curl_exec($ch);
            
        /* if(curl_error($ch)){
            echo 'Request Error:' . curl_error($ch);
        }else{
            echo $response;
        }*/
           
        curl_close($ch);
    }


    
}