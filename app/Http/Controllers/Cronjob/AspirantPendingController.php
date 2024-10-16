<?php

namespace App\Http\Controllers\Cronjob;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

use Razorpay\Api\Api;

class AspirantPendingController extends Controller
{
	public function planInd(Request $request)
	{
		$db       = "prod-asp-db";
		$mdb      = "mongodb";
		$plCode   = "PLA202407D91";		
		$planAmt  = "199";
		$userDetail = $this->executeQuery($plCode, $db);

		if(count($userDetail) <= 0){
			return "No record..";
		}

		$api      = new Api('rzp_live_7jKaQkFtxBaDEY', 'kssZZFr4xBIhR7MCEhFdLIM4');
        
		foreach($userDetail as $ur) {
			$orderId  = $ur->order_id;
			$response = $api->order->fetch($orderId)->payments();
        	$data1    = $response['items'];
        	$status   = "-";
        	$payId    = "-";
        	if(!empty($data1[0])){
        		$status = $data1[0]->status;
        		$payId  = $data1[0]->id;
        	}

        	file_put_contents("payment_results.txt", print_r($response, true));
        	
        	$pStatus  = "NOT_ATTEND";
        	switch ($status) {
        		case 'captured':
        			$pStatus  = "PAID";
        			break;
        		case 'failed':
        			$pStatus  = "FAILED";
        			break;
        		case '-':
        			$pStatus  = "NOT_ATTEND";
        			break;
        	}
        	
        	$upStatus = DB::connection($db)->table('user_compaign_details')->where('trans_id', $ur->trans_id)
        												->where('user_mobile', $ur->user_mobile)->where('order_id', $orderId)
        												->update(['reply_id' => $payId, 'pay_status' => $pStatus,
        															'updated_at' => date('Y-m-d H:i:s')]);

        	$iStatus = DB::connection($mdb)->table('pending_clear_details')
											->insert(['plan_code' => $plCode, 'user_mobile' => $ur->user_mobile, 
															'reply' => $status ."--".$pStatus ."--". $payId,
														'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s') ]);
			
		}
		return "done...";
	}

	public function executeQuery($plCode, $db)
	{
		$userDetail = DB::connection($db)->select("SELECT 
													    a.trans_id,  a.user_name,   a.user_mobile,  a.user_email,  a.page_type,
													    a.pay_type, a.reply_id, a.order_id
													FROM
													    admin_development.user_compaign_details as a
													where 
														a.page_type = '" . $plCode ."' and a.pay_status = 'PENDING' ");
		return $userDetail;
	}
}