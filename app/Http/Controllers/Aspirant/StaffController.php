<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\Staff;
use App\Models\Aspirant\Staging\StaffLoginDetail;

class StaffController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,TYPING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.staff.on_off',  ['role' => $ob, 'v' => '10', 'pageName' => 'Staff']);
    }

    public function dashboard(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.staff.dashboard',  ['role' => $ob, 'v' => '10', 'pageName' => 'Staff']);
    }

    public function changeState(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $db = "stag-asp-db";

        $mode     = trim($request->mode);
        $passWord = trim($request->id_password);
        $staffs   = new Staff($db);

        if($passWord != "Panel@%*&") {
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Invalid Password......"]);
        }

        $updateStatus = false;

        if($mode == 1){
            $updateStatus = $staffs->where('user_status', '2')->where('user_mode','!=', 'ADMIN')
                                                                ->where('user_mode','!=', 'DMARKETING')
                                                                ->update(['user_status' => '1', 'updated_at' => date('Y-m-d H:i:s')]);

            if($updateStatus){
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Admin Panel is Opened Successfully......"]);
            }
        }
        else if($mode == 2){
            $updateStatus = $staffs->where('user_status', '1')->where('user_mode','!=', 'ADMIN')
                                                                ->where('user_mode','!=', 'DMARKETING')
                                                                ->update(['user_status' => '2', 'updated_at' => date('Y-m-d H:i:s')]);

            if($updateStatus){
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Admin Panel is Closed Successfully......"]);
            }
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "No Action has done......"]);
    }
}