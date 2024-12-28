<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;
use App\Models\Aspirant\Staging\PlanScheduleExam;


use App\Models\Aspirant\Staging\LogDetail;
use App\Models\Aspirant\Staging\UserPlanDetail;
use App\Models\Aspirant\Staging\UserPaymentDetail;

use App\Models\Aspirant\Staging\PushNotification;
use App\Models\Aspirant\Staging\UserNotification;

use DB;
use Session;


class TestLiveController extends Controller
{
	public function chechPayment(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$db = "prod-asp-db";

    	$catCode  = trim($request->cat_code);
    	$exCode   = trim($request->ex_code);
    	$userCode = trim($request->user_code);

    	$userPlans = new UserPlanDetail($db);
    	$userPlan  = $userPlans->where('user_code', $userCode)
    							->where('plan_status', '1')
    							->whereRaw("TIMESTAMP(plan_expired_date)  >= ?", date('Y-m-d H:i:s'))
    							->get();

    	$materialFlag = false;

    	if(empty($userPlan)){
    		return response()->json(['Status' => false, 'Message' => 'No Plans Available'], 200);
    	}

    	foreach($userPlan as $plan)
    	{
    		$query = "SELECT   
                        count(a.plan_code) as planCount
                    FROM
                        admin_development.plan_details as a
                        left join plan_exam_details as b on b.plan_code = a.plan_code
                    WHERE
                        a.plan_code = '".$plan->plan_code."' AND 
                        b.ct_code  = '".$catCode."' AND b.ex_code = '".$exCode."' AND
                        a.material_status = '1' AND 
                        TIMESTAMP(a.plan_end_date)  >= '".date('Y-m-d')."' ";
                  

            $planList = DB::connection($db)->select($query);

            if(!empty($planList)) {
            	$materialFlag = (intval($planList[0]->planCount) > 0) ? true : $materialFlag;
            	
            }
    	}

    	return response()->json(['Status' => true, 'Message' => $materialFlag], 200);
    }

    public function checkDaily(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $db = "prod-asp-db";

        $fromDate = date('Y-m-d', strtotime('-20 days'));
        $fromDate = $fromDate . " 00:00:00";

        echo $fromDate . "<br>";

        $logs = new LogDetail($db);
        $logDetail = $logs->select('user_code', 'created_at')->where('log_type', 'DAILY_TASK')->where('created_at', '>=', $fromDate)
                                ->orderBy('user_code', 'ASC')->orderBy('created_at', 'DESC')->get();

        $logArray = array();
        
        foreach($logDetail as $log) {
            array_push($logArray, ['code' => $log->user_code, 'crdate' => Date($log->created_at)]);
        }

        $query = "SELECT   
                        a.user_code,
                        b.user_name,
                        b.user_mobile,
                        b.user_email,
                        b.user_district,
                        b.user_state,
                        a.plan_registered_date
                    FROM
                        admin_development.user_plan_details AS a
                        left join user_details AS b ON b.user_code = a.user_code
                    WHERE
                        a.plan_code = 'PLA202110D42' AND a.plan_status = '1'; ";
                  

        $userPlan = DB::connection($db)->select($query);

        $userplans = new UserPlanDetail($db);
        $userpays  = new UserPaymentDetail($db);

        $i = 1;
        foreach($userPlan as $plan)
        {
            $urCode = $plan->user_code;
            $obj    = array_column($logArray, null, 'code')[$urCode] ?? false;

            if($obj == false){
                //continue;
                if($i <= 30)
                {
                    //$uPlan    = $userplans->where('user_code', $urCode)->where('plan_code', 'PLA202110D42')->first();
                    //$uPayment = $userpays->where('user_code', $urCode)->where('plan_code', 'PLA202110D42')->first();
                     echo $i."--".$urCode."--".$plan->user_name."--".$plan->user_mobile."--";
                    echo $plan->user_email."--".$plan->user_district."--".$plan->user_state."--";
                    echo $plan->plan_registered_date."<br>";

                    /* if you uncomment codes then delete option made
                    $uPlanStatus = $userplans->where('user_code', $urCode)->where('plan_code', 'PLA202110D42')->delete();
                    $uPayStatus  = $userpays->where('user_code', $urCode)->where('plan_code', 'PLA202110D42')->delete();

                    echo "Delete Plan Status :". ($uPlanStatus) ? "SUCCESS" : "FAILURE";
                    echo "<br>";
                    echo "Delete Payment Status :". ($uPayStatus) ? "SUCCESS" : "FAILURE";
                    echo "<br>";*/
                }
               
                $i++;
            }

            
    
        }

    }

    public function checkDailyNotify(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $db = "prod-asp-db";

        $push  = new PushNotification($db);
        $unote = new UserNotification($db);
        $uplan = new UserPlanDetail($db);

        $pushDetail = $push->select('id', 'ny_code')->where('ny_type', 'PLA202110D48')->get();

        $i = 1;
        foreach($pushDetail as $d)
        {
            if($i <= 160)
            {
                $pushId = $d->id;
                $nyCode = $d->ny_code;

                echo $i."---".$pushId."---".$nyCode."---";
                $userNotify = $unote->select('ur_code')->where('ny_code', $nyCode)->first();

                if(!empty($userNotify))
                {
                    $urCode = $userNotify->ur_code;

                    echo $urCode . "<br>";

                    $userPlan = $uplan->where('user_code', $urCode)->where('plan_code', 'PLA202110D48')
                                                        ->where('plan_status', '1')->first();

                    if(empty($userPlan)){
                        echo "No Record-------------<br>";
                        $oneStatus = $unote->where('ur_code', $urCode)->where('ny_code', $nyCode)->delete();
                        $twoStatus = $push->where('id', $pushId)->where('ny_code', $nyCode)->where('ny_type', 'PLA202110D48')->delete();

                        echo "Delete Unote Status :". ($oneStatus) ? "SUCCESS" : "FAILURE";
                        echo "<br>";
                        echo "Delete Push Status :". ($twoStatus) ? "SUCCESS" : "FAILURE";
                        echo "<br>";
                    }
                }


            }
            
            $i++;
        }


    }
}