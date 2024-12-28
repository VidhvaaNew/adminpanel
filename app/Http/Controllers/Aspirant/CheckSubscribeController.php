<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class CheckSubscribeController extends Controller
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
       	return view('aspirant.dmarketing.check_subscribe_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                                'planDetail' => $planDetail]);    
    }

    public function checkData(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode    = trim($request->plan_code);
        $mobileNos   = trim($request->mobile_nos);
        $passWord    = trim($request->pass_word);

        if($passWord != "2421"){
            return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
        }

        $mobileNos2 = explode("\n" , $mobileNos);

        if(count($mobileNos2) <= 0){
            return "No Mobile Number Available";
        }

        $paidUserDetails = DB::connection($ob->db)->select("SELECT user_mobile FROM admin_development.user_details 
                                                        where user_code in (select user_code from admin_development.user_plan_details 
                                                        where plan_code = '".$planCode."')");
        $paidUsers = array();
        if(count($paidUserDetails) > 0){
            foreach($paidUserDetails as $up){
                $paidUsers[] = $up->user_mobile;
            }
        }

        $userResult = array();
        echo "<table border='1' cellspacing = '0' cellpadding = '2'>";
        foreach($mobileNos2 as $mobile)
        {
            $status = (in_array($mobile, $paidUsers)) ? true : false;

            if(!$status){
                echo "<tr><td>" . $mobile ."</td></tr>";
            }
        }

        echo "</table>";

    }

}