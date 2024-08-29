<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\PaytmChecksum;

use App\Models\Aspirant\Staging\UserDetail;
use App\Models\Aspirant\Staging\UserCompaignDetail;
use App\Models\Aspirant\Staging\UserPlanDetail;
use App\Models\Aspirant\Staging\FreeUserExamDetail;

use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PaymentTransaction;

use DB;

use Session;
use Razorpay\Api\Api;


class DmDailyExamUserController extends Controller
{
	public $version = '9';
	public $pageName = "DM Daily Task Users";
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$userDetails  = DB::connection($ob->db)->select("SELECT a.user_code, b.user_name, b.user_mobile, b.user_email, b.user_district, b.user_state, a.created_at FROM   admin_development.log_details as a
                        LEFT JOIN user_details as b on b.user_code = a.user_code
                        where a.log_data = 'PLA202110D42' and a.log_type = 'DAILY_TASK' order by a.created_at DESC;");

        $totalCount = count($userDetails);

        $oneFromDate = "2022-08-19 00:00:00";
        $oneTwoDate  = "2022-08-19 23:59:00";
        $oneDate     = "2022-08-19";
        $oneCount    = 0;

        $twoFromDate = "2022-08-20 00:00:00";
        $twoTwoDate  = "2022-08-20 23:59:00";
        $twoCount    = 0;
        $twoDate     = "2022-08-20";

        $thrFromDate = "2022-08-22 00:00:00";
        $thrTwoDate  = "2022-08-22 23:59:00";
        $thrCount    = 0;
        $thrDate     = "2022-08-22";

        $fouFromDate = "2022-08-23 00:00:00";
        $fouTwoDate  = "2022-08-23 23:59:00";
        $fouCount    = 0;
        $fouDate     = "2022-08-23";

        $fivFromDate = "2022-08-2 00:00:00";
        $fivTwoDate  = "2022-08-19 23:59:00";
        $fivCount    = 0;
        $fivDate     = "2022-08-19";

        foreach($userDetails as $payment)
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

    	return view('aspirant.dmarketing.exam.view',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                        'userDetails' => $userDetails, 'totalCount' => $totalCount,
                                                        'oneDate' => $oneDate, 
                                                                    'twoDate' => $twoDate, 'thrDate' => $thrDate, 'fouDate' => $fouDate, 
                                                                    'fivDate' => $fivDate,
                                                                    'oneCount' => $oneCount, 'twoCount' => $twoCount, 'thrCount' => $thrCount,
                                                                    'fouCount' => $fouCount, 'fivCount' => $fivCount,
                                        ]);
    }

    public function getDailyUserData(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $dateLast = date('Y-m-d', strtotime('-7 days'));

        $fromDate = $dateLast." 00:00:00";
        $toDate   = Date('Y-m-d')." 23:59:59";

        $newUsers  = DB::connection($ob->db)->select("SELECT user_code, created_at FROM admin_development.log_details where log_data = 'PLA202110D42' and log_type = 'DAILY_TASK' 
                                                        order by created_at DESC;");
        $result    = [];
        $dates     = [];
        $arr       = [];
        $k         = 0;

        for($i = 12;$i >= 0; $i--)
        {
            $eachDate     = date('Y-m-d', strtotime('-'.$i.' days'));
            $eachFromDate = $eachDate." 00:00:00";
            $eachToDate   = $eachDate." 23:59:59";
            $count        = 0;

            foreach($newUsers as $user)
            {
                $tempDate = $user->created_at;

                if (strtotime($tempDate) >= strtotime($eachFromDate)  && strtotime($tempDate) <= strtotime($eachToDate) )
                {
                    $count++;
                }
            }

            $result[$k] = $count;
            $dates[$k]  = $eachDate;

            $k++;
        }

       
        $arr[0] = $result;
        $arr[1] = $dates;

        return response()->json($arr, 200);
    }
}
