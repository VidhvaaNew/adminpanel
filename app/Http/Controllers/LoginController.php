<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use DB;

class LoginController extends Controller
{
    public $db = "staff-db";
    public function index(Request $request) {
    	return view('login.index');
    }

    public function loginCheck(Request $request) {
    	$userName = trim($request->user_name);
        $userPwd  = trim($request->user_pwd);

        if($userName == "directuser" && $userPwd == "12235direct"){
            return view('login.app_mode', ['userName' => $userName]);
        }

        $staffDetail = DB::connection($this->db)->table('staff')->where('user_name', $userName)->where('user_pwd', $userPwd)->where('user_status', '1')->first();
        if(!empty($staffDetail)) {
        	return view('login.app_mode', ['userName' => $userName]);
        }

        return redirect()->back()->with('data', [ 'output' => "Invalid User..."]);
    }

    public function getMode(Request $request) {

    	$userName     = trim($request->user_name);
        $appMode      = trim($request->app_mode);
        $appCategory  = trim($request->app_category);

        $staffDetail =  DB::connection($this->db)->table('staff')->where('user_name', $userName)->where('user_status', '1')->first();
        $userRole    = "TYPING";
        $transId     = rand(100000, 999999);
        $dateTime    = date("Y-m-d H:i:s");
        $ipAdd       = $request->ip();
        $uAgent      = $request->server('HTTP_USER_AGENT');

        if($userName == "directuser"){
            $request->session()->put('valid', 1);
            $request->session()->put('user', $userName);
            $request->session()->put('mode', "DIRECT");
            $request->session()->put('cate', $appCategory);
            $request->session()->put('role', "TYPING");
            $request->session()->put('trid', $transId);

            $data = ['trans_id' => $transId, 'user_name' => $userName, 'user_mode' => $userRole, 'app_mode' => $appMode,
                                'check_in' => $dateTime, 'ip_addr' => $ipAdd, 'user_agent' => $uAgent, 'created_at' => $dateTime, 'updated_at' => $dateTime ];

            $c = DB::connection($this->db)->table('staff_login_details')->insert($data);

            return redirect('direct/dashboard');
        }

        if(!empty($staffDetail)){
            $userRole = $staffDetail->user_role;
        }

        $request->session()->put('valid', 1);
        $request->session()->put('user', $userName);
        $request->session()->put('mode', $appMode);
        $request->session()->put('cate', $appCategory);
        $request->session()->put('role', $userRole);
        $request->session()->put('trid', $transId);

        $data = ['trans_id' => $transId, 'user_name' => $userName, 'user_mode' => $userRole, 'app_mode' => $appMode,
                                'check_in' => $dateTime, 'ip_addr' => $ipAdd, 'user_agent' => $uAgent, 'created_at' => $dateTime, 'updated_at' => $dateTime ];

        $c = DB::connection($this->db)->table('staff_login_details')->insert($data);

        switch ($appMode) {
            case 'ASPIRANT':
                return redirect('aspirant/dashboard');
                break;
            case 'BIBLE':
                return redirect('bible/dashboard');
                break;
            case 'SCHOOL':
                return redirect('school/dashboard');
                break;
            case 'QUETIONBANK':
                return redirect('qbank/dashboard');
                break;
            case 'TELECALLING':
                return redirect('tcall/dashboard');
                break;
            case 'SCHOOL-V2':
                return redirect('school-v2/dashboard');
                break;
            case 'DOT-NET-VID-SCH':
                return redirect('school-result/dashboard');
                break;
            case 'CRM':
                return redirect('crm/dashboard');
                break;
            case 'IPL':
                return redirect('ipl/dashboard');
                break;
            default:
                return redirect('login');
                break;
        }
        
    }

    public function logout(Request $request) {

        $transId   = $request->session()->get('trid');
        $staffLogin = DB::connection($this->db)->table('staff_login_details')->where('trans_id', $transId)->first();

        if(!empty($staffLogin)){
            $updateStatus = DB::connection($this->db)->table('staff_login_details')->where('trans_id', $transId)
                                ->update(['check_out' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s") ]);
        }
        if($request->session()->has('user')) {
            $request->session()->forget('user');
        }
        if($request->session()->has('mode')){
            $request->session()->forget('mode');
        }
        if($request->session()->has('cate')) {
            $request->session()->forget('cate');
        }
        return redirect('login');
    }

    public function changeAppMode(Request $request){
        $fromMode = trim($request->from_mode);
        $toMode   = trim($request->to_mode);
        $rStatus  = false;
        switch($fromMode){
            case "ASPIRANT":
                if($toMode == "CLASSMATE") {
                    $request->session()->put('mode', 'SCHOOL-V2');
                    $rStatus  = true;
                }
                else if($toMode == "BIBLE-APP") {
                    $request->session()->put('mode', 'BIBLE');
                    $rStatus  = true;
                }
                break;
            case "CLASSMATE":
                if($toMode == "ASPIRANT") {
                    $request->session()->put('mode', 'ASPIRANT');
                    $rStatus  = true;
                }
                else if($toMode == "BIBLE-APP") {
                    $request->session()->put('mode', 'BIBLE');
                    $rStatus  = true;
                }
                break;
            case "BIBLE-APP":
                if($toMode == "ASPIRANT") {
                    $request->session()->put('mode', 'ASPIRANT');
                    $rStatus  = true;
                }
                else if($toMode == "CLASSMATE") {
                    $request->session()->put('mode', 'SCHOOL-V2');
                    $rStatus  = true;
                }
                break;
        }

        return response()->json(['Status' => $rStatus, 'Message' => ($rStatus) ? 'success' : 'failure'], 200);
    }
}
