<?php


namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;



use DB;
use Session;


class DmWhatsappBulkController extends Controller
{
    private $db = "prayer-db";
    public function __construct() {
        $this->middleware('validBible');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }
	public function sendData(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    	$id = trim($request->id);

    	$jsonData = $this->loadJsonData();

        $j   = 1;
	    $str = "<table border ='1' cellspacing ='0' cellpadding = '4'>";

	    
	    $replyMsg = "-";

        $resultArray = array();
        
        foreach ($jsonData as $dt) 
        {
            $mobileNo = $dt['user_mobile'];
            $userName = $dt['user_name'];
            $transId  = "SDM".rand(10000,99999);

            if($j > 50){
                continue;
            }

            $replyMsg = $this->sendMessage($mobileNo, $userName);

            $insertStatus = DB::connection($this->db)->table('whatsapp_details')->insert(["user_mobile" => $mobileNo,
                                                     "msg_id"            => $replyMsg,
                                                     "msg_type"          => "text",
                                                     "msg_img_id"        => "",
                                                     "msg_date"          => date('Y-m-d H:i:s'),
                                                     "msg_mode"          => "SEND",
                                                     "msg_data"          => "DEMO_EXAM",
                                                     "created_at"        => date('Y-m-d H:i:s'),
                                                     "updated_at"        => date('Y-m-d H:i:s')
                                                    ]);

             array_push($resultArray, ['no' => ($j++), 'userId' => $transId, 'code' => $transId, 'name' => $userName, 'mobile' => $mobileNo, 'reply' => $replyMsg ]);
        }


    	
    	return response()->json(['Status' => true, 'Message' => 'success', 'Data' => $resultArray], 200);

    }

    public function sendMessage($mobileNo, $userName)
    {
    	$mobileNo = "91" . $mobileNo;

    	$whMobileId = "325700667288856";
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $autToken   = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
        $headerParams = [];
        $components   = [];
        array_push($headerParams, ["type" => "image", "image" => 
                                    [ "link" => "https://d10bf8cnrku3w7.cloudfront.net/whatapp/whatsapp_may_26_exam.png"]  ]);
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        $template = array( "name" => "may_26_exam_new_template", "language"   => array("code" => "en_GB"), "components" => $components );
        $msgData  = array( "messaging_product" => "whatsapp", "recipient_type" => "individual", "to" => $mobileNo, "type" => "template", 
                                                                                        "template" => $template);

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
            return "Whatsapp Error :".$errorMsg."\n";
        }

        $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    
        curl_close($curl);

        if($httpcode == 200)
        {
        	$result    = json_decode($response);
            $reply     = $result->messages;
            $replyData = $reply[0];
            $msgId     = $replyData->id;

            return $msgId;
        }

        return "Not Send..";
    }

    public function loadJsonData()
    {
        
 
   $data = [
    
   
];
  


        return $data;
    }
}