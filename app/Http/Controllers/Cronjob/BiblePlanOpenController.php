<?php

namespace App\Http\Controllers\Cronjob;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class BiblePlanOpenController extends Controller
{

	public function augustPlan(Request $request)
	{
		$db       = "prayer-db";
		$mdb      = "jesusdb";
		$plCode   = "PLA2024BIBLE12";		
		$planAmt  = "50";
		$userDetail = $this->executeQuery($plCode, $db);

		if(count($userDetail) <= 0){
			$insertStatus = DB::connection($mdb)->table('plan_autoopen_details')
											->insert(['plan_code' => $plCode, 'user_mobile' => "-", 'reply' => 'No Data Processed...',
														'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s') ]);
			return "No record..";
		}

		foreach($userDetail as $ur) {
			$reply   = $this->openPlan($ur->user_mobile, $plCode, "", $planAmt, $ur->pay_type, $ur->reply_id);
			$iStatus = DB::connection($mdb)->table('plan_autoopen_details')
											->insert(['plan_code' => $plCode, 'user_mobile' => $ur->user_mobile, 'reply' => $ur->reply_id."-".$reply,
														'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s') ]);
		}
		return "done...";
	}

	public function executeQuery($plCode, $db)
	{
		$userDetail = DB::connection($db)->select("SELECT 
													    a.trans_id,  a.user_name,   a.user_mobile,  a.user_email,  a.page_type,
													    a.pay_type, a.reply_id
													FROM
													    prayer_development.user_compaign_details as a
													    left join prayer_development.user_details as b on b.user_mobile = a.user_mobile
													where 
														a.page_type = '" . $plCode ."' and
														a.pay_status = 'PAID' and
													    b.user_code not in (select c.user_code 
													    		from prayer_development.user_plan_details as c where c.plan_code = '" . $plCode ."')");
		return $userDetail;
	}

	public function openPlan($userMobile, $planCode, $planDuration, $planAmount, $payMode, $payId)
	{
		$apiUrl  = 'https://admin.vidhvaa.co.in/api/bible-plan-open';
        $ch      = curl_init($apiUrl);
        $payload = json_encode(array(
                'user_mobile'   => $userMobile,
                'plan_code'     => $planCode,
                'plan_duration' => $planDuration,
                'plan_amount'   => $planAmount,
                'pay_mode'      => $payMode,
                'payment_id'    => $payId
               )
            );
            
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('x-api-key: TERETkl0N1FpeTdNMTNZV05TU09DUFhOa2REMEU565608a0523074', 'Content-Type: application/json'));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $replyMsg = "Sorry";
        if ( $status !== 201 || $status !== 200 ) {
           $replyMsg = "Sorry for Inconvenience!";
           return $result;
        }
        curl_close($ch);
        return $result;
	}
}