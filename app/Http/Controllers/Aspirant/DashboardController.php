<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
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
    	return view('aspirant.dashboard.index',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Dashboard', 'planName' => 'State Level Current Affairs Quiz 2025']);
    }

    public function getTodaySubscription(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$prevDate  = date('Y-m-d', strtotime(Date('Y-m-d'). ' - 1 days'));
    	//$prevDate  = date('Y-m-d');

    	$fromDate  = $prevDate." 00:00:00";
    	$toDate    = Date('Y-m-d')." 23:59:59";
    	

        $planDetail = DB::connection($ob->db)->table('plan_details')->select('plan_code', 'plan_name', 'sub_title')
                                                ->where('plan_status', '2')->where('plan_subscribe_date', '>=', date('Y-m-d H:i:s'))->get();

    	$curPlan   = 'PLA202503D116';
    	$whatSlug  = 'Hello! Can I get more info on Current Affairs Quiz?';
    	$startDate = '2025-03-10 14:00:00';

    	$cOneValue = DB::connection($ob->db)->table('user_plan_details')->where('plan_code' ,$curPlan)->where('plan_status', '1')->count();
    	$cOnetitle = "Subscription";

    	$cTwoValue = EnquiryDetail::where('plan_code', $curPlan)->where('user_email', '!=', 'testuser@vidhvaa.com')->count();
    	$cTwotitle = "Enquiry";

    	$fromDate1 = Date('Y-m-d')." 00:00:00";
    	$toDate1   = Date('Y-m-d')." 23:59:59";

    	$todayPaid = DB::connection($ob->db)->select("select 
														count(case when user_type='PAID' then 1 end)  as 'PAID',
														count(case when user_type='GUEST' then 0  end)  as 'GUEST'
														from admin_development.user_details where created_at >= '".Date('Y-m-d')." 00:00:00';");

    	$cTeeValue = $todayPaid[0]->PAID ."/". (floatval($todayPaid[0]->PAID) + floatval($todayPaid[0]->GUEST));

    	
    	$cTeetitle = "Today-Dwld";

    	$whatsUsers = DB::connection($this->chtdb)->table('vidhvaa_chat.message_details')
    											->select('from_user_mobile')
    											->where('msg_data', $whatSlug)
    											->where('created_at', '>=', $startDate)
    											->get();

    	$messageCount = count($whatsUsers);

    	$todayWhatsUsers = DB::connection($this->chtdb)->table('vidhvaa_chat.message_details')
    											->where('msg_data', 'like', "%".$whatSlug."%")
    											->whereBetween('created_at', [$fromDate1, $toDate1])
    											->count();

    	$whatTodayPaid = DB::connection($ob->db)->select("SELECT count(*) as app_total from admin_development.user_details where user_type ='PAID' and user_mobile in 
														( SELECT from_user_mobile FROM vidhvaa_chat.message_details where app_type = '1' and created_at >= '".Date('Y-m-d')." 00:00:00'
															and msg_data = '".$whatSlug."' );");
    	

    	$cForValue = 0;
    	$cFortitle = "PENDING";

    	$resultArray = array();
    	foreach($planDetail as $plan)
    	{
    		$plCode = $plan->plan_code;
    		$plName = $plan->plan_name;
    		$sTitle = $plan->sub_title;

    		$userPlans2  = DB::connection($ob->db)->select("SELECT 
															    SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = '".date('Y-m-d')."') AS today_count,
															    SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = '".$prevDate."') AS yesterday_count,
															    count(DATE_FORMAT(created_at, '%Y-%m-%d')) AS total_count
															FROM
															    admin_development.user_plan_details
															WHERE
															    plan_code = '".$plCode."'");
			$plCount1 = 0;
    		$plCount2 = 0;
    		$plCount3 = 0;
			if(count($userPlans2) > 0){
				$plCount2 = ($userPlans2[0]->today_count != "") ? $userPlans2[0]->today_count : "0";
    			$plCount1 = ($userPlans2[0]->yesterday_count != "") ? $userPlans2[0]->yesterday_count : "0";
    			$plCount3 = ($userPlans2[0]->total_count != "") ? $userPlans2[0]->total_count : "0";

    			if(floatval($plCount2) > 0){
    				$diff = floatval($plCount2) - floatval($plCount1);
    				array_push($resultArray, ['code' => $plCode, 'name' => $plName, 'stitle' => $sTitle, 'tcount' => $plCount2, 'ycount' => $plCount1, 'txcount' => $plCount3]);
    			}

    			
			}

    		

    	}

    	//chartNewData
    	$userSubDetail = DB::connection($ob->db)->select("SELECT 
															    SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = CURDATE()) AS day_1,
															    SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = DATE_FORMAT(CURDATE() - INTERVAL 1 DAY, '%Y-%m-%d')) AS day_2,
																SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = DATE_FORMAT(CURDATE() - INTERVAL 2 DAY, '%Y-%m-%d')) AS day_3,
															    SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = DATE_FORMAT(CURDATE() - INTERVAL 3 DAY, '%Y-%m-%d')) AS day_4,
															    SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = DATE_FORMAT(CURDATE() - INTERVAL 4 DAY, '%Y-%m-%d')) AS day_5,
															    SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = DATE_FORMAT(CURDATE() - INTERVAL 5 DAY, '%Y-%m-%d')) AS day_6,
															    SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = DATE_FORMAT(CURDATE() - INTERVAL 6 DAY, '%Y-%m-%d')) AS day_7,
															    SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = DATE_FORMAT(CURDATE() - INTERVAL 7 DAY, '%Y-%m-%d')) AS day_8,
															    SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = DATE_FORMAT(CURDATE() - INTERVAL 8 DAY, '%Y-%m-%d')) AS day_9
															FROM
															    admin_development.user_plan_details
															WHERE
															    plan_code = '".$curPlan."'");
    	$n9count = 0;
    	$n8count = 0;
    	$n7count = 0;
    	$n6count = 0;
    	$n5count = 0;
    	$n4count = 0;
    	$n3count = 0;
    	$n2count = 0;
    	$n1count = 0;
    	if(count($userSubDetail) > 0){
			$n1count = ($userSubDetail[0]->day_1 != "") ? $userSubDetail[0]->day_1 : "0";
			$n2count = ($userSubDetail[0]->day_2 != "") ? $userSubDetail[0]->day_2 : "0";
			$n3count = ($userSubDetail[0]->day_3 != "") ? $userSubDetail[0]->day_3 : "0";
			$n4count = ($userSubDetail[0]->day_4 != "") ? $userSubDetail[0]->day_4 : "0";
			$n5count = ($userSubDetail[0]->day_5 != "") ? $userSubDetail[0]->day_5 : "0";
			$n6count = ($userSubDetail[0]->day_6 != "") ? $userSubDetail[0]->day_6 : "0";
			$n7count = ($userSubDetail[0]->day_7 != "") ? $userSubDetail[0]->day_7 : "0";
			$n8count = ($userSubDetail[0]->day_8 != "") ? $userSubDetail[0]->day_8 : "0";
			$n9count = ($userSubDetail[0]->day_9 != "") ? $userSubDetail[0]->day_9 : "0";
		}

    	/*$overCoupon  = DB::connection($ob->db)->table('user_referal_transactions')->where('amount_earned' ,"!=","0")->count();
    	$todayCoupon = DB::connection($ob->db)->table('user_referal_transactions')->where('amount_earned' ,"!=","0")
    												->whereBetween('updated_at', [date('Y-m-d') ." 00:00:00", date('Y-m-d') ." 23:59:59"])->count();*/

    	$overCoupon  = 0;
    	$todayCoupon = 0;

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

		$query = "SELECT 
					    a.plan_code,
					    b.plan_name,
					    b.sub_title,
					    a.model_exam_code,
					    a.exam_date,
					    a.exam_time
					FROM
					    admin_development.plan_model_exams as a 
					    left join admin_development.plan_details as b on b.plan_code = a.plan_code
					WHERE
					    exam_date = '".date('Y-m-d')."' ";

		$todayExams2 = DB::connection($ob->db)->select($query);
		if(count($todayExams2) > 0)
		{
			foreach($todayExams2 as $exam){
				array_push($examDetail, ['pl' => "model-".$exam->plan_code ."-". $exam->plan_name ."-". $exam->sub_title, 
										 'dt' => $exam->exam_date ." ". $exam->exam_time, 'ec' => $exam->model_exam_code]);
			}
		}

		//Whatsapp
		$todayExams = DB::connection($ob->db)->select("SELECT count(*) as app_total from admin_development.user_details where user_mobile in 
														( SELECT from_user_mobile FROM vidhvaa_chat.message_details where app_type = '1' and
														 msg_data = '".$whatSlug."' AND created_at >= '".$startDate."');");

		$appTotal = $todayExams[0]->app_total;

		$appSubs = DB::connection($ob->db)->select("SELECT 
											    count(b.user_mobile) as sub_total
											FROM
											    admin_development.user_plan_details as a
											    left join admin_development.user_details as b on b.user_code = a.user_code
											WHERE
											    a.plan_code = '".$curPlan."' and
											    b.user_mobile in (SELECT from_user_mobile FROM vidhvaa_chat.message_details where app_type = '1' and 
											    	msg_data = '".$whatSlug."' AND created_at >= '".$startDate."')");

		$whatEnq = "<tr><th>Total</th><td>" . $messageCount."</td></tr>";
		$whatEnq .= "<tr><th>App Download</th><td>" . $appTotal."</td></tr>";
		$whatEnq .= "<tr><th>Subscribed</th><td>" . $appSubs[0]->sub_total."</td></tr>";

		$missonWhatEnq  = $this->missionWhatsappEnq($ob->db);
		$appDemoWritten = $this->appDemoExamWritten($ob->db);

		/*$appPaid = DB::connection($ob->db)->select("select 
														count(case when user_type='PAID' then 1 end)  as 'PAID',
														count(case when user_type='GUEST' then 0  end)  as 'GUEST'
														from admin_development.user_details where created_at >= '2025-02-12 19:00:00';");

		$appTotal = floatval($appPaid[0]->PAID) + floatval($appPaid[0]->GUEST);

		$appEnq = "<tr><th>Total</th><td>" . $appTotal."</td></tr>";
		$appEnq .= "<tr><th>Subscribed</th><td>" . $appPaid[0]->PAID."</td></tr>";
		$appEnq .= "<tr><th>Not Subscribed</th><td>" . $appPaid[0]->GUEST."</td></tr>";


		$examWrittenUsers  = DB::connection($ob->db)->select("SELECT 
                                                                    IF(b.user_code is not null, b.user_code, '-') as user_code, a.user_mobile,  a.user_grade as user_mark,  a.user_dept as time_taken
                                                                FROM
                                                                    admin_development.user_compaign_details as a 
                                                                    left join admin_development.user_details as b on b.user_mobile = a.user_mobile
                                                                WHERE
                                                                    a.page_type = 'WOMENS_DAY'
                                                                ORDER BY CAST(a.user_grade AS UNSIGNED) DESC , CAST(a.user_dept AS SIGNED) ASC;;");

		$paidUsers = DB::connection($ob->db)->table('user_plan_details')->select('user_code', 'amount', 'plan_registered_date')->where('plan_code', "PLA202502D115")->get();*/



		/*$paidUsers1 = json_decode(json_encode($paidUsers), true);
        $paidTotal  = 0;
        $writTotal  = count($examWrittenUsers);
        foreach($examWrittenUsers as $user){
          if($user->user_code != "-")
          {
              $object = array_column($paidUsers1, null, 'user_code')[$user->user_code] ?? false;
              if($object != false){
                  $paidTotal++;
              }
          }
        }

        $demoTopper = "";
        if(count($examWrittenUsers) > 3){
        	$user3 = $examWrittenUsers[0];
        	$user4 = $examWrittenUsers[1];
        	$user5 = $examWrittenUsers[2];
        	$demoTopper = $user3->user_mobile."-".$user3->user_mark. " Mark-".number_format((float)$user3->time_taken, 4, '.', '') ." Secs<br>";
        	$demoTopper .= $user4->user_mobile."-".$user4->user_mark. " Mark-".number_format((float)$user4->time_taken, 4, '.', '') ." Secs<br>";
        	$demoTopper .= $user5->user_mobile."-".$user5->user_mark. " Mark-".number_format((float)$user5->time_taken, 4, '.', '')  ." Secs";
        }

        $demoEnq = "<tr><th>Total</th><td>" . $writTotal."</td></tr>";
		$demoEnq .= "<tr><th>Subscribed</th><td>" . $paidTotal."</td></tr>";
		$demoEnq .= "<tr><th>Top 3 Users</th><td>" . $demoTopper."</td></tr>";;*/

		$demoEnq = "";
		$appEnq  = "";

    	return response()->json(['Status' => true, 'Message' => 'success', 'Data' => $resultArray, 
    												'cOneValue' => $cOneValue, 'cOneTitle' => $cOnetitle,
    												'cTwoValue' => $cTwoValue, 'cTwoTitle' => $cTwotitle,
    												'cTeeValue' => $cTeeValue, 'messageCount' => $todayWhatsUsers, 'cTeeTitle' => $cTeetitle, 'todayWhatsUsers' => $whatTodayPaid[0]->app_total,
    												'cForValue' => $cForValue, 'cForTitle' => $cFortitle,
    												'n9' => $n9count, 'n8' => $n8count,  'n7' => $n7count, 'n6' => $n6count,
    												'n5' => $n5count, 'n4' => $n4count,  'n3' => $n3count, 'n2' => $n2count,
    												'n1' => $n1count, 'planName' => 'TNPSC MISSION 2025 (FULL Package)', 'overCoupon' => $overCoupon, 
    												'todayCoupon' => $todayCoupon, 'examDetail' => $examDetail, 'whatEnq' => $whatEnq, 'appEnq' => $appEnq, 
    												'demoEnq' => $demoEnq, 'missionWhatEnq' => $missonWhatEnq, 'appDemoWritten' => $appDemoWritten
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

    public function missionWhatsappEnq($db)
    {

    	$whatsUsers = DB::connection($this->chtdb)->table('vidhvaa_chat.message_details')
    											->select('from_user_mobile')
    											->where('msg_data', 'Hello! Can I get more info on TNPSC Mission 2025?')
    											->where('created_at', '>=', '2025-03-10 14:00:00')
    											->get();

    	$messageCount = count($whatsUsers);

    	$todayExams = DB::connection($db)->select("SELECT count(*) as app_total from admin_development.user_details where user_mobile in 
														( SELECT from_user_mobile FROM vidhvaa_chat.message_details where app_type = '1' and
														 msg_data = 'Hello! Can I get more info on TNPSC Mission 2025?' AND created_at >= '2025-03-10 14:00:00');");

		$appTotal = $todayExams[0]->app_total;

		$appSubs = DB::connection($db)->select("SELECT 
											    count(b.user_mobile) as sub_total
											FROM
											    admin_development.user_plan_details as a
											    left join admin_development.user_details as b on b.user_code = a.user_code
											WHERE
											    a.plan_code = 'PLA202411D107' and
											    b.user_mobile in (SELECT from_user_mobile FROM vidhvaa_chat.message_details where app_type = '1' and 
											    	msg_data = 'Hello! Can I get more info on TNPSC Mission 2025?' AND created_at >= '2025-03-10 14:00:00')");

		$whatEnq = "<tr><th>Total</th><td>" . $messageCount."</td></tr>";
		$whatEnq .= "<tr><th>App Download</th><td>" . $appTotal."</td></tr>";
		$whatEnq .= "<tr><th>Subscribed</th><td>" . $appSubs[0]->sub_total."</td></tr>";

		return $whatEnq;
    }


    public function appDemoExamWritten($db)
    {
    	$today    = date('Y-m-d');
    	$todaFrom = date('Y-m-d', strtotime($today . ' - 1 days')) . " 19:00:01";
    	$todayTo  = $today . " 18:58:00";

    	//$today    = "2025-03-12";
    	//$todaFrom = "2025-03-12 00:00:00";
    	//$todayTo  = "2025-03-12 18:58:00";
    	$overallWritten  = DB::connection($db)->select("select user_code from admin_development.model_exam_results where plan_code = 'PLA202503D117'");
		$todayWritten  = DB::connection($db)->select("select user_code from admin_development.model_exam_results where plan_code = 'PLA202503D117' and start_time like '%".$today."%' ");
		//$todayWritten  = 0;

		$todayNewUsers  = DB::connection($db)->select("SELECT * FROM admin_development.user_details where user_type = 'PAID'
															and  (created_at between '".$todaFrom."' AND '".$todayTo."') and user_code in 
															(select user_code from admin_development.model_exam_results where plan_code = 'PLA202503D117'
															 and start_time like '%".$today."%');");


		$whatEnq = "<tr><th>Total Written</th><td>" . count($overallWritten)."</td></tr>";
		$whatEnq .= "<tr><th>Today Written</th><td>" . count($todayWritten)."</td></tr>";
		$whatEnq .= "<tr><th>Today New Users</th><td>" . count($todayNewUsers)."</td></tr>";

		return $whatEnq;
    }
}