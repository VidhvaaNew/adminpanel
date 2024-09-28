<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Models\Aspirant\Staging\LogDetail;
use Illuminate\Support\Facades\Session;
use DB;
class LogController extends Controller
{
    public function __construct() {
           $this->middleware('validAspirant');
    }

    public function adminwiseindex(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.logdetails.adminwise',  ['role' => $ob, 'output' => '', 'v' => '17', 'pageName' => 'Log Details | Adminwise' ]);
    }
    public function userwiseindex(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.logdetails.userwise',  ['role' => $ob, 'output' => '', 'v' => '18', 'pageName' => 'Log Details | Userwise' ]);
    }
    public function viewadmin(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $fromDate = ($request->fromdate);
        $toDate  = ($request->todate);
        $logtype  = ($request->logtype);

        $logdetails = new LogDetail();
        $logdetails->setConnection($ob->db);
      
       $logDetailcheck = $logdetails->whereBetween(DB::raw("(DATE_FORMAT(log_details.created_at,'%Y-%m-%d'))"),[$fromDate, $toDate])->first();
       if(empty($logDetailcheck)){
        return redirect()->back()->with('alertdangers', 'Sorry no data...!');
       }

       if($logtype=="All"){
           
        $logDetail = $logdetails
                        ->join('user_details', 'user_details.user_code', '=', 'log_details.user_code')
                        ->whereBetween(DB::raw("(DATE_FORMAT(log_details.created_at,'%Y-%m-%d'))"),[$fromDate, $toDate])
                        ->select('log_details.log_type as logtype','log_details.log_data as logdata','log_details.created_at as createdat','log_details.updated_at as updatedat','user_details.user_code as usercode','user_details.user_name as username','user_details.user_email as usermail','user_details.user_district as userdistrict','user_details.user_state as userstate','user_details.user_mobile as usermobile')
                        ->orderBy('log_details.id',"desc")
                        ->paginate(20);//echo $materialDetail;

        }else{
        $logDetail = $logdetails
                        ->where(DB::raw("log_type"),[$logtype])
                        ->join('user_details', 'user_details.user_code', '=', 'log_details.user_code')
                       
                        ->whereBetween(DB::raw("(DATE_FORMAT(log_details.created_at,'%Y-%m-%d'))"),[$fromdate, $todate])
                        ->select('log_details.log_type as logtype','log_details.log_data as logdata','log_details.created_at as createdat','log_details.updated_at as updatedat','user_details.user_code as usercode','user_details.user_name as username','user_details.user_email as usermail','user_details.user_district as userdistrict','user_details.user_state as userstate','user_details.user_mobile as usermobile' )
                        ->paginate(20);//echo $materialDetail;
        }

        return view('aspirant.logdetails.adminlogview',  ['role' => $ob, 'output' => '', 'v' => '18', 'pageName' => 'Log Details | Userwise', 'categories' =>$logDetail,'fromdate' =>$fromDate, 'todate' =>$toDate]);
    }
    public function viewuser(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $mobileno   = ($request->mobileno);
        $logdetails = new LogDetail();
        $logdetails->setConnection($ob->db);
        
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
        return view('aspirant.logdetails.userlogview',  ['role' => $ob, 'output' => '', 'v' => '18', 'pageName' => 'Log Details | Userwise', 'categories' =>$logDetail]);
    }

}
