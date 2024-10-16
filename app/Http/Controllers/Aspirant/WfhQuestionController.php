<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\UserDetail;
use App\Models\Aspirant\Staging\UserPaymentDetail;
use App\Models\Aspirant\Staging\UserPlanDetail;
use App\Models\Aspirant\Staging\FreeUserExamDetail;

use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PaymentTransaction;

use App\Models\Aspirant\Staging\WorkAllocation;

use DB;

use Session;


class WfhDashboardController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,WFH');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $db = "stag-asp-db";

        $workallocations = new WorkAllocation($db);

        $allocationDetail = $workallocations->where('user_name', $ob->user)->where('allocated_status', '1')->get();

    	return view('aspirant.wfh.question.code',  ['role' => $ob, 'v' => '9', 'pageName' => 'Work From Home', 'allocationDetail' => $allocationDetail]);
    }
}