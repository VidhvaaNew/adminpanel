<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class DashboardController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('validSchoolV2');
    }


    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    	
    	return view('newschool.dashboard.index',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Dashboard']);
    }

     public function getTodaySubscription(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $board = trim($request->board);
        $boardName = "-";

        $boardDetail = DB::connection($ob->db)->table('exam_categories')->where('ct_code', $board)->first();
        if(!empty($boardDetail)){
            $boardName = $boardDetail->ct_name;
        }

        $planDetail  = DB::connection($ob->db)->select("SELECT 
                                                            b.plan_code, b.plan_name, a.ct_code, a.ex_code, b.plan_amount
                                                        FROM
                                                            classmate_development.plan_exam_details as a
                                                            left join classmate_development.plan_details as b on b.plan_code = a.plan_code
                                                        WHERE
                                                            a.ct_code = '".$board."' and b.online_exam_status = '1' AND b.plan_status = '2';");
        $resultArray = array();
        if(count($planDetail) > 0) {
            foreach($planDetail as $plan) {
                $plCode  = $plan->plan_code;
                $plName  = $plan->plan_name;
                $plAmnt  = $plan->plan_amount;
                $plCount = DB::connection($ob->db)->table('user_plan_details')->where('plan_code', $plCode)->where('plan_status', '1')->count();
                array_push($resultArray, ['code' => $plCode, 'name' => $plName, 'amount' => $plAmnt, 'count' => $plCount]);
            }
        }

        return response()->json(['Status' => true, 'Message' => 'success', 'Data' => $resultArray, 'boardCode' => $board, 'boardName' => $boardName ], 200);
    }
}