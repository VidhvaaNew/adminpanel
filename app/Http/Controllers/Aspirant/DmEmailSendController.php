<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;
use Mail;
use App\Mail\TNPSCMission2025;
// use Illuminate\Support\Facades\Mail;

class DmEmailSendController extends Controller
{
	public $version = '9';
    public $pageName = "Email Send";
    private $mdb = "careermatedb";
    public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
       	return view('aspirant.dmarketing.email.send_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName ]);    
    }

    public function sendData(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $tempId    = trim($request->template_name);
        $mailTitle = trim($request->mail_title);
        $emailIds  = trim($request->mobile_nos);
        $passWord  = trim($request->pass_word);

        if($passWord != "2421"){
            return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
        }

        $mobileNos2 = explode("\n" , $emailIds);

        if(count($mobileNos2) <= 0){
            return "No Mobile Number Available";
        }

        $userResult = array();
        foreach($mobileNos2 as $mobile)
        {
            $emailDetail = explode(" " , $mobile);
            $userName    = $emailDetail[0];
            $userEmail   = $emailDetail[1];
            $contentData = ['userName'=> $userName, 'registerNo'=> "",  'examName'=> "",  'examPackage'=> "",  'mpin' => "", 'examDate'=> ""];
            $mailResult  = "Mail is not sent..";

            if($this->sendToHTML($contentData, $userEmail, $mailTitle, $tempId)) {
                $mailResult = "Mail has been sent successfully";
            }
            
            array_push($userResult, ['mB' => $userName ."-->".$userEmail , 'rS' => $mailResult]);
        }

         return view('aspirant.dmarketing.whatsapp.send_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                                                                'tempName' => $mailTitle, 'userResult' => $userResult]);
    }

   public function sendToHTML($contentData, $userEmail, $subject, $type)
    {
        $mailData    = ['subject' => $subject, 'userEmail' => $userEmail];
        
        if($type == "1")
        {
            $result = Mail::send('email.register-dev-mail',$contentData, function($message) use ($mailData)
            {
                $message->to($mailData['userEmail'], 'Vidhvaa');
                $message->subject($mailData['subject']);
                $message->returnPath('donotreply@vidhvaa.co.in');
                $message->from('donotreply@vidhvaa.co.in','Vidhvaa');
            });

            return $result;
        }

        if($type == "2")
        {
            $result = Mail::send('email.verification-mail',$contentData, function($message) use ($mailData)
            {
                $message->to($mailData['userEmail'], 'Vidhvaa');
                $message->subject($mailData['subject']);
                $message->returnPath('Donotreply@vidhvaa.com');
                $message->from('Donotreply@vidhvaa.com','Vidhvaa');
            });
            
            return $result;
        }

        if($type == "3")
        {
            $result = Mail::send('email.school-register-dev-mail',$contentData, function($message) use ($mailData)
            {
                $message->to($mailData['userEmail'], 'Vidhvaa');
                $message->subject($mailData['subject']);
                $message->returnPath('Donotreply@vidhvaa.com');
                $message->from('Donotreply@vidhvaa.com','Vidhvaa');
            });
            
            return $result;
        }

        if($type == "4")
        {
            $result = Mail::send('email.school-register_no-dev-mail',$contentData, function($message) use ($mailData)
            {
                $message->to($mailData['userEmail'], 'Vidhvaa');
                $message->subject($mailData['subject']);
                $message->returnPath('Donotreply@vidhvaa.com');
                $message->from('Donotreply@vidhvaa.com','Vidhvaa');
            });
            
            return $result;
        }

        if($type == "5")
        {
            $result = Mail::send('email.school-plan_expired-dev-mail',$contentData, function($message) use ($mailData)
            {
                $message->to($mailData['userEmail'], 'Vidhvaa');
                $message->subject($mailData['subject']);
                $message->returnPath('Donotreply@vidhvaa.com');
                $message->from('Donotreply@vidhvaa.com','Vidhvaa');
            });
            
            return $result;
        }

        if($type == "6")
        {
            $result = Mail::send('email.register-78-indepent-mail',$contentData, function($message) use ($mailData)
            {
                $message->to($mailData['userEmail'], 'Vidhvaa');
                $message->subject($mailData['subject']);
                $message->returnPath('donotreply@vidhvaa.co.in');
                $message->from('donotreply@vidhvaa.co.in','Vidhvaa');
            });

            return $result;
        }

        if($type == "7")
        {
            $result = Mail::send('email.register-78-alert-mail',$contentData, function($message) use ($mailData)
            {
                $message->to($mailData['userEmail'], 'Vidhvaa');
                $message->subject($mailData['subject']);
                $message->returnPath('donotreply@vidhvaa.co.in');
                $message->from('donotreply@vidhvaa.co.in','Vidhvaa');
            });

            return $result;
        }
        
    }


    public function index1(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        return view('aspirant.dmarketing.email.send_three',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName ]);    
    }

     public function sendData1(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $to_mail       = trim($request->to_mail);
        $principalName = trim($request->senders_name);
        $passWord      = trim($request->pass_word);

        if($passWord != "2421"){
            return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
        }

        if(empty($to_mail)){
            return "No Mail Address Available";
        }
       
        Mail::to($to_mail)->send(new TNPSCMission2025($principalName));

        // return redirect('aspirant/digital/email/send/three')->with('message', 'Mail sent');

        return response()->json(['Status' => true, 'Message' => 'Mail Sent Successfully'], 200);
         /*return view('aspirant.dmarketing.whatsapp.send_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'tempName' => $mailTitle, 'userResult' => $userResult]);*/
    }
}