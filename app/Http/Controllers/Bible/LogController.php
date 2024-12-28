<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
// use App\Models\Aspirant\Staging\LogDetail;
use Illuminate\Support\Facades\Session;
use DB;
class LogController extends Controller
{   
    private $db = "prayer-db";
    public function __construct() {
           $this->middleware('validBible');
    }

    public function adminwiseindex(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('bible.logdetails.adminwise',  ['role' => $ob, 'output' => '', 'v' => '17', 'pageName' => 'Log Details | Adminwise' ]);
    }
    public function userwiseindex(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('bible.logdetails.userwise',  ['role' => $ob, 'output' => '', 'v' => '18', 'pageName' => 'Log Details | Userwise' ]);
    }
    public function viewadmin(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $fromDate = ($request->fromdate);

        $toDate  = ($request->todate);
        $logtype  = ($request->logtype);

       /* $logdetails = new LogDetail();
        $logdetails->setConnection($ob->db);*/
      
       $logDetailcheck = DB::connection($this->db)->table('log_details')->whereBetween(DB::raw("(DATE_FORMAT(log_details.created_at,'%Y-%m-%d'))"),[$fromDate, $toDate])->first();
       if(empty($logDetailcheck)){
        return redirect()->back()->with('alertdangers', 'Sorry no data...!');
       }

       if($logtype=="All"){
           
        $logDetail =    DB::connection($this->db)->table('log_details')
                        ->join('user_details', 'user_details.user_code', '=', 'log_details.user_code')
                        ->whereBetween(DB::raw("(DATE_FORMAT(log_details.created_at,'%Y-%m-%d'))"),[$fromDate, $toDate])
                        ->select('log_details.log_type as logtype','log_details.log_data as logdata','log_details.created_at as createdat','log_details.updated_at as updatedat','user_details.user_code as usercode','user_details.user_name as username','user_details.user_email as usermail','user_details.user_district as userdistrict','user_details.user_state as userstate','user_details.user_mobile as usermobile')
                        ->orderBy('log_details.id',"desc")
                        ->paginate(20);//echo $materialDetail;

        }else{
        $logDetail =     DB::connection($this->db)->table('log_details')
                        ->where(DB::raw("log_type"),[$logtype])
                        ->join('user_details', 'user_details.user_code', '=', 'log_details.user_code')
                       
                        ->whereBetween(DB::raw("(DATE_FORMAT(log_details.created_at,'%Y-%m-%d'))"),[$fromdate, $todate])
                        ->select('log_details.log_type as logtype','log_details.log_data as logdata','log_details.created_at as createdat','log_details.updated_at as updatedat','user_details.user_code as usercode','user_details.user_name as username','user_details.user_email as usermail','user_details.user_district as userdistrict','user_details.user_state as userstate','user_details.user_mobile as usermobile' )
                        ->paginate(20);//echo $materialDetail;
        }

        return view('bible.logdetails.adminlogview',  ['role' => $ob, 'output' => '', 'v' => '18', 'pageName' => 'Log Details | Userwise', 'categories' =>$logDetail,'fromdate' =>$fromDate, 'todate' =>$toDate]);
    }
    public function viewuser(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);
        $mobileno   = ($request->mobileno);
       /* $logdetails = new LogDetail();
        $logdetails->setConnection($ob->db);*/

        
        $logDetailcheck = DB::connection($this->db)->table('log_details')
                        ->join('user_details', 'user_details.user_code', '=', 'log_details.user_code')
                        ->where('user_details.user_mobile','=', $mobileno)
                        ->first();

        if(empty($logDetailcheck)){
            return redirect()->back()->with('alertdangers', 'Sorry no data...!');
        }

        $logDetail =  DB::connection($this->db)->table('log_details')
                        ->join('user_details', 'user_details.user_code', '=', 'log_details.user_code')
                        ->where('user_details.user_code','=', $logDetailcheck->user_code)
                        ->where('log_details.created_at', '>=',$request->fromdate)
                        ->select('log_details.log_type as logtype',
                            'log_details.log_data as logdata',
                            'log_details.created_at as createdat',
                            'log_details.updated_at as updatedat',
                            'user_details.user_code as usercode',
                            'user_details.user_name as username',
                            'user_details.user_email as usermail',
                            'user_details.user_district as userdistrict',
                            'user_details.user_state as userstate','user_details.user_mobile as usermobile' )
                        ->get();

        return view('bible.logdetails.userlogview',  ['role' => $ob, 'output' => '', 'v' => '18', 'pageName' => 'Log Details | Userwise', 'categories' =>$logDetail]);
    }

}
