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
50 பேருக்கு தலா 1000 ரூபாய்" 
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
                                                      "timestamp" => "1741289484", 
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

        $orgMobile  = "8682999447";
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
}