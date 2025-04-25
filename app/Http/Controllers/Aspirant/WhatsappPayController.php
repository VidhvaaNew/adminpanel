<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class WhatsappPayController extends Controller
{
	public $version = '9';
    public $pageName = "Whatsapp Send";
    private $mdb = "careermatedb";
    private $mdb1 = "mongodb";
    private $chtdb = "chat-db";
    public function __construct()
    {
        //$this->middleware('validAspirant');
        //$this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
       

         $jayParsedAry = [
               "type" => "order_details", 
               "header" => [ "type" => "image",  "image" => [ "link" => "https://d3t1ql1vwawnhc.cloudfront.net/dashboard_slider/careermate/IMG1014085605_SLIDER.jpg"] ], 
               "body" => [
                           "text" => "மகளிர் தின வினாடி வினா - 2025 (மகளிர் மட்டும்)
       
      08-03-2025, இரவு 7.00 மணி
       
      பரிசுகள்
      19 கிராம் தங்க நாணயங்கள்
      50 பேருக்கு தலா 1000 ரூபாய்

      - First Price Gold Chain - First Price Gold Chain" 
                  ], 
         "footer" => [
                        "text" => "Payment details" 
                     ], 
         "action" => [
                           "name" => "review_and_pay", 
                           "parameters" => [
                              "reference_id" => "WH".rand(10000,99999), 
                              "type" => "digital-goods", 
                              "payment_settings" => [
                                 [
                                    "type" => "payment_gateway", 
                                    "payment_gateway" => [
                                       "type" => "razorpay", 
                                       "configuration_name" => "test", 
                                       "razorpay" => [
                                          "receipt" => "ORD".rand(1000, 9999), 
                                          "notes" => [
                                             "mobile" => "9894492775" 
                                          ] 
                                       ] 
                                    ] 
                                 ] 
                              ], 
                              "currency" => "INR", 
                              "total_amount" => [
                                                "value" => 100, 
                                                "offset" => 100 
                                             ], 
                              "order" => [
                                                   "status" => "pending", 
                                                   "catalog_id" => "CD".rand(10000, 99999), 
                                                   "expiration" => [
                                                      "timestamp" => "1742399349", 
                                                      "description" => "If You cancel this order" 
                                                   ], 
                                                   "items" => [
                                                         [
                                                            "retailer_id" => "12355567", 
                                                            "name" => "Womens Day Quiz 2025", 
                                                            "amount" => [
                                                               "value" => 100, 
                                                               "offset" => 100 
                                                            ], 
                                                            "quantity" => 1, 
                                                            "sale_amount" => [
                                                                  "value" => 100, 
                                                                  "offset" => 100 
                                                               ] 
                                                         ] 
                                                      ], 
                                                   "subtotal" => [
                                                                     "value" => 100, 
                                                                     "offset" => 100 
                                                                  ], 
                                                  
                                                ] 
                           ] 
                        ] 
      ];

        print "<pre>";
        //print_r($jayParsedAry);

        $orgMobile  = "9500406590";
        $mobileNo   = "91" . $orgMobile;
        $apiUrl     = "https://graph.facebook.com/v15.0/233602513163523/messages";
        $whMobileNo = "919384093936";
        $autToken   = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQY";
        $autToken  .= "ubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";

        $msgData     = array("messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "interactive", "interactive" => $jayParsedAry);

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
                CURLOPT_HTTPHEADER => array('Authorization: Bearer '.$autToken, 'Content-Type: application/json'),
                ));

        $response  = curl_exec($curl);
        $curlError = curl_errno($curl);

        echo $response;

        if ($curlError) {
            $errorMsg = curl_error($curl);
            return response()->json(['Status' => false, 'Message' => $errorMsg], 200);
        }

        $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        if($httpcode == 200)
        {
            echo $response;
        }
 
     
    }

      public function getSurvey(Request $request)
      {
        $ob = GetCommon::getUserDetails($request);

         $orgMobile  = "9786926580";
         $mobileNo   = "91" . $orgMobile;
         $apiUrl     = "https://graph.facebook.com/v15.0/233602513163523/messages";
         $whMobileNo = "919384093936";
         $authToken   = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQY";
         $authToken  .= "ubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
         $imageUrl    = "https://d3t1ql1vwawnhc.cloudfront.net/dashboard_slider/careermate/IMG1014085605_SLIDER.jpg";

         $params1   = [];
         array_push($params1, ["type" => "payload", "payload" => "aGlzIHRoaXMgaXMgY29vZHNhc2phZHdpcXdlMGZoIGFTIEZISUQgV1FEV0RE"]);
         $params2   = [];
         array_push($params2, ["type" => "payload", "payload" => "aElzIHRoaXMgaXMgY29vZHNhc2phZHdpcXdlMGZoIGFTIEZISUQgV1FEV0RF"]);

         $components = [];
         $headerParams = [];
         array_push($headerParams, ["type" => "image", "image" => [ "link" => $imageUrl]  ]);
         array_push($components, ["type" => "header", "parameters" => $headerParams]);
         array_push($components, ["type" => "button", "sub_type"=> "quick_reply", "index" => "0",  "parameters" => $params1]);
         array_push($components, ["type" => "button", "sub_type"=> "quick_reply", "index" => "1",  "parameters" => $params2]);

         $template = array( "name" => "vidhvaa_survey", "language"=> array("code" => "en_GB"), "components" => $components );
         $msgData = array( "messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "template", "template"=> $template );
        
            print "<pre>";
            print_r($template);

         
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
            CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
        ));

         $response  = curl_exec($curl);
        $curlError = curl_errno($curl);

        echo $response;

        if ($curlError) {
            $errorMsg = curl_error($curl);
            return response()->json(['Status' => false, 'Message' => $errorMsg], 200);
        }

        $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        if($httpcode == 200)
        {
            echo $response;
        }

      }

      public function getInteractive(Request $request)
      {
        $ob = GetCommon::getUserDetails($request);

         $orgMobile  = "9786926580";
         $orgMobile  = "9894492775";
         $mobileNo   = "91" . $orgMobile;
         $apiUrl     = "https://graph.facebook.com/v15.0/233602513163523/messages";
         $whMobileNo = "919384093936";
         $authToken   = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQY";
         $authToken  .= "ubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
         $imageUrl    = "https://d3t1ql1vwawnhc.cloudfront.net/dashboard_slider/careermate/IMG1014085605_SLIDER.jpg";

          $jayParsedAry = [
                 
            "body" => [
                  "text" => "Hello! Have a nice day! To better assist you, could you please provide your name" 
               ], 
            "action" => [
                     "buttons" => [
                        [
                           "type" => "reply", 
                           "reply" => [
                              "id" => "option_1", 
                              "title" => "Yes" 
                           ] 
                        ], 
                        [
                                 "type" => "reply", 
                                 "reply" => [
                                    "id" => "option_2", 
                                    "title" => "No" 
                                 ] 
                              ]
                     ] 
                  ] 
         ] ; 
 
 


        
         $msgData = array( "messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "interactive", "interactive" => $jayParsedAry );
        
            print "<pre>";
            print_r($msgData);

         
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
            CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
        ));

         $response  = curl_exec($curl);
        $curlError = curl_errno($curl);

        echo $response;

        if ($curlError) {
            $errorMsg = curl_error($curl);
            return response()->json(['Status' => false, 'Message' => $errorMsg], 200);
        }

        $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        if($httpcode == 200)
        {
            echo $response;
        }

      }

      public function getStep1(Request $request)
      {
         $ob = GetCommon::getUserDetails($request);

         $orgMobile  = trim($request->mobile);
         $mobileNo   = "91" . $orgMobile;
         $apiUrl     = "https://graph.facebook.com/v15.0/233602513163523/messages";
         $whMobileNo = "919384093936";
         $authToken   = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQY";
         $authToken  .= "ubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
         $imageUrl    = "https://d3t1ql1vwawnhc.cloudfront.net/adminpanel/carrermate/1019013162443_IMG.jpg";

         $components = [];
         $headerParams = [];
         array_push($headerParams, ["type" => "image", "image" => [ "link" => $imageUrl]  ]);
         array_push($components, ["type" => "header", "parameters" => $headerParams]);
       
         $template = array( "name" => "vidhvaa_survey1", "language"=> array("code" => "en_GB"), "components" => $components );
         $msgData = array( "messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "template", "template"=> $template );
         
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
            CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
         ));

         $response  = curl_exec($curl);
         $curlError = curl_errno($curl);

         echo $response;

         if ($curlError) {
            $errorMsg = curl_error($curl);
            return response()->json(['Status' => false, 'Message' => $errorMsg], 200);
         }

         $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
         curl_close($curl);
         if($httpcode == 200)
         {
            echo $response;
         }

      }

      public function getStep2(Request $request)
      {
         $ob = GetCommon::getUserDetails($request);

         $orgMobile  = trim($request->mobile);
         $mobileNo   = "91" . $orgMobile;
         $apiUrl     = "https://graph.facebook.com/v15.0/233602513163523/messages";
         $whMobileNo = "919384093936";
         $authToken   = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQY";
         $authToken  .= "ubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
         $imageUrl    = "https://d3t1ql1vwawnhc.cloudfront.net/adminpanel/carrermate/1019013162443_IMG.jpg";

         $components = array();
         $params = ["text" => "*Hello!*  *Have a nice day!* Do you get More details about this?" ];
      
         $option1 = ['id' => "ca_option_1", 'title' => 'Yes'];
         $option2 = ['id' => "ca_option_2", 'title' => 'Model Exam'];
         $buttons = array();
         array_push($buttons, ['type' => 'reply', 'reply' => $option1]);
         array_push($buttons, ['type' => 'reply', 'reply' => $option2]);

         $components= ["type" => "button",  "body" => $params, 'action' => ['buttons' => $buttons]];

         $msgData = array( "messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "interactive", "interactive"=> $components );
         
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
            CURLOPT_HTTPHEADER => array( 'Authorization: Bearer '.$authToken, 'Content-Type: application/json'),
         ));

         $response  = curl_exec($curl);
         $curlError = curl_errno($curl);

         echo $response;

         if ($curlError) {
            $errorMsg = curl_error($curl);
            return response()->json(['Status' => false, 'Message' => $errorMsg], 200);
         }

         $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
         curl_close($curl);
         if($httpcode == 200)
         {
            echo $response;
         }

      }
}