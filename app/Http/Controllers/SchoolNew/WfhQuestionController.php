<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\SchoolV2\UserDetail;
use App\Models\SchoolV2\UserPaymentDetail;
use App\Models\SchoolV2\UserPlanDetail;
use App\Models\SchoolV2\FreeUserExamDetail;

use App\Models\SchoolV2\PlanDetail;
use App\Models\SchoolV2\PaymentTransaction;

use App\Models\SchoolV2\WorkAllocation;

use DB;

use Session;


class WfhDashboardController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchoolV2');
        $this->middleware('validRole:ADMIN,WFH');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $db = "stag-asp-db";

        $workallocations = new WorkAllocation($db);

        $allocationDetail = $workallocations->where('user_name', $ob->user)->where('allocated_status', '1')->get();

    	return view('newschool.wfh.question.code',  ['role' => $ob, 'v' => '9', 'pageName' => 'Work From Home', 'allocationDetail' => $allocationDetail]);
    }
}