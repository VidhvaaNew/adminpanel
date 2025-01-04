<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendPushNotification;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;

use App\Models\Aspirant\Staging\UserDetail;
use App\Models\Aspirant\Staging\UserPaymentDetail;
use App\Models\Aspirant\Staging\PushNotification;
use App\Models\Aspirant\Staging\UserNotification;

use DB;
use Session;
use Google\Client;

class SendNotifyController extends Controller
{
   
    public function __construct()
    {
       
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $fireBase = trim($request->firebase_id);

        /*if($fireBase == ""){
            return "Empty firebase id..";
        }*/

        $fireBase = "eskD7-tGQFilaR5_83wcMT:APA91bGpjSUxkSwmvzrXm3H1ptKcUxwG2UlIxKeaPATzcJXGS5kNb989eE6RAjnt-bYFxP4CnKTpNwQxqZyeVizxHC3SWEYqB9BgDDyjHDjU6Yp0aqxD9cU";

        $path = resource_path() . '/certificates/nbmedia-d6c7b-5b217888db72.json';

        $token = $this->getAccessToken($path);

        echo $token;

        /*$dataNotfication = array (
                                    'title'               => "Vidhvaa", 
                                    'message'             => "Welcome to Vidhvaa",
                                    'background_color'    => "#f8c471",
                                    'title_color'         => "#000000",
                                    'message_color'       => '#000000',
                                    'title_size'          => '18',
                                    'message_size'        => '16',
                                    "open_direct"         => "1",
                                    'flag'                => "dashboard",
                                    'type'                => "103",
                                    "planCode"            => "PLA202409D94",
                                    'action'              => 'okay',
                                    'show_action'         => '1',
                                    'for'                 => 'careermate',
                                    'notification_design_type' => '3');

        //echo json_encode($dataNotfication);

        $message = [
 'token' => $fireBase,
 

 'data' => $dataNotfication

];*/


$mpin      = "1338";
$title = "TEST EXAM";
$pushMessage  = "Thank you for subscribing to ".$title." <br>Your Registration Number : <b>".$mpin."</b> ";

$backColor = "#FFFFFF";
$textColor = "#000000";
$examType  = "online";
$mpin      = "1338";

$message = ['token' => $fireBase, "notification" => array( 'title' => strip_tags($title), "body" => strip_tags($pushMessage)  ),
                    'data' => array (  
                                    'title'              => strip_tags($title),     'message'            => strip_tags($pushMessage),   "background_color"   => $backColor,
                                    "title_color"        => $textColor,             "message_color"      => $textColor,             "title_size"         => "18",
                                    "message_size"       => "16",                   "open_direct"        => "0",                    'flag'               => 'subscription',
                                    'type'               => $examType,              'user_type'          => 'PAID',                 'action'             => 'okay', 'for' => 'careermate',
                                    'open_direct'        => '1',                    'register'           => "REGISTER NO :".$mpin,  'notification_design_type'=>  '3'   )];

$client = new \GuzzleHttp\Client;;
        $response = $client->post('https://fcm.googleapis.com/v1/projects/nbmedia-d6c7b/messages:send', [
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'message' => $message,
            ],
        ]);

        print "<pre>";
        print_r($response);

         //$noteResult   = $this->sendMessage($token, "50-days challenge", "nbmedia-d6c7b", $message);

