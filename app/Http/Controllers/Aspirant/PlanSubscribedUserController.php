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

class PlanSubscribedUserController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING,SUPPORT,TELECALLING');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

    	return view('aspirant.plan.subscription.view_one',  ['role' => $ob, 'v' => '4', 'pageName' => 'Plan Subscription', 
                                                    'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function view(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode   = trim($request->plan_code);
        $planDetail = DB::connection($ob->db)->table('plan_details')->where('plan_code', $planCode)->first();

        if(empty($planDetail)) {
            return "No Plan Found..";
        }

        $planName = $planDetail->plan_name;
        

        $query = "SELECT a.id, a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, 
                                                        c.plan_registered_date as reg_date, c.plan_expired_date as exp_date,
                                                        c.plan_status, b.register_no, b.net_amount
                                                            FROM user_payment_details as b
                                                            LEFT JOIN user_details AS a ON a.user_code = b.user_code
                                                            LEFT JOIN user_plan_details AS c ON c.pack_code = b.pack_code
                                                            WHERE b.plan_code = '".$planCode."' ORDER BY b.created_at DESC;";


        $paymentDetail = DB::connection($ob->db)->select($query);
        $totalCount = count($paymentDetail);

        $active = 0;
        $expired = 0;
        foreach($paymentDetail as $pay){
            if($pay->plan_status == "1"){
                $active++;
            }
            else{
                $expired++;
            }
        }

        $query1 = "SELECT user_district, count(user_district) as mx_count FROM admin_development.user_details
                             where user_code in (select user_code from admin_development.user_plan_details where plan_code = '".$planCode."')
                            group by user_district order by cast(mx_count as unsigned) DESC;";

        $cityDetail = DB::connection($ob->db)->select($query1);  

        $query2 = "SELECT net_amount, count(net_amount) as mx_count  FROM admin_development.user_payment_details where plan_code = '".$planCode."'
                                             group by net_amount order by cast(net_amount as unsigned)";


        $payDetail = DB::connection($ob->db)->select($query2);  

        return view('aspirant.plan.subscription.view_two',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Subscribed Users', 'planCode' => $planCode, 
                                                                    'planName' => $planName, 'payments' => $paymentDetail, 
                                                                    'totalCount' => $totalCount, 'activeCount' => $active,
                                                                    'expiredCount' => $expired, 'cityDetail' => $cityDetail,
                                                                    'paymentDetail' => $payDetail
                                                                ]);
    }

    public function downloadExcel(Request $request, $planCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = base64_decode($planCode);
        $planDetail = DB::connection($ob->db)->table('plan_details')->where('plan_code', $planCode)->first();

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
                                                            WHERE b.plan_code = '".$planCode."' ORDER BY b.created_at ASC;";


        $paymentDetail = DB::connection($ob->db)->select($query);
        $totalCount = count($paymentDetail);

        $filename = $planCode."_Subscribed_Users_list_upto_".date('Y-m-d').".xls";
        //$contents = "<tr><td>testdata1</td><td>testdata2 </td> <td>testdata2 </td> </tr> \n";
        header('Content-type: application/ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename='.$filename);
        
        //echo $contents;

        $contents = "No \t Code \t Name \t Mobile \t Email \t District \t State \t  Package \t Amount \t Type \t Coupon \t Net Amount \t Register No \t Order Id \t Payment Id \t Signature \t Status \t Date \t \n";
        $j = 1;
        foreach ($paymentDetail as $user) 
        {

            $contents .= "".$j." \t ";
            $contents .= "".$user->user_code." \t ";
            $contents .= "".$user->user_name." \t ";
            $contents .= "".$user->user_mobile." \t ";
            $contents .= "".$user->user_email." \t ";
            $contents .= "".$user->user_district." \t ";
            $contents .= "".$user->user_state." \t ";
            $contents .= "".$user->pack_code." \t ";
            $contents .= "".$user->plan_amount." \t ";
            $contents .= "".$user->payment_type." \t ";
            $contents .= "".$user->coupon_code." \t ";
            $contents .= "".$user->net_amount." \t ";
            $contents .= "".$user->register_no." \t ";
            $contents .= "".$user->order_id." \t ";
            $contents .= "".$user->payment_id." \t ";
            $contents .= "".$user->payment_signature." \t ";
            $contents .= "".$user->payment_status." \t ";
            $contents .= "".$user->created_at." \t ";
            

            $contents .= " \n";

            $j++;
        }

        echo $contents;

    }
}