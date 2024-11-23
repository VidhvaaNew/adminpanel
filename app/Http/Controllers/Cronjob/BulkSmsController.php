<?php

namespace App\Http\Controllers\Cronjob;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendPushNotification;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;

use App\Models\Aspirant\Staging\UserDetail;
use App\Models\Aspirant\Staging\UserPaymentDetail;
use App\Models\Aspirant\Staging\PushNotification;
use App\Models\Aspirant\Staging\UserNotification;

use DB;
use Session;

class BulkSmsController extends Controller
{
	
    public function sendOne(Request $request)
    {
        $noteTitle   = "TNPSC GROUP IV";
        $planCode    = "PLA202110D48";          // Careermate TNPSC Group 4
        $fromId      = "3242";
        $toId        = "13351";
        $messages    = array();
        $isAvailable = false;

        $db = 'prod-asp-db';

        $users     = new UserDetail($db);
        $push      = new PushNotification($db);
        $unotes    = new UserNotification($db);
        $payments  = new UserPaymentDetail($db);

        $userDetail = DB::connection($db)->select("SELECT a.user_code, a.user_name, a.user_mobile, a.user_mpin, b.register_no
                                                            FROM admin_development.user_payment_details as b
                                                            left join user_details as a on a.user_code = b.user_code
                                                            where b.plan_code = '".$planCode."' and (a.id between '".$fromId."' AND '".$toId."') 
                                                            order by b.user_code ASC;");

        

        foreach ($userDetail as $detail) 
        {
            # code...
            $userCode   = $detail->user_code;
            $userName   = $detail->user_name;
            $demoNum    = $detail->register_no;
            $userMpin   = $detail->user_mpin;
            $userMobile = "91".$detail->user_mobile;

            $msgContent  = "Dear ".$userName.", Your TNPSC Group 4 Exam is scheduled on Today 11.55 A.M. ";
            $msgContent .= "Ensure your login and get ready for the exam 5Mins before the start time. All the Best. -VIDHVAA";
            //$msgContent .= "Your Register No:".$demoNum."M-Pin:".$userMpin."-VIDHVAA";
           
            //$msgContent .= "Exam date/time:".date('d-m-Y')." 7.45 P.M.-VIDHVAA";

            array_push($messages, ['number' => $userMobile, 'text' => rawurlencode($msgContent)]);

            $isAvailable = true;

        }

        //print "<pre>";
        //print_r($messages);

        if($isAvailable)
        {
            $bulkMessages = array(
                                'sender'   => "VIDVAA",
                                'messages' => $messages
                            );

             // Prepare data for POST request
            $data = array(
                'apikey' => 'NTk2ODZhNGQ3OTQ5NDI1MjRhMzc2NDU1NTY3YTUxNjM=',
                'data' => json_encode($bulkMessages)
            );
             
            // Send the POST request with cURL
            $ch = curl_init('https://api.textlocal.in/bulk_json/');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            //$response = curl_exec($ch);
            curl_close($ch);

            $responseData = json_decode($response, true);
             
            print "<pre>";
            print_r($responseData);
        }
        else {
            echo "No Users Available";
        }

        
         
       
    }
}