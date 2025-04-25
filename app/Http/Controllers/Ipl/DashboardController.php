<?php

namespace App\Http\Controllers\Ipl;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Models\Mongodb\EnquiryDetail;
use DB;

class DashboardController extends Controller
{
    //
    private $chtdb = "chat-db";
    public function __construct() {
        $this->middleware('validIpl');
    }

    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    	return view('ipl.dashboard.index',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Dashboard', 'planName' => 'IPL Full Match Quiz CSK vs MI MATCH']);
    }
}