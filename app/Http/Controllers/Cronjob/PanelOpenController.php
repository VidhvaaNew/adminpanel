<?php

namespace App\Http\Controllers\Cronjob;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\Staff;
use App\Models\Aspirant\Staging\UserCompaignDetail;

use DB;
use Session;

class PanelOpenController extends Controller
{
	public function openPanel(Request $request)
	{
		$db     = "stag-asp-db";
		$staffs = new Staff($db);

		$updateStatus = $staffs->where('user_status', '2')->where('user_mode','!=', 'ADMIN')
                                                                ->where('user_mode','!=', 'DMARKETING')
                                                                ->update(['user_status' => '1', 'updated_at' => date('Y-m-d H:i:s')]);

        if($updateStatus){
            file_put_contents("free_daily.txt", 'panel-opened--->'.date('Y-m-d H:i:s'). PHP_EOL, FILE_APPEND);
			echo "updated";
        }

        echo "no action has done";
	}

	public function planAutoOpenIND(Request $request)
	{
		$db       = "prod-asp-db";
		$plCode   = "PLA202407D91";		//General Tamil
		$planAmt  = "199";
		$fileName = "PLA202407D91.txt";

		$userDetail = DB::connection($db)->select("SELECT 
													    a.trans_id,
													    a.user_name,
													    a.user_mobile,
													    a.user_email,
													    a.page_type,
													    a.pay_type,
													    a.reply_id
													FROM
													    admin_development.user_compaign_details as a
													    left join admin_development.user_details as b on b.user_mobile = a.user_mobile
													where 
														a.page_type = '" . $plCode ."' and
														a.pay_status = 'PAID' and
													    b.user_code not in (select c.user_code 
													    		from admin_development.user_plan_details as c where c.plan_code = '" . $plCode ."')");

		if(empty($userDetail)){
			file_put_contents($fileName, 'No record..'.date('Y-m-d H:i:s'). PHP_EOL, FILE_APPEND);
			return "No record..";
		}

		foreach($userDetail as $ur)
		{
			$this->openPlan($ur->user_mobile, $plCode, "", $planAmt, $ur->pay_type, $ur->reply_id, $fileName);
		}


	}

	
	public function planAutoOpenWomensDay(Request $request)
	{
		$db       = "prod-asp-db";
		$plCode   = "PLA202402D78";		//Mock Test
		$planAmt  = "100";
		$fileName = "PLA202402D78.txt";

		$userDetail = DB::connection($db)->select("SELECT 
													    a.trans_id,
													    a.user_name,
													    a.user_mobile,
													    a.user_email,
													    a.page_type,
													    a.pay_type,
													    a.reply_id
													FROM
													    admin_development.user_compaign_details as a
													    left join admin_development.user_details as b on b.user_mobile = a.user_mobile
													where 
														a.page_type = '" . $plCode ."' and
														a.pay_status = 'PAID' and
													    b.user_code not in (select c.user_code 
													    		from admin_development.user_plan_details as c where c.plan_code = '" . $plCode ."')");

		if(empty($userDetail)){
			file_put_contents($fileName, 'No record..'.date('Y-m-d H:i:s'). PHP_EOL, FILE_APPEND);
			return "No record..";
		}

		foreach($userDetail as $ur)
		{
			$this->openPlan($ur->user_mobile, $plCode, "", $planAmt, $ur->pay_type, $ur->reply_id, $fileName);
		}


	}


	public function openPlan($userMobile, $planCode, $planDuration, $planAmount, $payMode, $payId, $fileName)
	{
		$apiUrl  = 'https://admin.vidhvaa.co.in/api/plan-open';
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
           return "";
        }
        
        curl_close($ch);
        //$response = json_decode($result, true);

        file_put_contents($fileName, $userMobile ."-" .$result .date('Y-m-d H:i:s'). PHP_EOL, FILE_APPEND);

        return "";
	}

	public function openComboPlan($userMobile, $planCode, $planDuration, $planAmount, $payMode, $payId, $fileName)
	{
		$apiUrl  = 'https://admin.vidhvaa.co.in/api/plan-combo-open';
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
           return "";
        }
        
        curl_close($ch);
        //$response = json_decode($result, true);

        file_put_contents($fileName, $userMobile ."-" .$result .date('Y-m-d H:i:s'). PHP_EOL, FILE_APPEND);

        return "";
	}

	public function openComboFirst($userMobile, $planCode, $planDuration, $planAmount, $payMode, $payId, $fileName)
	{
		$apiUrl  = 'https://admin.vidhvaa.co.in/api/plan-combo-first';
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
           return "";
        }
        
        curl_close($ch);
        //$response = json_decode($result, true);

        file_put_contents($fileName, $userMobile ."-" .$result .date('Y-m-d H:i:s'). PHP_EOL, FILE_APPEND);

        return "";
	}
}