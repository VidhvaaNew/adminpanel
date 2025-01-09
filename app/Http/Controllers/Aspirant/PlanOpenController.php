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

class PlanOpenController extends Controller
{
    public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planDetail = DB::connection($ob->db)->table('plan_details')->whereIn('plan_status', ['0','1','2'])->orderBy('id', 'DESC')->get();

        return view('aspirant.plan.subscription.en_all_one',  ['role' => $ob, 'v' => '5', 'pageName' => 'Enquired Users', 'plans' => $planDetail]);
    }

    public function viewStore(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        //return response()->json(['Status' => false, 'Message' => 'Sorry Go to New Server...'], 200);

        $db = $ob->db;

        $userMobile   = trim($request->user_mobile);
        $planCode     = trim($request->plan_code);
        $planDuration = trim($request->plan_duration);
        $planAmount   = trim($request->plan_amount);
        $payMode      = trim($request->pay_mode);
        $payId        = trim($request->payment_id);
        $passWord     = trim($request->user_pwd);
        $couponCode   = trim($request->coupon_code);

        if($passWord != "2421"){
            return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
        }

        $userDetail  = DB::connection($ob->db)->table('user_details')->where('user_mobile', $userMobile)->first();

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
            $registerNo   = $this->generateRegisterNoNew($planCode, $db, $userCode);
            $planExamName = $this->getTitle($registerNo);
            $updateStatus = false;

            if($userMpin == "-")
            {
                $mPin     = '1020';
                $updateStatus = DB::connection($ob->db)->table('user_details')->where('user_mobile', $userMobile)
                                                            ->update(['user_type' => 'PAID', 'user_mpin' => '1020', 'updated_at' => date('Y-m-d H:i:s')]);
            }
            else
            {
                $mPin     = $userMpin;
                $updateStatus = DB::connection($ob->db)->table('user_details')->where('user_code', $userCode)->update(['user_type' => 'PAID',
                                                                                'updated_at' => date('Y-m-d H:i:s')]);
            }

            if($updateStatus)
            {
                $userPaymentDetail  = DB::connection($ob->db)->table('user_payment_details')->where('user_code', $userCode)
                                                        ->where('plan_code', $planCode)->first();

                $planDetails = DB::connection($ob->db)->table('plan_details')->where('plan_code', $planCode)->whereIn('plan_status', [1,2])->first();

                if(!$planDetails) {
                    return response()->json(['Status' => false, 'Message' => 'Invalid Plan'], 200);
                }

                $expireDate  = date('Y-m-d', strtotime($planDetails->plan_end_date));
                $examType    = "online";
                $planName    = $planDetails->plan_name . $planDetails->sub_title;
                $noOfDays    = $planDetails->no_of_days;
                $plnAmount   = $planDetails->plan_amount;

                if($planCode == "PLA202110D48")
                {
                    $today      = date('Y-m-d');

                    $noOfDays = "360";
                    if($planDuration == "ONE_MONTH"){
                        $noOfDays = "30";
                    }
                    else if($planDuration == "THREE_MONTH"){
                        $noOfDays = "90";
                    }
                    else if($planDuration == "SIX_MONTH"){
                        $noOfDays = "180";
                    }
                    else if($planDuration == "ONE_YEAR"){
                        $noOfDays = "360";
                    }

                    //$expireDate = date('Y-m-d', strtotime($today. ' + 360 days'));

                    $expireDate = $this->getExpiryDate($noOfDays);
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

                if(empty($userPaymentDetail))
                {
                    $resultStatus =  DB::connection($ob->db)->table('user_payment_details')->insert([ 'user_code'=> $userCode, 
                                                        'plan_code'         => $planCode, 
                                                        'pack_code'         => $packCode, 
                                                        'pack_status'       => '1',
                                                        'register_no'       => $registerNo,
                                                        'plan_amount'       => $planAmount,
                                                        'payment_type'      => $payMode, 
                                                        'coupon_code'       => "-",
                                                        'net_amount'        => $planAmount,
                                                        'order_id'          => "-",
                                                        'payment_id'        => $payId, 
                                                        'payment_signature' => "-" ,
                                                        'payment_status'    => 'CAPTURED', 
                                                        'created_at'        => $dateTime , 
                                                        'updated_at'        => $dateTime ]);

                    $resultOneStatus = DB::connection($ob->db)->table('user_plan_details')->insert(['user_code' => $userCode,
                                                        'pack_code'             => $packCode, 
                                                        'plan_code'             => $planCode,
                                                        'amount'                => $planAmount,
                                                        'quantity'              => '1',
                                                        'plan_registered_date'  => $dateTime, 
                                                        'no_of_days'            => $noOfDays,
                                                        'plan_expired_date'     => $expireDate,
                                                        'plan_status'           => '1', 
                                                        'created_at'            => $dateTime, 
                                                        'updated_at'            => $dateTime]);
                    // for coupon 



                  $couponCount =  DB::connection($ob->db)->table('coupon_details')->where('coupon_ref_type',1)->where('user_code',$userCode)->select('user_code')->get();

               if(count($couponCount) == 0){

                  if($planDetails->referal_type == 1){

                         $oldRegNo     = $userDetail->id;
                         $lastTwoChars = substr($oldRegNo, -2);
                         $numVal       = floatval($lastTwoChars) + 1;
                         $finalNo      = "" . $numVal;
                         if($numVal < 10) {
                            $finalNo = "0" . $numVal;
                         }
                         $rand = rand(10,99);
                         $referalCoupon = "CU".$oldRegNo;

                    DB::connection($ob->db)->table('coupon_details')->insert([
                                        'coupon_code'       => $referalCoupon,
                                        'user_code'         => $userCode,
                                        'coupon_type'       => 'COMMON',
                                        'coupon_percentage' => '20',
                                        'referal_coupon_percentage' => '20',
                                        'coupon_amount'     => '0',
                                        'coupon_status'     => '1',
                                        'coupon_ref_type'   => '1',
                                        'plan_code'         => 'PLA202411D107',
                                        'coupon_mode'       => 'ALL',
                                        'created_at'        => $dateTime,
                                        'updated_at'        => $dateTime]);

                   DB::connection($ob->db)->table('user_referal_transactions')->insert([
                                        'user_code'         => $userCode,
                                        'referal_coupon'    => $referalCoupon,
                                        'coupon_used_count' => '0',
                                        'amount_earned'     => '0',
                                        'status'            => '0',
                                        'created_at'        => $dateTime,
                                        'updated_at'        => $dateTime]);
                 
                     
                        $couponCodeStr= 'Coupon Code';
                        $msgContent = "Dear Subscriber, Your $couponCodeStr $referalCoupon is now Available -VIDHVAA.";

                        SendSms::sendSpringEdgeSms($msgContent, $userMobile);

               }

            }

            $couponDetails = DB::connection($ob->db)->table('coupon_details')->select('coupon_ref_type','coupon_percentage','referal_coupon_percentage','user_code')->where('coupon_code', @$couponCode)->first();


               
               if($couponDetails != null){
                    if($couponDetails->coupon_ref_type == 1){
                            $details = DB::connection($ob->db)->table('user_referal_transactions')->select('user_code','referal_coupon','coupon_used_count','amount_earned')->where('referal_coupon', $couponCode)->first();
                             $couponUsedCount   = $details->coupon_used_count;
                             $amountEarned      = $details->amount_earned;
                             $referalUserCode   = $details->user_code;
                             $couponUsedCount   = $couponUsedCount + 1;
                             $couponPercent     = $couponDetails->coupon_percentage;
                             $referalCouponPercent = $couponDetails->referal_coupon_percentage;
                             $discountAmount    = (floatval($couponPercent) /100) * floatval($plnAmount);
                             $percentAmount     = (floatval($referalCouponPercent) /100) * floatval($plnAmount);
                             $totalAmount       = round($percentAmount) + $amountEarned;
               
                         if($userCode == $referalUserCode){

                                 DB::connection($ob->db)->table('user_referal_details')->insert([
                                                             'user_code'         => $userCode,
                                                             'plan_code'         => $planCode,
                                                             'referal_user_code' => $referalUserCode,
                                                             'referal_coupon'    => $couponCode,
                                                             'amount_earned'     => 0,
                                                             'actual_discount_amount' => $discountAmount,
                                                             'amount_status'     => '0',
                                                             'self'              => '1',
                                                             'created_at'        => $dateTime,
                                                             'updated_at'        => $dateTime ]);

                          }else{

                                DB::connection($ob->db)->table('user_referal_details')->insert([
                                                            'user_code'         => $userCode,
                                                            'plan_code'         => $planCode,
                                                            'referal_user_code' => $referalUserCode,
                                                            'referal_coupon'    => $couponCode,
                                                            'amount_earned'     => round($percentAmount),
                                                            'actual_discount_amount' => $discountAmount,
                                                            'amount_status'     => '0',
                                                            'self'              => '0',
                                                            'created_at'        => $dateTime,
                                                            'updated_at'        => $dateTime ]);

                                DB::connection($ob->db)->table('user_referal_transactions')->where('user_code', $referalUserCode)->update([
                                                            'coupon_used_count' => $couponUsedCount,
                                                            'amount_earned'     => $totalAmount,
                                                            'status'            => '0',
                                                            'updated_at'        => $dateTime ]);

                    }

               }
           }

                    //Push Notification
                    $title    = "Subscription";
                    $pushMessage  = "Thank you for subscribing to ".$planName."<br>";
                    $pushMessage .= "Your Registration Number :<b>".$registerNo."</b> ";
                    $pushMessage .= "and M-PIN : <b>".$mPin."</b> ";

                    $this->sendNotification($userCode, $planCode, $title, $pushMessage, $registerNo, $mPin, $firebaseToken, $ob->db, $examType);

                     //Sending SMS Process
                    $msgContent = "Hello $userName, Thanks for subscribing ".strip_tags($planName)."%0a Register No : ".$registerNo."%0a ";
                    $msgContent .= "M-Pin : ".$mPin."%0a -VIDHVAA";
                    $smsResult = SendSms::sendSpringEdgeSms($msgContent, $userMobile);
                    //$smsResult = SendSms::sendCustomSubscriptionSms($userName, strip_tags($planName), $registerNo, $userMpin, $userMobile, $ob->db);

                    if($planCode == "PLA202407D91"){
                        $whStatus = $this->sendWhatsApp($userMobile, $registerNo, $mPin);
                    }

                    //Sending Email
                    //$emailResult = $this->sendExternalMail($userEmail, $userName, $registerNo, $planExamName, "2021-07-30", $planCode, $userMpin, $planName);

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

    public function generateRegisterNoNew($planCode, $userCode)
    {
        // if($planCode == "PLA202411D104"){
        //     $payDetail = DB::table('user_payment_details')->select('register_no')->where('plan_code', $planCode)->orderby('id', 'desc')->first();

        //     if(empty($payDetail)){
        //         return "PLAN01";
        //     }

        //     $oldRegNo = $payDetail->register_no;
        //     $regNos   = explode("PLAN", $oldRegNo);
        //     $numVal   = floatval($regNos[1]);
        //     $numVal   = floatval($numVal) + 1;
        //     $finalNo = "" . $numVal;
        //     if($numVal < 10){
        //       $finalNo = "0" . $numVal;
        //     }
        //     return "PLAN".$finalNo;
        // }

        //  $plan = DB::table('plan_details')->where('plan_status',2)->where('combo_plan_status',1)->select('plan_code')->get();
        
         
        //  foreach($plan as $code){
        //    $checkUserPlan =  DB::table('user_plan_details')->where('user_code',$userCode)->where('plan_code', $code->plan_code)->get();
        //  }

        $planCodes = DB::table('plan_details')->where('plan_status', 2)->where('combo_plan_status', 1)->pluck('plan_code'); // Retrieve only the plan_code values as an array

        $checkUserPlan = DB::table('user_plan_details')->where('user_code', $userCode)->whereIn('plan_code', $planCodes)->get();

        
        $planDetails = DB::table('plan_details')->where('plan_status', 2)->where('plan_code', $planCode)->select('combo_plan_status','plan_details')->first();

        
        $comboStatus = $planDetails->combo_plan_status;
        
       
        if($comboStatus == 1){
   
        if(count($checkUserPlan) == 0){
            $payDetail = DB::table('user_payment_details')->select('register_no')->where('user_code', $userCode)->where('plan_code', $planCode)->orderby('id', 'desc')->first();
            
            if(empty($payDetail)){

                $checkPlan = DB::table('plan_details')->where('plan_status', 2)->where('combo_plan_status', 1)->pluck('plan_code'); // Retrieve only the plan_code values as an array
               
                // $checkPayment = DB::table('user_payment_details')->whereIn('plan_code', $planCodes)->select('register_no')->orderby('id', 'desc')->first();

                $checkPayment = DB::table('user_payment_details')->whereIn('plan_code', $planCodes)->select('register_no')->orderByRaw('CAST(SUBSTR(register_no, 3) AS UNSIGNED) DESC')->limit(1)->first();

                
               
            if(empty($checkPayment)){
            return $prefix."01";
            }

            $oldRegNo = $checkPayment->register_no;
            $regNos   = explode($prefix, $oldRegNo);
            $numVal   = floatval($regNos[1]);
            $numVal   = floatval($numVal) + 1;
            $finalNo = "" . $numVal;
            $prefix = $planDetails->plan_details;
            if($numVal < 10){
              $finalNo = "0" . $numVal;
            }
            return $prefix.$finalNo;
            }

            $oldRegNo = $payDetail->register_no;
            $regNos   = explode($prefix, $oldRegNo);
            $numVal   = floatval($regNos[1]);
            $numVal   = floatval($numVal) + 1;
            $finalNo = "" . $numVal;
            if($numVal < 10){
              $finalNo = "0" . $numVal;
            }
            
            return $prefix.$finalNo;
        }else{
            
            if($comboStatus == 1){

            $payDetail = DB::table('user_payment_details')->select('register_no')->where('user_code', $userCode)->whereIn('plan_code', $planCodes)->orderby('id', 'desc')->first();
           
             }else{

            $payDetail = DB::table('user_payment_details')->select('register_no')->where('user_code', $userCode)->orderby('id', 'desc')->first();
           
             }

            
          if($payDetail == null){
              $payDetail = DB::table('user_payment_details')->select('register_no')->orderby('id', 'desc')->first();
              $oldRegNo = $payDetail->register_no;
              $regNos   = explode($prefix, $oldRegNo);
              $numVal   = floatval($regNos[1]);
              $numVal   = floatval($numVal) + 1;
              $finalNo = "" . $numVal;
              if($numVal < 10){
                $finalNo = "0" . $numVal;
              }
              return $prefix.$finalNo;
              
            }
            return $payDetail->register_no;
            }
            }
            elseif($comboStatus == 0){

        if($planCode == "PLA202501D114"){
            $payDetail = DB::table('user_payment_details')->select('register_no')->where('plan_code', $planCode)->orderby('id', 'desc')->first();
            $prefix = $planDetails->plan_details;
            if(empty($payDetail)){
                return $prefix."01";
            }

            $oldRegNo = $payDetail->register_no;
            $regNos   = explode($prefix, $oldRegNo);
            $numVal   = floatval($regNos[1]);
            $numVal   = floatval($numVal) + 1;
            if($numVal < 10){
                $finalNo = $prefix."0" . $numVal;
              }else{
                $finalNo = $prefix . $numVal;
              }
            return $finalNo;
        }

    }

    
        $planDetails     = PlanDetail::where('plan_code', $planCode)->where('plan_status', 2)->first();
        $planExamDetails = PlanExamDetail::select('ct_code', 'ex_code')->where('plan_code', $planCode)->first();
        $examDetails     = ExamSubcategory::select('ex_short_name', 'ex_code')->get();
        $prefixCode      = "D";
        $prefixExamCode  = "G4";
        $prefixLetter    = "A";
        $prefixNumber    = "001";
        if($planDetails)
        {
            //Get Prefix Exam Code
            $dailyStatus  = $planDetails->daily_exam_status;
            $onlineStatus = $planDetails->online_exam_status;

            if($dailyStatus == "1") {
                $prefixCode = "D";
            }
            else if($onlineStatus == "1") {
                $prefixCode = "L";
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
        $onCodes = UserPaymentDetail::select('register_no')->where('register_no', 'LIKE', '%'.$prefix.'%')->orderBy('id', 'DESC')->first();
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

    public function generateRegisterNo($planCode, $db, $userCode)
    {

       /* if($planCode == "PLA202411D98"){
            $payDetail = DB::connection($db)->table('user_payment_details')->select('register_no')->where('plan_code', $planCode)->orderby('id', 'desc')->first();

            if(empty($payDetail)){
                return "CL7501";
            }

            $oldRegNo = $payDetail->register_no;
            $regNos   = explode("CL75", $oldRegNo);
            $numVal   = floatval($regNos[1]);
            $numVal   = floatval($numVal) + 1;
            $finalNo = "" . $numVal;
            if($numVal < 10){
              $finalNo = "0" . $numVal;
            }

            return "CL75".$finalNo;


            return "DAY50".$finalNo;

            return "IND78".$finalNo;
        }*/

       /* if($planCode == "PLA202410D95"){
            $payDetail = DB::connection($db)->table('user_payment_details')->select('register_no')->where('plan_code', $planCode)->orderby('id', 'desc')->first();

            if(empty($payDetail)){
                return "DIWALI01";
            }

            $oldRegNo = $payDetail->register_no;
            $regNos   = explode("DIWALI", $oldRegNo);
            $numVal   = floatval($regNos[1]);
            $numVal   = floatval($numVal) + 1;
            $finalNo = "" . $numVal;
            if($numVal < 10){
              $finalNo = "0" . $numVal;
            }
            return "DIWALI".$finalNo;

        }*/


       $planCodes = DB::table('plan_details')->where('plan_status', 2)->where('combo_plan_status', 1)->pluck('plan_code'); // Retrieve only the plan_code values as an array


               $checkUserPlan = DB::table('user_plan_details')->where('user_code', $userCode)->whereIn('plan_code', $planCodes)->get();


              
               $planDetails = DB::table('plan_details')->where('plan_status', 2)->where('plan_code', $planCode)->select('combo_plan_status')->first();
              
               $comboStatus = $planDetails->combo_plan_status;
              
              
               if($comboStatus == 1){
               if(count($checkUserPlan) == 0){
                   $payDetail = DB::table('user_payment_details')->select('register_no')->where('user_code', $userCode)->where('plan_code', $planCode)->orderby('id', 'desc')->first();
                  
                   if(empty($payDetail)){


                       $checkPlan = DB::table('plan_details')->where('plan_status', 2)->where('combo_plan_status', 1)->pluck('plan_code'); // Retrieve only the plan_code values as an array
                      
                    //    $checkPayment = DB::table('user_payment_details')->whereIn('plan_code', $planCodes)->select('register_no')->orderby('id', 'desc')->first();

                       $checkPayment = DB::table('user_payment_details')->whereIn('plan_code', $planCodes)->select('register_no')->orderByRaw('CAST(SUBSTR(register_no, 3) AS UNSIGNED) DESC')->limit(1)->first();

                      
                   if(empty($checkPayment)){
                   return "TN0501";
                   }


                   $oldRegNo = $checkPayment->register_no;
                   $regNos   = explode("TN05", $oldRegNo);
                   $numVal   = floatval($regNos[1]);
                   $numVal   = floatval($numVal) + 1;
                   $finalNo = "" . $numVal;
                   if($numVal < 10){
                     $finalNo = "0" . $numVal;
                   }
                   return "TN05".$finalNo;
                   }


                   $oldRegNo = $payDetail->register_no;
                   $regNos   = explode("TN05", $oldRegNo);
                   $numVal   = floatval($regNos[1]);
                   $numVal   = floatval($numVal) + 1;
                   $finalNo = "" . $numVal;
                   if($numVal < 10){
                     $finalNo = "0" . $numVal;
                   }
                  
                   return "TN05".$finalNo;
               }else{


                if($comboStatus == 1){

                    $payDetail = DB::table('user_payment_details')->select('register_no')->where('user_code', $userCode)->whereIn('plan_code', $planCodes)->orderby('id', 'desc')->first();
                   
                     }else{
        
                    $payDetail = DB::table('user_payment_details')->select('register_no')->where('user_code', $userCode)->orderby('id', 'desc')->first();
                   
                     }


                 if($payDetail == null){
                     $payDetail = DB::table('user_payment_details')->select('register_no')->orderby('id', 'desc')->first();
                     $oldRegNo = $payDetail->register_no;
                     $regNos   = explode("TN05", $oldRegNo);
                     $numVal   = floatval($regNos[1]);
                     $numVal   = floatval($numVal) + 1;
                     $finalNo = "" . $numVal;
                     if($numVal < 10){
                       $finalNo = "0" . $numVal;
                     }
                     return "TN05".$finalNo;
                    
                 }
                   return $payDetail->register_no;
               }
           }elseif($comboStatus == 0){

            if($planCode == "PLA202411D113"){
                $payDetail = DB::table('user_payment_details')->select('register_no')->where('plan_code', $planCode)->orderby('id', 'desc')->first();
                if(empty($payDetail)){
                    return "EV0501";
                }
    
                $oldRegNo = $payDetail->register_no;
                $regNos   = explode("EV05", $oldRegNo);
                $numVal   = floatval($regNos[1]);
                $numVal   = floatval($numVal) + 1;
                

                if($numVal < 10){
                  $finalNo = "EV050" . $numVal;
                }else{
                  $finalNo = "EV05" . $numVal;
                }

                return $finalNo;
            }
    
        }




        
        $planDetails     = DB::connection($db)->table('plan_details')->where('plan_code', $planCode)->where('plan_status', 2)->first();
        $planExamDetails = DB::connection($db)->table('plan_exam_details')->select('ct_code', 'ex_code')->where('plan_code', $planCode)->first();
        $examDetails     = DB::connection($db)->table('exam_subcategories')->select('ex_short_name', 'ex_code')->get();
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
        $onCodes = DB::connection($db)->table('user_payment_details')->select('register_no')
                                                        ->where('register_no', 'LIKE', '%'.$prefix.'%')->orderBy('id', 'DESC')->first();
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

        $insertStatus = DB::connection($db)->table('push_notifications')->insert($data);

        $data1 = ['ur_code' => $userCode, 'ny_code' => $nyCode,  'ny_status' => '1', 
                    'ur_status' => '1', 'created_at' => $dateTime, 'updated_at' => $dateTime];

        $newInsertStatus = DB::connection($db)->table('user_notifications')->insert($data1);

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

    public function sendWhatsApp($userMobile, $regNo, $mPin)
    {
        $chdb       = "chat-db";
        $mobileNo   = "91" . $userMobile;
        $whMobileId = "233602513163523";
        $authToken  = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
        $apiUrl    = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $tempName  = "78_independece_day_exam_subscription";

        $params   = [];
        array_push($params, ["type" => "text", "text" => $regNo]);
        array_push($params, ["type" => "text", "text" => $mPin]);
        $headerParams = [];
        array_push($headerParams, ["type" => "image", "image" => [ "link" => "https://d3t1ql1vwawnhc.cloudfront.net/independence-day/whatsapp_ind.jpg"]  ]);
        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        array_push($components, ["type" => "body", "parameters" => $params]);
        $template = array( "name" => "78_independece_day_exam_subscription", "language"=> array("code" => "en_GB"), "components" => $components );
        $msgData = array( "messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "template", "template"=> $template );

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($msgData),
            CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json' ),
        ));

        $response  = curl_exec($curl);
        $curlError = curl_errno($curl);

        if ($curlError) {
            $errorMsg = curl_error($curl);
            return "Whatsapp Error :".$errorMsg."\n";
        }

        $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        if($httpcode == 200)
        {
            //Success
            $result = json_decode($response);
            $reply  = $result->messages;

            $replyData = $reply[0];
            $msgId     = $replyData->id;

            $frUserDetail = DB::connection($chdb)->table('user_details')->where('user_mobile', "9384093936")->first();
            $frUserCode = "-";
            $frUserName = "-";
            $frProfile  = "-";
            if(!empty($frUserDetail)){
                $frUserCode = $frUserDetail->user_code;
                $frUserName = $frUserDetail->user_name;
                $frProfile  = $frUserDetail->user_photo_url;
            }

            $toUserDetail = DB::connection($chdb)->table('user_details')->where('user_mobile', $userMobile)->first();
            $toUserCode = "-";
            $toUserName = "-";
            $toProfile  = "-";
            if(!empty($toUserDetail)){
                $toUserCode = $toUserDetail->user_code;
                $toUserName = $toUserDetail->user_name;
                $toProfile  = $toUserDetail->user_photo_url;
            }

            $irStatus = DB::connection($chdb)->table('message_details')
                                            ->insert(['from_user_code' => $frUserCode, 'from_user_name' => $frUserName, 'from_user_mobile' => "9384093936", 
                                                        'from_profile_photo' => $frProfile, 'to_user_code' => $toUserCode, 'to_user_name' => $toUserName, 
                                                        'to_user_mobile' => $userMobile, 'to_profile_photo' => $toProfile, 
                                                        'msg_mode' => 'WHATSAPP', 'msg_type' => "TEMPLATE", 'msg_img_id' => $tempName, 
                                                        'msg_data' => $msgId, 'app_type'=> '1', 'msg_status' => 1,
                                                        "created_at"  => date('Y-m-d H:i:s'), "updated_at"  => date('Y-m-d H:i:s')]);

            return $msgId;
            
            
        }

    }
    public function getCoupon(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $db = "prod-asp-db";

        $mobileNo = $request->userMobile;
        // dd($request->all());

       $userCode = DB::table('user_details')->where('user_mobile',$mobileNo)->select('user_code')->first();

       $getCoupon= DB::table('coupon_details')->where('user_code',$userCode->user_code)->select('coupon_code')->first();

       return $getCoupon->coupon_code;
    }

}