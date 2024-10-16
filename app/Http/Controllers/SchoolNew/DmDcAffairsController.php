<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use DB;
class DmDcAffairsController extends Controller
{
	public $version = '9';
	public $pageName = "DM Daily Current Affairs Users";
	public function __construct()
    {
        $this->middleware('validSchoolV2');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        return view('newschool.dmarketing.ca.view_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName]);
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $uDate    = trim($request->user_date);
        $passWord = trim($request->pass_word);

        if($passWord != "Vidhvaa@2o22"){
            return "<h3>Invalid Password...</h3>";
        }

        $fDate = $uDate." 00:00:00";
        $tDate = $uDate." 23:59:59";

        $userDetail  = DB::connection($ob->db)->select("SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, b.created_at 
                                                            FROM admin_development.log_details as b 
                                                            LEFT JOIN user_details as a on a.user_code = b.user_code
                                                            WHERE b.log_type = 'CA_DAT'
                                                            AND (b.created_at BETWEEN '".$fDate."' AND '".$tDate."') GROUP BY b.user_code");

        $totalCount = count($userDetail);

        return view('newschool.dmarketing.ca.view_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                                'userDetail' => $userDetail, 'totalCount' => $totalCount,
                                                                'userDate' => $uDate
                                                            ]);
    }

   

}