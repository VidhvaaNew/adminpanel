<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\PaytmChecksum;
use App\Libraries\ImageUpload;
use App\Models\Aspirant\Staging\UserDetail;
use App\Models\Aspirant\Staging\LogDetail;
use App\Models\Aspirant\Staging\UserCompaignDetail;
use App\Models\Aspirant\Staging\UserPlanDetail;


use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PaymentTransaction;

use DB;

use Session;
use Razorpay\Api\Api;


class DmUserController extends Controller
{
	public $version = '9';
	public $pageName = "Find User";
	public $pageType = "Find User";
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING,SUPPORT,TELECALLING');
    }

    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	return view('aspirant.dmarketing.user.view',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => $this->pageType]);
    }

    public function getDetail(Request $request)
    {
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

		$couponDetail  = DB::connection($db)->table('coupon_details')->where('user_code', $userDetail->user_code)->select('coupon_code')->first();

    

    	$logDetail = DB::connection($db)->table('log_details')->where('user_code', $userDetail->user_code)->where('log_type', 'VERSION')->first();
    	$logData   = "-";

    	if(!empty($logDetail)){
    		$logData   = $logDetail->log_data;
    	}

		$couponCode = "";

		if($couponDetail != null){
			$couponCode = $couponDetail->coupon_code;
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
		$data['couponCode']   = $couponCode;
    	$data['ver']    = $logData;

    	return response()->json(['Status' => true, 'Message' => 'success', 'Data' => $data], 200);
    }

    public function getPlanDetail(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    	$db = "prod-asp-db";

    	$userCode = trim($request->user_code);

    	$query = "SELECT 
					    a.plan_code,
					    b.plan_name,
					    b.plan_start_date,
					    a.plan_registered_date,
					    a.no_of_days,
					    a.plan_expired_date,
					    a.plan_status,
					    c.register_no
					FROM
					    admin_development.user_plan_details AS a
					     LEFT JOIN
					    admin_development.plan_details AS b ON b.plan_code = a.plan_code
					     LEFT JOIN
					    admin_development.user_payment_details AS c ON c.pack_code = a.pack_code
					WHERE
					    a.user_code = '".$userCode."' ORDER BY a.plan_status ASC;";

		$userPlans = DB::connection($db)->select($query);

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
        						'regNo'    => $paid->register_no,
        						]);
        }

    	 $checkSchExam = DB::connection($db)->table('schedule_exam_results')
    	    				   ->where('user_code', $userCode)
    	    				   ->where('plan_code', '=', 'PLA202409D94')
    	    				   ->orderBy('id', 'ASC')
    	    				   ->get();
    	    	// dd($checkSchExam);
    	        $result = array();
    	        foreach ($checkSchExam as $exam) {
    	 			array_push($result,['examDate'      => $exam->exam_date,
    	 								'correctAnswer' => $exam->correct_answer,
    	 								'wrongAnswer'   => $exam->wrong_answer,
    	 								'notAnswer'     => $exam->not_answer,
    	 								'timeTaken'     => $exam->time_taken,

    	 			]);
    	        }
    	        // dd($result);
    	        $getCurrentDate = date('Y-m-d');
    	        $query1    = DB::connection($db)->table('log_details')
    	    				->where('user_code', $userCode)
    	    				->where('created_at', '>=', $getCurrentDate)
    	    				->orderBy('id', 'ASC')
    	    				->get();

    			if(empty($query1)){
    	    		return response()->json(['Status' => false, 'Message' => 'No Data Found..'], 200);
    	    	}

    			$log = array();
    	        foreach($query1 as $detail)
    	        {
    	                	array_push($log, [  'logType'     => $detail->log_type,
    	                						'logData'     => $detail->log_data,
    	                						'createdAt'   => $detail->created_at,
    	                						'updatedAt'   => $detail->updated_at,
    	                						]);
    	        }

    	    	return response()->json(['Status' => true, 'Message' => 'success', 'Data' => ['plans'=> $plans,'logs'=> $log, 'result'=>$result, 'userCode' => $userCode]], 200);
    }
    	public function getResult(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    	$db = "prod-asp-db";

    	$userCode = trim($request->user_code);

		$planCode = trim($request->plan_code);
		// dd($planCode);
		$checkOnlineExam = DB::connection($db)->table('online_exam_results')
		->select(DB::raw("DATE_FORMAT(start_time, '%Y-%m-%d') as examDate"),'correct_answer as correctAnswer','wrong_answer as wrongAnswer','not_answer as notAnswer','time_taken as timeTaken')
		->where('plan_code', $planCode)
		->where('user_code', $userCode)
		->orderBy('id', 'ASC')
		->get();
		// dd($checkOnlineExam);
		$checkSchExam = DB::connection($db)->table('schedule_exam_results')
		->select(DB::raw("DATE_FORMAT(start_time, '%Y-%m-%d') as examDate"),'correct_answer as correctAnswer','wrong_answer as wrongAnswer','not_answer as notAnswer','time_taken as timeTaken')
		->where('plan_code', $planCode)
		->where('user_code', $userCode)
		->orderBy('id', 'ASC')
		->get();
		// dd($checkSchExam);
		$checkDailyExam = DB::connection($db)->table('daily_task_results')
		->select(DB::raw("DATE_FORMAT(start_time, '%Y-%m-%d') as examDate"),'correct_answer as correctAnswer','wrong_answer as wrongAnswer','not_answer as notAnswer','time_taken as timeTaken')
		->where('plan_code', $planCode)
		->where('user_code', $userCode)
		->orderBy('id', 'ASC')
		->get();
		// dd(count($checkDailyExam),count($checkSchExam),count($checkOnlineExam));
		if(count($checkOnlineExam) != 0){

			$result = $checkOnlineExam;

		}elseif(count($checkSchExam) != 0){
// dd(123);
			$result = $checkSchExam;

		}elseif(count($checkDailyExam) != 0){

			$result = $checkDailyExam;

		}else{
			$result = [];

		}

// dd($result);
    	    	return response()->json(['Status' => true, 'Message' => 'success', 'Data' => ['result'=>$result, 'userCode' => $userCode]], 200);
    }

	public function getLog(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    	$db = "prod-asp-db";

    	$userCode = trim($request->user_code);
    	$logDate = trim($request->date);

    	$getLogs = DB::connection($db)->table('log_details')->where('user_code', $userCode)
    	->whereDate('created_at', $logDate)
    	->orderBy('id', 'ASC')
    	->get();

    	    	return response()->json(['Status' => true, 'Message' => 'success', 'Data' => ['logs'=>$getLogs, 'userCode' => $userCode]], 200);
    }

    public function uploadImage(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	return view('aspirant.s3_bucket.view',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => $this->pageType]);

    }

 	public function getImageUrl(Request $request)
 	{
 		
     $userPwd = trim($request->user_pwd);

    	if ($userPwd != "2421") {
    	    return response()->json(['Status' => false, 'Message' => 'Invalid Password!'], 200);
    	}

    	if (!$request->hasFile('images')) {
    	    return response()->json(['status' => false, 'message' => 'No image uploaded.'], 400);
    	}

    	$imageUrls = '';
    	$imgCode = "101" . rand(10000, 99999);

     	// foreach ($request->file('images') as $file) {
     	 $file       = $request->file('images');
         $imageUrls = ImageUpload::addS3ImgUploadAdmin($imgCode, $file, '/adminpanel/carrermate/');
    	 // }

     	return response()->json(['status' => true, 'message' => 'Images uploaded successfully!', 'image_urls' => $imageUrls ]);

 	}  
	
	
	 public function viewPdf(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	return view('aspirant.dmarketing.uploadpdf.view',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => $this->pageType]);

    }

	public function uploadPdf(Request $request)
	{

		$db = "prod-asp-db";
	    $userPwd = trim($request->user_pwd);
		if ($userPwd != "2421") {
		   return response()->json(['Status' => false, 'Message' => 'Invalid Password!'], 200);
		}

		if (!$request->hasFile('pdf')) {
			return response()->json(['status' => false, 'message' => 'No image uploaded.'], 400);
		}
	   
		$pdfUrl = ImageUpload::addS3PdfUploadAdmin("CA101" . rand(10000, 99999), $request->file('pdf'), '/adminpanel/carrermate/model_online_exam_pdf/');
		$imageUrl = ImageUpload::addS3ImgUpload("CAI101" . rand(10000, 99999), $request->file('image'), '/adminpanel/carrermate/model_exam/');
		$insertStatus = DB::connection($db)->table('dashboard_slider_details')->where('plan_code', 'PLA202503D117')->update(['banner_url' => $pdfUrl, 'video_url' => $imageUrl, 'updated_at' => date("Y-m-d H:i:s")]);

		if($insertStatus > 0){
			return response()->json(['status' => true, 'message' => 'PDF uploaded successfully!']);
		}
		return response()->json(['status' => false, 'message' => 'Try after sometime!']);

	}  
 	
}