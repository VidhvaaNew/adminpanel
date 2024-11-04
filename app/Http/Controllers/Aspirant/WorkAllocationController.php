<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\WorkAllocation;
use App\Models\Aspirant\Staging\StaffRemoteDetail;

use DB;
use Session;

class WorkAllocationController extends Controller
{
	private $oldAspirantDB;
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,TYPING');
        $this->oldAspirantDB = "stag-asp-db";
    }

    public function entry(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $remoteStaffs = new StaffRemoteDetail($this->oldAspirantDB);
        $remoteDetail = $remoteStaffs->select('user_code', 'user_name')->where("user_role", "TYPING")->where("user_status", "1")->get();

        return view('aspirant.wfh.allocate.entry',  ['role' => $ob, 'v' => '9', 'pageName' => 'Work Allocation', 'remoteStaff' => $remoteDetail]);
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $userCode = trim($request->user_name);
        $examCode = trim($request->exam_code);
        $examName = trim($request->exam_name);
        $alStatus = trim($request->al_status);

        $allocateDate = "2022-01-01 00:00:00";
        $completeDate = "2022-01-01 00:00:00";
        $verifyDate   = "2022-01-01 00:00:00";
        $allocateStatus = "0";
        $completeStatue = "0";
        $verifiyStatus  = "0";

        if($alStatus == "1")
        {
            $allocateStatus = "1";
            $completeStatue = "0";
            $verifiyStatus  = "0";
            $allocateDate   = date('Y-m-d H:i:s');
        }
        else if($alStatus == "2")
        {
            $allocateStatus = "2";
            $completeStatue = "1";
            $verifiyStatus  = "0";
            $completeDate   = date('Y-m-d H:i:s');
        }
        else if($alStatus == "3")
        {
            $allocateStatus = "3";
            $completeStatue = "0";
            $verifiyStatus  = "0";
        }

        $remoteStaffs = new StaffRemoteDetail($this->oldAspirantDB);
        $works = new WorkAllocation($this->oldAspirantDB);

        $remoteDetail = $remoteStaffs->select('user_name')->where("user_code", $userCode)->first();

        if(empty($remoteDetail)){
            return "Invalid Statf";
        }

        

        $insertStatus = $works->insert([ "user_code" => $userCode,
                                         "user_name" => $remoteDetail->user_name,
                                         "exam_code" => $examCode,
                                         "exam_name" => $examName,
                                         "exam_type" => "DAILY_TASK",
                                         "allocated_status" => $allocateStatus,
                                         "allocated_on"     => $allocateDate,
                                         "completed_status" => $completeStatue,
                                         "completed_on"     => $completeDate,
                                         "verified_status"  => $verifiyStatus,
                                         "verified_on"      => $verifyDate,
                                         "user_status"      => "1",
                                         "created_at"       => date("Y-m-d H:i:s"),
                                         "updated_at"       => date("Y-m-d H:i:s")
                                        ]);

        if($insertStatus){
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Exam Code is added Successfully......"]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Exam Code is not added......"]);
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $remoteStaffs = new StaffRemoteDetail($this->oldAspirantDB);
        $remoteDetail = $remoteStaffs->select('user_code', 'user_name')->where("user_role", "TYPING")->where("user_status", "1")->get();

        return view('aspirant.wfh.allocate.view_one',  ['role' => $ob, 'v' => '9', 'pageName' => 'Work Allocation', 'remoteStaff' => $remoteDetail]);
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $userCode = trim($request->user_name);

        $remoteStaffs = new StaffRemoteDetail($this->oldAspirantDB);
        $works = new WorkAllocation($this->oldAspirantDB);

        $remoteDetail = $remoteStaffs->select('user_name')->where("user_code", $userCode)->first();

        if(empty($remoteDetail)){
            return "Invalid Statf";
        }

        $allocateDetail = $works->where("user_code", $userCode)->get();


        return view('aspirant.wfh.allocate.view_two',  ['role' => $ob, 'v' => '9', 'pageName' => 'Work Allocation', 
                                                            'userCode' => $userCode, 'userName' => $remoteDetail->user_name,
                                                            'allocateDetail' => $allocateDetail]);
    }
}