<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class NodeWatsappController extends Controller
{
	public $version = '9';
    public $pageName = "Whatsapp Send";
    private $mdb = "careermatedb";
    public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

	public function nodeWatsAppData(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $templateDetail = DB::connection($this->mdb)->table('whatsapp_templates')->get();
        return view('aspirant.watsapp.send_one',  
            ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName,'templateDetail' => $templateDetail]);
    }



	/*public function nodePushNotificationSend(Request $request)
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
           
    }*/

      public function nodeWatsAppSend(Request $request)
    {
            $passWord = $request->input('pass_word');

            if ($passWord != "2421") {
                return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
            }

            $templateName   = trim($request->template_name);
            $type           = trim($request->header_parameter_type);
            $url            = trim($request->header_parameter_value);
            $mobileNum      = explode("\n", $request->input('mobile_nos'));

            $url = 'http://192.168.0.27:5000/api/Whatsapp-career';
            // $url = 'https://online.vidhvaa.in/api/Whatsapp-career';
            $data = [
                'templateName'  => $templateName,
                'type'          => $type,
                'url'           => $url,
                'mobileNum'     => $mobileNum,
            ];

            // Initialize cURL session
            $ch = curl_init($url);

            // Prepare the JSON data
            $jsonData = json_encode($data);

            // Set cURL options
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return response as a string
             // dd($ch);
            curl_setopt($ch, CURLOPT_POST, true); // Set method to POST
            curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData); // Attach the JSON data
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json', // Set content type
                'Content-Length: ' . strlen($jsonData), // Set content length
            ]);

            // Increase timeout to 30 seconds (or more as necessary)
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            // Execute cURL request
            $response = curl_exec($ch);
           
            // Check for cURL errors
            /*if (curl_errno($ch)) {
                \Log::error('Error in nodeWatsAppSend: ' . curl_error($ch));
                return redirect()->back()->with('Result', [
                    'status' => false,
                    'message' => 'An error occurred while processing your request.'
                ]);
            }*/

            // Check for HTTP response code
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            \Log::info('HTTP Response Code: ' . $httpCode);

            // Decode JSON response
            $responseData = json_decode($response, true);

            // Close cURL session
            curl_close($ch);
dd($responseData);
            // Check the response status
            if (isset($responseData['status']) && $responseData['status'] === true) {
                return redirect('/aspirant/digital/watsapp-msg')->with('Result', [
                    'status' => $responseData['status'],
                    'successMessage' => $responseData['successMessage'],
                    'failureMessage' => $responseData['failureMessage']
                ]);
            } else {
                return redirect()->back()->with('Result', [
                    'status' => false,
                    'message' => 'Request failed with status ' . ($responseData['status'] ?? 'unknown')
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
        /*try 
           {
        $res = $client->request('POST', 'https://online.vidhvaa.in/api/passExam50days', [
        'json' => [
                     'Number'=> $mobileNum,
                  ]
        ]);
       
         $responseData = json_decode($res->getBody()->getContents(),true);
        dd($responseData);
             return redirect('digital/50days-exam-pass')->with('Result', [
                                    'status' => $responseData['status'], 
                                    'successMessage' => $responseData['successMessage'], 
                                    'failureMessage' => $responseData['failureMessage']
                                    ]);

            }*/
            try 
           {
               $url = 'https://online.vidhvaa.in/api/passExam50days';
               
               // Initialize cURL session
               $ch = curl_init($url);
               
               // Prepare the JSON data
               $data = json_encode(['Number' => $mobileNum]);
               
               // Set cURL options
               curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return response as a string
               curl_setopt($ch, CURLOPT_POST, true); // Set method to POST
               curl_setopt($ch, CURLOPT_POSTFIELDS, $data); // Attach the JSON data
               curl_setopt($ch, CURLOPT_HTTPHEADER, [
                   'Content-Type: application/json', // Set content type
                   'Content-Length: ' . strlen($data), // Set content length
               ]);
               
               // Execute cURL request
               $response = curl_exec($ch);
               
               // Check for cURL errors
               if (curl_errno($ch)) {
                   echo 'Error:' . curl_error($ch);
               } else {
                   // Decode JSON response
                   $responseData = json_decode($response, true);
                   dd($responseData); // Use print_r to display the response
               }
                 return redirect('digital/50days-exam-fail')->with('Result', [
                                        'status' => $responseData['status'], 
                                        'successMessage' => $responseData['successMessage'], 
                                        'failureMessage' => $responseData['failureMessage']
                                        ]);

           }


            catch (\Exception $e) {
               return redirect()->back()->with('Result', [
                                     'status' => false, 
                                     'message' => 'An error occurred while processing your request.'
                                    ]);
    }
           
    }



    public function notification50DaysFailedUser(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.dmarketing.50dayschallenge.examfaileduser',  
            ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName]);
    }

    public function notification50DaysFailedSend(Request $request)
    {
        $passWord   = $request->input('pass_word');

        if($passWord != "2421"){
            return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
        }

        $mobileNum = explode("\n", $request->input('mobile_nos'));


       
        try 
           {
               $url = 'https://online.vidhvaa.in/api/failExam50days';
               
               // Initialize cURL session
               $ch = curl_init($url);
               
               // Prepare the JSON data
               $data = json_encode(['Number' => $mobileNum]);
               
               // Set cURL options
               curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return response as a string
               curl_setopt($ch, CURLOPT_POST, true); // Set method to POST
               curl_setopt($ch, CURLOPT_POSTFIELDS, $data); // Attach the JSON data
               curl_setopt($ch, CURLOPT_HTTPHEADER, [
                   'Content-Type: application/json', // Set content type
                   'Content-Length: ' . strlen($data), // Set content length
               ]);
               
               // Execute cURL request
               $response = curl_exec($ch);
               
               // Check for cURL errors
               if (curl_errno($ch)) {
                   echo 'Error:' . curl_error($ch);
               } else {
                   // Decode JSON response
                   $responseData = json_decode($response, true);
                   dd($responseData); // Use print_r to display the response
               }
                 return redirect('digital/50days-exam-fail')->with('Result', [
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


    public function notification50DaysSkippedUser(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.dmarketing.50dayschallenge.examskippeduser',  
            ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName]);
    }

    public function notification50DaysSkippedSend(Request $request)
    {
        $passWord   = $request->input('pass_word');

        if($passWord != "2421"){
            return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
        }

        $mobileNum = explode("\n", $request->input('mobile_nos'));



            try 
               {
               $url = 'https://online.vidhvaa.in/api/skip3Exam50days';
               
               // Initialize cURL session
               $ch = curl_init($url);
               
               // Prepare the JSON data
               $data = json_encode(['Number' => $mobileNum]);
               
               // Set cURL options
               curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return response as a string
               curl_setopt($ch, CURLOPT_POST, true); // Set method to POST
               curl_setopt($ch, CURLOPT_POSTFIELDS, $data); // Attach the JSON data
               curl_setopt($ch, CURLOPT_HTTPHEADER, [
                   'Content-Type: application/json', // Set content type
                   'Content-Length: ' . strlen($data), // Set content length
               ]);
               
               // Execute cURL request
               $response = curl_exec($ch);
               
               // Check for cURL errors
               if (curl_errno($ch)) {
                   echo 'Error:' . curl_error($ch);
               } else {
                   // Decode JSON response
                   $responseData = json_decode($response, true);
                   dd($responseData); // Use print_r to display the response
               }
                 return redirect('digital/50days-exam-skip')->with('Result', [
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