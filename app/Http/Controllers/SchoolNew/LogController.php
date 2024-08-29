<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Models\SchoolV2\LogDetail;
use Illuminate\Support\Facades\Session;
use DB;
class LogController extends Controller
{
    public function __construct() {
           $this->middleware('validSchoolV2');
    }

    public function adminwiseindex(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('newschool.logdetails.adminwise',  ['role' => $ob, 'output' => '', 'v' => '17', 'pageName' => 'Log Details | Adminwise' ]);
    }
    public function userwiseindex(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('newschool.logdetails.userwise',  ['role' => $ob, 'output' => '', 'v' => '18', 'pageName' => 'Log Details | Userwise' ]);
    }
    public function viewadmin(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $fromdate = ($request->fromdate);
        $todate   = ($request->todate);
        $logtype  = ($request->logtype);

        $logdetails = new LogDetail($ob->db);
      
       $logDetailcheck = $logdetails->whereBetween(DB::raw("(DATE_FORMAT(log_details.created_at,'%Y-%m-%d'))"),[$fromdate, $todate])->first();
       if(empty($logDetailcheck)){
        return redirect()->back()->with('alertdangers', 'Sorry no data...!');
       }

       if($logtype=="All"){
           
        $logDetail = $logdetails
                        ->join('user_details', 'user_details.user_code', '=', 'log_details.user_code')
                        ->whereBetween(DB::raw("(DATE_FORMAT(log_details.created_at,'%Y-%m-%d'))"),[$fromdate, $todate])
                        ->select('log_details.log_type as logtype','log_details.log_data as logdata','log_details.created_at as createdat','log_details.updated_at as updatedat','user_details.user_code as usercode','user_details.user_name as username','user_details.user_email as usermail','user_details.user_district as userdistrict','user_details.user_state as userstate','user_details.user_mobile as usermobile' )
                        ->paginate(20);//echo $materialDetail;

        }else{
        $logDetail = $logdetails
                        ->where(DB::raw("log_type"),[$logtype])
                        ->join('user_details', 'user_details.user_code', '=', 'log_details.user_code')
                       
                        ->whereBetween(DB::raw("(DATE_FORMAT(log_details.created_at,'%Y-%m-%d'))"),[$fromdate, $todate])
                        ->select('log_details.log_type as logtype','log_details.log_data as logdata','log_details.created_at as createdat','log_details.updated_at as updatedat','user_details.user_code as usercode','user_details.user_name as username','user_details.user_email as usermail','user_details.user_district as userdistrict','user_details.user_state as userstate','user_details.user_mobile as usermobile' )
                        ->paginate(20);//echo $materialDetail;
        }

        return view('newschool.logdetails.adminlogview',  ['role' => $ob, 'output' => '', 'v' => '18', 'pageName' => 'Log Details | Userwise', 'categories' =>$logDetail,'fromdate' =>$fromdate, 'todate' =>$todate]);
    }
    public function viewuser(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $mobileno   = ($request->mobileno);
        $logdetails = new LogDetail($ob->db);
        
        $logDetailcheck = $logdetails
                        ->join('user_details', 'user_details.user_code', '=', 'log_details.user_code')
                        ->where('user_details.user_mobile','=', $mobileno)
                        ->select('log_details.log_type as logtype','log_details.log_data as logdata','log_details.created_at as createdat','log_details.updated_at as updatedat',
                                'user_details.user_code as usercode','user_details.user_name as username','user_details.user_email as usermail',
                                'user_details.user_district as userdistrict','user_details.user_state as userstate','user_details.user_mobile as usermobile' )
                        ->first();
        if(empty($logDetailcheck)){
            return redirect()->back()->with('alertdangers', 'Sorry no data...!');
        }

        $logDetail =  $logdetails
                        ->join('user_details', 'user_details.user_code', '=', 'log_details.user_code')
                        ->where('user_details.user_mobile','=', $mobileno)
                        ->select('log_details.log_type as logtype','log_details.log_data as logdata','log_details.created_at as createdat','log_details.updated_at as updatedat',
                            'user_details.user_code as usercode','user_details.user_name as username','user_details.user_email as usermail',
                            'user_details.user_district as userdistrict','user_details.user_state as userstate','user_details.user_mobile as usermobile' )
                        ->paginate(20);
        return view('newschool.logdetails.userlogview',  ['role' => $ob, 'output' => '', 'v' => '18', 'pageName' => 'Log Details | Userwise', 'categories' =>$logDetail]);
    }

}