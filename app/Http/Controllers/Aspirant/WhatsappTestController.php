<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class WhatsappTestController extends Controller
{
	public $version = '9';
    public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING,SUPPORT');
    }

    public function index(Request $request)
    {
        $userName = trim($request->user_name);
        $mobileNo = trim($request->mobile_no);

        $mobileNo   = "91" . $mobileNo;
        $whMobileId = "233602513163523";
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $whMobileNo = "919384093936";
        $authToken  = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";

        $params   = [];
        array_push($params, ["type" => "text", "text" => $userName]);
        //$headerParams = [];
        //array_push($headerParams, ["type" => "video", "video" => [ "link" => "https://d3t1ql1vwawnhc.cloudfront.net/videos/vidhvaa/youtube_out_HD_(2)-1.mp4"]  ]);
        $components = [];
        //array_push($components, ["type" => "header", "parameters" => $headerParams]);
        array_push($components, ["type" => "body", "parameters" => $params]);
        $template = array( "name" => "50_days_challenge_e_certificate", "language"=> array("code" => "en_GB"), "components" => $components );
        $msgData = array( "messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "template", "template"=> $template );

        print "<pre>";
        print_r($msgData);

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($msgData),
            CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json' ),
        ));

        $response  = curl_exec($curl);
        echo $response;
        $curlError = curl_errno($curl);

        if ($curlError) {
            $errorMsg = curl_error($curl);
            echo "Whatsapp Error :".$errorMsg."\n";
        }

        $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        if($httpcode == 200) {
            echo $response;   
        }

    }

    public function sendNotification(Request $request)
    {
        /*$userName = trim($request->user_name);
        $mobileNo = trim($request->mobile_no);

        $passWord   = $request->input('pass_word');
 
        if($passWord != "2421"){
            return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
        }
 
        $nytitle   = $request->input('ny_title');
        $nytype    = $request->input('ny_type');
        $nykey     = $request->input('ny_key');
        $extype    = $request->input('ex_type');
        $message   = $request->input('message');
        $mobileNum = explode("\n", $request->input('mobile_nos'));
 
 
        $client = new \GuzzleHttp\Client(); 
        try 
           {
        $res = $client->request('POST', 'https://online.vidhvaa.in/api/admin', [
        'json' => [
                     'nytitle'  => $nytitle,
                     'nytype'   => $nytype,
                     'nykey'    => $nykey,
                     'extype'   => $extype,
                     'message'  => $message,
                     'mobileNum'=> $mobileNum,
                  ],
        'headers' => [
                  'Origin'       => 'https:dev.admin.vidhvaa.co.in/', // Specify your origin
                  'Accept'       => 'application/json',
                  'Content-Type' => 'application/json',
                   ],
        ]);
         $responseData = json_decode($res->getBody()->getContents(),true);
        dd($responseData);
             return redirect('/digital/push_notification')->with('Result', [
                                    'status' => $responseData['status'], 
                                    'successMessage' => $responseData['successMessage'], 
                                    'failureMessage' => $responseData['failureMessage']
                                    ]);
 
            }catch (\Exception $e) {
                \Log::error('Error in nodePushNotificationSend: '.$e->getMessage());
                return redirect()->back()->with('Result', [
              'status' => false, 
              'message' => 'An error occurred while processing your request.'
                ]);
            }*/

            /*$client = new \GuzzleHttp\Client(); 
$headers = [
  'Content-Type' => 'application/json'
];

$body = [
                     'nytitle'  => "78th Independence Day G.K Quiz Fest",
                     'nytype'   => "exam_schedule",
                     'nykey'    => "RK_123",
                     'extype'   => "daily",
                     'message'  => "Dear Participants,<br>Your Success is inspiring in the 78th independence day quiz competition.<br>Being in the top 1000 is just the beginning of your true potential <b><big>- Vidhvaa Team</big></b>",
                     'mobileNum'=> '["7092921739"]',
                  ];


$request = new Request('POST', 'https://online.vidhvaa.in/api/admin', $headers, json_encode($body));
$res = $client->sendAsync($request)->wait();
echo $res->getBody();*/

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://online.vidhvaa.in/api/admin',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{
      "nytitle":"78th Independence Day G.K Quiz Fest",
    "mobileNum":["7092921739"],
    "nytype":"exam_schedule",
    "nykey":"RK_123",
    "extype":"daily",
    "message":"Dear Participants,<br>Your Success is inspiring in the 78th independence day quiz competition.<br>Being in the top 1000 is just the beginning of your true potential <b><big>- Vidhvaa Team</big></b>"
                    
}',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json'
  ),
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;

    }
}