<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class RegisterWrongController extends Controller
{
	public $version = '9';
    public $pageName = "Demo Exam VIew";
    public function __construct() {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $db = "prod-asp-db";

        $planCode = trim($request->plan_code);
        $examCode = trim($request->exam_code);
        $examType = trim($request->exam_type);


        
        
        //print "<pre>" ;
        //print_r($regUsers);

        $regUsers = DB::connection($db)->table('user_registration_details')->select('user_code')->where('plan_code', $planCode)->where('exam_code', $examCode)
                                                                    ->where('exam_type', $examType)->get();

        $regUsers = json_decode(json_encode($regUsers), true);

        $logUsers = DB::connection($db)->table('log_details')->select('user_code', 'log_data')->where('log_type', "REGISTER")
                                                                    ->where('log_data', 'like', $examCode ."-" .$planCode."-".$examType  . '%')
                                                                    ->whereNotIn('user_code', $regUsers)
                                                                    ->get();
        $logUsers = json_decode(json_encode($logUsers), true);
        $userCodes = array_column($logUsers, 'user_code');

        $userDetails = DB::connection($db)->table('user_details')->select('user_code', 'user_name', 'user_mobile', 'created_at')->whereIn('user_code', $userCodes)->orderby('created_at', 'DESC')->get();

        $payUsers = DB::connection($db)->table('user_payment_details')->select('user_code', 'register_no')->where('plan_code', $planCode)->whereIn('user_code', $userCodes)->get();
        $payUsers = json_decode(json_encode($payUsers), true);


        $str = "<!doctype html><html lang='en'><head>
        <meta charset='utf-8'><meta name='viewport' content='width=device-width, initial-scale=1'>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin='anonymous'>
        <title>Vidhvaa</title>
        </head><body>";
        $str .= "<div class='container'><div class='row'><div class='col-12 col-xs-12 col-sm-12 col-md-12 col-lg-12'><div class='table-responsive'>";
        $str .= "<table class='table table-striped'>";
        $i = 1;

        foreach($userDetails as $user)
        {
            $userCode = $user->user_code;
            $wrong = array_filter($logUsers, function ($var) use ($userCode) {
                return ($var['user_code'] == $userCode);
            });

            $regNo = "";
            $object = array_column($payUsers, null, 'user_code')[$userCode] ?? false;
            if($object != false){
                $regNo =$object['register_no'];
            }

            $str .= "<tr>";
            $str .= "<td>" . ($i++) ."</td>";
            $str .= "<td>" . $userCode ."</td>";
            $str .= "<td>" . $user->user_name ."</td>";
            $str .= "<td>" . $user->user_mobile ."</td>";
            $str .= "<td>" . $user->created_at ."</td>";
            $str .= "<td>" . $regNo ."</td>";
            
            $str .= "<td>";
            if(count($wrong) > 0){
                foreach($wrong as $wr){
                    $str .= $wr['log_data']."<br>";
                }
            }
            $str .= "</td>";
            $str .= "</tr>";

        }

        $str .= "</table></div></div></div></body></html>";

        echo $str;


        

    }
}