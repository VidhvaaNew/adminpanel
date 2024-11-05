<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;

use DB;
use Session;

class AccountsTransactionController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

    	return view('aspirant.accounts.transaction.view_one',  ['role' => $ob, 'v' => '4', 'pageName' => 'Transaction Details', 
                                                    'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function view(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);


        $userDetails = DB::connection($ob->db)->select("SELECT UR.user_code, 
                                                                UR.user_name, 
                                                                UR.user_mobile, 
                                                                UR.user_email, 
                                                                UR.user_district,
                                                                UR.user_state,
                                                                payment.net_amount,
                                                                payment.payment_type, 
                                                                payment.payment_id, 
                                                                payment.payment_signature, 
                                                                payment.created_at,
                                                                payment.payment_status
                                                            FROM payment_transactions as payment
                                                            LEFT JOIN user_details as UR ON UR.user_code = payment.user_code
                                                            WHERE payment.plan_code = '".$planCode."' order by payment.created_at DESC");

        return view('aspirant.accounts.transaction.view_two',  ['role' => $ob, 'v' => '4', 'pageName' => 'Transaction Details', 'userDetails' => $userDetails, 'planCode' => $planCode]);
    }

    public function downloadPaidUser(Request $request, $planCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = base64_decode($planCode);

        $userDetails = DB::connection($ob->db)->select("SELECT UR.user_code, 
                                                                UR.user_name, 
                                                                UR.user_mobile, 
                                                                UR.user_email, 
                                                                UR.user_district,
                                                                UR.user_state,
                                                                payment.net_amount,
                                                                payment.payment_type, 
                                                                payment.payment_id, 
                                                                payment.payment_signature, 
                                                                payment.created_at,
                                                                payment.payment_status
                                                            FROM payment_transactions as payment
                                                            LEFT JOIN user_details as UR ON UR.user_code = payment.user_code
                                                            WHERE payment.plan_code = '".$planCode."' order by payment.created_at DESC");


        $filename ="PaymentTransactions_".Date('Y-m-d').".xls";
        //$contents = "<tr><td>testdata1</td><td>testdata2 </td> <td>testdata2 </td> </tr> \n";
        header('Content-type: application/ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename='.$filename);
        
        //echo $contents;

        $contents = "No \t Code \t Name \t Mobile \t Email \t District \t State \t Net Amount \t Mode \t Payment Id \t Signature \t Date \t Status \t \n";
        $j = 1;
        foreach ($userDetails as $user) 
        {

            $contents .= "".$j." \t ";
            $contents .= "".$user->user_code." \t ";
            $contents .= "".$user->user_name." \t ";
            $contents .= "".$user->user_mobile." \t ";
            $contents .= "".$user->user_email." \t ";
            $contents .= "".$user->user_district." \t ";
            $contents .= "".$user->user_state." \t ";
            $contents .= "".$user->net_amount." \t ";
            $contents .= "".$user->payment_type." \t ";
            $contents .= "".$user->payment_id." \t ";
            $contents .= "".$user->payment_signature." \t ";
            $contents .= "".$user->created_at." \t ";
            $contents .= "".$user->payment_status." \t ";

            $contents .= " \n";

            $j++;
        }

        echo $contents;
        
    }


}