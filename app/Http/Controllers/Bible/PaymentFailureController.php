<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;
use Session;

class PaymentFailureController extends Controller
{   
    public $version = '9';
    public $pageName = "Whatsapp User";
	public $pageType = "Whatsapp User";
    private $db = "prayer-db";
    public function __construct()
    {
        $this->middleware('validBible');
        $this->middleware('validRole:ADMIN,ACCOUNTS,DMARKETING');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
     
        $planDetail  = DB::connection($this->db)->table('plan_details')->select('plan_code', 'plan_name')->where('plan_status', '2')->get();

    	
         return view('bible.dmarketing.payment.failure.index',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                            'Enquiries' => $planDetail]);
    }



}