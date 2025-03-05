<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\PaytmChecksum;
use App\Models\Mongodb\CompaignTnpscGroup4;
use App\Models\Mongodb\EnquiryDetail;
use DB;
use Session;
use Razorpay\Api\Api;


class DmPaidWebController extends Controller
{
	public $version = '9';
	public $pageName = "DM Enquiry";
    public $db = "prayer-db";
    public $adb = "prod-asp-db";
    private $mdb = "mongodb";
	public function __construct()
    {
        $this->middleware('validBible');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function razorPayFailedOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planDetail  = DB::connection($this->db)->table('plan_details')->select('plan_code', 'plan_name')->where('plan_status', '2')->get();
        return view('bible.dmarketing.razor.failed_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'planDetails' => $planDetail]);
    } 

    public function razorPayFailedTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $passWord = trim($request->pass_word);
        $fromDate = trim($request->from_date);
        $toDate   = trim($request->to_date);
        $pageType = "";

        if($passWord != "2421"){
            return "<h3>Invalid Password...</h3>";
        }

        // $from = $userDate. " 00:00:00";
        // $to   = $userDate. " 23:59:59";

        $razorDetails  = DB::connection($this->adb)->table('razorpay_all_payments')->where('plan_code', $planCode)->whereBetween('created_at', [$fromDate, $toDate])
                                                        ->where(function ($query) {
                                                            $query->where('pay_status', '=', 'created')
                                                                  ->orWhere('pay_status', '=', 'failed');
                                                        })->get();

        $planDetail  = DB::connection($this->db)->table('plan_details')->select('plan_name')->where('plan_code', $planCode)->first();
        $count = count($razorDetails);
        return view('bible.dmarketing.razor.failed_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'razorDetails' => $razorDetails, 
                                                'planName' => $planDetail->plan_name,'fromDate'=>$fromDate,'toDate'=>$toDate,  'planCode' => $planCode,'count'=>$count]);
    } 

    public function appFailedOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planDetail  = DB::connection($this->db)->table('plan_details')->select('plan_code', 'plan_name')->where('plan_status', '2')->get();
        return view('bible.dmarketing.razor.app_failed_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'planDetails' => $planDetail]);
    } 


    public function appFailedTwo(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $passWord = trim($request->pass_word);
        $userDate = trim($request->user_date);
        $pageType = "";

        if($passWord != "2421"){
            return "<h3>Invalid Password...</h3>";
        }

        $from = $userDate. " 00:00:00";
        $to   = $userDate. " 23:59:59";

        $razorDetails  = DB::connection($this->db)->select("SELECT 
                                                                a.user_code, b.user_name, b.user_mobile, b.user_email, b.user_district, b.user_state, count(a.user_code) as no_times
                                                            FROM
                                                                prayer_development.payment_transactions as a
                                                                left join prayer_development.user_details as b on b.user_code = a.user_code
                                                            WHERE
                                                                a.plan_code = '".$planCode."'
                                                                    AND (a.payment_status = 'false' OR a.payment_status = 'PENDING') 
                                                                    AND (a.created_at between '".$from."' AND '".$to."')
                                                                    AND a.user_code NOT IN (select user_code from prayer_development.user_plan_details where plan_code = '".$planCode."')
                                                                    GROUP BY a.user_code;");

        $planDetail  = DB::connection($this->db)->table('plan_details')->select('plan_name')->where('plan_code', $planCode)->first();

        return view('bible.dmarketing.razor.app_failed_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'razorDetails' => $razorDetails, 
                                                'planName' => $planDetail->plan_name, 'userDate' => $userDate, 'planCode' => $planCode]);
    } 
    
}