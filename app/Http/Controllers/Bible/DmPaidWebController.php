<?php

namespace App\Http\Controllers\Bible;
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


class DmPaidWebController extends Controller
{
	public $version = '9';
	public $pageName = "DM Enquiry";
    public $db = "prayer-db";
	public function __construct()
    {
        //$this->middleware('validAspirant');
       // $this->middleware('validRole:ADMIN,DMARKETING,TYPING');
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planDetails = DB::connection($this->db)->table('plan_details')->where('plan_status', '2')->get();

        return view('bible.dmarketing.razor.paid_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                        'pageType' => '', 'planDetails' => $planDetails]);
    }

	public function viewTwo(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $userDate = trim($request->user_date);
        $planCode = trim($request->plan_code);
        $passWord = trim($request->pass_word);

        if($passWord != "2421"){
            return "Invalid Password";
        }

        $data1 = $this->callData($userDate ." 00:00:00", $userDate ." 01:59:59", $this->db, $planCode);
        $data2 = $this->callData($userDate ." 02:00:00", $userDate ." 03:59:59", $this->db, $planCode);
        $data3 = $this->callData($userDate ." 04:00:00", $userDate ." 05:59:59", $this->db, $planCode);
        $data4 = $this->callData($userDate ." 06:00:00", $userDate ." 07:59:59", $this->db, $planCode);
        $data5 = $this->callData($userDate ." 08:00:00", $userDate ." 09:59:59", $this->db, $planCode);
        $data6 = $this->callData($userDate ." 10:00:00", $userDate ." 10:59:59", $this->db, $planCode);
        $data61 = $this->callData($userDate ." 11:00:00", $userDate ." 11:59:59", $this->db, $planCode);
        $data7 = $this->callData($userDate ." 12:00:00", $userDate ." 13:59:59", $this->db, $planCode);
        $data8 = $this->callData($userDate ." 14:00:00", $userDate ." 16:59:59", $this->db, $planCode);
        $data9 = $this->callData($userDate ." 17:00:00", $userDate ." 17:59:59", $this->db, $planCode);
        $data91 = $this->callData($userDate ." 18:00:00", $userDate ." 18:59:59", $this->db, $planCode);
        $data10 = $this->callData($userDate ." 19:00:00", $userDate ." 20:59:59", $this->db, $planCode);
        $data11 = $this->callData($userDate ." 21:00:00", $userDate ." 23:59:59", $this->db, $planCode);

        $merge  = array_merge($data1, $data2); 
        $merge1 = array_merge($merge, $data3); 
        $merge2 = array_merge($merge1, $data4); 
        $merge3 = array_merge($merge2, $data5); 
        $merge4 = array_merge($merge3, $data6); 
        $merge5 = array_merge($merge4, $data61);
        $merge6 = array_merge($merge5, $data7);
        $merge7 = array_merge($merge6, $data8);
        $merge8 = array_merge($merge7, $data9);
        $merge9 = array_merge($merge8, $data91);
        $merge10 = array_merge($merge9, $data10);
        $merge11 = array_merge($merge10, $data11);

    	return view('bible.dmarketing.razor.paid_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                                'pageType' => '', 'payData' => $merge11]);
    }

    public function callData($fromDate, $toDate, $db, $planCode)
    {
        $from = strtotime($fromDate);
        $to   = strtotime($toDate);

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://api.razorpay.com/v1/payments?from=' . $from . '&to=' . $to .'&count=100&skip=1');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');

        curl_setopt($ch, CURLOPT_USERPWD, 'rzp_live_7jKaQkFtxBaDEY' . ':' . 'kssZZFr4xBIhR7MCEhFdLIM4');

        $result = curl_exec($ch);
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        }
        curl_close($ch);

        $resData = json_decode($result);

        $userData = array();

        foreach ($resData->items as $dt) {

            if($dt->status == "captured")
            {
                $mobile = str_replace("+91","",trim($dt->contact));
                $flag   = false;

                //CHECK PLAN IS ALREADY OPENED IN APP SIDE
                $sql  = "SELECT * FROM prayer_development.user_details where user_mobile = '".$mobile."' and user_code  ";
                $sql .= "in (select user_code from prayer_development.user_plan_details where plan_code = '". $planCode. "' ) ";

                $userDetail = DB::connection($db)->select($sql);

                if(count($userDetail) > 0){
                    $flag = true;
                }

                $amt = $dt->amount;
                if($dt->amount != ""){
                    $amt = floatval($amt) / 100;
                }

                array_push ($userData, ['mobile' => $dt->contact, 'email' => $dt->email,  'pay_id' => $dt->id, 'amount' => $amt, 
                    'status' => $flag, 'created_at' => date('Y-m-d H:i:s', $dt->created_at)]);
            }
        }

        return $userData;

    }

    public function callDataNew(Request $request )
    {
        $from = trim($request->from);
        $to   = trim($request->to);

        $ob = GetCommon::getUserDetails($request);
        $db = "";
        $from = strtotime($from);
        $to   = strtotime($to);

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://api.razorpay.com/v1/payments?from=' . $from . '&to=' . $to .'&count=100&skip=1');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');

        curl_setopt($ch, CURLOPT_USERPWD, 'rzp_live_7jKaQkFtxBaDEY' . ':' . 'kssZZFr4xBIhR7MCEhFdLIM4');

        $result = curl_exec($ch);
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        }
        curl_close($ch);

        $resData = json_decode($result);

        $userData = array();

        foreach ($resData->items as $dt) {

            if($dt->status == "captured"  && ($dt->amount == "10000" || $dt->amount == "7500" || $dt->amount == "5000"))
            {
                $mobile = str_replace("+91","",trim($dt->contact));

                array_push ($userData, ['mobile' => $dt->contact, 'email' => $dt->email, 
                            'pay_id' => $dt->id, 'amount' => $dt->amount, 'created_at' => date('Y-m-d H:i:s', $dt->created_at)]);
            }
            
         
        }

        return response()->json(['Status' => true, 'Message' => 'success', 'Data' => $userData], 200);

    }

    public function checkPaidOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        return view('bible.dmarketing.razor.pending_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => '']);
    }

    public function checkPaidTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $orderId  = trim($request->order_id);
        $passWord = trim($request->pass_word);

        if($passWord != "2421"){
            return "Invalid Password";
        }

        $api      = new Api('rzp_live_7jKaQkFtxBaDEY', 'kssZZFr4xBIhR7MCEhFdLIM4');
        $response = $api->order->fetch($orderId)->payments();
        $data1    = $response['items'];

        return view('bible.dmarketing.razor.pending_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                            'pageType' => '', 'payData' => $data1]);
    }


}