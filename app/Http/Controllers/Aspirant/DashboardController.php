<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\UserDetail;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\UserPlanDetail;
use App\Models\Aspirant\Staging\UserCompaignDetail;
use App\Models\Mongodb\EnquiryDetail;

use DB;

class DashboardController extends Controller
{
    //
    private $chtdb = "chat-db";
    public function __construct() {
        $this->middleware('validAspirant');
    }

    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    	return view('aspirant.dashboard.index',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Dashboard', 'planName' => 'TNPSC Mission Full Package']);
    }

    public function getTodaySubscription(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$prevDate  = date('Y-m-d', strtotime(Date('Y-m-d'). ' - 1 days'));

    	$fromDate  = $prevDate." 00:00:00";
    	$toDate    = Date('Y-m-d')." 23:59:59";
    	

        $planDetail = DB::connection($ob->db)->table('plan_details')->select('plan_code', 'plan_name', 'sub_title')
                                                ->where('plan_status', '2')->where('plan_subscribe_date', '>=', date('Y-m-d H:i:s'))->get();

    	$userPlans  = DB::connection($ob->db)->table('user_plan_details')->select('user_code', 'plan_code', 'plan_registered_date')
    									->whereBetween('plan_registered_date', [$fromDate, $toDate])->where('plan_status', '1')->get();

    	$curPlan = 'PLA202411D107';

    	$cOneValue = DB::connection($ob->db)->table('user_plan_details')->where('plan_code' ,$curPlan)->where('plan_status', '1')->count();
    	$cOnetitle = "Subscription";

    	$cTwoValue = EnquiryDetail::where('plan_code', $curPlan)->count();
    	$cTwotitle = "Enquiry";

    	$fromDate1 = Date('Y-m-d')." 00:00:00";
    	$toDate1   = Date('Y-m-d')." 23:59:59";

    	$cTeeValue = DB::connection($ob->db)->table('user_details')->whereBetween('created_at', [$fromDate1, $toDate1])
    																->orderBy('created_at', 'ASC')->count();
    	$cTeetitle = "Today-Downloads";

    	$cForValue = DB::connection($ob->db)->table('user_compaign_details')->where('page_type' ,$curPlan)->where('pay_status', 'PENDING')->count();
    	$cFortitle = "PENDING";


    	$lastDate  = date('Y-m-d', strtotime(Date('Y-m-d'). ' - 8 days')) . " 00:00:00";
    	$userPlans1  = DB::connection($ob->db)->table('user_plan_details')->select('plan_registered_date')->where('plan_code', $curPlan)
    									->whereBetween('plan_registered_date', [$lastDate, $toDate])->where('plan_status', '1')->get();




    	$subPlans1   = array();
    	$subPlans2   = array();
		$subPlans3   = array();

    	if(count($userPlans) > 0)
    	{
    		foreach($userPlans as $uplan) 
    		{
    			if (str_contains($uplan->plan_registered_date, $prevDate)) { 
				   array_push($subPlans1, ['ucode' => $uplan->user_code, 'pcode' => $uplan->plan_code]);
				}

				if (str_contains($uplan->plan_registered_date, Date('Y-m-d'))) { 
				   array_push($subPlans2, ['ucode' => $uplan->user_code, 'pcode' => $uplan->plan_code]);
				}

				if (str_contains($uplan->plan_registered_date)) { 
					array_push($subPlans3, ['ucode' => $uplan->user_code, 'pcode' => $uplan->plan_code]);
				 }
    			
    		}
    	}

    	$resultArray = array();
    	foreach($planDetail as $plan)
    	{
    		$plCode = $plan->plan_code;
    		$plName = $plan->plan_name;
    		$sTitle = $plan->sub_title;

    		$plCount1 = 0;
    		$plCount2 = 0;

    		if(array_search($plCode, array_column($subPlans1, 'pcode')) !== FALSE){
    			$plCount1 =  array_count_values(array_column($subPlans1, 'pcode'))[$plCode];
    		}

    		if(array_search($plCode, array_column($subPlans2, 'pcode')) !== FALSE){
    			$plCount2 =  array_count_values(array_column($subPlans2, 'pcode'))[$plCode];
    		}

			if(array_search($plCode, array_column($subPlans3, 'pcode')) !== FALSE){
    			$plCount3 =  array_count_values(array_column($subPlans3, 'pcode'))[$plCode];
    		}

    		$diff = floatval($plCount2) - floatval($plCount1);

    		array_push($resultArray, ['code' => $plCode, 'name' => $plName, 'stitle' => $sTitle, 'tcount' => $plCount2, 'ycount' => $plCount1, 'totcount' => $plCount3]);

    	}

    	//chart Data
    	$n9Date = date('Y-m-d', strtotime(Date('Y-m-d'). ' - 8 days'));
    	$n8Date = date('Y-m-d', strtotime(Date('Y-m-d'). ' - 7 days'));
    	$n7Date = date('Y-m-d', strtotime(Date('Y-m-d'). ' - 6 days'));
    	$n6Date = date('Y-m-d', strtotime(Date('Y-m-d'). ' - 5 days'));
    	$n5Date = date('Y-m-d', strtotime(Date('Y-m-d'). ' - 4 days'));
    	$n4Date = date('Y-m-d', strtotime(Date('Y-m-d'). ' - 3 days'));
    	$n3Date = date('Y-m-d', strtotime(Date('Y-m-d'). ' - 2 days'));
    	$n2Date = date('Y-m-d', strtotime(Date('Y-m-d'). ' - 1 days'));
    	$n1Date = date('Y-m-d');

    	$n9count = 0;
    	$n8count = 0;
    	$n7count = 0;
    	$n6count = 0;
    	$n5count = 0;
    	$n4count = 0;
    	$n3count = 0;
    	$n2count = 0;
    	$n1count = 0;


    	if(count($userPlans1) > 0)
    	{
    		foreach($userPlans1 as $uplan) 
    		{
    			if (str_contains($uplan->plan_registered_date, $n9Date)) { 
				   $n9count++;
				}
				else if (str_contains($uplan->plan_registered_date, $n8Date)) { 
				   $n8count++;
				}
				else if (str_contains($uplan->plan_registered_date, $n7Date)) { 
				   $n7count++;
				}
				else if (str_contains($uplan->plan_registered_date, $n6Date)) { 
				   $n6count++;
				}
				else if (str_contains($uplan->plan_registered_date, $n5Date)) { 
				   $n5count++;
				}
				else if (str_contains($uplan->plan_registered_date, $n4Date)) { 
				   $n4count++;
				}
				else if (str_contains($uplan->plan_registered_date, $n3Date)) { 
				   $n3count++;
				}
				else if (str_contains($uplan->plan_registered_date, $n2Date)) { 
				   $n2count++;
				}
				else if (str_contains($uplan->plan_registered_date, $n1Date)) { 
				   $n1count++;
				}
    			
    		}
    	}


    	$overCoupon  = DB::connection($ob->db)->table('user_referal_transactions')->where('amount_earned' ,"!=","0")->count();
    	$todayCoupon = DB::connection($ob->db)->table('user_referal_transactions')->where('amount_earned' ,"!=","0")
    												->whereBetween('updated_at', [date('Y-m-d') ." 00:00:00", date('Y-m-d') ." 23:59:59"])->count();


    	$query = "SELECT 
					    a.plan_code,
					    b.plan_name,
					    b.sub_title,
					    a.schedule_exam_code,
					    a.exam_date,
					    a.exam_time
					FROM
					    admin_development.plan_schedule_exams as a 
					    left join admin_development.plan_details as b on b.plan_code = a.plan_code
					WHERE
					    exam_date = '".date('Y-m-d')."' ";

		$todayExams = DB::connection($ob->db)->select($query);
		$examDetail = array();
		if(count($todayExams) > 0)
		{
			foreach($todayExams as $exam){
				array_push($examDetail, ['pl' => "schedule-".$exam->plan_code ."-". $exam->plan_name ."-". $exam->sub_title, 
										 'dt' => $exam->exam_date ." ". $exam->exam_time, 'ec' => $exam->schedule_exam_code]);
			}
		}


		$query = "SELECT 
					    a.plan_code,
					    b.plan_name,
					    b.sub_title,
					    a.online_exam_code,
					    a.exam_date,
					    a.exam_time
					FROM
					    admin_development.plan_online_exams as a 
					    left join admin_development.plan_details as b on b.plan_code = a.plan_code
					WHERE
					    exam_date = '".date('Y-m-d')."' ";

		$todayExams1 = DB::connection($ob->db)->select($query);
		if(count($todayExams1) > 0)
		{
			foreach($todayExams1 as $exam){
				array_push($examDetail, ['pl' => "online-".$exam->plan_code ."-". $exam->plan_name ."-". $exam->sub_title, 
										 'dt' => $exam->exam_date ." ". $exam->exam_time, 'ec' => $exam->online_exam_code]);
			}
		}


    	return response()->json(['Status' => true, 'Message' => 'success', 'Data' => $resultArray, 
    												'cOneValue' => $cOneValue, 'cOneTitle' => $cOnetitle,
    												'cTwoValue' => $cTwoValue, 'cTwoTitle' => $cTwotitle,
    												'cTeeValue' => $cTeeValue, 'cTeeTitle' => $cTeetitle,
    												'cForValue' => $cForValue, 'cForTitle' => $cFortitle,
    												'n9' => $n9count, 'n8' => $n8count,  'n7' => $n7count, 'n6' => $n6count,
    												'n5' => $n5count, 'n4' => $n4count,  'n3' => $n3count, 'n2' => $n2count,
    												'n1' => $n1count, 'planName' => 'TNPSC MISSION 2025 (FULL Package)', 'overCoupon' => $overCoupon, 
    												'todayCoupon' => $todayCoupon, 'examDetail' => $examDetail
    												 ], 200);
    }

    public function getLastMsgDetail(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $msgDetail = DB::connection($this->chtdb)->table('message_details')->select('from_user_name', 'from_user_mobile', 'msg_type', 'msg_img_id', 'msg_data','created_at')
                                                                    ->where('to_user_mobile', '9384093936')
                                                                    ->where('app_type', '1')
                                                                    ->orderBy('id', 'DESC')->limit(14)
                                                                    ->get();


        return response()->json(['Status' => true, 'Message' => 'success', 'Data' => $msgDetail], 200);
    }
}