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


class MongoEnquiryController extends Controller
{
    public $version = '9';
    public $pageName = "DM Enquiry";
    private $db = "prayer-db";
    private $mdb = "mongodb";
    public function __construct()
    {
        $this->middleware('validBible');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planDetail  = DB::connection($this->db)->table('plan_details')->select('plan_code', 'plan_name')->where('plan_status', '2')->get();

        return view('bible.dmarketing.enquiry.mongo_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                            'Enquiries' => $planDetail]);
    }
    public function registerindex(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planDetail  = DB::connection($this->db)->table('plan_details')->select('plan_code', 'plan_name')->where('plan_status', '2')->get();

        return view('bible.dmarketing.enquiry.register.one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                            'Enquiries' => $planDetail]);
    }
    public function notregisterindex(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planDetail  = DB::connection($this->db)->table('plan_details')->select('plan_code', 'plan_name')->where('plan_status', '2')->get();

        return view('bible.dmarketing.enquiry.notregister.one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                            'Enquiries' => $planDetail]);
    }
    public function appindex(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planDetail  = DB::connection($this->db)->table('plan_details')->select('plan_code', 'plan_name')->where('plan_status', '2')->get();

        return view('bible.dmarketing.enquiry.app_not_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'Enquiries' => $planDetail]);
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

        $planDetail  = DB::connection($this->db)->table('plan_details')->select('plan_name')->where('plan_code', $planCode)->first();

        if(empty($planDetail)){
            return "No Plan Found...";
        }

        $paidUserDetails = DB::connection($this->db)->select("SELECT user_mobile FROM prayer_development.user_details 
                                                        where user_code in (select user_code from prayer_development.user_plan_details 
                                                        where plan_code = '".$planCode."')");
        $paidUsers = array();
        if(count($paidUserDetails) > 0){
            foreach($paidUserDetails as $up){
                $paidUsers[] = $up->user_mobile;
            }
        }

        $enquiryDetail = DB::connection($this->mdb)->table('bible_enquiry')->where('plan_code', $planCode)->get();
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

        return view('bible.dmarketing.enquiry.mongo_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => $pageType,
                                                            'payments' => $enquiryDetail, 'totalCount' => $totalCount, 'paidUsers' => $paidUsers, 'planName' => $planDetail->plan_name, 
                                                            'planCode' => $planCode, 'paid' => $subscribed, 'unPaid' => $unSubscribed]);
    }
    public function registerview(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planCode = trim($request->page_type);
        $passWord = trim($request->pass_word);
        $pageType = "";

        if($passWord != "2421") {
         return "<h3>Invalid Password...</h3>";
        }

        $paidUserDetails = DB::connection($this->db)->select("SELECT user_mobile FROM prayer_development.user_details 
                                                        where user_code in (select user_code from prayer_development.user_plan_details 
                                                        where plan_code = '".$planCode."')");
        $paidUsers = array();
        if(count($paidUserDetails) > 0){
            foreach($paidUserDetails as $up){
                $paidUsers[] = $up->user_mobile;
            }
        }

        $enquiryDetail = DB::connection($this->mdb)->table('bible_enquiry')->where('plan_code', $planCode)->get();

        $totalCount  = count($enquiryDetail);
        $subscribed  = 0;
        $finalUsers  = array();

        foreach($enquiryDetail as $enq){
            $status = (in_array($enq['user_mobile'], $paidUsers)) ? true : false;
            if($status) {
                $subscribed++;
                $parish = (array_key_exists('paris', $enq)) ? $enq['paris'] : "-";
            
                array_push($finalUsers, ['name' => $enq['user_name'], 'mobile' => $enq['user_mobile'], 'parish' => $enq['paris'], 
                                                'email' => $enq['user_email'], 'created_at' => $enq['created_at']->toDateTime()->format("Y-m-d H:i:s")]);
            }
        }

        if(!empty($finalUsers)){
            usort($finalUsers, function ($a, $b) {return $a['created_at'] < $b['created_at'];});
        }

        
        return view('bible.dmarketing.enquiry.register.two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                            'pageType' => $pageType, 'payments' => $finalUsers, 'totalCount' => $totalCount, 
                                                             'planCode' => $planCode, 'paid' => $subscribed]);

    }

    public function notregisterview(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planCode = trim($request->page_type);
        $passWord = trim($request->pass_word);
        $pageType = "";

        if($passWord != "2421") {
         return "<h3>Invalid Password...</h3>";
        }

        $paidUserDetails = DB::connection($this->db)->select("SELECT user_mobile FROM prayer_development.user_details 
                                                        where user_code in (select user_code from prayer_development.user_plan_details 
                                                        where plan_code = '".$planCode."')");
        $paidUsers = array();
        if(count($paidUserDetails) > 0){
            foreach($paidUserDetails as $up){
                $paidUsers[] = $up->user_mobile;
            }
        }

        $enquiryDetail = DB::connection($this->mdb)->table('bible_enquiry')->where('plan_code', $planCode)->get();

        $totalCount  = count($enquiryDetail);
        $subscribed  = 0;
        $finalUsers  = array();

        foreach($enquiryDetail as $enq){
            $status = (in_array($enq['user_mobile'], $paidUsers)) ? true : false;
            if(!$status) {
                $subscribed++;
                $parish = (array_key_exists('paris', $enq)) ? $enq['paris'] : "-";
                array_push($finalUsers, ['name' => $enq['user_name'], 'mobile' => $enq['user_mobile'], 'parish' => $enq['paris'], 
                                                'email' => $enq['user_email'], 'created_at' => $enq['created_at']->toDateTime()->format("Y-m-d H:i:s")]);
            }
        }

        if(!empty($finalUsers)){
            usort($finalUsers, function ($a, $b) {return $a['created_at'] < $b['created_at'];});
        }

        
        return view('bible.dmarketing.enquiry.notregister.two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                            'pageType' => $pageType, 'payments' => $finalUsers, 'totalCount' => $totalCount, 
                                                             'planCode' => $planCode, 'paid' => $subscribed]);

    }

    public function appview(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planCode = trim($request->page_type);
        $passWord = trim($request->pass_word);
        $pageType = "";

        if($passWord != "2421") {
         return "<h3>Invalid Password...</h3>";
        }

        $paidUserDetails = DB::connection($this->db)->select("SELECT IF(enter_no is null, payment_no, enter_no) as user_mobile FROM 
                                                    admin_development.razorpay_all_payments where plan_code = '".$planCode."' and pay_status = 'captured' and app_status = '0'");
        $paidUsers = array();
        if(count($paidUserDetails) > 0){
            foreach($paidUserDetails as $up){
                $paidUsers[] = $up->user_mobile;
            }
        }

        $enquiryDetail = DB::connection($this->mdb)->table('bible_enquiry')->where('plan_code', $planCode)->get();

        $totalCount  = 0;
        $subscribed  = 0;
        $finalUsers  = array();

        foreach($enquiryDetail as $enq){
            $status = (in_array($enq['user_mobile'], $paidUsers)) ? true : false;
            if($status) {
                $totalCount++;
                $parish = (array_key_exists('paris', $enq)) ? $enq['paris'] : "-";
                array_push($finalUsers, ['name' => $enq['user_name'], 'mobile' => $enq['user_mobile'], 'parish' => $enq['paris'], 
                                                'email' => $enq['user_email'], 'created_at' => $enq['created_at']->toDateTime()->format("Y-m-d H:i:s")]);
            }
        }

        if(!empty($finalUsers)){
            usort($finalUsers, function ($a, $b) {return $a['created_at'] < $b['created_at'];});
        }

        
        return view('bible.dmarketing.enquiry.app_not_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                            'pageType' => $pageType, 'payments' => $finalUsers, 'totalCount' => $totalCount, 
                                                             'planCode' => $planCode, 'paid' => $subscribed]);

    }
}