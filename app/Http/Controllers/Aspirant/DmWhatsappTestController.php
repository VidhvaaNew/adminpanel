<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\PaytmChecksum;

use App\Models\Aspirant\Staging\UserDetail;
use App\Models\Aspirant\Staging\LogDetail;
use App\Models\Aspirant\Staging\UserCompaignDetail;
use App\Models\Aspirant\Staging\UserPlanDetail;


use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\WhatsappDetail;

use DB;
use Response;
use Image;
use GuzzleHttp\Client;;

use Session;
use Razorpay\Api\Api;


class DmWhatsappTestController extends Controller
{
	public $version = '9';
	public $pageName = "Whatsapp User";
	public $pageType = "Whatsapp User";
	public function __construct()
    {
        
    }

    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $mobileNo = "7708337203";

    	$mobileNo = "91" . $mobileNo;

        $whMobileId = "233602513163523";
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $autToken   = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
       
        $headerParams = [];
        $components   = [];
        array_push($headerParams, ["type" => "image", "image" => [ "link" => "https://storage.googleapis.com/vid-careermate/whatapp/whatsapp_ca.png"]  ]);
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        $template = array( "name" => "current_affairs_quiz", "language"   => array("code" => "en_GB"), "components" => $components );
        //$template = array( "name" => "womens_day_demo_exam", "language"   => array("code" => "en_GB") );
        $msgData  = array( "messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "template", "template" => $template);

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($msgData),
            CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$autToken, 'Content-Type: application/json'),
        ));

        $response  = curl_exec($curl);
        $curlError = curl_errno($curl);

        if ($curlError) {
            $errorMsg = curl_error($curl);
             echo "Whatsapp Error :".$errorMsg."\n";
        }

        $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    
        curl_close($curl);

        if($httpcode == 200)
        {
            $result    = json_decode($response);
            $reply     = $result->messages;
            $replyData = $reply[0];
            $msgId     = $replyData->id;

            echo $msgId;
        }

         echo "Not Send..";
    }
}
