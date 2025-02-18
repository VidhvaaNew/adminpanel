<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\PaytmChecksum;

use App\Models\Aspirant\Staging\UserDetail;
use App\Models\Aspirant\Staging\UserCompaignDetail;
use App\Models\Aspirant\Staging\UserPlanDetail;
use App\Models\Aspirant\Staging\FreeUserExamDetail;

use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PaymentTransaction;

use App\Models\Mongodb\CompaignTnpscGroup4;
use App\Models\Mongodb\EnquiryDetail;

use App\Models\Aspirant\Staging\UserPaymentDetail;
use App\Models\Aspirant\Staging\LogDetail;

use DB;

use Session;
use Razorpay\Api\Api;

class MongoEnquiryController extends Controller
{
    public $version = '9';
    public $pageName = "DM Enquiry";
    private $mdb = "mongodb";
    public function __construct() {
        $this->middleware('validAspirant');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planDetail  = DB::connection($ob->db)->table('plan_details')->select('plan_code', 'plan_name', 'sub_title')->where('plan_status', '2')->get();

        return view('aspirant.dmarketing.enquiry.mongo_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'Enquiries' => $planDetail]);
    }
    public function registerindex(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planDetail  = DB::connection($ob->db)->table('plan_details')->select('plan_code', 'plan_name')->where('plan_status', '2')->get();

        return view('aspirant.dmarketing.enquiry.register.one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'Enquiries' => $planDetail]);
    }
    public function notregisterindex(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planDetail  = DB::connection($ob->db)->table('plan_details')->select('plan_code', 'plan_name')->where('plan_status', '2')->get();

        return view('aspirant.dmarketing.enquiry.notregister.one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'Enquiries' => $planDetail]);
    }
    public function view(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planCode = trim($request->page_type);
        $passWord = trim($request->pass_word);
        $pageType = "";

        if($passWord != "2421"){
            return "<h3>Invalid Password...</h3>";
        }


        $paidUserDetails = DB::connection($ob->db)->select("SELECT user_mobile FROM admin_development.user_details 
                                                        where user_code in (select user_code from admin_development.user_plan_details 
                                                        where plan_code = '".$planCode."')");
        $paidUsers = array();
        if(count($paidUserDetails) > 0){
            foreach($paidUserDetails as $up){
                $paidUsers[] = $up->user_mobile;
            }
        }

        $enquiryDetail = DB::connection($this->mdb)->table('enquiry_details')->where('plan_code', $planCode)->get();
        $totalCount    = count($enquiryDetail);
        $subscribed    = 0;
        $unSubscribed  = 0;

        foreach($enquiryDetail as $enq){
            $status = (in_array($enq['user_mobile'], $paidUsers)) ? true : false;
            if($status){
                $subscribed++;
            }
            else{
                $unSubscribed++;
            }
        }


        $whatsAppNames = array();
        foreach($enquiryDetail as $enq){
            if($enq['user_name'] == "Vidhvaauser"){
                $userDetail = DB::connection($ob->db)
                    ->table('user_details')
                    ->select('user_name', 'user_mobile')
                    ->where('user_mobile', $enq['user_mobile'])
                    ->first();
        
                // Check if $userDetail is not null before accessing properties
                $whatsAppNames[$enq['user_mobile']] = $userDetail ? $userDetail->user_name : null;
            }
        }
        

        return view('aspirant.dmarketing.enquiry.mongo_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => $pageType,
                                                            'payments' => $enquiryDetail, 'totalCount' => $totalCount, 'paidUsers' => $paidUsers,
                                                            'planCode' => $planCode, 'paid' => $subscribed, 'unPaid' => $unSubscribed, 'whatsAppNames' => $whatsAppNames]);
    }
    public function registerview(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planCode = trim($request->page_type);
        $passWord = trim($request->pass_word);
        $pageType = "";

        if($passWord != "2421"){
            return "<h3>Invalid Password...</h3>";
        }

        $paidUserDetails = DB::connection($ob->db)->select("SELECT user_mobile FROM admin_development.user_details 
                                                        where user_code in (select user_code from admin_development.user_plan_details 
                                                        where plan_code = '".$planCode."')");
        $paidUsers = array();
        if(count($paidUserDetails) > 0){
            foreach($paidUserDetails as $up){
                $paidUsers[] = $up->user_mobile;
            }
        }

        $enquiryDetail = DB::connection($this->mdb)->table('enquiry_details')->where('plan_code', $planCode)->get();

        $totalCount  = count($enquiryDetail);
        $subscribed  = 0;
        $finalUsers  = array();

        foreach($enquiryDetail as $enq){
            $status = (in_array($enq['user_mobile'], $paidUsers)) ? true : false;
            if($status) {
                $subscribed++;
                array_push($finalUsers, ['name' => $enq['user_name'], 'mobile' => $enq['user_mobile'], 
                                                'email' => $enq['user_email'], 'created_at' => $enq['created_at']->toDateTime()->format("Y-m-d H:i:s")]);
            }
        }

        if(!empty($finalUsers)){
            usort($finalUsers, function ($a, $b) {return $a['created_at'] < $b['created_at'];});
        }

        
        return view('aspirant.dmarketing.enquiry.register.two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                            'pageType' => $pageType, 'payments' => $finalUsers, 'totalCount' => $totalCount, 
                                                             'planCode' => $planCode, 'paid' => $subscribed]);
    }
    
    public function notregisterview(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planCode = trim($request->page_type);
        $passWord = trim($request->pass_word);
        $pageType = "";

        if($passWord != "2421"){
            return "<h3>Invalid Password...</h3>";
        }

        $paidUserDetails = DB::connection($ob->db)->select("SELECT user_mobile FROM admin_development.user_details 
                                                        where user_code in (select user_code from admin_development.user_plan_details 
                                                        where plan_code = '".$planCode."')");
        $paidUsers = array();
        if(count($paidUserDetails) > 0){
            foreach($paidUserDetails as $up){
                $paidUsers[] = $up->user_mobile;
            }
        }

        $enquiryDetail = DB::connection($this->mdb)->table('enquiry_details')->where('plan_code', $planCode)->get();

        $totalCount  = count($enquiryDetail);
        $subscribed  = 0;
        $finalUsers  = array();

        foreach($enquiryDetail as $enq){
            $status = (in_array($enq['user_mobile'], $paidUsers)) ? true : false;
            if(!$status) {
                $subscribed++;
                array_push($finalUsers, ['name' => $enq['user_name'], 'mobile' => $enq['user_mobile'], 
                                                'email' => $enq['user_email'], 'created_at' => $enq['created_at']->toDateTime()->format("Y-m-d H:i:s")]);
            }
        }

        if(!empty($finalUsers)){
            usort($finalUsers, function ($a, $b) {return $a['created_at'] < $b['created_at'];});
        }

        
        return view('aspirant.dmarketing.enquiry.notregister.two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                            'pageType' => $pageType, 'payments' => $finalUsers, 'totalCount' => $totalCount, 
                                                             'planCode' => $planCode, 'paid' => $subscribed]);
    }
}