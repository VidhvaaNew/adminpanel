<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use Carbon\Carbon;
use DB;


class AppInstalledController extends Controller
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

        $type = request()->query('type');

        if($type == 'support'){

            $vension = "12";

        }else{

            $vension = $this->version;

        }
       
        $ob = GetCommon::getUserDetails($request);
        $planDetail  = DB::connection($ob->db)->table('plan_details')->select('plan_code', 'plan_name', 'sub_title')->where('plan_status', '2')->get();

        return view('aspirant.appinstalled.view',  ['role' => $ob, 'v' => $vension, 'pageName' => $this->pageName, 'Enquiries' => $planDetail, 'type' => $type]);

    }

    public function store(Request $request)
    {

        //Store 

        $type = request()->query('type');

        if($type == 'support'){

            $vension = "12";

        }else{

            $vension = $this->version;

        }

        $ob = GetCommon::getUserDetails($request);

        $planCode = $request->plan_code;
        $paymentStatus = $request->payment_status;
        $passWord = $request->pass_word;
        
        $planDetails = DB::connection($ob->db)->table('plan_details')->select('plan_name','sub_title')->where('plan_code', $planCode)->first();

        if($passWord != "2421"){
    		return "<h3>Invalid Password...</h3>";
    	}

        $userPaymentDetails = DB::connection($ob->db)
        ->table('user_details')
        ->leftJoin('user_payment_details', 'user_payment_details.user_code', '=', 'user_details.user_code')
        ->select(
            'user_details.user_name',
            'user_details.user_mobile',
            'user_details.created_at',
            DB::raw('COALESCE(user_payment_details.created_at, NULL) as payment_date') // Ensures NULL if no payment record
        )
        ->when($paymentStatus == 0, function ($query) {
            return $query->where(function ($q) {
                $q->where('user_payment_details.payment_status', 'CAPTURED');
            });
        }, function ($query) {
            return $query->where(function ($q) {
                $q->whereNull('user_payment_details.payment_status') // Include users with no payment details
                  ->orWhere('user_payment_details.payment_status', '!=', 'CAPTURED');
            });
        })
        ->when($request->from_date_time, function ($query) use ($request) {
            return $query->where('user_details.created_at', '>=', $request->from_date_time);
        })
        ->when($request->to_date_time, function ($query) use ($request) {
            return $query->where('user_details.created_at', '<=', $request->to_date_time);
        })
        ->orderBy('user_details.created_at', 'desc')
        ->get();    


        $totalCount = count($userPaymentDetails);

        return view('aspirant.appinstalled.list',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'userPaymentDetails' => $userPaymentDetails, 'planCode' => $planCode, 'planDetails' => $planDetails, 'paymentStatus' => $paymentStatus, 'from_date_time' => $request->from_date_time, 'to_date_time' => $request->to_date_time, 'totalCount' => $totalCount, 'type' => $type]);
       
    }

  
    public function downloadExcel(Request $request, $planCode, $paymentStatus, $from_date_time, $to_date_time)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = base64_decode($planCode);
        $planDetail = DB::connection($ob->db)->table('plan_details')->where('plan_code', $planCode)->first();

        if(empty($planDetail)) {
            return "No Plan Found..";
        }
        $planName = $planDetail->plan_name;
        $paymentStatus = $paymentStatus;

        $userPaymentDetails = DB::connection($ob->db)
        ->table('user_details')
        ->leftJoin('user_payment_details', 'user_payment_details.user_code', '=', 'user_details.user_code')
        ->select(
            'user_details.user_name',
            'user_details.user_mobile',
            'user_details.created_at',
            DB::raw('COALESCE(user_payment_details.created_at, NULL) as payment_date') // Ensures NULL if no payment record
        )
        ->when($paymentStatus == 0, function ($query) {
            return $query->where(function ($q) {
                $q->where('user_payment_details.payment_status', 'CAPTURED');
            });
        }, function ($query) {
            return $query->where(function ($q) {
                $q->whereNull('user_payment_details.payment_status') // Include users with no payment details
                  ->orWhere('user_payment_details.payment_status', '!=', 'CAPTURED');
            });
        })
        ->when($request->from_date_time, function ($query) use ($request) {
            return $query->where('user_details.created_at', '>=', $request->from_date_time);
        })
        ->when($request->to_date_time, function ($query) use ($request) {
            return $query->where('user_details.created_at', '<=', $request->to_date_time);
        })
        ->orderBy('user_details.created_at', 'desc')
        ->get();    

    
       

        $totalCount = count($userPaymentDetails);

        $filename = $planCode."payment_success_app_not_installed".date('Y-m-d').".xls";
        //$contents = "<tr><td>testdata1</td><td>testdata2 </td> <td>testdata2 </td> </tr> \n";
        header('Content-type: application/ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename='.$filename);
        
        //echo $contents;

        $contents = "No \t User Name \t User Mobile \t App Installed Date \t Payment Date\n";
        $j = 1;
        foreach ($userPaymentDetails as $appinstalled) 
        {

            $paymentDate = $appinstalled->payment_date == null ? '' : Carbon::parse($appinstalled->payment_date)->format('d-m-Y h:i A');

            $contents .= "".$j." \t ";
            $contents .= "".$appinstalled->user_name." \t ";
            $contents .= "".$appinstalled->user_mobile." \t ";
            $contents .= "".Carbon::parse($appinstalled->created_at)->format('d-m-Y h:i A')." \t ";
            $contents .= "".$paymentDate." \t ";

            $contents .= " \n";

            $j++;
        }

        echo $contents;

    }


 }