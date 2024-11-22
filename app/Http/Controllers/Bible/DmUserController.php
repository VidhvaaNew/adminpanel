<?php

namespace App\Http\Controllers\bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\PaytmChecksum;



use DB;

use Session;
use Razorpay\Api\Api;


class DmUserController extends Controller
{
	public $version = '9';
	public $pageName = "Find User";
	public $pageType = "Find User";
	private $db = "prayer-db";
	public function __construct()
    {
        $this->middleware('validBible');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	return view('bible.dmarketing.user.view',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => $this->pageType]);
    }

    public function getDetail(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    

    	$userMobile = trim($request->user_mobile);
    	$userPwd    = trim($request->user_pwd);

    	if($userPwd != "2421"){
    		return response()->json(['Status' => false, 'Message' => 'Invalid Password!'], 200);
    	}

    	
    	$userDetail  = DB::connection($this->db)->table('user_details')->where('user_mobile', $userMobile)->first();


    	if(empty($userDetail)){
    		return response()->json(['Status' => false, 'Message' => 'No Data Found..'], 200);
    	}

    	$logDetail =DB::connection($this->db)->table('log_details')->where('user_code', $userDetail->user_code)->where('log_type', 'VERSION')->first();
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

    public function getPlanDetail(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    	

    	$userCode = trim($request->user_code);

    	$query = "SELECT 
					    a.plan_code,
					    b.plan_name,
					    b.plan_start_date,
					    a.plan_registered_date,
					    a.no_of_days,
					    a.plan_expired_date,
					    a.plan_status,
					    c.user_mpin
					FROM
					    prayer_development.user_plan_details AS a
					     LEFT JOIN
						 prayer_development.plan_details AS b ON b.plan_code = a.plan_code
					     LEFT JOIN
						 prayer_development.user_details AS c ON c.user_code = a.user_code
					WHERE
					    a.user_code = '".$userCode."' and a.plan_status = '1' ORDER BY a.plan_status ASC;";

		$userPlans = DB::connection($this->db)->select($query);

		if(empty($userPlans)){
    		return response()->json(['Status' => false, 'Message' => 'No Data Found..'], 200);
    	}

    	$plans = array();
		foreach($userPlans as $paid)
        {
        	array_push($plans, ['pCode'    => $paid->plan_code,
        						'pName'    => $paid->plan_name,
        						'stDate'   => $paid->plan_start_date,
        						'rgDate'   => $paid->plan_registered_date,
        						'noDays'   => $paid->no_of_days,
        						'expDate'  => $paid->plan_expired_date,
        						'plStatus' => $paid->plan_status,
        						'regNo'    => $paid->user_mpin,
        						]);
        }

    	return response()->json(['Status' => true, 'Message' => 'success', 'Data' => $plans], 200);
    }

    public function getPlanResults(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    	

    	$userCode = trim($request->user_code);
    	$planCode = trim($request->plan_code);

    	$query = "SELECT sh_code, exam_date, correct_answer FROM prayer_development.schedule_exam_results where plan_code = '".$planCode."'' and user_code = '".$userCode."'";
		$userPlans = DB::connection($this->db)->select($query);

		if(empty($userPlans)){
    		return response()->json(['Status' => false, 'Message' => 'No Data Found..'], 200);
    	}

    	$plans = array();
		foreach($userPlans as $paid){
        	array_push($plans, ['shCode' => $paid->sh_code, 'exDate'=> $paid->exam_date, 'crAnsw' => $paid->correct_answer ]);
        }

    	return response()->json(['Status' => true, 'Message' => 'success', 'Data' => $plans], 200);
    }
}