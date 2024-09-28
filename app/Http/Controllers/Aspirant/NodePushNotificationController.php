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
            }
           
    }

    public function notification50DaysQualifiedUser(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.dmarketing.50dayschallenge.examqualifieduser',  
            ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName]);
    }

    public function notification50DaysQualifiedSend(Request $request)
    {
        $passWord   = $request->input('pass_word');

        if($passWord != "2421"){
            return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
        }

        $mobileNum = explode("\n", $request->input('mobile_nos'));


        $client = new \GuzzleHttp\Client(); 
        try 
           {
        $res = $client->request('POST', 'http://192.168.1.22:7000/api/passExam50days', [
        'json' => [
                     'Number'=> $mobileNum,
                  ]
        ]);
       
         $responseData = json_decode($res->getBody()->getContents(),true);
        dd($responseData);
             return redirect('/digital/push_notification')->with('Result', [
                                    'status' => $responseData['status'], 
                                    'successMessage' => $responseData['successMessage'], 
                                    'failureMessage' => $responseData['failureMessage']
                                    ]);

            }catch (\Exception $e) {
               return redirect()->back()->with('Result', [
                                     'status' => false, 
                                     'message' => 'An error occurred while processing your request.'
                                    ]);
    }
           
    }

}