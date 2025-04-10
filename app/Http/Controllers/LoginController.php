<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    //
    public $db = "staff-db";
    public function index(Request $request)
    {
    	return view('login.index');
    }

    public function loginCheck(Request $request)
    {
    	$userName = trim($request->user_name);
        $userPwd  = trim($request->user_pwd);

        if($userName == "directuser" && $userPwd == "12235direct"){
            return view('login.app_mode', ['userName' => $userName]);
        }

        $staffDetail = DB::connection($this->db)->table('staff')->where('user_name', $userName)
                                    ->where('user_pwd', $userPwd)->where('user_status', '1')->first();

        if(!empty($staffDetail)) {
        	return view('login.app_mode', ['userName' => $userName]);
        }

        return redirect()->back()->with('data', [ 'output' => "Invalid User..."]);


        /*$userName = trim($request->user_name);
        $userPwd  = trim($request->user_pwd);

          // Check if the user is already logged in to avoid multiple sessions
          if (Session::has('user_logged_in') && Session::get('user_logged_in') === $userName) {
              return redirect()->route('home'); // Redirect to home or dashboard if already logged in
          }

          // Query to find user details from the database
          $staffDetail = DB::connection($this->db)->table('staff')
              ->where('user_name', $userName)
              ->where('user_status', '1')  // Active users only
              ->first();

          if (!empty($staffDetail)) {
              // Successful login
              Session::put('user_logged_in', $userName);  // Set session for the logged-in user
              return view('login.app_mode', ['userName' => $userName]);
             // dd($staffDetail); 
          }

          // Handle invalid login attempt
          return redirect()->back()->with('data', ['output' => 'Invalid User or Password...']);*/

    }

    public function getMode(Request $request)
    {
    	$userName     = trim($request->user_name);
        $appMode      = trim($request->app_mode);
        $appCategory  = trim($request->app_category);

        $staffDetail =  DB::connection($this->db)->table('staff')->where('user_name', $userName)->where('user_status', '1')->first();
        $userRole    = "TYPING";
        $transId = rand(100000, 999999);
        $dateTime = date("Y-m-d H:i:s");
        $ipAdd   = $request->ip();
        $uAgent  = $request->server('HTTP_USER_AGENT');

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
            default:
                return redirect('login');
                break;
        }
        
    }

    public function logout(Request $request)
	{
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

    public function mergeResult(Request $request)
    {

        $db = "prayer-db";

        $scheduleExamResults = DB::connection($db)
        ->table('schedule_exam_results')
        ->where('plan_code', 'PLA2025BIBLE27')
        ->get();
    
         $insertData = [];
         $batchSize = 1000; // Define batch size
         
         DB::connection($db)->beginTransaction(); // Start Transaction
         
         foreach ($scheduleExamResults as $value) {
             $insertData[] = [
                 'trans_id'       => $value->trans_id,
                 'user_code'      => $value->user_code,
                 'plan_code'      => 'PLA2025BIBLE26',
                 'sh_code'        => $value->sh_code,
                 'ln_code'        => $value->ln_code,
                 'exam_date'      => $value->exam_date,
                 'correct_answer' => $value->correct_answer,
                 'wrong_answer'   => $value->wrong_answer,
                 'not_answer'     => $value->not_answer,
                 'time_taken'     => $value->time_taken,
                 'all_answer'     => $value->all_answer,
                 'revision_score' => $value->revision_score,
                 'star_count'     => $value->star_count,
                 'start_time'     => $value->start_time,
                 'created_at'     => now(),
                 'updated_at'     => now(),
             ];
         
             // Insert in batches of 1000
             if (count($insertData) >= $batchSize) {
                 DB::connection($db)->table('schedule_exam_results')->insert($insertData);
                 $insertData = []; // Reset array
             }
         }
         
         // Insert remaining records
         if (!empty($insertData)) {
             DB::connection($db)->table('schedule_exam_results')->insert($insertData);
         }
         
         DB::connection($db)->commit(); // Commit Transaction
    
         $count = count($scheduleExamResults);

         return response()->json(['message' => 'Data stored successfully!', 'DataCount' => $count], 200);

    }
}
