<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class ExamExpiryController extends Controller
{

	public $version = '9';
    public $pageName = "Whatsapp Send";
    private $mdb = "careermatedb";
    public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

	public function planExpiry(Request $request)
    {

    	$ob = GetCommon::getUserDetails($request);

        return view('aspirant.dmarketing.planexpiry.planexpiry',  
            ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName]);


    }

    public function planExpirySend(Request $request)
    {
        $passWord   = $request->input('pass_word');

        if($passWord != "2421"){
            return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
        }

        $mobileNum = explode("\n", $request->input('mobile_nos'));


       
        try 
           {
               $url = 'https://online.vidhvaa.in/api/plan_expired_50day';
               
               // Initialize cURL session
               $ch = curl_init($url);
               
               // Prepare the JSON data
               $data = json_encode(['userNumber' => $mobileNum]);
               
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




}
