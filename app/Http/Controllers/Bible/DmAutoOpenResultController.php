<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class DmAutoOpenResultController extends Controller
{
	public $version = '9';
    public $pageName = "Plan Auto Open Result";
    private $db = "prayer-db";
    private $mdb = "jesusdb";
    public function __construct()
    {
        $this->middleware('validBible');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $planDetails = DB::connection($this->db)->table('plan_details')->where('plan_status', '2')->get();
        
       	return view('bible.dmarketing.autoopen.view_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                                'planDetails' => $planDetails]);    
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $userDate = trim($request->user_date);
        $planCode = trim($request->plan_code);

        $from = $userDate ." 00:00:00";
        $to   = $userDate ." 23:59:59";

        $templateDetail = DB::connection($this->mdb)->table('plan_autoopen_details')
                                            ->where('plan_code', $planCode)
                                            ->whereBetween('created_at', [$from, $to])->paginate(30);
        $cus_url = $request->url()."?".$request->getQueryString();
        
        $templateDetail->setPath($cus_url);

        return view('bible.dmarketing.autoopen.view_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                                'templateDetail' => $templateDetail]);    

    }
}