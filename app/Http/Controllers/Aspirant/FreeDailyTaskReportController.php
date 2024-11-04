<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\UserDetail;

use DB;
use Session;

class FreeDailyTaskReportController extends Controller
{
    public $version = '9';
    public $pageName = "Free Daily Task Users";
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

     public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        return view('aspirant.report.daily_task.zero',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName]);
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $fromDate = trim($request->from_date);
        $toDate   = trim($request->to_date);
        $passWord = trim($request->pass_word);

        if($passWord != "Vidhvaa@2o22"){
            return "<h3>Invalid Password...</h3>";
        }

        $dateOne  = $fromDate." 21:00:00";
        $dateTwo  = $toDate." 19:59:59";

        $query = "SELECT a.user_code, b.user_name, b.user_mobile, b.user_email FROM admin_development.daily_task_results as a
                    left join admin_development.user_details as b on b.user_code = a.user_code
                    where a.created_at between '".$dateOne."' and '".$dateTwo."' ";

        $examResult  = DB::connection($ob->db)->select($query);

        $query1 = "SELECT user_code, count(user_code) as total FROM admin_development.log_details WHERE log_data = 'PLA202110D42'
                     and created_at between '".$dateOne."' and '".$dateTwo."' group by user_code order by total DESC";

        $examResultOne  = DB::connection($ob->db)->select($query1);

        $revisionResult = array();
        $users          = new UserDetail($ob->db);

        foreach($examResultOne as $result)
        {
            $userCode   = $result->user_code;
            $userDetail = $users->select('user_name', 'user_mobile', 'user_email')->where('user_code', $userCode)->first();

            array_push($revisionResult, ['userCode'    => $userCode, 
                                         'userName'   => $userDetail->user_name,
                                         'userMobile' => $userDetail->user_mobile,
                                         'userEmail'  => $userDetail->user_email,
                                         'examCount'   => $result->total
                                        ]);


        }

        return view('aspirant.report.daily_task.one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName,
                                                            'examResult'    => $examResult, 
                                                            'revisionResult' => $revisionResult]);
    }
}