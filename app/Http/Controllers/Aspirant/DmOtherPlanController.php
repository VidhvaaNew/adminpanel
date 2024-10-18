<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class DmOtherPlanController extends Controller
{
	public $version = '9';
    public $pageName = "Check Subscription";
    private $mdb = "careermatedb";
    public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planDetail = DB::connection($ob->db)->table('plan_details')->where('plan_status', '2')->get();
       	return view('aspirant.dmarketing.other_plan_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                                'planDetail' => $planDetail]);    
    }

    public function checkData(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode    = trim($request->plan_code);
        $passWord    = trim($request->pass_word);

        if($passWord != "2421"){
            return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
        }

        $planDetail = DB::connection($ob->db)->table('plan_details')->where('id', '>=', '122')->where('plan_code', '!=', 'DEMO')
                                                    ->orderBy('plan_code', 'ASC')->get();

        $oldPlans = array();
        $oldPlansDetail = DB::connection($ob->db)->select("SELECT plan_code, count(*) as mx_count FROM careermate_old.user_plan_details group by plan_code");
        if(count($oldPlansDetail) > 0) {
            foreach($oldPlansDetail as $lng){
                array_push($oldPlans, ['plan_code' => $lng->plan_code, 'mx_count' => $lng->mx_count]);
            }
        }

        $newPlans = array();
        $newPlansDetail = DB::connection($ob->db)->select("SELECT plan_code, count(*) as mx_count FROM admin_development.user_plan_details 
                                                        group by plan_code");
        if(count($newPlansDetail) > 0) {
            foreach($newPlansDetail as $lng){
                array_push($newPlans, ['plan_code' => $lng->plan_code, 'mx_count' => $lng->mx_count]);
            }
        }

        $oldCurrentPlans = array();
        $oldPlansDetail = DB::connection($ob->db)->select("SELECT plan_code, count(*) as mx_count FROM careermate_old.user_plan_details 
                                        where user_code in (select user_code from admin_development.user_plan_details
                                        where plan_code ='".$planCode."') group by plan_code");
        if(count($oldPlansDetail) > 0) {
            foreach($oldPlansDetail as $lng){
                array_push($oldCurrentPlans, ['plan_code' => $lng->plan_code, 'mx_count' => $lng->mx_count]);
            }
        }

        $newCurrentPlans = array();
        $newPlansDetail = DB::connection($ob->db)->select("SELECT plan_code, count(*) as mx_count FROM admin_development.user_plan_details 
                                                        where user_code in (select user_code from admin_development.user_plan_details
                                                        where plan_code ='".$planCode."') group by plan_code");
        if(count($newPlansDetail) > 0) {
            foreach($newPlansDetail as $lng){
                array_push($newCurrentPlans, ['plan_code' => $lng->plan_code, 'mx_count' => $lng->mx_count]);
            }
        }

        $finalData = array();

        foreach($planDetail as $plan)
        {
            if($plan->plan_code == $planCode){
                continue;
            }

            $oldTotal = 0;
            $oldPaid  = 0;

            $obj = array_column($oldPlans, null, 'plan_code')[$plan->plan_code] ?? false;
            if($obj != false){
                $oldTotal = $obj['mx_count'];

                if($oldTotal == "" || $oldTotal == "0"){
                    $obj1 = array_column($newPlans, null, 'plan_code')[$plan->plan_code] ?? false;
                    if($obj1 != false){
                        $oldTotal = $obj1['mx_count'];
                    }
                }
            }
            else{
                $obj1 = array_column($newPlans, null, 'plan_code')[$plan->plan_code] ?? false;
                if($obj1 != false){
                    $oldTotal = $obj1['mx_count'];
                }
            }

            $obj = array_column($oldCurrentPlans, null, 'plan_code')[$plan->plan_code] ?? false;
            if($obj != false){
                $oldPaid = $obj['mx_count'];

                if($oldPaid == "" || $oldPaid == "0"){
                    $obj1 = array_column($newCurrentPlans, null, 'plan_code')[$plan->plan_code] ?? false;
                    if($obj1 != false){
                        $oldPaid = $obj1['mx_count'];
                    }
                }
            }
            else{
                $obj1 = array_column($newCurrentPlans, null, 'plan_code')[$plan->plan_code] ?? false;
                if($obj1 != false){
                    $oldPaid = $obj1['mx_count'];
                }
            }

            array_push($finalData, ['planCode' => $plan->plan_code, 'planName' => $plan->plan_name, 'total' => $oldTotal, 'paid' => $oldPaid ]);
        }

        //Individual College
        $oldTotal = 0;
        $oldPaid  = 0;
        $plCode   = "INDO_AMERICAN_COLLEGE";
        $obj = array_column($oldPlans, null, 'plan_code')[$plCode] ?? false;
        if($obj != false){
            $oldTotal = $obj['mx_count'];
        }
        $obj = array_column($oldCurrentPlans, null, 'plan_code')[$plCode] ?? false;
        if($obj != false){
            $oldPaid = $obj['mx_count'];
        }
        array_push($finalData, ['planCode' => $plCode, 'planName' => $plCode, 'total' => $oldTotal, 'paid' => $oldPaid ]);


        $oldTotal = 0;
        $oldPaid  = 0;
        $plCode   = "VHNS_COLLGE";
        $obj = array_column($oldPlans, null, 'plan_code')[$plCode] ?? false;
        if($obj != false){
            $oldTotal = $obj['mx_count'];
        }
        $obj = array_column($oldCurrentPlans, null, 'plan_code')[$plCode] ?? false;
        if($obj != false){
            $oldPaid = $obj['mx_count'];
        }
        array_push($finalData, ['planCode' => "VHNS_COLLEGE", 'planName' => "VHNS_COLLEGE", 'total' => $oldTotal, 'paid' => $oldPaid ]);

        $oldTotal = 0;
        $oldPaid  = 0;
        $plCode   = "SANKARA_COLLEGE";
        $obj = array_column($oldPlans, null, 'plan_code')[$plCode] ?? false;
        if($obj != false){
            $oldTotal = $obj['mx_count'];
        }
        $obj = array_column($oldCurrentPlans, null, 'plan_code')[$plCode] ?? false;
        if($obj != false){
            $oldPaid = $obj['mx_count'];
        }
        array_push($finalData, ['planCode' => "SANKARA_COLLEGE", 'planName' => "SANKARA_COLLEGE", 'total' => $oldTotal, 'paid' => $oldPaid ]);


        
        return view('aspirant.dmarketing.other_plan_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                                'planCode' => $planCode, 'finalData' => $finalData]);  
    }
}