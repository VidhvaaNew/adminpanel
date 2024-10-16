<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\UserPaymentDetail;

use DB;
use Session;

class PlanSubscribeOpenController extends Controller
{
     public function __construct()
    {
        $this->middleware('validAspirant');
    }
    
	public function view(Request $request, $planCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $db = "prod-asp-db";
        
        $plans     = new PlanDetail($db);
        
        $planDetail = $plans->where('plan_code', $planCode)->first();

        if(empty($planDetail)) {
            return "No Plan Found..";
        }

        $planName = $planDetail->plan_name;
        

        $query = "SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, 
                                                                 b.pack_code, b.pack_status, b.register_no, b.plan_amount,
                                                                 b.payment_type, b.coupon_code, b.net_amount, b.order_id, 
                                                                 b.payment_id, b.payment_signature, b.payment_status, b.created_at
                                                            FROM user_payment_details as b
                                                            LEFT JOIN user_details AS a ON a.user_code = b.user_code
                                                            WHERE b.plan_code = '".$planCode."' ORDER BY b.created_at DESC;";



        $paymentDetail = DB::connection($db)->select($query);
        $totalCount = count($paymentDetail);

        $payments  = new UserPaymentDetail($db);

        $oneFromDate = "2022-04-19 00:00:00";
        $oneTwoDate  = "2022-04-19 23:59:00";
        $oneDate     = "2022-04-19";
        $oneCount    = 0;

        $twoFromDate = "2022-04-20 00:00:00";
        $twoTwoDate  = "2022-04-20 23:59:00";
        $twoCount    = 0;
        $twoDate     = "2022-04-20";

        $thrFromDate = "2022-04-14 00:00:00";
        $thrTwoDate  = "2022-04-14 23:59:00";
        $thrCount    = 0;
        $thrDate     = "2022-04-14";

        $fouFromDate = "2022-04-15 00:00:00";
        $fouTwoDate  = "2022-04-15 23:59:00";
        $fouCount    = 0;
        $fouDate     = "2022-04-15";

        $fivFromDate = "2022-04-16 00:00:00";
        $fivTwoDate  = "2022-04-16 23:59:00";
        $fivCount    = 0;
        $fivDate     = "2022-04-16";

        foreach($paymentDetail as $payment)
        {
            $tempDate = $payment->created_at;

            if (strtotime($tempDate) >= strtotime($oneFromDate)  && strtotime($tempDate) <= strtotime($oneTwoDate) ){
                $oneCount++;
            }
            if (strtotime($tempDate) >= strtotime($twoFromDate)  && strtotime($tempDate) <= strtotime($twoTwoDate) ){
                $twoCount++;
            }
            if (strtotime($tempDate) >= strtotime($thrFromDate)  && strtotime($tempDate) <= strtotime($thrTwoDate) ){
                $thrCount++;
            }
            if (strtotime($tempDate) >= strtotime($fouFromDate)  && strtotime($tempDate) <= strtotime($fouTwoDate) ){
                $fouCount++;
            }
            if (strtotime($tempDate) >= strtotime($fivFromDate)  && strtotime($tempDate) <= strtotime($fivTwoDate) ){
                $fivCount++;
            }
        }



        return view('aspirant.plan.subscription.view_open',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Subscribed Users', 'planCode' => $planCode, 
                                                                    'planName' => $planName, 'oneDate' => $oneDate, 
                                                                    'twoDate' => $twoDate, 'thrDate' => $thrDate, 'fouDate' => $fouDate, 
                                                                    'fivDate' => $fivDate,
                                                                    'oneCount' => $oneCount, 'twoCount' => $twoCount, 'thrCount' => $thrCount,
                                                                    'fouCount' => $fouCount, 'fivCount' => $fivCount,
                                                                    'payments' => $paymentDetail, 'totalCount' => $totalCount]);
    }


    public function viewOne(Request $request, $planCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $db = "prod-asp-db";
        
        $plans     = new PlanDetail($db);
        
        $planDetail = $plans->where('plan_code', $planCode)->first();

        if(empty($planDetail)) {
            return "No Plan Found..";
        }

        $planName = $planDetail->plan_name;
        

        $query = "SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, b.register_no, b.created_at
                                                            FROM user_registration_details as b
                                                            LEFT JOIN user_details AS a ON a.user_code = b.user_code
                                                            WHERE b.plan_code = '".$planCode."' ORDER BY b.created_at DESC;";



        $paymentDetail = DB::connection($db)->select($query);
        $totalCount = count($paymentDetail);



        return view('aspirant.plan.subscription.view_open_all',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Subscribed Users', 'planCode' => $planCode, 
                                                                   'planName' => $planName,
                                                                    'payments' => $paymentDetail, 'totalCount' => $totalCount]);
    }

    public function viewCampaign(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $pageType = trim($request->type);

        $db = "prod-asp-db";

         $query = "SELECT * FROM user_compaign_details where page_type = '".$pageType."'  group by user_mobile order by created_at DESC;";

        $paymentDetail = DB::connection($db)->select($query);
        $totalCount = count($paymentDetail);

         return view('aspirant.plan.subscription.view_campaign_all',  ['role' => $ob, 'v' => '5', 'pageName' => 'Enquired Users', 
                                                                    'payments' => $paymentDetail, 'totalCount' => $totalCount]);

    }




	
}