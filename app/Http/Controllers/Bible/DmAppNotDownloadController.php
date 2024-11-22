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


class DmAppNotDownloadController extends Controller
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

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planDetail  = DB::connection($this->db)->table('plan_details')->select('plan_code', 'plan_name')->where('plan_status', '2')->get();
        return view('bible.dmarketing.enquiry.not_download_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'Enquiries' => $planDetail]);
    }
}