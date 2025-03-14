<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use Carbon\Carbon;
use MongoDB\BSON\UTCDateTime;
use DB;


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
        $type = request()->query('type');

        if($type == 'support'){

            $version = "12";

        }else{

            $version = $this->version;

        }
        $planDetail  = DB::connection($ob->db)->table('plan_details')->select('plan_code', 'plan_name', 'sub_title')->where('plan_status', '2')->get();

        return view('aspirant.dmarketing.enquiry.mongo_one',  ['role' => $ob, 'v' => $version, 'pageName' => $this->pageName, 'Enquiries' => $planDetail, 'type' => $type]);
    }
    public function registerindex(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $type = request()->query('type');

        if($type == 'support'){

            $version = "12";

        }else{

            $version = $this->version;

        }
        $planDetail  = DB::connection($ob->db)->table('plan_details')->select('plan_code', 'plan_name')->where('plan_status', '2')->get();

        return view('aspirant.dmarketing.enquiry.register.one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'Enquiries' => $planDetail, 'type' => $type]);
    }
    public function notregisterindex(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $type = request()->query('type');

        if($type == 'support'){

            $version = "12";

        }else{

            $version = $this->version;

        }
        $planDetail  = DB::connection($ob->db)->table('plan_details')->select('plan_code', 'plan_name')->where('plan_status', '2')->get();

        return view('aspirant.dmarketing.enquiry.notregister.one',  ['role' => $ob, 'v' => $version, 'pageName' => $this->pageName, 'Enquiries' => $planDetail, 'type' => $type]);
    }
    public function view(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);

        $type = request()->query('type');

        if($type == 'support'){

            $version = "12";

        }else{

            $version = $this->version;

        }
        $planCode = trim($request->page_type);
        $passWord = trim($request->pass_word);
        $from_date_time = $request->from_date_time;
        $to_date_time = $request->to_date_time;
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


        $fromDateTime = $from_date_time 
        ? Carbon::createFromFormat('Y-m-d H:i:s', $from_date_time)->toDateTime() 
        : now()->toDateTime();
    
         $toDateTime = $to_date_time 
             ? Carbon::createFromFormat('Y-m-d H:i:s', $to_date_time)->toDateTime() 
             : now()->toDateTime();
         
         $enquiryDetail = DB::connection($this->mdb)
             ->table('enquiry_details')
             ->where('plan_code', $planCode)
             ->where('user_email', '!=', 'testuser@vidhvaa.com')
             ->whereBetween('created_at', [
                 new UTCDateTime($fromDateTime),
                 new UTCDateTime($toDateTime)
             ])
             ->get();



        // $enquiryDetail = DB::connection($this->mdb)->table('enquiry_details')->where('plan_code', $planCode)->get();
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

        return view('aspirant.dmarketing.enquiry.mongo_two',  ['role' => $ob, 'v' => $version, 'pageName' => $this->pageName, 'pageType' => $pageType,
                                                            'payments' => $enquiryDetail, 'totalCount' => $totalCount, 'paidUsers' => $paidUsers,
                                                            'planCode' => $planCode, 'paid' => $subscribed, 'unPaid' => $unSubscribed, 'whatsAppNames' => $whatsAppNames, 'from_date_time' => $from_date_time, 'to_date_time' => $to_date_time, 'type' => $type]);
    }
    public function registerview(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $type = request()->query('type');

        if($type == 'support'){

            $version = "12";

        }else{

            $version = $this->version;

        }
        $planCode = trim($request->page_type);
        $passWord = trim($request->pass_word);
        $from_date_time = $request->from_date_time;
        $to_date_time = $request->to_date_time;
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

        $fromDateTime = $from_date_time 
        ? Carbon::createFromFormat('Y-m-d H:i:s', $from_date_time)->toDateTime() 
        : now()->toDateTime();
    
         $toDateTime = $to_date_time 
             ? Carbon::createFromFormat('Y-m-d H:i:s', $to_date_time)->toDateTime() 
             : now()->toDateTime();
         
         $enquiryDetail = DB::connection($this->mdb)
             ->table('enquiry_details')
             ->where('plan_code', $planCode)
             ->whereBetween('created_at', [
                 new UTCDateTime($fromDateTime),
                 new UTCDateTime($toDateTime)
             ])
             ->get();


        // $enquiryDetail = DB::connection($this->mdb)->table('enquiry_details')->where('plan_code', $planCode)->get();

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

        
        return view('aspirant.dmarketing.enquiry.register.two',  ['role' => $ob, 'v' => $version, 'pageName' => $this->pageName, 
                                                            'pageType' => $pageType, 'payments' => $finalUsers, 'totalCount' => $totalCount, 
                                                             'planCode' => $planCode, 'paid' => $subscribed, 'type' => $type]);
    }
    
    public function notregisterview(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $type = request()->query('type');

        if($type == 'support'){

            $version = "12";

        }else{

            $version = $this->version;

        }
        $planCode = trim($request->page_type);
        $passWord = trim($request->pass_word);
        $from_date_time = $request->from_date_time;
        $to_date_time = $request->to_date_time;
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


        $fromDateTime = $from_date_time 
        ? Carbon::createFromFormat('Y-m-d H:i:s', $from_date_time)->toDateTime() 
        : now()->toDateTime();
    
         $toDateTime = $to_date_time 
             ? Carbon::createFromFormat('Y-m-d H:i:s', $to_date_time)->toDateTime() 
             : now()->toDateTime();
         
         $enquiryDetail = DB::connection($this->mdb)
             ->table('enquiry_details')
             ->where('plan_code', $planCode)
             ->whereBetween('created_at', [
                 new UTCDateTime($fromDateTime),
                 new UTCDateTime($toDateTime)
             ])
             ->get();


        // $enquiryDetail = DB::connection($this->mdb)->table('enquiry_details')->where('plan_code', $planCode)->get();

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

        
        return view('aspirant.dmarketing.enquiry.notregister.two',  ['role' => $ob, 'v' => $version, 'pageName' => $this->pageName, 
                                                            'pageType' => $pageType, 'payments' => $finalUsers, 'totalCount' => $totalCount, 
                                                             'planCode' => $planCode, 'paid' => $subscribed, 'type' => $type]);
    }

    public function downloadExcel(Request $request, $type, $planCode, $from_date_time, $to_date_time)
    {

        $ob = GetCommon::getUserDetails($request);
        $from_date_time = $from_date_time;
        $to_date_time = $to_date_time;


        $paidUserDetails = DB::connection($ob->db)->select("SELECT user_mobile FROM admin_development.user_details 
                                                        where user_code in (select user_code from admin_development.user_plan_details 
                                                        where plan_code = '".$planCode."')");
        $paidUsers = array();
        if(count($paidUserDetails) > 0){
            foreach($paidUserDetails as $up){
                $paidUsers[] = $up->user_mobile;
            }
        }

        $fromDateTime = $from_date_time 
        ? Carbon::createFromFormat('Y-m-d H:i:s', $from_date_time)->toDateTime() 
        : now()->toDateTime();
    
         $toDateTime = $to_date_time 
             ? Carbon::createFromFormat('Y-m-d H:i:s', $to_date_time)->toDateTime() 
             : now()->toDateTime();
         
         $enquiryDetail = DB::connection($this->mdb)
             ->table('enquiry_details')
             ->where('plan_code', $planCode)
             ->whereBetween('created_at', [
                 new UTCDateTime($fromDateTime),
                 new UTCDateTime($toDateTime)
             ])
             ->get();


        // $enquiryDetail = DB::connection($this->mdb)->table('enquiry_details')->where('plan_code', $planCode)->get();
        $totalCount    = count($enquiryDetail);
        $subscribed    = 0;
        $unSubscribed  = 0;

        
        $newArray = [];

        foreach($enquiryDetail as $key => $enq){
            $status = (in_array($enq['user_mobile'], $paidUsers)) ? true : false;
            if($status){
                $subscribed++;
                if($type == 1){
                $newArray[$key]['user_name'] = $enq['user_name'];
                $newArray[$key]['user_mobile'] = $enq['user_mobile'];
                $newArray[$key]['date'] = $enq['created_at']->toDateTime()->format("Y-m-d H:i:s");
                $newArray[$key]['status'] = 'Paid';
                }
            }
            else{
                $unSubscribed++;
                if($type == 2){
                    $newArray[$key]['user_name'] = $enq['user_name'];
                    $newArray[$key]['user_mobile'] = $enq['user_mobile'];
                    $newArray[$key]['date'] = $enq['created_at']->toDateTime()->format("Y-m-d H:i:s");
                    $newArray[$key]['status'] = 'UnPaid';
                    }

            }
        }
       

        $filename = $planCode."enquiry_users".date('Y-m-d').".xls";
        header('Content-type: application/ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename='.$filename);
        
        $contents = "No \t User Name \t Mobile No \t Date \t Status \n";
        $j = 1;
        foreach ($newArray as $value) 
        {

            $contents .= "".$j." \t ";
            $contents .= "".$value['user_name']." \t ";
            $contents .= "".$value['user_mobile']." \t ";
            $contents .= "".Carbon::parse($value['date'])->format('d-m-Y h:i A')." \t ";
            $contents .= "".$value['status']." \t ";
           

            $contents .= " \n";

            $j++;
        }

        echo $contents;

    }
}