<?php

namespace App\Http\Controllers\Cronjob;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\UserPlanDetail;
use App\Models\Aspirant\Staging\UserDetail;

use DB;
use Session;

class PlanExpireController extends Controller
{
	public function expirePlan(Request $request)
	{
		$db      = "prod-asp-db";
		$planCode = "PLA202312D68";

		$userplandetail = new UserPlanDetail($db);
		$userdetail     = new UserDetail($db);

		$userPlanDetail = $userplandetail->where('plan_code', $planCode)
										->where('plan_status', '1')
										->whereDate('plan_expired_date', '<', date('Y-m-d'))
										->get();

		

		if(empty($userPlanDetail)){
			echo "no action done";
			return;
		}

		$userAllPlan   = $userplandetail->select('user_code', 'plan_code')->where('plan_code','!=', $planCode)
											->where('plan_status', '1')->get();
		$allPlans      = array();

		foreach($userAllPlan as $net){
            $allPlans[$net->user_code] = $net->plan_code;
        }

        $changePlan = false;
		foreach($userPlanDetail as $uplan)
		{
			$otherAvail   = (array_key_exists($uplan->user_code, $allPlans)) ? true : false;
			$updateStatus = $userplandetail->where('user_code', $uplan->user_code)
											->where('plan_code', $planCode)
											->where('plan_status', '1')
											->update(['plan_status' => '2', 'updated_at' => date('Y-m-d H:i:s')]);
			if(!$otherAvail){
				$updateStatus1 = $userdetail->where('user_code', $uplan->user_code)
											->update(['user_type' => 'GUEST', 'updated_at' => date('Y-m-d H:i:s')]);
			}

			if($updateStatus){
	            file_put_contents("plan_expire_PLA202312D68.txt", 'expired--->'.$uplan->user_code."--".date('Y-m-d H:i:s'). PHP_EOL, FILE_APPEND);
				$changePlan = true;
	        }
		}

		if($changePlan){
			echo "Plan Expired is done..";
		}

		echo "Plan Expired is not done..";
		



		
	}
}