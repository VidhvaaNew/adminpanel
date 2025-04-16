<?php

namespace App\Http\Controllers\CRM;
use App\Http\Controllers\Controller;
use DB;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use Carbon\Carbon;

class DashboardController extends Controller
{
    //
   
    public function __construct()
    {
        $this->middleware('validCRM');
    }

    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
        $count = [];

       
        $planDetails = DB::table('plan_details')->where('plan_status',2)->select('plan_name','plan_code')->get();
        // dd($planDetails);
       foreach ($planDetails as $plan) {
           $plan->user_count = DB::table('user_payment_details')
               ->where('plan_code', $plan->plan_code)
               ->count();

           $plan->paymentUsers = DB::table('user_payment_details')
               ->select(DB::raw('DATE(created_at) as payment_date'), DB::raw('COUNT(*) as total_payments'))
               ->where('plan_code', $plan->plan_code)
               ->groupBy(DB::raw('DATE(created_at)'))
               ->orderBy('payment_date', 'asc')
               ->get();
       }
        // dd($counts);

    	return view('crm.dashboard',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Dashboard','planDetails'=>$planDetails]);
    }

    public function store(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
        
    	return view('crm.storeModules',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Dashboard']);
    }
}