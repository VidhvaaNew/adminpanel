<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\SchoolV2\UserDetail;
use App\Models\SchoolV2\UserPaymentDetail;
use App\Models\SchoolV2\UserPlanDetail;
use App\Models\SchoolV2\PlanDetail;

use Session;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TodayUserExport;
use DB;


class UserController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchoolV2');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$fromDate  = Date('Y-m-d')." 00:00:00";
    	$toDate    = Date('Y-m-d')." 23:59:59";
    	$satFrom   = "2022-02-26 00:00:00";
    	$newUsers  = DB::connection($ob->db)->table('user_details')->whereBetween('created_at', [$fromDate, $toDate])->count();
    	$exiUsers  = DB::connection($ob->db)->table('user_details')->whereBetween('otp_verified_at', [$fromDate, $toDate])->count();
    	$exiUsers1 = DB::connection($ob->db)->table('user_details')->whereBetween('otp_verified_at', [$satFrom, $toDate])->count();
    	$overAll   = DB::connection($ob->db)->table('user_details')->count();
        $exiUsers2 = DB::connection($ob->db)->table('user_details')->whereBetween('otp_verified_at', [$fromDate, $toDate])->orderBy('otp_verified_at', 'DESC')->limit(5)->get();

    	return view('newschool.user.dashboard',  ['role' => $ob, 'v' => '2', 'pageName' => 'User',
    													'newUsersCount' => $newUsers, 'exiUsersCount' => $exiUsers, 'exiUsersFrom' => $exiUsers1, 
                                                        'overAll' => $overAll, 'lastUsers' => $exiUsers2]);
    }

    public function getTodayUser(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$fromDate = Date('Y-m-d')." 00:00:00";
    	$toDate   = Date('Y-m-d')." 23:59:59";
    	$userDetails = DB::connection($ob->db)->table('user_details')->whereBetween('created_at', [$fromDate, $toDate])->orderBy('created_at', 'ASC')->get();
    	$userPlans1  = DB::connection($ob->db)->table('user_plan_details')->select('user_code', 'plan_code')->where('plan_status', '1')->get();
    	$planDetail1 = DB::connection($ob->db)->table('plan_details')->select('plan_code', 'plan_name')->get();

    	$userPlan = array();
    	$planDetail = array();

    	foreach($userPlans1 as $up){
    		array_push($userPlan, ['ucode' => $up->user_code, 'pcode' => $up->plan_code]);
    	}

    	foreach($planDetail1 as $up){
    		array_push($planDetail, ['pcode' => $up->plan_code, 'pname' => $up->plan_name]);
    	}
    	

    	return view('newschool.user.today_users',  ['role' => $ob, 'v' => '2', 'pageName' => 'User', 
    															'userDetail' => $userDetails, 'userPlan' => $userPlan, 'planDetail' => $planDetail]);
    }

    public function downloadTodayUser(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$fromDate = Date('Y-m-d')." 00:00:00";
    	$toDate   = Date('Y-m-d')." 23:59:59";
    	$userDetails  = DB::connection($ob->db)->table('user_details')->whereBetween('created_at', [$fromDate, $toDate])->orderBy('created_at', 'ASC')->get();

        $filename ="ClassmateUserList_".Date('Y-m-d').".xls";
		//$contents = "<tr><td>testdata1</td><td>testdata2 </td> <td>testdata2 </td> </tr> \n";
		header('Content-type: application/ms-excel; charset=UTF-8');
		header('Content-Disposition: attachment; filename='.$filename);
		
		//echo $contents;

		$contents = "No \t Code \t Name \t Mobile \t Email \t Type \t Free Reg No \t Date \t \n";
		$j = 1;
		foreach ($userDetails as $user) 
		{

			$contents .= "".$j." \t ";
			$contents .= "".$user->user_code." \t ";
			$contents .= "".$user->user_name." \t ";
			$contents .= "".$user->user_mobile." \t ";
			$contents .= "".$user->user_email." \t ";
			$contents .= "".$user->user_type." \t ";
			$contents .= "".$user->user_reg_no." \t ";
			$contents .= "".$user->created_at." \t ";

			$contents .= " \n";

            $j++;
        }

        echo $contents;
		

    	
    }

    public function downloadToday(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$fromDate = Date('Y-m-d', strtotime("-3 days"))." 00:00:00";
    	$toDate   = Date('Y-m-d')." 23:59:59";
    	$userDetails  = DB::connection($ob->db)->table('user_details')->whereBetween('created_at', [$fromDate, $toDate])->orderBy('created_at', 'ASC')->get();

    	$userData = array();
    	$k = 0;
    	foreach($userDetails as $ur)
    	{
    		$userData[$k++] = [$ur->user_code, $ur->user_name];
    	}

    	

    	$export = new TodayUserExport($userData);

    	return Excel::download($export, 'users.xlsx');
    }


    public function viewDateOne(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	return view('newschool.user.date_one',  ['role' => $ob, 'v' => '2', 'pageName' => 'User']);
    }


    public function viewDateTwo(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$from = trim($request->from_date);
    	$to   = trim($request->to_date);

		$newFrom = date('Y-m-d', strtotime($from));
		$newTo = date('Y-m-d', strtotime($to));

    	$fromDate = $newFrom." 00:00:00";
    	$toDate   = $newTo." 23:59:59";
    	
    	Session::put('fromDate', $fromDate);
    	Session::put('toDate', $toDate);

    	$userDetails  = DB::connection($ob->db)->table('user_details')->whereBetween('created_at', [$fromDate, $toDate])->orderBy('created_at', 'ASC')->get();

    	return view('newschool.user.date_two',  ['role' => $ob, 'v' => '2', 'pageName' => 'User', 'userDetail' => $userDetails]);
    }

    public function downloadDateUser(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$fromDate = Session::get('fromDate');
    	$toDate   = Session::get('toDate');
    	

    	$userDetails  = DB::connection($ob->db)->table('user_details')->whereBetween('created_at', [$fromDate, $toDate])->orderBy('created_at', 'ASC')->get();

        $filename ="AspirantDatewiseUserList_".$fromDate.".xls";
		header('Content-type: application/ms-excel; charset=UTF-8');
		header('Content-Disposition: attachment; filename='.$filename);
		header("Content-Transfer-Encoding: binary "); 
		
		//echo $contents;

		$contents = "No \t Code \t Name \t Mobile \t Email \t Type \t Free Reg No \t Date \t \n";
		$j = 1;
		foreach ($userDetails as $user) 
		{

			$contents .= "".$j." \t ";
			$contents .= "".$user->user_code." \t ";
			$contents .= "".$user->user_name." \t ";
			$contents .= "".$user->user_mobile." \t ";
			$contents .= "".$user->user_email." \t ";
			$contents .= "".$user->user_type." \t ";
			$contents .= "".$user->user_reg_no." \t ";
			$contents .= "".$user->created_at." \t ";

			$contents .= " \n";

            $j++;
        }

        echo $contents;
		

    	
    }

    public function viewDateExistingOne(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	return view('newschool.user.date_exist_one',  ['role' => $ob, 'v' => '2', 'pageName' => 'User']);
    }


    public function viewDateExistTwo(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$from = trim($request->from_date);
    	$to   = trim($request->to_date);

		$newFrom = date('Y-m-d', strtotime($from));
		$newTo = date('Y-m-d', strtotime($to));

    	$fromDate = $newFrom." 00:00:00";
    	$toDate   = $newTo." 23:59:59";
    	

    	Session::put('fromDate', $fromDate);
    	Session::put('toDate', $toDate);

    	$userDetails  =DB::connection($ob->db)->table('user_details')->whereBetween('otp_verified_at', [$fromDate, $toDate])->orderBy('created_at', 'ASC')->get();

    	return view('newschool.user.date_exist_two',  ['role' => $ob, 'v' => '2', 'pageName' => 'User', 'userDetail' => $userDetails]);
    }

    public function downloadDateExistingUser(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$fromDate = Session::get('fromDate');
    	$toDate   = Session::get('toDate');
    	

    	$userDetails  = DB::connection($ob->db)->table('user_details')->whereBetween('otp_verified_at', [$fromDate, $toDate])->orderBy('created_at', 'ASC')->get();

        $filename ="AspirantDatewiseUserList_".$fromDate.".xls";
		header('Content-type: application/ms-excel; charset=UTF-8');
		header('Content-Disposition: attachment; filename='.$filename);
		header("Content-Transfer-Encoding: binary "); 
		
		//echo $contents;

		$contents = "No \t Code \t Name \t Mobile \t Email \t Type \t Free Reg No \t Date \t \n";
		$j = 1;
		foreach ($userDetails as $user) 
		{

			$contents .= "".$j." \t ";
			$contents .= "".$user->user_code." \t ";
			$contents .= "".$user->user_name." \t ";
			$contents .= "".$user->user_mobile." \t ";
			$contents .= "".$user->user_email." \t ";
			$contents .= "".$user->user_type." \t ";
			$contents .= "".$user->user_reg_no." \t ";
			$contents .= "".$user->created_at." \t ";

			$contents .= " \n";

            $j++;
        }

        echo $contents;
		

    	
    }



    public function getLastDaysData(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$dateLast = date('Y-m-d', strtotime('-7 days'));

    	$fromDate = $dateLast." 00:00:00";
    	$toDate   = Date('Y-m-d')." 23:59:59";

    	

    	$newUsers  = DB::connection($ob->db)->table('user_details')->whereBetween('otp_verified_at', [$fromDate, $toDate])->get();
        $newOne    = DB::connection($ob->db)->table('user_details')->whereBetween('created_at', [$fromDate, $toDate])->get();
    	$result    = [];
    	$dates     = [];
    	$arr       = [];
    	$k         = 0;

    	for($i = 9;$i >= 0; $i--)
		{
			$eachDate     = date('Y-m-d', strtotime('-'.$i.' days'));
			$eachFromDate = $eachDate." 00:00:00";
			$eachToDate   = $eachDate." 23:59:59";
			$count        = 0;

			foreach($newUsers as $user)
	    	{
	    		$tempDate = $user->otp_verified_at;

	    		if (strtotime($tempDate) >= strtotime($eachFromDate)  && strtotime($tempDate) <= strtotime($eachToDate) )
	    		{
	    			$count++;
	    		}
	    	}

	    	$result[$k] = $count;
	    	$dates[$k]  = $eachDate;

	    	$k++;
		}

        $k = 0;
        for($i = 9;$i >= 0; $i--)
        {
            $eachDate     = date('Y-m-d', strtotime('-'.$i.' days'));
            $eachFromDate = $eachDate." 00:00:00";
            $eachToDate   = $eachDate." 23:59:59";
            $count        = 0;

            foreach($newOne as $user)
            {
                $tempDate = $user->created_at;

                if (strtotime($tempDate) >= strtotime($eachFromDate)  && strtotime($tempDate) <= strtotime($eachToDate) )
                {
                    $count++;
                }
            }

            $result1[$k] = $count;
           
            $k++;
        }

		$arr[0] = $result;
	    $arr[1] = $dates;
        $arr[2] = $result1;

		return response()->json($arr, 200);
    }

	public function userCouponDetails(Request $request){

		$ob = GetCommon::getUserDetails($request);

    	return view('newschool.userCoupon.view',  ['role' => $ob, 'v' => '8', 'pageName' => 'Plan']);

	}

	public function getDetail(Request $request){

		$ob = GetCommon::getUserDetails($request);
    	$db = "prod-asp-db";

    	$userMobile = trim($request->user_mobile);
    	$userPwd    = trim($request->user_pwd);

    	if($userPwd != "2421"){
    		return response()->json(['Status' => false, 'Message' => 'Invalid Password!'], 200);
    	}

    	$userDetail  = DB::connection($db)->table('user_details')->where('user_mobile', $userMobile)->first();
    	if(empty($userDetail)){
    		return response()->json(['Status' => false, 'Message' => 'No Data Found..'], 200);
    	}

    	$logDetail = DB::connection($db)->table('log_details')->where('user_code', $userDetail->user_code)->where('log_type', 'VERSION')->first();
    	$logData   = "";

    	if(!empty($logDetail)){
    		$logData   = $logDetail->log_data;
    	}

    	$data = array();
    	$data['code']   = $userDetail->user_code;
    	$data['name']   = $userDetail->user_name;
    	$data['mobile'] = $userDetail->user_mobile;
    	$data['email']  = $userDetail->user_email;
    	$data['dist']   = $userDetail->user_district;
    	$data['state']  = $userDetail->user_state;
    	$data['type']   = $userDetail->user_type;
    	$data['otp']    = $userDetail->user_otp;
    	$data['mpin']   = $userDetail->user_mpin;
    	$data['ver']    = $logData;

    	return response()->json(['Status' => true, 'Message' => 'success', 'Data' => $data], 200);

	}

}