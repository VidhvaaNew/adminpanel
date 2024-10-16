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

        if($planCode == "PLA2024BIBLE8" || $planCode == "PLA2024BIBLE9"){
            $enquiryDetail = DB::connection($this->mdb)->table('bible_enquiry')->where('plan_code', $planCode)->orderBy('created_at', 'DESC')->get();
        }
        else{
            $enquiryDetail = DB::connection($this->mdb)->table('bible_enquiry')->where('plan_code', $planCode)->orderBy('created_at', 'DESC')->get();
        }
        $totalCount    = count($enquiryDetail);

        return view('bible.dmarketing.enquiry.mongo_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => $pageType,
                                                'planName' => $planDetail->plan_name, 'payments' => $enquiryDetail, 'totalCount' => $totalCount]);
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

        $enquiryDetail = array();
        if($planCode == "PLA2024BIBLE8" || $planCode == "PLA2024BIBLE9"){
            $enquiryDetail = DB::connection($this->mdb)->table('bible_enquiry')->where('plan_code', $planCode)->get();
        }
        else{
            $enquiryDetail = DB::connection($this->mdb)->table('bible_enquiry')->where('plan_code', $planCode)->get();
        }

        $sql  = "SELECT user_code, user_mobile FROM prayer_development.user_details where user_code  IN ";
        $sql .= "(select user_code from prayer_development.user_plan_details where plan_code = '". $planCode. "' ) ";

        $userDetails = DB::connection($this->db)->select($sql);

        $userData = array();
        if(count($userDetails) > 0){
            foreach ($userDetails as $up){
                $userData[] = $up->user_mobile;
            }
        }

        $data = array();
        if(count($enquiryDetail) > 0){
            foreach ($enquiryDetail as $enq) {
                $subscribed = (in_array($enq['user_mobile'], $userData)) ? true : false;
                if($subscribed){
                    array_push($data, ['uN' => $enq['user_name'], 'uM' => $enq['user_mobile'], 'uE' => $enq['user_email'],
                                    'uP' => $enq['paris'], 'uD' => $enq['created_at']->toDateTime()->format("Y-m-d H:i:s")]);
                }
            }
        }

        $totalCount = count($data);

        return view('bible.dmarketing.enquiry.register.two', ['role' => $ob,'v' => $this->version,'pageName' => $this->pageName,
                                                            'pageType' => $pageType, 'payments' => $data, 'totalCount' => $totalCount]);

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

        $enquiryDetail = array();
        if($planCode == "PLA2024BIBLE8" || $planCode == "PLA2024BIBLE9"){
            $enquiryDetail = DB::connection($this->mdb)->table('bible_enquiry')->where('plan_code', $planCode)->get();
        }
        else{
            $enquiryDetail = DB::connection($this->mdb)->table('bible_enquiry_details')->where('plan_code', $planCode)->get();
        }

        $sql  = "SELECT user_code, user_mobile FROM prayer_development.user_details where user_code  IN ";
        $sql .= "(select user_code from prayer_development.user_plan_details where plan_code = '". $planCode. "' ) ";

        $userDetails = DB::connection($this->db)->select($sql);

        $userData = array();
        if(count($userDetails) > 0){
            foreach ($userDetails as $up){
                $userData[] = $up->user_mobile;
            }
        }

        $data = array();
        if(count($enquiryDetail) > 0){
            foreach ($enquiryDetail as $enq) {
                $subscribed = (in_array($enq['user_mobile'], $userData)) ? true : false;
                if(!$subscribed){
                    array_push($data, ['uN' => $enq['user_name'], 'uM' => $enq['user_mobile'], 'uE' => $enq['user_email'],
                                    'uP' => $enq['paris'], 'uD' => $enq['created_at']->toDateTime()->format("Y-m-d H:i:s")]);
                }
            }
        }

        $totalCount = count($data);

        return view('bible.dmarketing.enquiry.notregister.two', ['role' => $ob,'v' => $this->version,'pageName' => $this->pageName,
                                                            'pageType' => $pageType, 'payments' => $data, 'totalCount' => $totalCount]);

    }
}