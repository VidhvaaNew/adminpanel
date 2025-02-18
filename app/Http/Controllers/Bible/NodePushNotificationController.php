<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class NodePushNotificationController extends Controller
{
	public $version = '9';
    public $pageName = "Push Notification - Node Send";
    private $db = "prayer-db";
    public function __construct()
    {
        $this->middleware('validBible');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function sendOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        return view('bible.dmarketing.pushnotification.send_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName]);
    }

    public function sendTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $nyTitle  = trim($request->ny_title);
        $nyType   = trim($request->ny_type);
        $nyKey    = trim($request->ny_key);
        $exType   = trim($request->ex_type);
        $nodeData = trim($request->message);
       
        return view('bible.dmarketing.pushnotification.send_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName,
                                                                            'nyTitle'=> $nyTitle,  'nyType'=> $nyType, 'nyKey'=> $nyKey,   'exType'=> $exType, 'nodeData'=> $nodeData]);
    }

    public function sendThree(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $noteType         = trim($request->type);
        $examType         = trim($request->exType);
        $noteKey          = trim($request->key);
        $mobileNos        = $request->mobileNos;
        $password         = trim($request->keyValue);
        $noteTitle        = trim($request->title);
        $noteHtmlContent  = trim($request->cHtml);

        $noteType         = base64_decode($noteType);
        $examType         = base64_decode($examType);
        $noteKey          = base64_decode($noteKey);
        $noteTitle        = base64_decode($noteTitle);
        $noteHtmlContent  = base64_decode($noteHtmlContent);

        $mobileNum = explode("\n", $mobileNos);

        if($password != "2421"){
          return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
        }

        $url  = 'https://online.vidhvaa.co.in/api/pushJesus_Notification';
        $data = [ 'nytitle'=> $noteTitle, 'nytype'=> $noteType, 'nykey'=> $noteKey,  'extype'=> $examType, 'message'=> $noteHtmlContent, 'mobileNum'=> $mobileNum ];

        $ch = curl_init($url);
        $jsonData = json_encode($data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
        curl_setopt($ch, CURLOPT_POST, true); 
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData); 
        curl_setopt($ch, CURLOPT_HTTPHEADER, [ 'Content-Type: application/json', 'Content-Length: ' . strlen($jsonData)]);
        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            return response()->json(['Status' => false, 'Message' => 'An error occurred while processing your request.'], 200);
        }

        $responseData = json_decode($response, true);

       /* if($responseData['successMessage'] == 1){
            return response()->json(['Status' => true, 'Message' => "Notification has sent.."], 200);
        }
        else if($responseData['failureMessage'] == 1){
            return response()->json(['Status' => false, 'Message' => "Notification has not sent.."], 200);
        }*/

        return response()->json(['Status' => false, 'Message' => $response], 200);
       
        
    }
}