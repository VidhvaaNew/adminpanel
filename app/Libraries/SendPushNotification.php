<?php
namespace App\Libraries;

/**
* class Notification to send Push notification to mobile applications
* @author Vidhvaa
*/
class SendPushNotification 
{
    const API_URL = 'https://fcm.googleapis.com/fcm/send';
    const API_KEY = 'AAAAlUyHTRE:APA91bHjKlc1Ts2IzGGGU3HJ95o1rraredHVY33R6Kp4KalDVSY0uaMwxhulT5dEX7S7RmmybogzRZWwD7aO_uuqoxBGpZ-09Puc9E2tApBgwsLpvPLngC2XJawWdE3KX9z7x8b_VHJT';

    function __construct() {

    }  

    public static function sendNotificationWithoutImage($message='', $title='', $firebaseId, $data)
    {
        //$data['message'] = strip_tags($data['message']);

        $fields = array (
            'registration_ids' => array (
                $firebaseId
            ),
            /*"notification" => array (
              "sound" => "default",
              "body" =>  $message,
              "title" => $title, 
              "content_available" => true,
              "priority" => "high"
             ),*/
            'data' => $data
        );

        //header includes Content type and api key
        $headers = array(
            'Content-Type:application/json',
            'Authorization:key='.self::API_KEY
        );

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

    public static function sendSubscriptionNotification($firebaseId, $data)
    {
        $fields = array (
            'registration_ids' => array (
                $firebaseId
            ),
            'data' => $data
        );

        //header includes Content type and api key
        $headers = array(
            'Content-Type:application/json',
            'Authorization:key='.self::API_KEY
        );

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