<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class DiwaliController extends Controller
{
	public $version = '15';
    public $pageName = "Diwali Plan";
    private $db = "prod-asp-db";
    public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function dashboard(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.diwali.dashboard',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName]);   
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        

        $query = "SELECT 
                    a.from_user_mobile AS user_mobile, b.user_code, b.user_name, b.user_district, b.user_state, a.created_at
                    FROM
                        vidhvaa_chat.message_details as a
                        left join admin_development.user_details as b on b.user_mobile = a.from_user_mobile
                    WHERE
                        a.msg_data LIKE 'How To Register%'
                            and b.user_code is not null order by a.created_at DESC";

        $userDetail = DB::connection("prod-asp-db")->select($query);
        $userCount  = count($userDetail);

        return view('aspirant.diwali.app_download',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'userDetail' => $userDetail, 'userCount' => $userCount]);   
    }

    public function notDownload(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        

        $query = "SELECT 
                    a.from_user_mobile AS user_mobile, b.user_code, b.user_name, b.user_district, b.user_state, a.created_at
                    FROM
                        vidhvaa_chat.message_details as a
                        left join admin_development.user_details as b on b.user_mobile = a.from_user_mobile
                    WHERE
                        a.msg_data LIKE 'How To Register%'
                            and b.user_code is null order by a.created_at DESC";

        $userDetail = DB::connection("prod-asp-db")->select($query);
        $userCount  = count($userDetail);

        return view('aspirant.diwali.app_not_download',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'userDetail' => $userDetail, 'userCount' => $userCount]);   
    }

    public function appPaid(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        

        $query = "SELECT 
                    a.from_user_mobile AS user_mobile, b.user_code, b.user_name, b.user_district, b.user_state, a.created_at
                    FROM
                        vidhvaa_chat.message_details as a
                        left join admin_development.user_details as b on b.user_mobile = a.from_user_mobile
                    WHERE
                        a.msg_data LIKE 'How To Register%'
                            and b.user_code is not null 
                            and b.user_code in (select c.user_code from admin_development.user_plan_details as c where c.plan_code = 'PLA202410D95')
                            order by a.created_at DESC";

        $userDetail = DB::connection("prod-asp-db")->select($query);
        $userCount  = count($userDetail);

        return view('aspirant.diwali.app_download_paid',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'userDetail' => $userDetail, 'userCount' => $userCount]);   
    }
}
