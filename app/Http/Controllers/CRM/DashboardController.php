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
    public $chat_app = "chat-db";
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


            $plan->planRevenueAmount = DB::table('user_payment_details')
               ->where('plan_code', $plan->plan_code)
               ->sum('net_amount');

            $paymentUsersCount = DB::table('user_payment_details')
               ->select(DB::raw('DATE(created_at) as payment_date'), DB::raw('COUNT(*) as total_payments'))
               ->where('plan_code', $plan->plan_code)
               ->groupBy(DB::raw('DATE(created_at)'))
               ->orderBy('payment_date', 'asc')
               ->get();

           $plan->payment_date = $paymentUsersCount->pluck('payment_date')->implode(', ');
           $plan->user_payment_count = $paymentUsersCount->pluck('total_payments')->implode(', ');
       }

       
    	return view('crm.dashboard',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Dashboard','planDetails'=>$planDetails]);
    }

    public function store(Request $request, $id)
    {
        $ob = GetCommon::getUserDetails($request);

        $planDetail  = DB::table('plan_details')->select('plan_code', 'plan_name', 'sub_title')->where('plan_code', $id)->where('plan_status', '2')->get();

        $messageDetails  = DB::connection($this->chat_app)->table('message_details')->select('id','msg_data')->where('msg_type','text')->where('msg_mode','WHATSAPP')->where('msg_data','Hello! Can I get more info on this?')->groupBy('msg_data')->get();

    	return view('crm.leads.enquiryModules',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Dashboard', 'Enquiries' => $planDetail, 'messageDetails' => $messageDetails,]);
    }


}