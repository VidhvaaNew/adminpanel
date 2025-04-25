<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class IplController extends Controller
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
        $examCode1 = trim($request->exam_code_1);
        $examCode2 = trim($request->exam_code_2);

        $userResults = array();
        $examOneResults = DB::connection($db)->table('online_exam_results')->select('user_code', 'correct_answer', 'time_taken')
                                                            ->where('plan_code', $planCode)->where('on_code', $examCode1)->get();

        foreach($examOneResults as $result){
            array_push($userResults, ['code' => $result->user_code, 'mark1' => $result->correct_answer, 'time1' => $result->time_taken, 
                                        'mark2' => '0', 'time2' => '0', 'tmark' => $result->correct_answer, 'ttime' => $result->time_taken]);
        }

        $examOneResults1 = DB::connection($db)->table('online_exam_results')->select('user_code', 'correct_answer', 'time_taken')
                                                            ->where('plan_code', $planCode)->where('on_code', $examCode2)->get();


        print "<pre>";

        foreach($examOneResults1 as $result){
            $urFlag = false;
            for($i = 0; $i < count($userResults); $i++){
                $oldResult = $userResults[$i];
                if($oldResult['code'] == $result->user_code){
                    $userResults[$i]['mark2'] = $result->correct_answer;
                    $userResults[$i]['time2'] = $result->time_taken;
                    $userResults[$i]['tmark'] = floatval($oldResult['mark1']) + floatval($result->correct_answer);
                    $userResults[$i]['ttime'] = floatval($oldResult['time1']) + floatval($result->time_taken);
                    $urFlag = true;
                    break;
                }
                
            }

            if(!$urFlag){
                array_push($userResults, ['code' => $result->user_code, 'mark1' => '0', 'time1' => '0', 
                    'mark2' => $result->correct_answer, 'time2' => $result->time_taken, 'tmark' => $result->correct_answer, 'ttime' => $result->time_taken]);
            }
        }

        //usort($userResults, function ($a, $b) {return $a['tmark'] < $b['tmark'];});
        //usort($userResults, function ($a, $b) {return $a['ttime'] > $b['ttime'];});

        usort($userResults, function($a, $b) {
          if($a['tmark'] === $b['tmark']){
            return $a['ttime'] > $b['ttime'];
          }
          return $a['tmark'] < $b['tmark'];
        });

       /* usort($userResults, function ($a, $b) {
            if ($a['tmark'] === $b['tmark']) {
                return $a['ttime'] <=> $b['ttime'];
            }
            return $a['tmark'] <=> $b['tmark'];
        });*/

        $userCodes = array_column($userResults, 'code');


        $userDetails = DB::connection($db)->table('user_details')->select('user_code', 'user_name', 'user_mobile', 'created_at')->whereIn('user_code', $userCodes)->orderby('created_at', 'DESC')->get();
        $userDetails = json_decode(json_encode($userDetails), true);


         $str = "<!doctype html><html lang='en'><head>
        <meta charset='utf-8'><meta name='viewport' content='width=device-width, initial-scale=1'>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin='anonymous'>
        <title>Vidhvaa</title>
        </head><body><br><br>";
        $str .= "<div class='container'><div class='row'><div class='col-12 col-xs-12 col-sm-12 col-md-12 col-lg-12'><div class='table-responsive'>";
        $str .= "<table class='table table-striped'>";
        $str .= "<tr><th>NO</th><th>USER CODE</th><th>USER NAME</th><th>USER MOBILE</th><th>MARK1</th><th>TIME 1</th><th>MARK 2</th><th>TIME 2</th>";
        $str .= "<th>TOTAL MARK</th><th>TOTAL TIME</th></tr>";
        $i = 1;

        foreach($userResults as $result){
            $userCode   = $result['code'];
            $userName   = "";
            $userMobile = "";
            $object = array_column($userDetails, null, 'user_code')[$userCode] ?? false;
            if($object != false){
                $userName   = $object['user_name'];
                $userMobile = $object['user_mobile'];
            }

            $str .= "<tr>";
            $str .= "<td>" . ($i++) ."</td>";
            $str .= "<td>" . $userCode ."</td>";
            $str .= "<td>" . $userName ."</td>";
            $str .= "<td>" . $userMobile ."</td>";
            $str .= "<td>" . $result['mark1'] ."</td>";
            $str .= "<td>" . $result['time1'] ."</td>";
            $str .= "<td>" . $result['mark2'] ."</td>";
            $str .= "<td>" . $result['time2'] ."</td>";
            $str .= "<td>" . $result['tmark'] ."</td>";
            $str .= "<td>" . $result['ttime'] ."</td>";
            
           
            $str .= "</tr>";
        }

        /*foreach($userDetails as $user)
        {
            $userCode = $user->user_code;
            

            $mark1 = "0";
            $time1 = "0";
            $mark2 = "0";
            $time2 = "0";
            $total = "0";
            $ttime = "0";
            $object = array_column($userResults, null, 'code')[$userCode] ?? false;
            if($object != false){
                $mark1 =$object['mark1'];
                $time1 =$object['time1'];
                $mark2 =$object['mark2'];
                $time2 =$object['time2'];
                $total = $object['tmark'];
                $ttime = $object['ttime'];
            }


            $str .= "<tr>";
            $str .= "<td>" . ($i++) ."</td>";
            $str .= "<td>" . $userCode ."</td>";
            $str .= "<td>" . $user->user_name ."</td>";
            $str .= "<td>" . $user->user_mobile ."</td>";
            $str .= "<td>" . $mark1 ."</td>";
            $str .= "<td>" . $time1 ."</td>";
            $str .= "<td>" . $mark2 ."</td>";
            $str .= "<td>" . $time2 ."</td>";
            $str .= "<td>" . $total ."</td>";
            $str .= "<td>" . $ttime ."</td>";
            
           
            $str .= "</tr>";

        }*/

        $str .= "</table></div></div></div></body></html>";

        echo $str;
        
        
        //print "<pre>" ;
        //print_r($regUsers);

       /* $regUsers = DB::connection($db)->table('user_registration_details')->select('user_code')->where('plan_code', $planCode)->where('exam_code', $examCode)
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
        $payUsers = json_decode(json_encode($payUsers), true);*/


       

        


        

    }
}