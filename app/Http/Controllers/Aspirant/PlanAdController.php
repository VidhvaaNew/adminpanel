<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\Language;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;
use App\Models\Aspirant\Staging\PlanAdDetail;

use DB;
use Session;
use Log;
class PlanAdController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
    }

    public function index(Request $request, $id)
    {
        $ob = GetCommon::getUserDetails($request);

        $id1 = $id;
        $id  = base64_decode($id);
        $planDetails  = DB::connection($ob->db)->table('plan_details')->where('id', $id)->first();
        $planDetails1 = DB::connection($ob->db)->table('plan_details')->get();
        $langDetail   = DB::connection($ob->db)->table('languages')->where('ln_status', '1')->get();

        if(empty($planDetails)) {
            return "No Plan Details Available...";
        }

        $planCode     = $planDetails->plan_code;

        return view('aspirant.plan.adv.entry_one',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Ad Detail', 'planCode' => $planCode,
                                                        'planDetails' => $planDetails1, 'languages' => $langDetail, 'code' => $id1]);      
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode   = trim($request->plan_code);
        $lnCode     = trim($request->ln_code);
        $code       = trim($request->code); //ecrypted id in plan_details
        $planName   = "";
        $planAmount = "";
        $planAd1    = "";
        $planAd2    = "";
        $planAdStatus = false;

        $planDetails  = DB::connection($ob->db)->table('plan_details')->where('plan_code', $planCode)->first();
        $planAdDetail = DB::connection($ob->db)->table('plan_ad_details')->where('plan_code', $planCode)->where('ln_code', $lnCode)->first();

        if(!empty($planDetails))
        {
            $planName   = $planDetails->plan_name;
            $planAmount = $planDetails->plan_amount;
        }

        if(!empty($planAdDetail))
        {
            $planAd1 = $planAdDetail->plan_detail;
            $planAd2 = $planAdDetail->plan_image;
            $planAdStatus = true;
        }

        return view('aspirant.plan.adv.entry_two',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Ad Detail', 'planCode' => $planCode,
                                                        'planName' => $planName, 'planAmount' => $planAmount, 'lnCode' => $lnCode,
                                                        'planAd1'  => $planAd1, 'planAd2' => $planAd2,
                                                        'planAdStatus' => $planAdStatus, 'code' => $code]);   


    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode   = trim($request->plan_code);
        $lnCode     = trim($request->ln_code);
        $payDetail  = trim($request->plan_detail);
        $viewDetail = trim($request->plan_image);
        $planAdDetail = DB::connection($ob->db)->table('plan_ad_details')->where('plan_code', $planCode)->where('ln_code', $lnCode)->first();

        if(!empty($planAdDetail))
        {
            $insertStatus = DB::connection($ob->db)->table('plan_ad_details')->where('plan_code', $planCode)->where('ln_code', $lnCode)
                                    ->update(['plan_detail' => $payDetail,
                                                'plan_image' => $viewDetail,
                                                'updated_at' => date('Y-m-d H:i:s')
                                            ]);

            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan Advertisement is updated Successfully......"]);
        }
        else
        {
            $insertStatus = DB::connection($ob->db)->table('plan_ad_details')->insert([   'plan_code'   => $planCode,
                                                'ln_code'     => $lnCode,
                                                'plan_detail' => $payDetail,
                                                'plan_image'  => $viewDetail,
                                                'created_at'  => date('Y-m-d H:i:s'),
                                                'updated_at'  => date('Y-m-d H:i:s')
                                            ]);

            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan Advertisement is created Successfully......"]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Plan Advertisement is not created......"]);
    }


    public function viewIndividual(Request $request, $id)
    {
        $ob = GetCommon::getUserDetails($request);
        $id  = base64_decode($id);
        $planDetails  = DB::connection($ob->db)->table('plan_details')->where('id', $id)->first();
        
        if(empty($planDetails)) {
            return "No Plan Details Available...";
        }

        $planCode       = $planDetails->plan_code;
        $planAdDetail   = DB::connection($ob->db)->table('plan_ad_details')->where('plan_code', $planCode)->get();
        $planExamDetail = DB::connection($ob->db)->table('plan_exam_details')->where('plan_code', $planCode)->first();
        $langDetail     = DB::connection($ob->db)->table('languages')->where('ln_status', '1')->get();

        return view('aspirant.plan.detail.view_indiv',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Detail', 'planCode' => $planCode,
                                                        'planDetail' => $planDetails, 'languages' => $langDetail,
                                                        'planAdDetail' => $planAdDetail, 'planExamDetail' => $planExamDetail
                                                         ]);      
    }


}