<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class DemoExamController extends Controller
{
	public $version = '9';
    public $pageName = "Demo Exam VIew";
    private $mdb = "careermatedb";
    private $mdb1 = "mongodb";
    private $chtdb = "chat-db";
     private $templateName = "womens_day_2025";
    public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);


        $paidUsers = DB::connection($ob->db)->table('user_plan_details')->select('user_code', 'amount', 'plan_registered_date')->where('plan_code', "PLA202503D116")->get();
        
        $examWrittenUsers = DB::connection($ob->db)->select("SELECT 
                                                                    IF(b.user_code is not null, b.user_code, '-') as user_code,
                                                                     b.user_name,
                                                                    
                                                                    a.user_mobile, b.user_district, b.user_organization,  a.user_grade as user_mark, a.user_board, a.user_interest as ln_code, a.user_dept as time_taken, a.created_at
                                                                FROM
                                                                    admin_development.user_compaign_details as a 
                                                                    left join admin_development.user_details as b on b.user_mobile = a.user_mobile
                                                                    
                                                                WHERE
                                                                    a.page_type = 'CURRENT_AFFAIRS_1'
                                                                ORDER BY CAST(a.user_grade AS UNSIGNED) DESC , CAST(a.user_dept AS SIGNED) ASC;");

        $whatUsers   = DB::connection($this->chtdb)->select('SELECT from_user_mobile, from_user_name  FROM vidhvaa_chat.message_details 
                                                                                        where msg_data like "%Hello! Can I get more info on Current Affairs Quiz%";');
        $whatData = array();
        if(count($whatUsers) > 0){
            foreach($whatUsers as $user){
                $whatData[$user->from_user_mobile] = $user->from_user_name;
            }
        }
        
        $paidUsers1 = json_decode(json_encode($paidUsers), true);
        $paidTotal  = 0;
        $writTotal  = count($examWrittenUsers);
        foreach($examWrittenUsers as $user){
          if($user->user_code != "-")
          {
              $object = array_column($paidUsers1, null, 'user_code')[$user->user_code] ?? false;
              if($object != false){
                  $paidTotal++;
              }
          }
        }
        return view('aspirant.dmarketing.demoexam.view_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'paidTotal' => $paidTotal, 'writTotal' => $writTotal,
                                                                        'examWrittenUsers' => $examWrittenUsers, 'paidUsers' => $paidUsers, 'whatData' => $whatData]);    
    }
}