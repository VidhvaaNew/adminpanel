<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendPushNotification;
use DB;

class NotifyRegisterController extends Controller
{
	public $version = '9';
    public $pageName = "Whatsapp Send";
    private $db = "prayer-db";
    private $mdb = "jesusdb";
    private $chtdb = "chat-db";
    public function __construct() {
    }

    public function dataSend(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $from = trim($request->from);
        $to   = trim($request->to);


        $msgDetail = DB::connection($this->db)->select("SELECT 
                                                                b.id, a.user_code, b.user_name, b.user_mobile, b.ln_code, b.firebase_token, b.user_mpin
                                                            FROM
                                                                prayer_development.user_plan_details as a
                                                                left join prayer_development.user_details as b on b.user_code = a.user_code
                                                            WHERE
                                                                a.plan_code = 'PLA2024BIBLE20' order by b.id ASC");
        
        foreach($msgDetail as $m)
        {
            if($m->id >= $from && $m->id <= $to)
            {
                $msgContent = "Dear User! Your Register No :". $m->user_mpin ."<br>";
                echo $m->user_name."---".$m->user_mobile."---".$m->user_mpin."----<br>";

                $nyDate   = date("Y-m-d");
                $nyTime   = date("H:i:s");
                $dateTime = date("Y-m-d H:i:s");
                $nyCode   = "NY".rand(100000,999999);


                $dataNotfication = array (
                                    'title'               => "30 நாள் சவால்-விவிலிய வினாடி வினா", 
                                    'message'             => $msgContent,
                                    'background_color'    => "#9fc5e8",
                                    'title_color'         => "#9fc5e8",
                                    'message_color'       => '#000000',
                                    'title_size'          => '18',
                                    'message_size'        => '16',
                                    "open_direct"         => "0",
                                    'flag'                => "exam_schedule",
                                    'type'                => "schedule",
                                    'url'                 => '',
                                    'action'              => 'okay',
                                    'show_action'         => '1',
                                    'for'                 => 'careermate',
                                    'notification_design_type' => '3');

                $pushStatus = DB::connection("prayer-db")->table('push_notifications')->insert(['ny_code'  => $nyCode, 
                                   'ny_type'  => $noteKey,  
                                   'ur_type'  => "USER", 
                                             'ny_date'  => $dateTime, 
                                             'ny_time'  => $nyTime, 
                                             'ny_title' => "30 நாள் சவால்-விவிலிய வினாடி வினா", 
                                             'ny_data'  => $msgContent, 
                                             'data_notification' => json_encode($dataNotfication),
                                             'ny_status'  => '1', 
                                             'created_at' => $dateTime, 
                                             'updated_at' => $dateTime]);

                $insertStatus = DB::connection("prayer-db")->table('user_notifications')->insert(['ur_code' => $userCode, 
                                      'ny_code' => $nyCode,  
                                      'ny_status' => '1', 
                                                  'ur_status' => '1', 
                                                  'created_at' => $dateTime, 
                                                  'updated_at' => $dateTime]);

                $noteResult   = SendPushNotification::sendNotificationWithoutImage($msgContent, $noteTitle",30 நாள் சவால்-விவிலிய வினாடி வினா", $m->firebase_token, $dataNotfication);
            }
        }
    }
}