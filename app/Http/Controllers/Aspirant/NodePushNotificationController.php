<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class NodePushNotificationController extends Controller
{
	public $version = '9';
    public $pageName = "Whatsapp Send";
    private $mdb = "careermatedb";
    public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

	public function nodePushNotificationData(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.dmarketing.pushnotification.pushnotification',  
            ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName]);
    }



	public function nodePushNotificationSend(Request $request)
    {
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

        $res = $client->request('POST', 'https://online.vidhvaa.in/api/admin', [
        'json' => [
                     'nytitle'  => $nytitle,
                     'nytype'   => $nytype,
                     'nykey'    => $nykey,
                     'extype'   => $extype,
                     'message'  => $message,
                     'mobileNum'=> $mobileNum,
                  ]
        ]);
       
         $responseData = json_decode($res->getBody()->getContents(),true);
   		// dd($responseData);
        /*return view('aspirant.dmarketing.pushnotification.pushnotification', [
        			'response' => $responseData,
        			'role' => GetCommon::getUserDetails($request),
        			'v' => $this->version,
        			'pageName' => $this->pageName
         ]);*/

     	return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => $responseData]);
           
    }

    

}