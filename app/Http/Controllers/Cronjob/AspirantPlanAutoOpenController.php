<?php

namespace App\Http\Controllers\Cronjob;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\Staff;
use App\Models\Aspirant\Staging\UserCompaignDetail;

use DB;
use Session;

class AspirantPlanAutoOpenController extends Controller
{
	public function openIndependece(Request $request)
	{
		$db = "prod-asp-db";
		$mdb = "mongodb";
		$planCode = "PLA202407D91";
		$startDate = date('Y-m-d H:i:s', strtotime('-60 minutes'));
		$endDate   = date('Y-m-d H:i:s');
		$userData  = array();

		echo $startDate."---".$endDate."\n";

		$paidUserDetails = DB::connection($db)->select("SELECT user_mobile FROM admin_development.user_details 
                                                        where user_code in (select user_code from admin_development.user_plan_details 
                                                        where plan_code = 'PLA202407D91')");
        $paidUsers = array();
        if(count($paidUserDetails) > 0){
            foreach($paidUserDetails as $up){
                $paidUsers[] = $up->user_mobile;
            }
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.razorpay.com/v1/payments?from=' . $startDate . '&to=' . $endDate .'&count=100&skip=1');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        curl_setopt($ch, CURLOPT_USERPWD, 'rzp_live_7jKaQkFtxBaDEY' . ':' . 'kssZZFr4xBIhR7MCEhFdLIM4');

        $result = curl_exec($ch);
        if (curl_errno($ch)) {
            return "No Action-1";
        }

        curl_close($ch);
        $resData = json_decode($result); 
        if(empty($resData->items)){
            return "No Action-2";
        }

        $str = "Action :";
        foreach ($resData->items as $dt) {
            $mobile = str_replace("+91","",trim($dt->contact));

            if($dt->status == "captured"){
                $status = (in_array($mobile, $paidUsers)) ? "1" : "0";
                if($status == "0")
                {
                	$amount = $dt->amount;

                	if($amount == "19900" || $amount == "17500" || $amount == "12000")
                	{
                		if($amount != "0" || $amount != ""){
	                		$amount = floatval($amount) / 100;
	                	}

	                	$updateStatus = DB::connection($db)->table('user_compaign_details')->where('user_mobile', $mobile)
	                																	   ->where('page_type', $planCode)
	                																	   ->update(['pay_status', 'PAID', 'reply_id' => $dt->id]);

	                	$apiUrl  = 'https://admin.vidhvaa.co.in/api/plan-open';
				        $ch1      = curl_init($apiUrl);
				        $payload = json_encode(array(
				                'user_mobile'   => $mobile,
				                'plan_code'     => $planCode,
				                'plan_duration' => "30",
				                'plan_amount'   => $amount,
				                'pay_mode'      => "RAZORPAY",
				                'payment_id'    => $dt->id
				               )
				            );
				          
				        curl_setopt($ch1, CURLOPT_POSTFIELDS, $payload);
				        curl_setopt($ch1, CURLOPT_HTTPHEADER, array('x-api-key: TERETkl0N1FpeTdNMTNZV05TU09DUFhOa2REMEU565608a0523074', 'Content-Type: application/json'));
				        curl_setopt($ch1, CURLOPT_RETURNTRANSFER, true);
				        $result = curl_exec($ch1);
				        $status = curl_getinfo($ch1, CURLINFO_HTTP_CODE); 
				        curl_close($ch1);

				        $str .= $mobile."->updated \n";

				        $iStatus = DB::connection($mdb)->table('pending_clear_details')
											->insert(['plan_code' => $planCode, 'user_mobile' => $mobile, 
															'reply' => $status ."--captured--". $dt->id,
														'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s') ]);

                	}
                	
                }
            }
        }

        echo $str;
	}
}
