<?php

namespace App\Http\Controllers\School;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendPushNotification;

use App\Models\School\UserDetail;
use App\Models\School\Notification\NotificationDetail;
use App\Models\School\Notification\UserNotification;

use App\Models\School\Plan\PlanDetail;
use App\Models\School\Payment\UserPaymentDetail;

use DB;

class NotificationController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('validSchool');
    }

    public function index(Request $request)
    {
    	 $ob = GetCommon::getUserDetails($request);

        $db = "prod-sch-db";
    	
    	  $userdetails  = new UserDetail($db);
        $notifydetail = new NotificationDetail($db);
        $usernotify   = new UserNotification($db);

        //$from = trim($request->from);
        //$to   = trim($request->to);
        //$noteKey = trim($request->key);

        $from    = "812";
        $to      = "812";
        $noteKey = "TEST_12";

        $usrDetail = $userdetails->where('board_code', '<>', '')->whereBetween('id', [$from, $to])->orderBy('id', 'ASC')->get();

        $str = "";
        $str .= "<table border = '1' cellspacing = '0' cellpadding = '4'>";

        $j = 1;
        $totalCount = 0;
        foreach($usrDetail as $user)
        {
            $userCode      = $user->user_code;
            $regNo         = $user->user_register_no;
            $firebaseToken = $user->firebase_token;
            $resultStatus  = "-";
            $noteResult    = "-";

            $noteTitle = "Vidhvaa School Package ";
            $tmHtml    = "Dear ".$user->user_name.",<br>";
            $tmHtml   .= "Enter Your<br>";
            $tmHtml   .= " Registration Number :<b><big>".$regNo."</big></b> <br>";
            $tmContent = "Dear ".$user->user_name.", Enter Your Registration Number :".$regNo." for Today's Exam!";

            $nyDate   = date("Y-m-d");
            $nyTime   = date("H:i:s");
            $dateTime = date("Y-m-d H:i:s");
            $nyCode   = "NY".rand(100000,999999);


            $dataNotfication = array (
                                  'title'               => $noteTitle, 
                                  'message'             => $tmHtml,
                                  'background_color'    => '#E8F8F5',
                                  'title_color'         => '#F5B041',
                                  'message_color'       => '#000000',
                                  'title_size'          => '18',
                                  'message_size'        => '16',
                                  "open_direct"         => '1',
                                  'flag'                => '',
                                  'type'                => '',
                                  'action'              => 'okay',
                                  'show_action'         => '1',
                                  'for'                 => 'classmate',
                                  'notification_design_type' => '3');

            $notifyData = array('ny_code'  => $nyCode, 
                                'ny_type'  => $noteKey,  
                                'ur_type'  => "USER", 
                                'ny_date'  => $dateTime, 
                                'ny_time'  => $nyTime, 
                                'ny_title' => $noteTitle, 
                                'ny_data'  => $tmHtml, 
                                'data_notification' => json_encode($dataNotfication),
                                'ny_status'  => '1', 
                                'created_at' => $dateTime, 
                                'updated_at' => $dateTime);

            $userData   = array('ur_code'    => $userCode, 
                                'ny_code'    => $nyCode,  
                                'ny_status'  => '1', 
                                'ur_status'  => '1', 
                                'created_at' => $dateTime, 
                                'updated_at' => $dateTime);

            if($firebaseToken != "" && $user->board_code != "")
            {

                $noteStatus = $notifydetail->insert($notifyData);
                $userStatus = $usernotify->insert($userData);
                if($noteStatus && $userStatus)
                {
                    $noteResult   = SendPushNotification::sendNotificationWithoutImage($tmContent, $noteTitle, $firebaseToken, $dataNotfication);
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
                }
                $str .= "<tr><td>".$j."</td>";
                $str .= "<td>".$user->user_code."</td>";
                $str .= "<td>".$user->user_name."</td>";
                $str .= "<td>".$user->user_mobile."</td>";
                $str .= "<td>".$user->user_district."</td>";
                $str .= "<td>".$user->user_state."</td>";
                $str .= "<td>".$user->board_code."</td>";
                $str .= "<td>".$user->standard_code."</td>";
                $str .= "<td>".$regNo."</td>";
                $str .= "<td>".$resultStatus."</td>";
                $str .= "<td>".$noteResult."</td>";
                $str .= "<td>".print_r($dataNotfication, true)."</td>";
                $str .= "<td>".print_r($notifyData, true)."</td>";
                $str .= "<td>".print_r($userData, true)."</td>";
                $str .= "<td>".$firebaseToken."</td>";
                $str .= "</tr>";
                $j++;
            }

    
        }

        echo $str;
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $plans      = new PlanDetail($ob->db);
        $planDetail = $plans->get();

        return view('school.notification.one',  ['role' => $ob, 'v' => '6', 'pageName' => 'Push Notification', 'planDetail' => $planDetail]);    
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

        /*echo $noteCate."<br>";
        echo $noteType."<br>";
        echo $examType."<br>";
        echo $backColor."<br>";
        echo $textColor."<br>";
        echo $noteKey."<br>";
        echo $openDirect."<br>";
        echo $userId."<br>";
        echo $userCount."<br>";
        echo $noteTitle."<br>";
        echo $noteContent."<br>";
        echo $noteHtmlContent."<br>";
        echo $planCode."<br>";*/



        return view('school.notification.two',  ['role' => $ob, 'v' => '6', 'pageName'    => 'Push Notification', 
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
                                                                      'planCode'        => $planCode
                                                                      ]);

    }

    public function viewThree(Request $request)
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

        $fromId  = $userId;
        $toId    = floatval($fromId) + floatval($userCount);

        $users     = new UserDetail($ob->db);
        $push      = new NotificationDetail($ob->db);
        $unotes    = new UserNotification($ob->db);
        $payments  = new UserPaymentDetail($ob->db);

        $resultArray = array();
        //$examType    = "schedule";

        if($password != "PassW0rd"){
            return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
        }
        
        $userDetail = array();

        if($noteCate == "ALL"){
            $userDetail = $users->whereBetween('id', [$fromId, $toId])->orderBy('id', 'ASC')->get();
        }
        else if($noteCate == "ALL_EXCEPT_PLAN")
        {
          $userDetail = $users->whereBetween('id', [$fromId, $toId])->orderBy('id', 'ASC')->get();
          $planUserDetail = $payments->select('user_code')->where('plan_code', $planCode)->get();
        }
        else if($noteCate == "PLAN_ONLY")
        {
          $userDetail = DB::connection($ob->db)->select("SELECT a.user_code, a.user_name, a.user_mobile, 
                                                            a.user_email, a.user_district, a.user_state, a.user_register_no,
                                                            a.firebase_token, b.register_no
                                                            FROM school_development.user_payment_details as b
                                                            left join school_development.user_details as a on a.user_code = b.user_code
                                                            where b.plan_code = '".$planCode."' and (a.id between '".$fromId."' AND '".$toId."') 
                                                            order by b.user_code ASC;");
        }
        else {
            $userDetail = $users->where('user_type', $noteCate)->whereBetween('id', [$fromId, $toId])->orderBy('id', 'ASC')->get();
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
              $userMpin  = $detail->user_register_no;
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
                                  'for'                 => 'classmate',
                                  'notification_design_type' => '3');

        

                $pushDetail = DB::connection($ob->db)->select("SELECT b.ur_code, b.ny_code, a.ny_type, a.ny_data FROM 
                                                                        school_development.user_notifications as b
                                                                LEFT JOIN school_development.notification_details as a on a.ny_code = b.ny_code
                                                                WHERE b.ur_code = '".$userCode."' and a.ny_type = '".$noteKey."'");

                $pushStatus = false;
                if(!$pushStatus)
                {
                    $pushStatus = $push->insert(['ny_code'  => $nyCode, 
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

                    $insertStatus = $unotes->insert(['ur_code' => $userCode, 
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



                      $updateStatus1 = $unotes->where('ur_code', $userCode)->update(['ny_status' => $nyStat]);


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
            $demoNum   = $detail->user_register_no;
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
                                    'action'              => 'okay',
                                    'show_action'         => '1',
                                    'for'                 => 'classmate',
                                    'notification_design_type' => '3');

          
                  $pushDetail = DB::connection($ob->db)->select("SELECT b.ur_code, b.ny_code, a.ny_type, a.ny_data FROM 
                                                                        school_development.user_notifications as b
                                                                LEFT JOIN school_development.notification_details as a on a.ny_code = b.ny_code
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
                      $pushStatus = $push->insert(['ny_code'  => $nyCode, 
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

                      $insertStatus = $unotes->insert(['ur_code' => $userCode, 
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



                        $updateStatus1 = $unotes->where('ur_code', $userCode)->update(['ny_status' => $nyStat]);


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