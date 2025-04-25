<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class IplRegisterController extends Controller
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
        $logKey   = $planCode."-".$examCode;

        $subscribeDetails = DB::connection($db)->table('user_plan_details')->select('user_code')->where('plan_code', $planCode)->get();

        if(count($subscribeDetails) <= 0){
            return "no data found...";
        }

        $registerDetails = DB::connection($db)->select("select user_code, created_at from log_details where log_type = 'QUESTIONS'
                                                                and log_data = '".$logKey."' group by user_code;");
        $registerDetails = json_decode(json_encode($registerDetails), true);


        $subDetails = json_decode(json_encode($subscribeDetails), true);
        $userCodes  = array_column($subDetails, 'user_code');

        $userDetails = DB::connection($db)->table('user_details')->select('user_code', 'user_name', 'user_mobile','user_mpin', 'created_at')->whereIn('user_code', $userCodes)->orderby('created_at', 'DESC')->get();
        $userDetails = json_decode(json_encode($userDetails), true);

        $notCount =0;
        foreach($subscribeDetails as $sub)
        {
            $object = array_column($registerDetails, null, 'user_code')[$sub->user_code] ?? false;
            if($object == false){
                $notCount++;
            }
        }



        $str = "<!doctype html><html lang='en'><head>
        <meta charset='utf-8'><meta name='viewport' content='width=device-width, initial-scale=1'>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin='anonymous'>
        <title>Vidhvaa</title>
        </head><body><br><br>";
        $str .= "<div class='container'><h1>NOT REGISTERED USERS</h1>";
        $str .= "<h1>TOTAl =".$notCount."</h1>";
        $str .= "<div class='row'><div class='col-12 col-xs-12 col-sm-12 col-md-12 col-lg-12'><div class='table-responsive'>";
        $str .= "<table class='table table-striped'>";
        $str .= "<tr><th>NO</th><th>USER CODE</th><th>USER NAME</th><th>USER MOBILE</th><th>M-PIN</th></tr>";
        $i = 1;

        foreach($subscribeDetails as $sub)
        {
            $userCode = $sub->user_code;
            $object = array_column($registerDetails, null, 'user_code')[$userCode] ?? false;
            if($object == false){
                //Not Registered
                $userName   = "";
                $userMobile = "";
                $object1 = array_column($userDetails, null, 'user_code')[$userCode] ?? false;
                if($object1 != false){
                    $userName   = $object1['user_name'];
                    $userMobile = $object1['user_mobile'];

                    $str .= "<tr>";
                    $str .= "<td>" . ($i++) ."</td>";
                    $str .= "<td>" . $userCode ."</td>";
                    $str .= "<td>" . $userName ."</td>";
                    $str .= "<td>" . $userMobile ."</td>";
                    $str .= "<td>" . $object1['user_mpin'] ."</td>";
                    $str .= "</tr>";
                }

            }

        }

        $str .= "</table></div></div></div></body></html>";
        echo $str;
    }

    public function registeredUser(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $db = "prod-asp-db";

        $planCode = trim($request->plan_code);
        $examCode = trim($request->exam_code);
        $logKey   = $planCode."-".$examCode;

        $subscribeDetails = DB::connection($db)->table('user_plan_details')->select('user_code')->where('plan_code', $planCode)->get();

        if(count($subscribeDetails) <= 0){
            return "no data found...";
        }

        $registerDetails = DB::connection($db)->select("select user_code, created_at from log_details where log_type = 'QUESTIONS'
                                                                and log_data = '".$logKey."' group by user_code order by created_at DESC");
        $registerDetails = json_decode(json_encode($registerDetails), true);


        $subDetails = json_decode(json_encode($subscribeDetails), true);
        $userCodes  = array_column($subDetails, 'user_code');

        $userDetails = DB::connection($db)->table('user_details')->select('user_code', 'user_name', 'user_mobile', 'user_mpin', 'created_at')->whereIn('user_code', $userCodes)->orderby('created_at', 'DESC')->get();
        $userDetails = json_decode(json_encode($userDetails), true);

        $notCount =count($registerDetails);
       

        $str = "<!doctype html><html lang='en'><head>
        <meta charset='utf-8'><meta name='viewport' content='width=device-width, initial-scale=1'>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin='anonymous'>
        <title>Vidhvaa</title>
        </head><body><br><br>";
        $str .= "<div class='container'><h1>REGISTERED USERS</h1>";
        $str .= "<h1>TOTAl =".$notCount."</h1>";
        $str .= "<div class='row'><div class='col-12 col-xs-12 col-sm-12 col-md-12 col-lg-12'><div class='table-responsive'>";
        $str .= "<table class='table table-striped'>";
        $str .= "<tr><th>NO</th><th>USER CODE</th><th>USER NAME</th><th>USER MOBILE</th><th>M-Pin</th><th>Registered Time</th></tr>";
        $i = 1;

        foreach($registerDetails as $sub)
        {
            $userCode = $sub['user_code'];
            //Registered
            $userName   = "";
            $userMobile = "";
            $object1 = array_column($userDetails, null, 'user_code')[$userCode] ?? false;
            if($object1 != false){
                $userName   = $object1['user_name'];
                $userMobile = $object1['user_mobile'];
                $userMpin   = $object1['user_mpin'];

                $str .= "<tr>";
                $str .= "<td>" . ($i++) ."</td>";
                $str .= "<td>" . $userCode ."</td>";
                $str .= "<td>" . $userName ."</td>";
                $str .= "<td>" . $userMobile ."</td>";
                $str .= "<td>" . $userMpin ."</td>";
                $str .= "<td>" . $sub['created_at'] ."</td>";
                $str .= "</tr>";
            }
        }

        /*foreach($subscribeDetails as $sub)
        {
            $userCode = $sub->user_code;
            $object = array_column($registerDetails, null, 'user_code')[$userCode] ?? false;
            if($object != false){
                //Not Registered
                $userName   = "";
                $userMobile = "";
                $object1 = array_column($userDetails, null, 'user_code')[$userCode] ?? false;
                if($object1 != false){
                    $userName   = $object1['user_name'];
                    $userMobile = $object1['user_mobile'];
                    $userMpin   = $object1['user_mpin'];

                    $str .= "<tr>";
                    $str .= "<td>" . ($i++) ."</td>";
                    $str .= "<td>" . $userCode ."</td>";
                    $str .= "<td>" . $userName ."</td>";
                    $str .= "<td>" . $userMobile ."</td>";
                    $str .= "<td>" . $userMpin ."</td>";
                    $str .= "<td>" . $object['created_at'] ."</td>";
                    $str .= "</tr>";
                }

            }

        }*/

        $str .= "</table></div></div></div></body></html>";
        echo $str;
    }
}