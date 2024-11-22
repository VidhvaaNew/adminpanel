<?php

namespace App\Http\Controllers\tcall;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\TeleCalling\AgentCallDetail;

class CallCompleteController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('validTcall');
        $this->middleware('validRole:ADMIN,DMARKETING,TELECALLING');
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        
        return view('tcall.complete.view_1',  ['role' => $ob, 'output' => '', 'v' => '2', 'pageName' => 'Agent Call Report']);
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $curDate    = trim($request->current_date);
        $callStatus = trim($request->call_status);

        $dateFrom = $curDate . " 00:00:00";
        $dateTo   = $curDate . " 23:59:59";

        $userDetail = AgentCallDetail::on($ob->db)->where('staff_name', $ob->user)
                                                ->whereBetween('updated_at', [$dateFrom, $dateTo])
                                                ->where('call_status', $callStatus)
                                                ->orderBy('id', 'ASC')->get();
        
        return view('tcall.complete.view_2',  ['role' => $ob, 'output' => '', 'v' => '2', 'pageName' => 'Agent Call Report',
                                                                'userDetail' => $userDetail, 
                                                                'dateFrom' => $dateFrom, 
                                                                'dateTo' => $dateTo,
                                                                'callStatus' => $callStatus
                                                            ]);
    }
}