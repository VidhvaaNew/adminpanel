<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use Carbon\Carbon;
use DB;



class AppNotInstalledController extends Controller
{
	public $version = '9';
	public $pageName = "DM Enquiry";
	public function __construct()
    {
        $this->middleware('validAspirant');
       $this->middleware('validRole:ADMIN,DMARKETING,SUPPORT,TELECALLING');
    }

	public function index(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);

        $type = request()->query('type');

        if($type == 'support'){

            $version = "12";

        }else{

            $version = $this->version;

        }
        $planDetail  = DB::connection($ob->db)->table('plan_details')->select('plan_code', 'plan_name', 'sub_title')->where('plan_status', '2')->get();

        return view('aspirant.appnotinstalled.view',  ['role' => $ob, 'v' => $version, 'pageName' => $this->pageName, 'Enquiries' => $planDetail, 'type' => $type]);

    }

    public function store(Request $request)
    {

        //Store 

        $ob = GetCommon::getUserDetails($request);

        $type = request()->query('type');

        if($type == 'support'){

            $version = "12";

        }else{

            $version = $this->version;

        }

        $planCode = $request->plan_code;
        $paymentStatus = $request->payment_status;
        $appStatus = $request->app_status;

        $passWord = $request->pass_word;

        
        $planDetails = DB::connection($ob->db)->table('plan_details')->select('plan_name','sub_title')->where('plan_code', $planCode)->first();

        if($passWord != "2421"){
    		return "<h3>Invalid Password...</h3>";
    	}

        $razorpayPayment = DB::connection($ob->db)->table('razorpay_all_payments')
        ->leftJoin('plan_details', function($join) {
            $join->on(DB::raw("BINARY plan_details.plan_code"), '=', DB::raw("BINARY razorpay_all_payments.plan_code"));
        })
        ->select('razorpay_all_payments.*', 'plan_details.plan_name', 'plan_details.sub_title')
        ->whereRaw('razorpay_all_payments.plan_code COLLATE utf8mb4_unicode_ci = ?', [$planCode])
        ->whereRaw('razorpay_all_payments.pay_status COLLATE utf8mb4_unicode_ci = ?', [$paymentStatus])
        ->whereRaw('razorpay_all_payments.app_status COLLATE utf8mb4_unicode_ci = ?', [$appStatus])
        ->when($request->from_date_time, function ($query) use ($request) {
            return $query->where('razorpay_all_payments.created_at', '>=', $request->from_date_time);
        })
        ->when($request->to_date_time, function ($query) use ($request) {
            return $query->where('razorpay_all_payments.created_at', '<=', $request->to_date_time);
        })
        ->orderBy('razorpay_all_payments.created_at','desc')->get();


        return view('aspirant.appnotinstalled.list',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'razorpayPayment' => $razorpayPayment, 'planCode' => $planCode, 'planDetails' => $planDetails, 'paymentStatus' => $paymentStatus, 'appStatus' => $appStatus, 'from_date_time' => $request->from_date_time, 'to_date_time' => $request->to_date_time, 'type' => $type]);
       
    }

  
    public function downloadExcel(Request $request, $planCode, $paymentStatus, $appStatus, $from_date_time, $to_date_time)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = base64_decode($planCode);
        $planDetail = DB::connection($ob->db)->table('plan_details')->where('plan_code', $planCode)->first();

        if(empty($planDetail)) {
            return "No Plan Found..";
        }
        $planName = $planDetail->plan_name;
        $paymentStatus = $paymentStatus;
        $appStatus = $appStatus;

        $razorpayPayment = DB::connection($ob->db)
        ->table('razorpay_all_payments')
        ->leftJoin('plan_details', function ($join) {
            $join->on(DB::raw("BINARY plan_details.plan_code"), '=', DB::raw("BINARY razorpay_all_payments.plan_code"));
        })
        ->select('razorpay_all_payments.*','plan_details.plan_name','plan_details.sub_title')
        ->where('razorpay_all_payments.plan_code', $planCode)
        ->where('razorpay_all_payments.pay_status', $paymentStatus)
        ->where('razorpay_all_payments.app_status', $appStatus)
        ->when(isset($from_date_time), function ($query) use ($from_date_time) {
            return $query->where('razorpay_all_payments.created_at', '>=', $from_date_time);
        })
        ->when(isset($to_date_time), function ($query) use ($to_date_time) {
            return $query->where('razorpay_all_payments.created_at', '<=', $to_date_time);
        })
        ->orderBy('razorpay_all_payments.created_at', 'desc')
        ->get();
    
       

        $totalCount = count($razorpayPayment);

        $filename = $planCode."payment_success_app_not_installed".date('Y-m-d').".xls";
        //$contents = "<tr><td>testdata1</td><td>testdata2 </td> <td>testdata2 </td> </tr> \n";
        header('Content-type: application/ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename='.$filename);
        
        //echo $contents;

      

        $contents = "No \t Mobile No \t Plan Amount \t Payment Date \n";
        $j = 1;
        foreach ($razorpayPayment as $appNotInstalled) 
        {

            $paymentNo =  $appNotInstalled->payment_no != '' ? $appNotInstalled->payment_no : $appNotInstalled->enter_no;
            $appStatus = $appNotInstalled->app_status == 0 ? 'App Not Installed' : 'App Installed';

            $contents .= "".$j." \t ";
            $contents .= "".$paymentNo." \t ";
            $contents .= "".$appNotInstalled->plan_amt." \t ";
            $contents .= "".Carbon::parse($appNotInstalled->created_at)->format('d-m-Y h:i A')." \t ";

            $contents .= " \n";

            $j++;
        }

        echo $contents;

    }


 }