         //echo "Result :" . $noteResult;

         
    }

    public function getSummary(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $fireBase = trim($request->firebase_id);
        $planCode = trim($request->plan_code);
        $examCode = trim($request->exam_code);
        $path     = resource_path() . '/certificates/nbmedia-d6c7b-5b217888db72.json';
        $token    = $this->getAccessToken($path);
        $dataNotfication = array (
                                    'title'               => "50-days challenge", 
                                    'message'             => "Today Material available!",
                                    'background_color'    => "#f8c471",
                                    'title_color'         => "#000000",
                                    'message_color'       => '#000000',
                                    'title_size'          => '18',
                                    'message_size'        => '16',
                                    "open_direct"         => "1",
                                    'flag'                => "exam_summary",
                                    'type'                => "",
                                    "plan_code"           => $planCode,
                                    "exam_code"           => $examCode,
                                    'action'              => 'okay',
                                    'show_action'         => '1',
                                    'for'                 => 'careermate',
                                    'notification_design_type' => '3');

        $message = [ 'token' => $fireBase, 'data' => $dataNotfication ];
        $client = new \GuzzleHttp\Client;;
                $response = $client->post('https://fcm.googleapis.com/v1/projects/nbmedia-d6c7b/messages:send', [
                    'headers' => ['Authorization' => 'Bearer ' . $token, 'Content-Type' => 'application/json', ],
                    'json' => [ 'message' => $message, ],
                ]);

        return $response;

    }

    public function getAllSummary(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $jsonData = $this->loadJsonData();

        $planCode = "PLA202409D94";
        $examCode = "SE50016";
        $path     = resource_path() . '/certificates/nbmedia-d6c7b-5b217888db72.json';
        $token    = $this->getAccessToken($path);
        $dataNotfication = array (
                                    'title'               => "50-days challenge", 
                                    'message'             => "Today Material available!",
                                    'background_color'    => "#f8c471",
                                    'title_color'         => "#000000",
                                    'message_color'       => '#000000',
                                    'title_size'          => '18',
                                    'message_size'        => '16',
                                    "open_direct"         => "1",
                                    'flag'                => "exam_summary",
                                    'type'                => "",
                                    "plan_code"           => $planCode,
                                    "exam_code"           => $examCode,
                                    'action'              => 'okay',
                                    'show_action'         => '1',
                                    'for'                 => 'careermate',
                                    'notification_design_type' => '3');

        foreach ($jsonData as $dt) 
        {
            $fireBase = $dt['val1'];
            $userName = $dt['val0'];

            $message = [ 'token' => $fireBase, 'data' => $dataNotfication ];
            $client = new \GuzzleHttp\Client;;
                $response = $client->post('https://fcm.googleapis.com/v1/projects/nbmedia-d6c7b/messages:send', [
                    'headers' => ['Authorization' => 'Bearer ' . $token, 'Content-Type' => 'application/json', ],
                    'json' => [ 'message' => $message, ],
                ]);

            echo $userName ."--".$response->getBody()->getContents()."\n";
        }



      
       

        echo "completed..";

    }

    public function changeMarks(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $db = 'prod-asp-db';

        $jsonData = $this->loadJsonData();

        $planCode = "PLA202409D94";
        $examCode = "SE50007";

        $i =0;
          foreach ($jsonData as $dt) 
        {
            $userCode = $dt['val0'];
            $correct = $dt['val1'];
            $wrong = $dt['val2'];
            $not = $dt['val3'];
            $time = $dt['val4'];

            echo $userCode."----".$correct."----".$wrong."---".$not. "---".$time. "--";

            $updateStatus = DB::connection($db )->table('schedule_exam_results')->where('user_code', $userCode)
                                                        ->where('plan_code', $planCode)->where('sh_code', $examCode)
                                                        ->update(['correct_answer' => $correct, 'wrong_answer' => $wrong, 'not_answer' => $not,
                                                                    'time_taken' => $time, 'updated_at' => date("Y-m-d H:i:s")]);

            if($updateStatus){
                echo "completed---".$i++."\n";
            }

        }
        

        echo $i."-completed..";

    }

    public function getAccessToken($serviceAccountPath) {
       $client = new Client();
       $client->setAuthConfig($serviceAccountPath);
       $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
       $client->useApplicationDefaultCredentials();
       $token = $client->fetchAccessTokenWithAssertion();
       return $token['access_token'];
    }

    function sendMessage($accessToken, $projectId, $message) {
      $url = 'https://fcm.googleapis.com/v1/projects/' . $projectId . '/messages:send';
      $headers = [
       'Authorization: Bearer ' . $accessToken,
       'Content-Type: application/json',
       ];
      $ch = curl_init();
      curl_setopt($ch, CURLOPT_URL, $url);
      curl_setopt($ch, CURLOPT_POST, true);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
      curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['message' => $message]));
      $response = curl_exec($ch);
       if ($response === false) {
       echo curl_error($ch);
       }
      curl_close($ch);
      return json_decode($response, true);
    }

     public function loadJsonData()
    {

      $array = array(
    array("val0"=>"Gowtham", "val1"=>"dKd9-KfQQ4uhLieiQEb7GB:APA91bG26zWWpBGOw5_KbcIrk_C96Llb_LgvNchcHPF99aX_sfdlkUvpgRBoxU7a13QdBgW4n1ExSUMctrh-dmrq7_FDHYc0iEdPTsfs9tSSJfznjphh6ezI0Tc-7XIlyyvVyDyC6WkC"),
    array("val0"=>"roshan", "val1"=>"fDfCSGesS22VWZ0qJdceZo:APA91bENjPoCKxmSkUAGQiPnn6y4vtuHvRmoebyqE-A3inDC6wTX0zS24KpcExb8Y7gTyfNJ6ltLQaK2v2x1SDf9mApYL-zT6ZzsaSPHozKF08maQilo7HS02-7fbgT-a5SilVbmirPj"),
    array("val0"=>"A.subathra", "val1"=>"ezTCHxn6RuGSpeRRPhQNWH:APA91bFN-RgDGdtN5kBlc7XfWhnHLadI9_qWGYVfoPgtN1LQIOusAf2_N8akL7RvMhE_KCFKeeIZr5DUvVTx90qIx1Xrrmhg8DgqMDjMGQn1aUf5neYp4nn4G-_ZxVCqVdfZUVSJm1nK")
);
        return $array;
    }


}
