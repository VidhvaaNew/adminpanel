<?php

namespace App\Http\Controllers\Bible;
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

class PushNotificationController extends Controller
{
	 private $db = "prayer-db";
    public function __construct()
    {
        $this->middleware('validBible');
        $this->middleware('validRole:ADMIN,DMARKETING,TYPING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planDetail = DB::connection($this->db)->table('plan_details')->get();

       	return view('bible.notification.one',  ['role' => $ob, 'v' => '3', 'pageName'    => 'Exam Notification', 'planDetail' => $planDetail]);    
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $noteCate         = trim($request->note_cate);
        $noteType         = trim($request->note_type);
        $examType         = trim($request->exam_type);
        $backColor        = trim($request->back_color);
        $textColor        = trim($request->text_color);
        $noteKey          = trim($request->note_key);
        $openDirect       = trim($request->open_direct);
        $userId           = trim($request->user_id);
        $userCount        = trim($request->user_count);
        $noteTitle        = trim($request->note_title);
        $noteContent      = trim($request->note_content);
        $noteHtmlContent  = trim($request->note_content_html);
        $planCode         = trim($request->plan_code);
        $webUrl           = trim($request->web_url);


        return view('bible.notification.two',  ['role' => $ob, 'v' => '3', 'pageName'    => 'Exam Notification', 
                                                                      'noteCate'    => $noteCate, 
                                                                      'noteType'    => $noteType,
                                                                      'examType'    => $examType,
                                                                      'backColor'   => $backColor,
                                                                      'textColor'   => $textColor,
                                                                      'noteKey'     => $noteKey, 
                                                                      'userId'      => $userId,
                                                                      'userCount'   => $userCount,
                                                                      'openDirect'  => $openDirect,
                                                                      'noteTitle'   => $noteTitle, 
                                                                      'noteContent' => $noteContent, 
                                                                      'noteHtmlContent' => $noteHtmlContent,
                                                                      'planCode'        => $planCode,
                                                                      'webUrl'        => $webUrl
                                                                      ]);    
    }

    public function sendNotification(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $noteCate         = trim($request->cat);
        $noteType         = trim($request->type);
        $examType         = trim($request->exType);
        $backColor        = trim($request->bkColor);
        $textColor        = trim($request->txColor);
        $noteKey          = trim($request->key);
        $userId           = trim($request->start);
        $userCount        = trim($request->count);
        $openDirect       = trim($request->opDirect);
        $password         = trim($request->keyValue);
        $noteTitle        = trim($request->title);
        $noteContent      = trim($request->content);
        $noteHtmlContent  = trim($request->cHtml);
        $planCode         = trim($request->planCode);
        $webUrl           = trim($request->web_url);

        $noteCate         = base64_decode($noteCate);
        $noteType         = base64_decode($noteType);
        $examType         = base64_decode($examType);
        $backColor        = base64_decode($backColor);
        $textColor        = base64_decode($textColor);
        $openDirect       = base64_decode($openDirect);
        $noteKey          = base64_decode($noteKey);
        $noteTitle        = base64_decode($noteTitle);
        $noteContent      = base64_decode($noteContent);
        $noteHtmlContent  = base64_decode($noteHtmlContent);
        $planCode         = base64_decode($planCode);
        $webUrl           = base64_decode($webUrl);

        $fromId  = $userId;
        $toId    = floatval($fromId) + floatval($userCount);

        

        $resultArray = array();
        //$examType    = "schedule";

        if($password != "PassW0rd"){
        	return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
        }
        
        $userDetail = array();

        if($noteCate == "ALL"){
        	$userDetail = DB::connection($this->db)->table('user_details')->whereBetween('id', [$fromId, $toId])->orderBy('id', 'ASC')->get();
        }
        else if($noteCate == "ALL_EXCEPT_PLAN")
        {
          $userDetail = DB::connection($this->db)->table('user_details')->whereBetween('id', [$fromId, $toId])->orderBy('id', 'ASC')->get();
          $planUserDetail = DB::connection($this->db)->table('user_payment_details')->select('user_code')->where('plan_code', $planCode)->get();
        }
        else if($noteCate == "PLAN_ONLY")
        {
          $userDetail = DB::connection($this->db)->select("SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, a.user_mpin,
                                                            a.firebase_token, b.register_no
                                                            FROM prayer_development.user_payment_details as b
                                                            left join user_details as a on a.user_code = b.user_code
                                                            where b.plan_code = '".$planCode."' and (a.id between '".$fromId."' AND '".$toId."') 
                                                            order by b.user_code ASC;");
        }
        else {
        	$userDetail = DB::connection($this->db)->table('user_details')->where('user_type', $noteCate)
                                  ->whereBetween('id', [$fromId, $toId])->orderBy('id', 'ASC')->get();
        }

        $str = "";
        $totalCount = 0;

        if($noteCate == "PLAN_ONLY")
        {
            foreach ($userDetail as $detail) 
            {
              # code...
              $userCode  = $detail->user_code;
              $userName  = $detail->user_name;
              $fireBase  = $detail->firebase_token;
              $demoNum   = $detail->register_no;
              $userMpin  = $detail->user_mpin;
              $tmContent = $noteContent;
              $tmHtml    = $noteHtmlContent;

              //User Name
              if (strpos($tmContent, '<username>') !== false) {
                  $tmContent = str_replace("<username>", $userName, $tmContent);
              }

              if (strpos($tmContent, '<regnumber>') !== false) {
                  $tmContent = str_replace("<regnumber>", $demoNum, $tmContent);
              }

              //Register Number
              if (strpos($tmHtml, '<username>') !== false) {
                  $tmHtml = str_replace("<username>", $userName, $tmHtml);
              }

              if (strpos($noteHtmlContent, '<regnumber>') !== false) {
                  $tmHtml = str_replace("<regnumber>", $demoNum, $tmHtml);
              }

              if (strpos($noteHtmlContent, '<usermpin>') !== false) {
                  $tmHtml = str_replace("<usermpin>", $userMpin, $tmHtml);
              }

              /*array_push($resultArray, ['id'   => '-', 
                                            'code'   => $detail->user_code, 
                                            'name'   => $detail->user_name,
                                            'mobile' => $detail->user_mobile,
                                            'email'  => $detail->user_email,
                                            'dist'   => $detail->user_district,
                                            'state'  => $detail->user_state,
                                            'noteContent' => $tmContent,
                                            'status' => $tmHtml,
                                            'reply'  => "-"
                                      ]);*/

              if($fireBase != "" && $fireBase != null)
              {
                $nyDate   = date("Y-m-d");
                $nyTime   = date("H:i:s");
                $dateTime = date("Y-m-d H:i:s");
                $nyCode   = "NY".rand(100000,999999);

                $dataNotfication = array (
                                  'title'               => $noteTitle, 
                                  'message'             => $tmHtml,
                                  'background_color'    => $backColor,
                                  'title_color'         => $textColor,
                                  'message_color'       => '#000000',
                                  'title_size'          => '18',
                                  'message_size'        => '16',
                                  "open_direct"         => $openDirect,
                                  'flag'                => $noteType,
                                  'type'                => $examType,
                                  'action'              => 'okay',
                                  'show_action'         => '1',
                                  'for'                 => 'careermate',
                                  'notification_design_type' => '3');

        

                $pushDetail = DB::connection($this->db)->select("SELECT b.ur_code, b.ny_code, a.ny_type, a.ny_data FROM 
                                              prayer_development.user_notifications as b
                                        LEFT JOIN push_notifications as a on a.ny_code = b.ny_code
                                        WHERE b.ur_code = '".$userCode."' and a.ny_type = '".$noteKey."'");

                $pushStatus = false;
                  if(!$pushStatus)
                  {
                    $pushStatus = DB::connection($this->db)->table('push_notifications')->insert(['ny_code'  => $nyCode, 
                                 'ny_type'  => $noteKey,  
                                 'ur_type'  => "USER", 
                                           'ny_date'  => $dateTime, 
                                           'ny_time'  => $nyTime, 
                                           'ny_title' => $noteTitle, 
                                           'ny_data'  => $tmHtml, 
                                           'data_notification' => json_encode($dataNotfication),
                                           'ny_status'  => '1', 
                                           'created_at' => $dateTime, 
                                           'updated_at' => $dateTime]);

                    $insertStatus = DB::connection($this->db)->table('user_notifications')->insert(['ur_code' => $userCode, 
                                    'ny_code' => $nyCode,  
                                    'ny_status' => '1', 
                                                'ur_status' => '1', 
                                                'created_at' => $dateTime, 
                                                'updated_at' => $dateTime]);

                    if($pushStatus && $insertStatus)
                    {
                      //Success--->send Notification

                      $noteResult   = SendPushNotification::sendNotificationWithoutImage($tmContent, $noteTitle, $fireBase, $dataNotfication);
                      $resultStatus = "PENDING";
                      $nyStat       = 0;
                      $jsonArray    = json_decode($noteResult, true);  

                      if($jsonArray['success'] == 1) {
                        $resultStatus = "SUCCESS";
                        $nyStat       = 1;
                        $totalCount++;
                      }

                      if($jsonArray['failure'] == 1) {
                        $resultStatus = "FAILURE";
                        $nyStat       = 2;
                      }

                      array_push($resultArray, ['id'   => '-',
                                'code'   => $detail->user_code, 
                                'name'   => $detail->user_name,
                                'mobile' => $detail->user_mobile,
                                'email'  => $detail->user_email,
                                'dist'   => $detail->user_district,
                                'state'  => $detail->user_state,
                                'status' => $resultStatus,
                                'reply'  => "-"
                            ]);



                      $updateStatus1 = DB::connection($this->db)->table('user_notifications')->where('ur_code', $userCode)->update(['ny_status' => $nyStat]);


                    }

                   

                   

                  }
                  else
                  {
                     array_push($resultArray, ['id'   => "-", 
                                            'code'   => $detail->user_code, 
                                            'name'   => $detail->user_name,
                                            'mobile' => $detail->user_mobile,
                                            'email'  => $detail->user_email,
                                            'dist'   => $detail->user_district,
                                            'state'  => $detail->user_state,
                                            'status' => "FAILURE",
                                            'reply'  => "Already Sent.."
                                      ]);
                  }

              }
              else
              {
                array_push($resultArray, ['id'   => "-", 
                                            'code'   => $detail->user_code, 
                                            'name'   => $detail->user_name,
                                            'mobile' => $detail->user_mobile,
                                            'email'  => $detail->user_email,
                                            'dist'   => $detail->user_district,
                                            'state'  => $detail->user_state,
                                            'status' => "FAILURE",
                                            'reply'  => "Invalid Firebase Id.."
                                      ]);
              }




            }

        }
        else
        {

          foreach ($userDetail as $detail) 
          {
            # code...
            $userCode  = $detail->user_code;
            $userName  = $detail->user_name;
            $fireBase  = $detail->firebase_token;
            $demoNum   = $detail->user_reg_no;
            $tmContent = $noteContent;
            $tmHtml    = $noteHtmlContent;

            $notificaitonSend = true;
            if($noteCate == "ALL_EXCEPT_PLAN"){

                foreach($planUserDetail as $planUser)
                {
                    if($planUser->user_code == $userCode)
                    {
                      $notificaitonSend = false;
                    }
                }

            }

            if($notificaitonSend)
            {
                
                //User Name
                if (strpos($tmContent, '<username>') !== false) {
                    $tmContent = str_replace("<username>", $userName, $tmContent);
                }

                if (strpos($tmContent, '<regnumber>') !== false) {
                    $tmContent = str_replace("<regnumber>", $demoNum, $tmContent);
                }

                //Register Number
                if (strpos($tmHtml, '<username>') !== false) {
                    $tmHtml = str_replace("<username>", $userName, $tmHtml);
                }

                if (strpos($noteHtmlContent, '<regnumber>') !== false) {
                    $tmHtml = str_replace("<regnumber>", $demoNum, $tmHtml);
                }

                if($fireBase != "" && $fireBase != null)
                {
                  $nyDate   = date("Y-m-d");
                  $nyTime   = date("H:i:s");
                  $dateTime = date("Y-m-d H:i:s");
                  $nyCode   = "NY".rand(100000,999999);

                  $dataNotfication = array (
                                    'title'               => $noteTitle, 
                                    'message'             => $tmHtml,
                                    'background_color'    => $backColor,
                                    'title_color'         => $textColor,
                                    'message_color'       => '#000000',
                                    'title_size'          => '18',
                                    'message_size'        => '16',
                                    "open_direct"         => $openDirect,
                                    'flag'                => $noteType,
                                    'type'                => $examType,
                                    'url'                 => 'https://vidhvaa.com/current-affairs-2023.html',
                                    'action'              => 'okay',
                                    'show_action'         => '1',
                                    'for'                 => 'careermate',
                                    'notification_design_type' => '3');

          

                  $pushDetail = DB::connection($this->db)->select("SELECT b.ur_code, b.ny_code, a.ny_type, a.ny_data FROM 
                                      prayer_development.user_notifications as b
                                          LEFT JOIN push_notifications as a on a.ny_code = b.ny_code
                                          WHERE b.ur_code = '".$userCode."' and a.ny_type = '".$noteKey."'");

                  $pushStatus = false;

                  foreach($pushDetail as $det)
                  {
                    if($det->ny_data == $tmHtml)
                    {
                      $pushStatus = true;
                    }
                  }

                    if(!$pushStatus)
                    {
                      $pushStatus = DB::connection($this->db)->table('push_notifications')->insert(['ny_code'  => $nyCode, 
                                   'ny_type'  => $noteKey,  
                                   'ur_type'  => "USER", 
                                             'ny_date'  => $dateTime, 
                                             'ny_time'  => $nyTime, 
                                             'ny_title' => $noteTitle, 
                                             'ny_data'  => $tmHtml, 
                                             'data_notification' => json_encode($dataNotfication),
                                             'ny_status'  => '1', 
                                             'created_at' => $dateTime, 
                                             'updated_at' => $dateTime]);

                      $insertStatus = DB::connection($this->db)->table('user_notifications')->insert(['ur_code' => $userCode, 
                                      'ny_code' => $nyCode,  
                                      'ny_status' => '1', 
                                                  'ur_status' => '1', 
                                                  'created_at' => $dateTime, 
                                                  'updated_at' => $dateTime]);

                      if($pushStatus && $insertStatus)
                      {
                        //Success--->send Notification

                        $noteResult   = SendPushNotification::sendNotificationWithoutImage($tmContent, $noteTitle, $fireBase, $dataNotfication);
                        $resultStatus = "PENDING";
                        $nyStat       = 0;
                        $jsonArray    = json_decode($noteResult, true);  

                        if($jsonArray['success'] == 1) {
                          $resultStatus = "SUCCESS";
                          $nyStat       = 1;
                          $totalCount++;
                        }

                        if($jsonArray['failure'] == 1) {
                          $resultStatus = "FAILURE";
                          $nyStat       = 2;
                        }

                        array_push($resultArray, ['id'   => $detail->id, 
                                  'code'   => $detail->user_code, 
                                  'name'   => $detail->user_name,
                                  'mobile' => $detail->user_mobile,
                                  'email'  => $detail->user_email,
                                  'dist'   => $detail->user_district,
                                  'state'  => $detail->user_state,
                                  'status' => $resultStatus,
                                  'reply'  => "-"
                              ]);



                        $updateStatus1 = DB::connection($this->db)->table('user_notifications')->where('ur_code', $userCode)
                              ->update(['ny_status' => $nyStat]);


                      }

                    }
                    else
                    {
                       array_push($resultArray, ['id'   => $detail->id, 
                                              'code'   => $detail->user_code, 
                                              'name'   => $detail->user_name,
                                              'mobile' => $detail->user_mobile,
                                              'email'  => $detail->user_email,
                                              'dist'   => $detail->user_district,
                                              'state'  => $detail->user_state,
                                              'status' => "FAILURE",
                                              'reply'  => "Already Sent.."
                                        ]);
                    }

                }
                else
                {
                  array_push($resultArray, ['id'   => $detail->id, 
                                              'code'   => $detail->user_code, 
                                              'name'   => $detail->user_name,
                                              'mobile' => $detail->user_mobile,
                                              'email'  => $detail->user_email,
                                              'dist'   => $detail->user_district,
                                              'state'  => $detail->user_state,
                                              'status' => "FAILURE",
                                              'reply'  => "Invalid Firebase Id.."
                                        ]);
                }

                //End Send Notification
            }

            

              
            
          }
        }
       

        

        $toId = floatval($toId) + 1;
        //$toId = floatval($toId);

        return response()->json(['Status' => true, 'Data' => $resultArray, 'nextId' => $toId, 'Message' => 'Success', 'state' => $str, 'totalSucces' => $totalCount], 200);
       
    }
}