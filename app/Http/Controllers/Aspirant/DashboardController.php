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

    	$curPlan   = 'PLA202503D116';
    	$whatSlug  = 'Hello! Can I get more info on Current Affairs Quiz?';
    	$startDate = '2025-03-11 21:00:00';

    	$appDownloadUsers = DB::connection($ob->db)->table('admin_development.user_details')->where('created_at', '>=', $startDate)->select('user_code', 'user_mobile', 'user_type', 'created_at')->get();
    	$planSubsUsers    = DB::connection($ob->db)->table('admin_development.user_plan_details')->where('plan_code', $curPlan)->where('plan_status', '1')
    																									->select('user_code', 'plan_registered_date')->get();
        $planDetail       = DB::connection($ob->db)->table('plan_details')->select('plan_code', 'plan_name', 'sub_title')->where('plan_status', '2')
        																								->where('plan_subscribe_date', '>=', date('Y-m-d H:i:s'))->get();

    	$appDownloadUsers = json_decode(json_encode($appDownloadUsers), true);
    	$planSubsUsers = json_decode(json_encode($planSubsUsers), true);

    	$cOneValue = count($planSubsUsers);		// Total Subscribed Users
    	$cOnetitle = "Subscription";

    	$cTwoValue = EnquiryDetail::where('plan_code', $curPlan)->where('user_email', '!=', 'testuser@vidhvaa.com')->count();
    	$cTwotitle = "Enquiry";					// Total Enquired Users

    	$fromDate1 = Date('Y-m-d')." 00:00:00";
    	$toDate1   = Date('Y-m-d')." 23:59:59";

    	$appTotal   = count($appDownloadUsers);
    	$todayTotal  = 0;
    	$todayPaid   = 0;
    	$overallPaid = 0;
    	if(count($appDownloadUsers) > 0){
    		foreach($appDownloadUsers as $app){
    			$isPaid = false;
    			if($app['user_type'] == "PAID"){
			  		$object = array_column($planSubsUsers, null, 'user_code')[$app['user_code']] ?? false;
			  		if($object != false){
			  			$isPaid = true;
			  		}
			  	}
    			if ((strtotime($app['created_at']) >= strtotime($fromDate1)) && (strtotime($app['created_at']) <= strtotime($toDate1))){
				  	$todayTotal++;
				  	if($isPaid){
				  		$todayPaid++;
				  		$overallPaid++;
				  	}
				}
				else {
					if($isPaid){
				  		$overallPaid++;
				  	}
				}
    		}
    	}

    	$cTeeValue = $todayPaid ."/". $todayTotal;
    	$cTeetitle = "Today-Dwld";							//Today App Download and Today Current Plan Paid


    	$whatsUsers = DB::connection($this->chtdb)->table('vidhvaa_chat.message_details')
    													->select('from_user_mobile', 'created_at')->where('msg_data', 'like', "%".$whatSlug."%")
    													->where('created_at', '>=', $startDate)->get();
    	$messageCount = count($whatsUsers);
    	$todayWhatsUsers = 0;
    	$whatTodayPaid   = 0;
    	$wholeAppDown    = 0;
    	$wholeAppPaid    = 0;
    	if(count($whatsUsers) > 0){
    		foreach($whatsUsers as $app){
    			//For Today
    			if ((strtotime($app->created_at) >= strtotime($fromDate1)) && (strtotime($app->created_at) <= strtotime($toDate1))){
				  	$todayWhatsUsers++;

				  	$object1 = array_column($appDownloadUsers, null, 'user_mobile')[$app->from_user_mobile] ?? false;
				  	if($object1 != false){
			  			$object2 = array_column($planSubsUsers, null, 'user_code')[$object1['user_code']] ?? false;
					  		if($object2 != false){
					  			$whatTodayPaid++;
					  		}
			  		}
				}

				//From Starting Day
				$object3 = array_column($appDownloadUsers, null, 'user_mobile')[$app->from_user_mobile] ?? false;
			  	if($object3 != false){
			  		$wholeAppDown++;
		  			$object4 = array_column($planSubsUsers, null, 'user_code')[$object3['user_code']] ?? false;
				  		if($object4 != false){
				  			$wholeAppPaid++;
				  		}
		  		}

    		}
    	}


    	//Whatsapp
    	$whatEnq = "<tr><th>Total</th><th>App Download</th><th>Subscribed</th</tr>";
		$whatEnq .= "<tr><th>".$messageCount."</th><th>".$wholeAppDown."</th><th>".$wholeAppPaid."</th</tr>";

    	$cForValue = 0;
    	$cFortitle = "PENDING";							//Dummy Content not in use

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

    	
    	/*$overCoupon  = DB::connection($ob->db)->table('user_referal_transactions')->where('amount_earned' ,"!=","0")->count();
    	$todayCoupon = DB::connection($ob->db)->table('user_referal_transactions')->where('amount_earned' ,"!=","0")
    												->whereBetween('updated_at', [date('Y-m-d') ." 00:00:00", date('Y-m-d') ." 23:59:59"])->count();*/

    	$overCoupon  = 0;
    	$todayCoupon = 0;

    	$query = "SELECT 
					    a.plan_code, a.plan_name, a.sub_title,
					    IF(b.exam_date = '".date('Y-m-d')."', concat('online-', b.exam_time,'-', b.online_exam_code),
							IF(c.exam_date = '".date('Y-m-d')."', concat('schedule-', c.exam_time,'-', c.schedule_exam_code),
								IF(d.exam_date = '".date('Y-m-d')."', concat('model -', d.exam_time, '-', d.model_exam_code), '-') ) ) as exam_code
					FROM
					    admin_development.plan_details as a
					    left join admin_development.plan_online_exams as b on b.plan_code = a.plan_code
					    left join admin_development.plan_schedule_exams as c on c.plan_code = a.plan_code
					    left join admin_development.plan_model_exams as d on d.plan_code = a.plan_code
					WHERE
					    plan_status = '2' and (b.exam_date = '".date('Y-m-d')."' OR c.exam_date = '".date('Y-m-d')."' OR d.exam_date = '".date('Y-m-d')."') ";

		$todayExams = DB::connection($ob->db)->select($query);
		$examDetail = array();
		if(count($todayExams) > 0)
		{
			foreach($todayExams as $exam){
				$exp = explode('-', $exam->exam_code);
				array_push($examDetail, ['pl' => $exp[0]."-".$exam->plan_code ."-". $exam->plan_name ."-". $exam->sub_title, 
										 'dt' => $exp[1], 'ec' => (sizeof($exp) > 2) ? $exp[2] : ""]);
			}
		}

		$missonWhatEnq  = $this->missionWhatsappEnq($ob->db);
		$upscWhatEnq    = $this->upscWhatsappEnq($ob->db);
		$appDemoWritten = $this->appDemoExamWritten($ob->db);
		$caDemoEnquiry  = $this->caDemoEnquiries($ob->db);

		$appTotal = count($appDownloadUsers);
		$notPaid  = floatval($appTotal) - floatval($overallPaid);
		$appEnq   = "<tr><th>Total</th><th>Subscribed</th><th>Not</th</tr>";
		$appEnq  .= "<tr><th>".$appTotal."</th><th>".$overallPaid."</th><th>".$notPaid."</th</tr>";


		/*$appPaid = DB::connection($ob->db)->select("select 
														count(case when user_type='PAID' then 1 end)  as 'PAID',
														count(case when user_type='GUEST' then 0  end)  as 'GUEST'
														from admin_development.user_details where created_at >= '".$startDate."';");

		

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
		//$appEnq  = "";

    	return response()->json(['Status' => true, 'Message' => 'success', 'Data' => $resultArray, 
    												'cOneValue' => $cOneValue, 'cOneTitle' => $cOnetitle,
    												'cTwoValue' => $cTwoValue, 'cTwoTitle' => $cTwotitle,
    												'cTeeValue' => $cTeeValue, 'messageCount' => $todayWhatsUsers, 'cTeeTitle' => $cTeetitle, 'todayWhatsUsers' => $whatTodayPaid,
    												'cForValue' => $cForValue, 'cForTitle' => $cFortitle,
    												'planName' => 'TNPSC MISSION 2025 (FULL Package)', 'overCoupon' => $overCoupon, 
    												'todayCoupon' => $todayCoupon, 'examDetail' => $examDetail, 'whatEnq' => $whatEnq, 'appEnq' => $appEnq, 
    												'demoEnq' => $demoEnq, 'missionWhatEnq' => $missonWhatEnq, 'appDemoWritten' => $appDemoWritten, 
    												'upscWhatEnq' => $upscWhatEnq, 'caDemoEnquiry' => $caDemoEnquiry
    												 ], 200);
    }

    public function getLastMsgDetail(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $msgDetail = DB::connection($this->chtdb)->table('message_details')->select('from_user_name', 'from_user_mobile', 'msg_type', 'msg_img_id', 'msg_data','created_at')
                                                                    ->where('to_user_mobile', '9384093936')
                                                                    ->where('app_type', '1')
                                                                    ->where('msg_type', '!=', 'interactive')
                                                                    ->orderBy('id', 'DESC')->limit(16)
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

		$whatEnq = "<tr><th>Total</th><th>App Download</th><th>Subscribed</th</tr>";
		$whatEnq .= "<tr><th>".$messageCount."</th><th>".$appTotal."</th><th>".$appSubs[0]->sub_total."</th</tr>";

		return $whatEnq;
    }

    public function upscWhatsappEnq($db)
    {

    	$whatsUsers = DB::connection($this->chtdb)->table('vidhvaa_chat.message_details')
    											->select('from_user_mobile')
    											->where('msg_data', 'Hello! Can I get more info on UPSC Exam?')
    											->where('created_at', '>=', '2025-03-14 21:00:00')
    											->get();

    	$messageCount = count($whatsUsers);

    	$todayExams = DB::connection($db)->select("SELECT count(*) as app_total from admin_development.user_details where user_mobile in 
														( SELECT from_user_mobile FROM vidhvaa_chat.message_details where app_type = '1' and
														 msg_data = 'Hello! Can I get more info on UPSC Exam?' AND created_at >= '2025-03-14 21:00:00');");

		$appTotal = $todayExams[0]->app_total;

		$appSubs = DB::connection($db)->select("SELECT 
											    count(b.user_mobile) as sub_total
											FROM
											    admin_development.user_plan_details as a
											    left join admin_development.user_details as b on b.user_code = a.user_code
											WHERE
											    a.plan_code = 'PLA202503D116' and
											    b.user_mobile in (SELECT from_user_mobile FROM vidhvaa_chat.message_details where app_type = '1' and 
											    	msg_data = 'Hello! Can I get more info on UPSC Exam?' AND created_at >= '2025-03-14 21:00:00')");

		$whatEnq = "<tr><th>Total</th><th>App Download</th><th>Subscribed</th</tr>";
		$whatEnq .= "<tr><th>".$messageCount."</th><th>".$appTotal."</th><th>".$appSubs[0]->sub_total."</th</tr>";
		

		return $whatEnq;
    }

    public function caDemoEnquiries($db)
    {

    	$whatsUsers = DB::connection($this->chtdb)->table('vidhvaa_chat.message_details')
    											->select('from_user_mobile')
    											->where('msg_data', 'Hello! Can I get more info on the Demo Exam?')
    											->where('created_at', '>=', '2025-03-14 21:00:00')
    											->get();

    	$messageCount = count($whatsUsers);

    	$todayExams = DB::connection($db)->select("SELECT count(*) as app_total from admin_development.user_details where user_mobile in 
														( SELECT from_user_mobile FROM vidhvaa_chat.message_details where app_type = '1' and
														 msg_data = 'Hello! Can I get more info on the Demo Exam?' AND created_at >= '2025-03-14 21:00:00');");

		$appTotal = $todayExams[0]->app_total;

		$appSubs = DB::connection($db)->select("SELECT 
											    count(b.user_mobile) as sub_total
											FROM
											    admin_development.user_plan_details as a
											    left join admin_development.user_details as b on b.user_code = a.user_code
											WHERE
											    a.plan_code = 'PLA202503D116' and
											    b.user_mobile in (SELECT from_user_mobile FROM vidhvaa_chat.message_details where app_type = '1' and 
											    	msg_data = 'Hello! Can I get more info on the Demo Exam?' AND created_at >= '2025-03-14 21:00:00')");

		$whatEnq = "<tr><th>Total</th><th>App Download</th><th>Subscribed</th</tr>";
		$whatEnq .= "<tr><th>".$messageCount."</th><th>".$appTotal."</th><th>".$appSubs[0]->sub_total."</th</tr>";
		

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
    	$overallWritten  = DB::connection($db)->select("select user_code from admin_development.model_exam_results where plan_code = 'PLA202503D117' 
    													GROUP BY user_code");
		$todayWritten  = DB::connection($db)->select("select user_code from admin_development.model_exam_results where plan_code = 'PLA202503D117' and start_time like '%".$today."%' ");
		//$todayWritten  = 0;

		$todayNewUsers  = DB::connection($db)->select("SELECT * FROM admin_development.user_details where user_type = 'PAID'
															and  (created_at between '".$todaFrom."' AND '".$todayTo."') and user_code in 
															(select user_code from admin_development.model_exam_results where plan_code = 'PLA202503D117'
															 and start_time like '%".$today."%');");

		$whatEnq = "<tr><th>Total</th><th>Today</th><th>New Users</th</tr>";
		$whatEnq .= "<tr><th>".count($overallWritten)."</th><th>".count($todayWritten)."</th><th>".count($todayNewUsers)."</th</tr>";

		return $whatEnq;
    }

    public function getLastDaysData(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$dateLast   = date('Y-m-d', strtotime('-9 days'));
    	$fromDate   = $dateLast." 00:00:00";
    	$toDate     = Date('Y-m-d')." 23:59:59";
    	$userDetail = DB::connection($ob->db)->table('user_details')->whereBetween('created_at', [$fromDate, $toDate])->get();
    	$curPlan    = "PLA202503D116";
        
    	$appDown = [];
    	$appSubs = [];
    	$dates   = [];
    	$k       = 0;
        for($i = 9;$i >= 0; $i--)
        {
            $eachDate     = date('Y-m-d', strtotime('-'.$i.' days'));
            $eachFromDate = $eachDate." 00:00:00";
            $eachToDate   = $eachDate." 23:59:59";
            $count        = 0;

            foreach($userDetail as $user)
            {
                $tempDate = $user->created_at;
             	if (strtotime($tempDate) >= strtotime($eachFromDate)  && strtotime($tempDate) <= strtotime($eachToDate) ) {
                    $count++;
                }
            }
            $appDown[$k] = $count;
            $dates[$k]   = $eachDate;
            $k++;
        }

        $userSubDetail = DB::connection($ob->db)->select("SELECT 
															    SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = CURDATE()) AS day_1,
															    SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = DATE_FORMAT(CURDATE() - INTERVAL 1 DAY, '%Y-%m-%d')) AS day_2,
																SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = DATE_FORMAT(CURDATE() - INTERVAL 2 DAY, '%Y-%m-%d')) AS day_3,
															    SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = DATE_FORMAT(CURDATE() - INTERVAL 3 DAY, '%Y-%m-%d')) AS day_4,
															    SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = DATE_FORMAT(CURDATE() - INTERVAL 4 DAY, '%Y-%m-%d')) AS day_5,
															    SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = DATE_FORMAT(CURDATE() - INTERVAL 5 DAY, '%Y-%m-%d')) AS day_6,
															    SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = DATE_FORMAT(CURDATE() - INTERVAL 6 DAY, '%Y-%m-%d')) AS day_7,
															    SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = DATE_FORMAT(CURDATE() - INTERVAL 7 DAY, '%Y-%m-%d')) AS day_8,
															    SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = DATE_FORMAT(CURDATE() - INTERVAL 8 DAY, '%Y-%m-%d')) AS day_9,
															    SUM(DATE_FORMAT(created_at, '%Y-%m-%d') = DATE_FORMAT(CURDATE() - INTERVAL 9 DAY, '%Y-%m-%d')) AS day_10
															FROM
															    admin_development.user_plan_details
															WHERE
															    plan_code = '".$curPlan."'");

        for($i=0; $i <= 9; $i++){
        	$appSubs[$i] = "";
        }
    	if(count($userSubDetail) > 0){
			$appSubs[9] = ($userSubDetail[0]->day_1 != "") ? $userSubDetail[0]->day_1 : "0";
			$appSubs[8] = ($userSubDetail[0]->day_2 != "") ? $userSubDetail[0]->day_2 : "0";
			$appSubs[7] = ($userSubDetail[0]->day_3 != "") ? $userSubDetail[0]->day_3 : "0";
			$appSubs[6] = ($userSubDetail[0]->day_4 != "") ? $userSubDetail[0]->day_4 : "0";
			$appSubs[5] = ($userSubDetail[0]->day_5 != "") ? $userSubDetail[0]->day_5 : "0";
			$appSubs[4] = ($userSubDetail[0]->day_6 != "") ? $userSubDetail[0]->day_6 : "0";
			$appSubs[3] = ($userSubDetail[0]->day_7 != "") ? $userSubDetail[0]->day_7 : "0";
			$appSubs[2] = ($userSubDetail[0]->day_8 != "") ? $userSubDetail[0]->day_8 : "0";
			$appSubs[1] = ($userSubDetail[0]->day_9 != "") ? $userSubDetail[0]->day_9 : "0";
			$appSubs[0] = ($userSubDetail[0]->day_10 != "") ? $userSubDetail[0]->day_10 : "0";
		}

		$arr[0] = $appSubs;
	    $arr[1] = $dates;
        $arr[2] = $appDown;

		return response()->json($arr, 200);
    }
}