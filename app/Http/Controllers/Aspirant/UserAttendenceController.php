<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;
use Session;


class UserAttendenceController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,SUPPORT,DMARKETING');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	return view('aspirant.coupon.dashboard',  ['role' => $ob, 'v' => '14', 'pageName' => 'User Attedence']);
    }


    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.user_attendence.view_one',  ['role' => $ob, 'v' => '14', 'pageName' => 'User Attedence']);
    }
    public function userAttedence(Request $request)
    {
            $ob = GetCommon::getUserDetails($request);
            $userMobile = $request->user_mobile;
            $planCode   = $request->plan_code;
            $dateTime   = date("Y-m-d H:i:s");

            $user = DB::connection($ob->db)->table('user_details')->select('user_mobile','user_code','id','user_name','user_district')->where('user_mobile', $userMobile)->first();

            if(!empty($user))
            {
                $userPlans = DB::connection($ob->db) ->table('user_plan_details')->where('user_code', $user->user_code)
                                    ->where('plan_code','PLA202410D95')->first();
               if (!empty($userPlans) ) {
                    DB::connection($ob->db)->table('user_attendence')->insert([
                    'plan_code'        => 'PLA202410D95',
                    'user_code'        => $user->user_code,
                    'user_name'        => $user->user_name,
                    'user_mobile'      => $user->user_mobile,
                    'user_district'    => $user->user_district,
                    'status'           =>  '1',
                    'created_at'       => $dateTime,
                    
                    ]);
                    return redirect()->back()->with('success', 'Attendance marked successfully.');
                }               
                $existingRecord = DB::connection($ob->db) ->table('user_attendence')->where('user_code', $user->user_code)->where('plan_code', 'PLA202411D113')->first();
                       
                if ($existingRecord) {
                    return redirect()->back()->with('error', 'User already marked as present for this plan.');
                }

                 DB::connection($ob->db)->table('user_attendence')->insert([
                 'plan_code'        => $planCode,
                 'user_code'        => $user->user_code,
                 'user_name'        => $user->user_name,
                 'user_mobile'      => $user->user_mobile,
                 'user_district'    => $user->user_district,
                 'status'           =>  '1',
                 'created_at'       => $dateTime,
                 
            ]);

                return redirect()->back()->with('success', 'Attendance marked successfully.');
            }else{
                return redirect()->back()->with('error', 'No User Found.');
            }
               
     }


}