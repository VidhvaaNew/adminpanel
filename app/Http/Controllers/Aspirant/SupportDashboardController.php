<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;
use Session;


class SupportDashboardController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,SUPPORT,TELECALLING');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $users  = DB::connection($ob->db)->select("SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, b.created_at, b.payment_status, b.plan_code
													 FROM admin_development.payment_transactions as b
													 left join admin_development.user_details as a ON a.user_code = b.user_code
													 order by b.created_at DESC limit 20;");

    	return view('aspirant.support.dashboard',  ['role' => $ob, 'v' => '12', 'pageName' => 'Support Details', 'lastUsers' => $users]);
    }
    
}