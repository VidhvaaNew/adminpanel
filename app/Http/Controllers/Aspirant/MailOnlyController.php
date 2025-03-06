<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetMobileCommon;

use Mail;
use DB;
use Log;
use Redirect;

class MailOnlyController extends Controller
{
	public function sendMail(Request $request)
	{
		$userEmail   = trim($request->userEmail);
		$userName    = trim($request->userName);
		$registerNo  = trim($request->registerNo);
		$examName    = trim($request->examName);
		$packageName = trim($request->packageName);
		$mpin        = trim($request->mpin);
		$examDate    = trim($request->examDate);

        /*$userEmail   = "saimahaeee@gmail.com";
        $userName    = "Bala";
        $registerNo  = "1223";
        $examName    = "General Tamil Test Package";
        $packageName = "General Tamil Test Package";
        $mpin        = "1020";
        $examDate    = "2024-03-05";*/
        

		$contentData = ['userName'    => $userName, 
                        'registerNo'  => $registerNo, 
                        'examName'    => $examName,
                        'examPackage' => $packageName,
                        'mpin'        => $mpin,
                        'examDate'    => $examDate];

        if($this->sendToHTML($contentData, $userEmail, "Vidhvaa Subscription Mail", "1")) {
            $mailResult = "Mail has been sent successfully";
        }
        else {
            $mailResult = "Mail is not sent..";
        }

        echo $mailResult;
	}

    public function sendINDMail(Request $request)
    {
        $userEmail   = trim($request->userEmail);
        $userName    = trim($request->userName);
        


        $contentData = ['userName'    => $userName, 
                        'registerNo'  => "", 
                        'examName'    => "",
                        'examPackage' => "",
                        'mpin'        => "",
                        'examDate'    => ""];

        if($this->sendToHTML($contentData, $userEmail, "Vidhvaa's STATE LEVEL LIVE ONLINE QUIZ FEST - 2024", "6")) {
            $mailResult = "Mail has been sent successfully";
        }
        else {
            $mailResult = "Mail is not sent..";
        }

        echo $mailResult;
    }

    public function sendWomensDayMail(Request $request)
    {
        $userEmail   = trim($request->userEmail);
        $userName    = trim($request->userName);
        


        $contentData = ['userName'    => $userName, 
                        'registerNo'  => "", 
                        'examName'    => "",
                        'examPackage' => "",
                        'mpin'        => "",
                        'examDate'    => ""];

        if($this->sendToHTML($contentData, $userEmail, "Vidhvaa's WOMENS DAY QUIZ - 2025", "7")) {
            $mailResult = "Mail has been sent successfully";
        }
        else {
            $mailResult = "Mail is not sent..";
        }

        echo $mailResult;
    }


    public function schoolSendMail(Request $request)
    {
        $userEmail   = trim($request->userEmail);
        $userName    = trim($request->userName);
        $registerNo  = trim($request->registerNo);
        $examName    = trim($request->examName);
        $packageName = trim($request->packageName);
        $mpin        = trim($request->mpin);
        $examDate    = trim($request->examDate);

        $contentData = ['userName'    => $userName, 
                        'registerNo'  => $registerNo, 
                        'examName'    => $examName,
                        'examPackage' => $packageName,
                        'mpin'        => "-",
                        'examDate'    => $examDate];

        if(!$this->sendToHTML($contentData, $userEmail, "Vidhvaa Subscription Mail", "3")) {
            $mailResult = "Mail has been sent successfully";
        }
        else {
            $mailResult = "Mail is not sent..";
        }

        echo $mailResult;
    }

    public function schoolSendRegisterNo(Request $request)
    {
        $userEmail   = trim($request->userEmail);
        $userName    = trim($request->userName);
        $registerNo  = trim($request->registerNo);
        

        $contentData = ['userName'    => $userName, 
                        'registerNo'  => $registerNo, 
                        ];

        if(!$this->sendToHTML($contentData, $userEmail, "Vidhvaa Register Number Confirmation Mail", "4")) {
            $mailResult = "Mail has been sent successfully";
        }
        else {
            $mailResult = "Mail is not sent..";
        }

        echo $mailResult;
    }

    public function schoolSendPlanExpired(Request $request)
    {
        $userEmail   = trim($request->userEmail);
        $userName    = trim($request->userName);
        $packageName = trim($request->packageName);
        
        $contentData = ['userName'    => $userName, 'examPackage' => $packageName];

        if(!$this->sendToHTML($contentData, $userEmail, "Subscription Plan Expired Mail", "5")) {
            $mailResult = "Mail has been sent successfully";
        }
        else {
            $mailResult = "Mail is not sent..";
        }

        echo $mailResult;
    }


    public function sendVerificationMail(Request $request)
    {
        $userEmail   = trim($request->userEmail);
        $userName    = trim($request->userName);
        $mailLink    = trim($request->mailLink);
        
        $contentData = ['userName'    => $userName, 
                        'mailLink'    => $mailLink];

        if(!$this->sendToHTML($contentData, $userEmail, "Vidhvaa Email Verification Mail", "2")) {
            $mailResult = "Mail has been sent successfully";
        }
        else {
            $mailResult = "Mail is not sent..";
        }

        echo $mailResult;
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
                $message->returnPath('donotreply@vidhvaa.com');
                $message->from('donotreply@vidhvaa.com','Vidhvaa');
            });

            return $result;
        }

        if($type == "2")
        {
            $result = Mail::send('email.verification-mail',$contentData, function($message) use ($mailData)
            {
                $message->to($mailData['userEmail'], 'Vidhvaa');
                $message->subject($mailData['subject']);
                $message->returnPath('donotreply@vidhvaa.com');
                $message->from('donotreply@vidhvaa.com','Vidhvaa');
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
                $message->returnPath('info@vidhvaa.co.in');
                $message->from('info@vidhvaa.co.in','Vidhvaa');
            });

            return $result;
        }

        if($type == "7")
        {
            $result = Mail::send('email.womens_day_2025_mail',$contentData, function($message) use ($mailData)
            {
                $message->to($mailData['userEmail'], 'Vidhvaa');
                $message->subject($mailData['subject']);
                $message->returnPath('support@vidhvaa.co.in');
                $message->from('support@vidhvaa.co.in','Vidhvaa');
            });

            return $result;
        }
        
    }
}