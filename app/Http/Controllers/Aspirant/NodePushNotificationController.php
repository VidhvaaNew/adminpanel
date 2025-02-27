<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class NodePushNotificationController extends Controller
{
	public $version = '9';
    public $pageName = "Push Notification - Node Send";
    private $mdb = "careermatedb";
    public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function sendOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        return view('aspirant.dmarketing.pushnotification.send_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName]);
    }

    public function sendTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $nyTitle  = trim($request->ny_title);
        $nyType   = trim($request->ny_type);
        $nyKey    = trim($request->ny_key);
        $exType   = trim($request->ex_type);
        $nodeData = trim($request->message);
       
        return view('aspirant.dmarketing.pushnotification.send_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName,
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

        $url  = 'https://online.vidhvaa.co.in/api/admin';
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
               $url = 'https://online.vidhvaa.co.in/api/passExam50days';
               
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
               $url = 'https://online.vidhvaa.co.in/api/failExam50days';
               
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
               $url = 'https://online.vidhvaa.co.in/api/skip3Exam50days';
               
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

     public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planDetails = DB::connection($ob->db)->table('plan_details')->where('plan_status',2)->select('plan_code', 'plan_name','sub_title')->get();
        return view('aspirant.dmarketing.textmsg.send_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName,'planDetails'=>$planDetails]);
    }


    public function msgSend(Request $request)
    {
        $passWord   = $request->input('pass_word');

        if($passWord != "2421"){
            return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
        }
        $planCode = $request->plan_code;
        $mobileNum = explode("\n", $request->input('mobile_nos'));



            try 
               {
                // $url = 'http://192.168.0.7:5000/api/exam_message';
                $url = 'https://online.vidhvaa.co.in/api/exam_message';
               
               // Initialize cURL session
               $ch = curl_init($url);
               
               // Prepare the JSON data
               $data = json_encode(['mobileNum' => $mobileNum, 'plan_code'=>$planCode]);
               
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
                 return redirect('aspirant/digital/text-msg')->with('Result', [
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