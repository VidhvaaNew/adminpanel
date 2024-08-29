<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\ScheduleExam;
use App\Models\Aspirant\Staging\ScheduleExamQuestion;
use App\Models\Aspirant\Staging\ScheduleExamResult;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;
use App\Models\Aspirant\Staging\PlanScheduleExam;

use DB;
use Session;

class PaidUserController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$categories  = new ExamCategory($ob->db);
    	$exams       = new Exam($ob->db);

        $examCategory = $categories->get();
        $subCategory  = $exams->get();

    	return view('aspirant.accounts.plan.view_one',  ['role' => $ob, 'v' => '4', 'pageName' => 'Paid Users', 'category' => $examCategory, 'subCategory' =>$subCategory]);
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
                                                                payment.pack_code,
                                                                payment.register_no, 
                                                                payment.created_at
                                                            FROM user_payment_details as payment
                                                            LEFT JOIN user_details as UR ON UR.user_code = payment.user_code
                                                            WHERE payment.plan_code = '".$planCode."' order by payment.created_at ASC");

        return view('aspirant.accounts.plan.view_two',  ['role' => $ob, 'v' => '4', 'pageName' => 'Paid Users', 'userDetails' => $userDetails, 'planCode' => $planCode]);
    }

    public function downloadPaidUser(Request $request, $planCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = base64_decode($planCode);

        $userDetails  = DB::connection($ob->db)->select("SELECT UR.user_code, 
                                                                UR.user_name, 
                                                                UR.user_mobile, 
                                                                UR.user_email, 
                                                                UR.user_district,
                                                                UR.user_state,
                                                                payment.pack_code,
                                                                payment.register_no, 
                                                                payment.created_at
                                                            FROM user_payment_details as payment
                                                            LEFT JOIN user_details as UR ON UR.user_code = payment.user_code
                                                            WHERE payment.plan_code = '".$planCode."' order by payment.created_at ASC");


        $filename ="AspirantPaidUsers_".Date('Y-m-d').".xls";
        //$contents = "<tr><td>testdata1</td><td>testdata2 </td> <td>testdata2 </td> </tr> \n";
        header('Content-type: application/ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename='.$filename);
        
        //echo $contents;

        $contents = "No \t Code \t Name \t Mobile \t Email \t District \t State \t Pack Code \t Reg No \t Date \t \n";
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
            $contents .= "".$user->pack_code." \t ";
            $contents .= "".$user->register_no." \t ";
            $contents .= "".$user->created_at." \t ";

            $contents .= " \n";

            $j++;
        }

        echo $contents;
        
    }


}