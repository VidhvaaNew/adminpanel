<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\PaytmChecksum;
use DB;
use Session;
use Razorpay\Api\Api;


class DmUnpaidWebController extends Controller
{
	public $version = '9';
	public $pageName = "DM Enquiry";
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING,SUPPORT,TELECALLING');
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planDetails = DB::connection($ob->db)->table('plan_details')->where('plan_status', "2")->get();

        return view('aspirant.dmarketing.razor_unpaid_view_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => '', 
                                                                        'planDetails' => $planDetails]);
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        
        $planCode = trim($request->plan_code);
        $userDate = trim($request->user_date);

        $paidUserDetails = DB::connection($ob->db)->select("SELECT user_mobile FROM admin_development.user_details 
                                                        where user_code in (select user_code from admin_development.user_plan_details 
                                                        where plan_code = '".$planCode."')");
        $paidUsers = array();
        if(count($paidUserDetails) > 0){
            foreach($paidUserDetails as $up){
                $paidUsers[] = $up->user_mobile;
            }
        }

        $data1 = $this->callData($userDate ." 00:00:00", $userDate ." 06:59:59", $paidUsers);
        $data2 = $this->callData($userDate ." 07:00:00", $userDate ." 07:59:59", $paidUsers);
        $data3 = $this->callData($userDate ." 08:00:00", $userDate ." 08:59:59", $paidUsers);
        $data4 = $this->callData($userDate ." 09:00:00", $userDate ." 09:59:59", $paidUsers);
        $data5 = $this->callData($userDate ." 10:00:00", $userDate ." 12:59:59", $paidUsers);
        $data6 = $this->callData($userDate ." 13:00:00", $userDate ." 14:59:59", $paidUsers);
        $data7 = $this->callData($userDate ." 15:00:00", $userDate ." 17:59:59", $paidUsers);
        $data8 = $this->callData($userDate ." 18:00:00", $userDate ." 20:59:59", $paidUsers);
        $data9 = $this->callData($userDate ." 21:00:00", $userDate ." 23:59:59", $paidUsers);

        $merge  = array_merge($data1, $data2); 
        $merge1 = array_merge($merge, $data3); 
        $merge2 = array_merge($merge1, $data4);
        $merge3 = array_merge($merge2, $data5);
        $merge4 = array_merge($merge3, $data6);
        $merge5 = array_merge($merge4, $data7);
        $merge6 = array_merge($merge5, $data8);
        $merge7 = array_merge($merge6, $data9);

        return view('aspirant.dmarketing.razor_unpaid_view_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => '', 
                                                                        'payData' => $merge7, 'planCode' => $planCode]);
    }

    public function callData($fromDate, $toDate, $paidUsers)
    {
        $from = strtotime($fromDate);
        $to   = strtotime($toDate);
        $userData = array();

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.razorpay.com/v1/payments?from=' . $from . '&to=' . $to .'&count=100&skip=1');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        curl_setopt($ch, CURLOPT_USERPWD, 'rzp_live_7jKaQkFtxBaDEY' . ':' . 'kssZZFr4xBIhR7MCEhFdLIM4');

        $result = curl_exec($ch);
        if (curl_errno($ch)) {
            return $userData;
        }

        curl_close($ch);
        $resData = json_decode($result); 

        if(empty($resData->items)){
            return $userData;
        }

        foreach ($resData->items as $dt) {
            $mobile = str_replace("+91","",trim($dt->contact));

            if($dt->status != "captured"){
                $status = (in_array($mobile, $paidUsers)) ? "1" : "0";
                array_push ($userData, ['mobile' => $mobile, 'email' => $dt->email, 'orderId' => $dt->order_id, 'status' => $status,
                                    'pay_status' => $dt->status, 'errorCode' => $dt->error_code, 'errorDesc' => $dt->error_description, 'notes' => json_encode($dt->notes), 
                                    'pay_id' => $dt->id, 'amount' => $dt->amount, 'created_at' => date('Y-m-d H:i:s', $dt->created_at)]);
            }
        }

        return $userData;
    }
}