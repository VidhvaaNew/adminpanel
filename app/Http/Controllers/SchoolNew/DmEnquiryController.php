<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\PaytmChecksum;

use App\Models\SchoolV2\UserDetail;
use App\Models\SchoolV2\UserCompaignDetail;
use App\Models\SchoolV2\UserPlanDetail;
use App\Models\SchoolV2\FreeUserExamDetail;

use App\Models\SchoolV2\PlanDetail;
use App\Models\SchoolV2\PaymentTransaction;

use DB;

use Session;
use Razorpay\Api\Api;


class DmEnquiryController extends Controller
{
	public $version = '9';
	public $pageName = "DM Enquiry";
	public function __construct()
    {
        $this->middleware('validSchoolV2');
        $this->middleware('validRole:ADMIN,DMARKETING,TYPING');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$pageType  = DB::connection($ob->db)->select("SELECT distinct(page_type) FROM classmate_development.user_compaign_details;");

    	return view('newschool.dmarketing.enquiry.one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => $pageType]);
    }

    public function view(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$pageType = trim($request->page_type);
    	$passWord = trim($request->pass_word);

    	if($passWord != "Vidhvaa@2o22"){
    		return "<h3>Invalid Password...</h3>";
    	}

    	$query = "SELECT * FROM user_compaign_details where page_type = '".$pageType."'  group by user_mobile order by created_at DESC;";

        $paymentDetail = DB::connection($ob->db)->select($query);
        $totalCount = count($paymentDetail);

    	return view('newschool.dmarketing.enquiry.two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => $pageType,
    														'payments' => $paymentDetail, 'totalCount' => $totalCount]);
    }

    public function viewOnePaid(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    	$this->pageName = "DM Enquiry Paid Users";

    	$pageType  = DB::connection($ob->db)->select("SELECT distinct(page_type) FROM classmate_development.user_compaign_details;");

    	return view('newschool.dmarketing.paid.one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => $pageType]);
    }

    public function viewTwoPaid(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->page_type);
        $passWord = trim($request->pass_word);
        $this->pageName = "DM Enquiry Paid Users";

        if($passWord != "2421"){
            return "<h3>Invalid Password...</h3>";
        }
        
        $compaignDetail = "";
        $planName       = "";
        $grStatus       = true;
        $totalCount     = 0;
        $dataArray      = array();
        $planName       = $planCode;

        $planDetail =  DB::connection($ob->db)->table('plan_details')->where('plan_code', $planCode)->first();
        if(!empty($planDetail)){
            $planName = $planDetail->plan_name;
        }

        $compaignDetail = DB::connection($ob->db)->select("SELECT a.trans_id, a.user_name, a.user_mobile, a.user_email, 
                                                            a.user_college, a.user_dept, a.order_id, a.pay_type, a.reply_id, a.pay_status, a.user_interest, 
                                                            a.updated_at, a.plan_amount, 
                                                            b.user_mpin, b.user_code, c.register_no FROM classmate_development.user_compaign_details as a
                                                            left join user_details as b on b.user_mobile = a.user_mobile
                                                            left join user_payment_details as c on c.user_code = b.user_code AND (c.plan_code = '".$planCode."' )
                                                            where a.page_type = '".$planCode."' and (a.pay_status = 'PAID' OR a.pay_status = 'PENDING') 
                                                            order by b.updated_at DESC;");

        echo "SELECT a.trans_id, a.user_name, a.user_mobile, a.user_email, 
                                                            a.user_college, a.user_dept, a.order_id, a.pay_type, a.reply_id, a.pay_status, a.user_interest, 
                                                            a.updated_at, a.plan_amount, 
                                                            b.user_mpin, b.user_code, c.register_no FROM classmate_development.user_compaign_details as a
                                                            left join user_details as b on b.user_mobile = a.user_mobile
                                                            left join user_payment_details as c on c.user_code = b.user_code AND (c.plan_code = '".$planCode."' )
                                                            where a.page_type = '".$planCode."' and (a.pay_status = 'PAID' OR a.pay_status = 'PENDING') 
                                                            order by b.updated_at DESC;";


        $api = new Api('rzp_live_7jKaQkFtxBaDEY', 'kssZZFr4xBIhR7MCEhFdLIM4');

        foreach($compaignDetail as $user)
        {
            array_push($dataArray, [ 'trans_id' => $user->trans_id, 'user_name'    => $user->user_name, 'user_mobile'  => $user->user_mobile,
                                                         'user_email'   => $user->user_email,       'user_dept'    => $user->user_dept,
                                                         'user_college' => $user->user_college,     'order_id'     => $user->order_id,
                                                         'reply_id'     => $user->reply_id,         'plan_amount'  => $user->plan_amount,
                                                         'pay_status'   => $user->pay_status,       'created_at'   => $user->updated_at,
                                                         'user_mpin'    => $user->user_mpin,        'user_code'    => $user->user_code,
                                                         'register_no'  => $user->register_no,    ]);
            $totalCount++;
            $grStatus = false;
        }

        print "<pre>";
        print_r($dataArray);

        /*return view('newschool.dmarketing.paid.two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => $planCode,
                                                            'payments' => $dataArray, 'totalCount' => $totalCount, 'grStatus' => $grStatus, 'planName' => $planName]);*/
    }


    public function getPayTm(){
        if($user->pay_status != "PAID")
        {
            $paytmParams = array();
            $paytmParams["body"] = array("mid" => "dNZZYa10109660991183", "orderId" => $user->order_id);
            $checksum = PaytmChecksum::generateSignature(json_encode($paytmParams["body"], JSON_UNESCAPED_SLASHES), "ypv_TEl5#Tav@qg#");

            $paytmParams["head"] = array("signature" => $checksum);

            $post_data = json_encode($paytmParams, JSON_UNESCAPED_SLASHES);

            /* for Production */
            $url = "https://securegw.paytm.in/v3/order/status";

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));  
            $response = curl_exec($ch);

            if ($errno = curl_errno($ch)) {
                $response= $errno;
            }
                    
            curl_close ($ch);
            
            $jsonResponse = json_decode($response);

            $jsonBody   = $jsonResponse->body;
            $resultInfo = $jsonBody->resultInfo;
            $orderStatus = $resultInfo->resultStatus;

            array_push($dataArray, [ 'trans_id'     => $user->trans_id,
                                         'user_name'    => $user->user_name,
                                         'user_mobile'  => $user->user_mobile,
                                         'user_email'   => $user->user_email,
                                         'order_id'     => $user->order_id,
                                         'reply_id'     => $user->reply_id,
                                         'plan_amount'  => $user->plan_amount,
                                         'pay_status'   => $orderStatus,
                                         'created_at'   => $user->updated_at,
                                         'user_mpin'    => $user->user_mpin,
                                         'user_code'    => $user->user_code,
                                         'register_no'  => $user->register_no,
                                    ]);
            $totalCount++;
        }
    }
 }