<?php
namespace App\Libraries;
/**
* class MSG91 to send SMS on Mobile Numbers.
* @author Vidhvaa
*/

use Aws\Sns\SnsClient;
use Aws\Exception\AwsException;
use App\Models\Aspirant\Staging\SmsSetting;
use Exception;

class SendSms {

    function __construct() {}

    public static function sendSpringEdgeSms($message, $mobileno)
    {
        try 
        {
            $message = urlencode($message);
            $sender = 'VIDVAA'; 
            $apikey = '10521d051205v3586de2y8u64591z742qz';
            $baseurl = 'https://instantalerts.co/api/web/send?apikey='.$apikey;

            $url = $baseurl.'&sender='.$sender.'&to='.$mobileno.'&message='.$message;    
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_POST, false);
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            curl_close($ch);
        }
        catch (Exception $exception) {
            return $exception;
        }
    }

     public static function sendCustomSubscriptionSms($userName, $planName, $registerNo, $userMpin, $mobileNo, $db)
    {
        try 
        {
            $smsSettings = new SmsSetting($db);

            $smsSetting = $smsSettings->where('msg_type', 'SUBSCRIPTION')->where('sms_status', 'active')->first();
            if(!empty($smsSetting))
            {
                
                $url = $smsSetting->url;
                $url = str_replace('<mobileno>', $mobileNo, $url);
                $url = str_replace('<username>', $userName, $url);
                $url = str_replace('<planname>', $planName, $url);
                $url = str_replace('<registerno>', $registerNo, $url);
                $url = str_replace('<usermpin>', $userMpin, $url);
    
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_POST, false);
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                $response = curl_exec($ch);
                curl_close($ch);

                return $response;
            }
        }
        catch (ModelNotFoundException $exception) {
            return $exception;
        }
    }

     public static function sendFastToSms($name, $link, $contact, $mobileno)
    {
        try 
        {
            /*$message = urlencode($message);
            $sender = 'VIDVAA'; 
            $apikey = '10521d051205v3586de2y8u64591z742qz';
            $baseurl = 'https://instantalerts.co/api/web/send?apikey='.$apikey;*/

            $url  = "https://www.fast2sms.com/dev/bulkV2?authorization=OmsyU7iMYgP0OAHuQsp4ldTjbw1u2kCqNDec1G2N7E4rHSP3j6tuachDayO9&";
            $url .= "route=dlt&sender_id=VIDVAA&message=127383&variables_values=".$name."%7C".$link."%7C".$contact."&flash=0&numbers=".$mobileno;

            /*$url = "https://www.fast2sms.com/dev/bulkV2?authorization=OmsyU7iMYgP0OAHuQsp4ldTjbw1u2kCqNDec1G2N7E4rHSP3j6tuachDayO9&route=dlt&sender_id=VIDVAA&message=127381&variables_values=".$otp."%7C".$otpToken."%7C%7C&flash=0&numbers=".$mobileno;*/
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_POST, false);
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            curl_close($ch);

            // Log::info("response");
            // Log::info($response);

            // Use file get contents when CURL is not installed on server.
            if(!$response){
                $response = file_get_contents($url);
            }

            return $response;
        }
        catch (ModelNotFoundException $exception) {
            // Log::info("exception2");
            // Log::info($exception);
            return $exception;
        }
    }

}