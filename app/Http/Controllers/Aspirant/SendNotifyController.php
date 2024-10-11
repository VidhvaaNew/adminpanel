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

        $fireBase = "f8NdDdbISkaEzRg_QZjQ_l:APA91bGGMQOEtur-xWeZDDxCXWBv_KHFU8So52c_llhRvdBQOlKNK1DOQVNjI0LM8R4MJi4FsMR1CrLplQ6plssHHSbHiRpMAcHhKPTGMV40bMsgr5R0FyTQovuDn-SRgh3OPwfYnlAt";

        $path = resource_path() . '/certificates/nbmedia-d6c7b-5b217888db72.json';

        $token = $this->getAccessToken($path);

        echo $token;

        $dataNotfication = array (
                                    'title'               => "50-days challenge", 
                                    'message'             => "Material available!",
                                    'background_color'    => "#f8c471",
                                    'title_color'         => "#000000",
                                    'message_color'       => '#000000',
                                    'title_size'          => '18',
                                    'message_size'        => '16',
                                    "open_direct"         => "1",
                                    'flag'                => "50_days_challenge",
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

];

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

        return $response;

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
        $examCode = "SE50011";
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
    array("val0"=>"Dhanushya Sri Sankar", "val1"=>"etH4YOxHThGY_x1drxZCGX:APA91bF7_khRZ5DiKjd106ie6Vzu6yxeLeyTOs8_EnpdVtVkvPNAFE6XXiwPm7iKRRJ2JmUP-7cNw0Oz_CvbT9KD9Ps_mRsvfUXdU2ZiTE979Y0oOPMjxvnav0T9_4joexoJWS8PWWUJ"),
    array("val0"=>"P.Gokularani", "val1"=>"eqiEq5TQR3-zJNRZ_uD5Di:APA91bEQW0av0-lw_G_UQfnwMLfeRTIS6UJuLnE31lYAJX25nVlc2TuvJd5J8xfRsjcRso6H-U-gyrVYnycrEPdRJw2jJEulV-3YlQjqY-PxKKaKYJDaf38jBQaiyY4sgK38lFU4YVA5"),
    array("val0"=>"Vimaladevi", "val1"=>"cFIspxPRQKul8P02RRBbZA:APA91bHVPlQFiZ84ZTJhUURfZ56omunx1l4PM43zsx_qu61kJYAucsZ-KGJ8LZZSZ4CXtWhuzB2TeGtvID_mtCXbqbRlvdL0knpC_5ID_DLJUf8OsbtCl1R3qRWWVuqJ65Q6cbtdjPDh"),
    array("val0"=>"Gayathri J", "val1"=>"dmJKzZzrTAmKsgGTBKvDUE:APA91bE0KrcQsnbwiPQKO4Gt3rYikG6BFoTPE9bsRUVry9e5RbA4JUinf301RCMR0G62dC3ia816idu3hk1mA-wa_bRoGmA2WTQfm509ZhfW55eFYuGWfUeCctvoACRD0OQtLWNTFpJK"),
    array("val0"=>"AVINASH V", "val1"=>"fC0sTP_7T_Cu8XGoopKt1k:APA91bE7in75TW1n9Rr3wpn91ObQS-X8x5U_3gKmLBLq1BkWSYD-E-rg-4asogukHQlGWOaPuEhOV5uq99ETf-DcBcZer9q1sTwyPvLWZC36DFhjLA7lS0GJ9mYs1Q3pJ7Q-ym838fND"),
    array("val0"=>"Saranya Bala", "val1"=>"eYTl-dDaQN-ihk55E2BSUI:APA91bHC0KDjP1kxuZvUckaAJXF3tQqjlKccxUQqG2sJjILbdvd3sAFGxcW-JWAwA2JcaPSbqMXQBwT5Emf-gmB8Vq7RvqnVd9fXvuc-BldaGbrClB4roa62oC9hOMIm8smFUHNxTCbr")
);
        return $array;
    }


}
