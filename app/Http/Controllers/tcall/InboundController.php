<?php

namespace App\Http\Controllers\tcall;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\TeleCalling\AgentCallDetail;

class InboundController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('validTcall');
        $this->middleware('validRole:ADMIN,DMARKETING,TELECALLING');
    }


    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $userDetail = AgentCallDetail::on($ob->db)->where('staff_name', $ob->user)
                                                ->where('call_status', '!=', 'COMPLETED')
                                                ->where('call_status', '!=', 'PENDING')
                                                ->orderBy('id', 'DESC')->get();

        $userArray = array();
        foreach($userDetail as $uSer)
        {
            array_push($userArray, ['trId' => $uSer->trans_id, 'uName' => $uSer->user_name, 'uMobile' => $uSer->user_mobile,
                                    'uEmail' => $uSer->user_email, 'cStatus' => $uSer->call_status , 'cmName' => $uSer->campaign_name ]);
        }
    	
    	return view('tcall.inbound.index',  ['role' => $ob, 'output' => '', 'v' => '1', 
                                                    'pageName' => 'Agent Call Detail', 'userDetail' => $userArray]);
    }

    public function updateStatus(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $transId     = trim($request->trans_id);
        $userMobile  = trim($request->user_mobile);
        $callStatus  = trim($request->call_status);
        $callRemarks = trim($request->call_remarks);
        $dateTime    = date('Y-m-d H:i:s');

        $userDetail = AgentCallDetail::on($ob->db)->where('staff_name', $ob->user)
                                                  ->where('trans_id', $transId )
                                                  ->where('user_mobile', $userMobile )
                                                  ->first();

        if(empty($userDetail)){
             return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Sorry! Data is not found!']);
        }

        $updateStatus = AgentCallDetail::on($ob->db)->where('staff_name', $ob->user)
                                                  ->where('trans_id', $transId )
                                                  ->where('user_mobile', $userMobile )
                                                  ->update(['call_status' => $callStatus, 'agent_remarks' => $callRemarks,
                                                            'updated_at' => $dateTime ]);

        if($updateStatus){
            return redirect()->back()->with('Result', ['Status' => true, 'Message' => 'Entry is updated Successfully!']);
        }

        return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Sorry! No process is done!']);

        //return redirect()->back()->with('Result', ['Status' => true, 'Message' => $transId."-".$userMobile."-".$callStatus."-".$callRemarks."-".$dateTime]);
    }

    public function updateAjaxStatus(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $transId     = trim($request->trans_id);
        $userMobile  = trim($request->user_mobile);
        $callStatus  = trim($request->call_status);
        $callRemarks = trim($request->call_remarks);
        $dateTime    = date('Y-m-d H:i:s');

        $userDetail = AgentCallDetail::on($ob->db)->where('staff_name', $ob->user)
                                                ->where('call_status', '!=', 'COMPLETED')
                                                ->where('call_status', '!=', 'PENDING')
                                                ->orderBy('id', 'DESC')->get();

        
        /*return response()->json(['Status' => false, 'Message' => $transId."-".$userMobile."-".$callStatus."-".$callRemarks."-".$dateTime, 
                                'Data' => $userArray], 200);*/

        $userDetail = AgentCallDetail::on($ob->db)->where('staff_name', $ob->user)
                                                  ->where('trans_id', $transId )
                                                  ->where('user_mobile', $userMobile )
                                                  ->first();

        if(empty($userDetail)){
             return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Sorry! Data is not found!']);
        }

        $agentRemarks = $userDetail->agent_remarks;
        $agentRemarks .= "<br>" .date('Y-m-d H:i:s') . " : ".$callRemarks;

        $updateStatus = AgentCallDetail::on($ob->db)->where('staff_name', $ob->user)
                                                  ->where('trans_id', $transId )
                                                  ->where('user_mobile', $userMobile )
                                                  ->update(['call_status' => $callStatus, 'agent_remarks' => $agentRemarks,
                                                            'updated_at' => $dateTime ]);

        $userDetail = AgentCallDetail::on($ob->db)->where('staff_name', $ob->user)
                                                ->where('call_status', '!=', 'COMPLETED')
                                                ->where('call_status', '!=', 'PENDING')
                                                ->orderBy('id', 'DESC')->get();

        $userArray = array();
        foreach($userDetail as $uSer) {
            array_push($userArray, ['trId' => $uSer->trans_id, 'uName' => $uSer->user_name, 'uMobile' => $uSer->user_mobile,
                                    'uEmail' => $uSer->user_email, 'cStatus' => $uSer->call_status, 'cmName' => $uSer->campaign_name ]);
        }

        if($updateStatus){
            return response()->json(['Status' => true, 'Message' => 'Entry is updated Successfully!', 'Data' => $userArray], 200);
        }

        return response()->json(['Status' => false, 'Message' => 'Sorry! Please Try again later', 'Data' => $userArray], 200);
    }

    public function updateCompletedAjaxStatus(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $transId     = trim($request->trans_id);
        $userMobile  = trim($request->user_mobile);
        $callStatus  = trim($request->call_status);
        $callRemarks = trim($request->call_remarks);
        $dateFrom    = trim($request->date_from);
        $dateTo      = trim($request->date_to);
        $callStatus1 = trim($request->call_status1);
        $dateTime    = date('Y-m-d H:i:s');

        /*$userDetail = AgentCallDetail::on($ob->db)->where('staff_name', $ob->user)
                                                ->where('call_status', '!=', 'COMPLETED')
                                                ->where('call_status', '!=', 'PENDING')
                                                ->orderBy('id', 'ASC')->get();*/

        
        /*return response()->json(['Status' => false, 'Message' => $transId."-".$userMobile."-".$callStatus."-".$callRemarks."-".$dateTime, 
                                'Data' => $userArray], 200);*/

        $userDetail = AgentCallDetail::on($ob->db)->where('staff_name', $ob->user)
                                                  ->where('trans_id', $transId )
                                                  ->where('user_mobile', $userMobile )
                                                  ->first();

        if(empty($userDetail)){
             return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Sorry! Data is not found!']);
        }

        $agentRemarks = $userDetail->agent_remarks;
        $agentRemarks .= "<br>" .date('Y-m-d H:i:s') . " : ".$callRemarks;

        $updateStatus = AgentCallDetail::on($ob->db)->where('staff_name', $ob->user)
                                                  ->where('trans_id', $transId )
                                                  ->where('user_mobile', $userMobile )
                                                  ->update(['call_status' => $callStatus, 'agent_remarks' => $agentRemarks,
                                                            'updated_at' => $dateTime ]);

        $userDetail1 = AgentCallDetail::on($ob->db)->where('staff_name', $ob->user)
                                                ->whereBetween('updated_at', [$dateFrom, $dateTo])
                                                ->where('call_status', $callStatus1)
                                                ->orderBy('id', 'DESC')->get();

        $userArray = array();
        foreach($userDetail1 as $uSer) {
            array_push($userArray, ['trId' => $uSer->trans_id, 'uName' => $uSer->user_name, 'uMobile' => $uSer->user_mobile,
                                    'uEmail' => $uSer->user_email, 'cStatus' => $uSer->call_status, 'cmName' => $uSer->campaign_name,
                                    'aRem' => $uSer->agent_remarks, 'aUpt' => $uSer->updated_at
                                     ]);
        }

        if($updateStatus){
            return response()->json(['Status' => true, 'Message' => 'Entry is updated Successfully!', 'Data' => $userArray], 200);
        }

        return response()->json(['Status' => false, 'Message' => 'Sorry! Please Try again later', 'Data' => $userArray], 200);
    }


}