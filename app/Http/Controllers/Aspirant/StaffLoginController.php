<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\Staff;
use App\Models\Aspirant\Staging\StaffLoginDetail;

class StaffLoginController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,TYPING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.staff.view_login_one',  ['role' => $ob, 'v' => '10', 'pageName' => 'Staff Login Details']);
    }

    public function view(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $db = "stag-asp-db";

        $todayDate = trim($request->id_date);
        $passWord  = trim($request->id_password);

        if($passWord != "Panel@%*&") {
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Invalid Password......"]);
        }

        $stafflogin = new StaffLoginDetail($db);

        $fDate = $todayDate." 00:00:00";
        $tDate = $todayDate." 23:59:59";

        $loginDetail = $stafflogin->whereBetween('check_in', [$fDate, $tDate])->get();

        return view('aspirant.staff.view_login_two',  ['role' => $ob, 'v' => '10', 'pageName' => 'Staff Login Details', 'loginDetail' => $loginDetail]);
    }
}