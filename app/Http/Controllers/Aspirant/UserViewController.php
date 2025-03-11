<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Models\Aspirant\Staging\LogDetail;
use Illuminate\Support\Facades\Session;
use DB;

class UserViewController extends Controller
{
    public function __construct() {
        
    }

    public function viewUser(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.dmarketing.loguser.view',  ['role' => $ob, 'v' => '9', 'pageName' => "Find User", 'pageType' => "Find User"]);
    }


    public function viewLogData(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);
        $db = "prod-asp-db";

        $userMobile = trim($request->user_mobile);
        
        $userDetail = DB::connection($db)->table('user_details')->select('user_code', 'user_name', 'user_mpin')->where('user_mobile', $userMobile)->first();

        if(empty($userDetail)){
            return response()->json(['Status' => false, 'Message' => "No User Found for this Mobile No"], 200);
        }

        $userName = $userDetail->user_name;
        $userMpin = $userDetail->user_mpin;
         $planCode = "PLA202502D115";

        $regDetail = DB::connection($db)->table('user_payment_details')->select('register_no')->where('user_code', $userDetail->user_code)->where('plan_code',$planCode)->first();

        if(empty($regDetail)){
            return response()->json(['Status' => false, 'Message' => "Register No not found"], 200);
        }

        $regNo = $regDetail->register_no;

      $userDetail1 = DB::connection($db)->table('log_details')->where('user_code', $userDetail->user_code)->where('created_at', '>=', '2025-03-07 17:00:00')->get();
                  

       

        /*$userDetail1 = DB::connection($db)->table('user_details')
        ->leftJoin('log_details', 'log_details.user_code', 'user_details.user_code')
        ->select('log_type', 'log_data', 'log_details.created_at','user_mpin')
        ->where('user_mobile', $userMobile)
        ->whereDate('log_details.created_at', DB::raw('CURDATE()'))
        ->whereRaw("TIME(log_details.created_at) > '17:00:00'")
        ->get();*/
    
        
        
        return response()->json(['Status' => true, 'Message' => 'success', 'Data' => $userDetail1, 'userRegNo'=>$regNo, 'userMpin' => $userMpin, 'userName' => $userName], 200);
    }
}
