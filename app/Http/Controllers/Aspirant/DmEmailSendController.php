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
        $template = DB::connection($ob->db)->table('email_templates')->get();
        // dd($template);
        return view('aspirant.dmarketing.email.send_three',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName,'template'=> $template]);
    }

     public function sendData1(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

            // dd($request->all());

        $from_mail     = trim($request->from_mail);
        $templateName  = trim($request->template_name);
        $smtpServer    = trim($request->smtp);
        $subject       = trim($request->subject);
        $templateId    = trim($request->template_name);
        $templateName  = DB::connection($ob->db)->table('email_templates')->where('id',$templateId)->select('template_name')->first();
        $tempName      = $templateName->template_name;

        // dd($tempName);

         return view('aspirant.dmarketing.email.send_four',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName,
                                                                            'from_mail'=> $from_mail,  'templateName'=> $templateName, 'smtpServer'=> $smtpServer,'subject'=>$subject,'tempName'=>$tempName,'templateId'=>$templateId]);
     }


    public function sendData2(Request $request)
    {
        // dd(325);
         $ob = GetCommon::getUserDetails($request);

       // Decode the Base64-encoded values
         $smtpServer   = trim($request->smtpServer);
         $from_mail    = trim($request->from_mail);
         $templateName = trim($request->templateName);
         $subject      = trim($request->subject);
         $subject      = trim($request->subject);
         $templateId   = trim($request->templateId);
// dd($smtpServer);
// dd($request->mail_ids);
         $password     = trim($request->keyValue);
        
        // $mail_Id = explode("\n", $mail_ids);

        if($password != "2421"){
          return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
        }

        $mail_ids = explode("\n", trim($request->mail_ids)); // Convert comma-separated emails into an array
        $mail_ids = array_filter($mail_ids);
         //$mail_ids = array_filter(array_map('trim', explode("\n", $request->mail_ids)));
            // dd($mail_ids);
        if(empty($mail_ids)){
        return response()->json(['Status' => false, 'Message' => 'No Mail Address Available'], 200);
        }
        $templateData  = DB::connection($ob->db)->table('email_templates')->where('id',$templateId)->select('html_template')->first();
        $data = $templateData->html_template;
        $principalName = "Respected Sir/Mam,";

        try {
        // Sending bulk email with BCC to prevent exposing email addresses
            
        // Mail::mailer($smtpServer)->to($from_mail)->bcc($mail_ids)->send(new TNPSCMission2025($principalName));
        // Mail::mailer($smtpServer)->to($mail_ids)->send(new TNPSCMission2025($principalName,$templateName,$subject));

        foreach ($mail_ids as $email) {
        // Mail::mailer($smtpServer)->to($email)->send(new TNPSCMission2025($principalName, $templateName, $subject,$data));
         Mail::mailer($smtpServer)->to($email)->send(new TNPSCMission2025($principalName, $subject, $data));
        }

        return response()->json(['Status' => true, 'Message' => 'Mail Sent Successfully'], 200);
        } catch (\Exception $e) {
        return response()->json(['Status' => false, 'Message' => 'Mail Sending Failed: ' . $e->getMessage()], 500);
        }


            // Mail::to($to_mail)->send(new TNPSCMission2025($principalName));
            // Mail::mailer($smtpServer)->to($mail_Id)->send(new TNPSCMission2025($principalName));

       

        return response()->json(['Status' => true, 'Message' => 'Mail Sent Successfully'], 200);
       
    }
    public function view(Request $request)
    {
        // dd(325);
         $ob = GetCommon::getUserDetails($request);
         $template = DB::connection($ob->db)->table('email_templates')->where('status','1')->get();
         return view('aspirant.dmarketing.emailtemplate.view',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'data'=> $template]);

     }


    public function store(Request $request)
       {
        
         $ob = GetCommon::getUserDetails($request);
         return view('aspirant.dmarketing.emailtemplate.add',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName]);

       }

        public function createandupdate(Request $request)
       {
        
         $ob = GetCommon::getUserDetails($request);

         DB::connection($ob->db)->table('email_templates')->updateOrInsert(
                   ['id' => $request->id], // Condition: If id exists, update; otherwise, insert
                   [
                       'template_name'  => $request->template_name,
                       'subject'        => $request->subject,
                       'html_template'  => $request->html_template,
                       'status'         => '1',
                       'updated_at'     => now(),
                       'created_at'     => now()
                   ]
               );
        return redirect()->route('email.templates.view')->with('success', 'Data Updated Successfully');


       }

        public function edit(Request $request, $id)
       {
        
         $ob = GetCommon::getUserDetails($request);
         $template = DB::connection($ob->db)->table('email_templates')->where('id', $id)->first();
         return view('aspirant.dmarketing.emailtemplate.add',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'template' => $template]);

       }


        public function delete(Request $request, $id)
       {
        
         $ob = GetCommon::getUserDetails($request);
          DB::connection($ob->db)->table('email_templates')->where('id', $id)->update(
                   [
                       'status'         => '0',
                       'updated_at'     => now()
                   ]
               );
        return redirect()->route('email.templates.view')->with('success', 'Data Updated Successfully');

       }

}