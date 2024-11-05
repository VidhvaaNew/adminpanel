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


class DmLeadController extends Controller
{
	public $version = '9';
	public $pageName = "DM Lead Enquiry";
	public function __construct()
    {
        //$this->middleware('validAspirant');
       // $this->middleware('validRole:ADMIN,DMARKETING,TYPING');
    }

	public function viewOne(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $planDetails = new PlanDetail($ob->db);
        $planDetail  = $planDetails->select('plan_code', 'plan_name')->where('plan_status', '2')->get();
        $pageDetail  = array();

        if(count($planDetail) > 0) {
            foreach($planDetail as $plan) {
                array_push($pageDetail, ['plan_code' => $plan->plan_code, 'plan_name' => $plan->plan_name]);
            }
        }

    	return view('aspirant.dmarketing.lead.view_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => '',
                                                                    'pageDetail' => $pageDetail]);
    }

    public function view(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$pageType = trim($request->page_type);
    	$passWord = trim($request->pass_word);

    	if($passWord != "Vidhvaa@2o22"){
    		return "<h3>Invalid Password...</h3>";
    	}

    	$query = "SELECT * FROM user_compaign_details where page_type = '".$pageType."'  AND (pay_status != 'PAID' OR pay_status is NULL) ";
        $query .= "group by user_mobile order by created_at DESC, pay_status ASC;";

        $paymentDetail = DB::connection($ob->db)->select($query);
        $totalCount = count($paymentDetail);

    	return view('aspirant.dmarketing.enquiry.two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => $pageType,
    														'payments' => $paymentDetail, 'totalCount' => $totalCount]);
    }

    public function viewOnePaid(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    	$this->pageName = "DM Enquiry Paid Users";

    	$pageType  = DB::connection($ob->db)->select("SELECT distinct(page_type) FROM admin_development.user_compaign_details;");

    	return view('aspirant.dmarketing.paid.one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => $pageType]);
    }

    public function viewTwoPaid(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$pageType = trim($request->page_type);
    	$passWord = trim($request->pass_word);
    	$this->pageName = "DM Enquiry Paid Users";

    	if($passWord != "Vidhvaa@2o22"){
    		return "<h3>Invalid Password...</h3>";
    	}

    	$compaign    = new UserCompaignDetail($ob->db);
        $users       = new UserDetail($ob->db);
        $planDetails = new PlanDetail($ob->db);

        $planCode = "";
        $compaignDetail = "";
        $planName       = "";
        $grStatus       = true;
        $totalCount     = 0;
        $dataArray      = array();

        if($pageType == "GROUP4")
        {
            $planCode = "PLA202110D37";
            $planName = "TNPSC Group IV பொதுத் தமிழ்";
        }
        else if($pageType == "GSTUDIES")
        {
            $planCode = "PLA202110D38";
            $planName = "TNPSC Group IV General Studies";
        }
        else if($pageType == "FULLMOCK")
        {
            $planCode = "PLA202110D39";
            $planName = "TNPSC Group IV Full Mock Test";
        }
        else if($pageType == "COMBO")
        {
            $planCode = "PLA202110D40";
            $planName = "TNPSC Group IV Combo Package";
        }
        else if($pageType == "SCHEDULE_EXAM")
        {
            $planCode = "PLA202110D27";
            $planName = "TNPSC Group II/IIA Schedule Exam";
        }
        else {
        	$planCode = $pageType;

        	$planDetail = $planDetails->where('plan_code', $pageType)->first();

            if(!empty($planDetail)){
                $planName = $planDetail->plan_name;
            }
            else {
                $planName = $pageType;
            }


            $compaignDetail = DB::connection($ob->db)->select("SELECT a.trans_id, a.user_name, a.user_mobile, a.user_email, a.order_id, a.pay_type, a.reply_id, a.pay_status, a.user_interest, a.updated_at, a.plan_amount, 
                b.user_mpin, b.user_code, c.register_no FROM admin_development.user_compaign_details as a
                left join user_details as b on b.user_mobile = a.user_mobile
                left join user_payment_details as c on c.user_code = b.user_code AND (c.plan_code = '".$pageType."' )
                 where a.page_type = '".$pageType."' and (a.pay_status = 'PAID' OR a.pay_status = 'PENDING') 
                 order by b.updated_at DESC;");


            $api = new Api('rzp_live_7jKaQkFtxBaDEY', 'kssZZFr4xBIhR7MCEhFdLIM4');
            $dataArray = array();

            foreach($compaignDetail as $user)
            {
            	if($user->pay_type == "RAZOR" )
            	{
                    if($user->order_id != "")
                    {
                        if($user->pay_status != "PAID"){
                            /*$apiResonse = $api->order->fetch($user->order_id)->payments();
                            $data1      = $apiResonse['items'];


                            foreach($data1 as $data)
                            {
                                

                                array_push($dataArray, [ 'trans_id'     => $user->trans_id,
                                                         'user_name'    => $user->user_name,
                                                         'user_mobile'  => $user->user_mobile,
                                                         'user_email'   => $user->user_email,
                                                         'order_id'     => $user->order_id,
                                                         'reply_id'     => $user->reply_id,
                                                         'plan_amount'  => $user->plan_amount,
                                                         'pay_status'   => $data['status'],
                                                         'created_at'   => $user->updated_at,
                                                         'user_mpin'    => $user->user_mpin,
                                                         'user_code'    => $user->user_code,
                                                         'register_no'  => $user->register_no,
                                                    ]);
                                $totalCount++;
                                
                            }*/

                            array_push($dataArray, [ 'trans_id'     => $user->trans_id,
                                                         'user_name'    => $user->user_name,
                                                         'user_mobile'  => $user->user_mobile,
                                                         'user_email'   => $user->user_email,
                                                         'order_id'     => $user->order_id,
                                                         'reply_id'     => $user->reply_id,
                                                         'plan_amount'  => $user->plan_amount,
                                                         'pay_status'   => $user->pay_status,
                                                         'created_at'   => $user->updated_at,
                                                         'user_mpin'    => $user->user_mpin,
                                                         'user_code'    => $user->user_code,
                                                         'register_no'  => $user->register_no,
                                                    ]);
                                $totalCount++;
                        }
                        else
                        {
                            array_push($dataArray, [ 'trans_id'     => $user->trans_id,
                                                         'user_name'    => $user->user_name,
                                                         'user_mobile'  => $user->user_mobile,
                                                         'user_email'   => $user->user_email,
                                                         'order_id'     => $user->order_id,
                                                         'reply_id'     => $user->reply_id,
                                                         'plan_amount'  => $user->plan_amount,
                                                         'pay_status'   => $user->pay_status,
                                                         'created_at'   => $user->updated_at,
                                                         'user_mpin'    => $user->user_mpin,
                                                         'user_code'    => $user->user_code,
                                                         'register_no'  => $user->register_no,
                                                    ]);
                                $totalCount++;
                        }
                        

                        
                    }
            		
            	}
            	else if($user->pay_type == "PAYTM" )
            	{
            		// Paytm Order status checking
            		
                    if($user->order_id != "")
                    {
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
                        else
                        {
                             array_push($dataArray, [ 'trans_id'     => $user->trans_id,
                                                         'user_name'    => $user->user_name,
                                                         'user_mobile'  => $user->user_mobile,
                                                         'user_email'   => $user->user_email,
                                                         'order_id'     => $user->order_id,
                                                         'reply_id'     => $user->reply_id,
                                                         'plan_amount'  => $user->plan_amount,
                                                         'pay_status'   => $user->pay_status,
                                                         'created_at'   => $user->updated_at,
                                                         'user_mpin'    => $user->user_mpin,
                                                         'user_code'    => $user->user_code,
                                                         'register_no'  => $user->register_no,
                                                    ]);
                            $totalCount++;
                        }
                    }
            	}

            }

            $grStatus       = false;
        }

        if(empty($dataArray)) {
        	$dataArray = DB::connection($ob->db)->select("SELECT a.trans_id, a.user_name, a.user_mobile, a.user_email, a.user_board, a.user_grade, a.user_interest, a.created_at, a.plan_amount, b.user_mpin, b.user_code, c.register_no FROM admin_development.user_compaign_details as a
                left join user_details as b on b.user_mobile = a.user_mobile
                left join user_payment_details as c on c.user_code = b.user_code AND c.plan_code = '".$planCode."'
                 where a.user_grade = 'PAID' and a.page_type = '".$pageType."' and b.created_at
                 order by b.created_at DESC;");

        	$totalCount = count($dataArray);
        }

    	return view('aspirant.dmarketing.paid.two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => $pageType,
    														'payments' => $dataArray, 'totalCount' => $totalCount, 'grStatus' => $grStatus, 'planName' => $planName]);
    }

    public function viewPending(Request $request)
    {
        $orderId = trim($request->orderId);

        $api = new Api('rzp_live_7jKaQkFtxBaDEY', 'kssZZFr4xBIhR7MCEhFdLIM4');
        $dataArray = array();

        $apiResonse = $api->order->fetch($orderId)->payments();
        $data1      = $apiResonse['items'];

        print "<pre>";
        print_r($data1);
    }


 }