<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\UserDetail;

use App\Models\Aspirant\Staging\PushNotification;
use App\Models\Aspirant\Staging\UserNotification;

use DB;
use Session;


class NotifyController extends Controller
{
	private $db = "prayer-db";
    const API_KEY = 'AAAAlUyHTRE:APA91bHjKlc1Ts2IzGGGU3HJ95o1rraredHVY33R6Kp4KalDVSY0uaMwxhulT5dEX7S7RmmybogzRZWwD7aO_uuqoxBGpZ-09Puc9E2tApBgwsLpvPLngC2XJawWdE3KX9z7x8b_VHJT';
    const API_URL = 'https://fcm.googleapis.com/fcm/send';
    public function __construct() {
        //$this->middleware('validBible');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$from  = trim($request->from);
        $to    = trim($request->to);
    	$users  = DB::connection($this->db)->select("SELECT a.user_code, a.user_name, a.user_mobile, a.firebase_token FROM prayer_development.user_details as a
													  WHERE a.id BETWEEN ".$from." and ".$to." ");

        foreach($users as $user)
        {
            $title = "Live Online Quiz";
            $image = "https://vidhvaa.blob.core.windows.net/vidhvaa-careermate/Bible_APP/Slider_img_app/29_06/mob_slider.jpg";

            $result = $this->callNotification($user->firebase_token, $title, $image);
            echo $user->user_code . "--" .$user->user_name ."---" . $user->user_mobile ."---" . $result ."\n";
        }

    }

    public function callNotification($firebaseId, $title, $imageUrl)
    {
        $fields = array (
            'to' => $firebaseId,
            'notification' => array ( "title" => $title, "image" => $imageUrl ) );

        $headers = array( 'Content-Type:application/json', 'Authorization:key='.self::API_KEY );
        try 
        {    
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, self::API_URL);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

            $resultContent = curl_exec($ch);

            curl_close($ch);

            return $resultContent;
       
        } catch (ModelNotFoundException $exception) {
            return $exception;
        }
    }
}
