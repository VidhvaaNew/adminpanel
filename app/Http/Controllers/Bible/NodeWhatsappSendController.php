<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class NodeWhatsappSendController extends Controller
{
	public $version = '9';
    public $pageName = "Push Notification - Node Send";
    private $mdb = "jesusdb";
    public function __construct()
    {
        $this->middleware('validBible');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function sendOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $templateDetail = DB::connection($this->mdb)->table('whatsapp_templates')->get();
        return view('bible.dmarketing.NodeWhatsapp.send_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'templateDetail' => $templateDetail]);
    }

    public function sendTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $tempName           = trim($request->template_name);
        $headerParameter    = trim($request->header_parameter);
        $headerType         = trim($request->header_parameter_type);
        $headerUri          = trim($request->header_parameter_value);
       
        return view('bible.dmarketing.NodeWhatsapp.send_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName,
                                                                            'tempName'=> $tempName,  'headerParameter'=> $headerParameter, 'headerType'=> $headerType,   'headerUri'=> $headerUri]);
    }

    public function sendThree(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $password        = trim($request->keyValue);
        $tempName        = (trim($request->templateName) != "") ? base64_decode(trim($request->templateName)) : "";
        $headerType      = trim($request->type);
        $headerUri       = trim($request->url);

       
        $headerType      = base64_decode($headerType);
        $headerUri       = base64_decode($headerUri);

        $mobileNum = explode("\n", $request->mobileNo);

       
        if($password != "2421"){
          return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
        }

        $url  = 'https://online.vidhvaa.co.in/api/Whatsapp-jesus';
        $data = [ 'templateName'=> $tempName,  'type'=> $headerType,  'url'=> $headerUri, 'message'=> '' , 'mobileNo'=> $mobileNum ];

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

        return response()->json(['Status' => false, 'Message' => $response], 200);
       
        
    }
}