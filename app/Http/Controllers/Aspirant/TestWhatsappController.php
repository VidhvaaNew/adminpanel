<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\WhatsappDetail;

use App\Models\Aspirant\Staging\UserDetail;

use DB;
use Session;


class TestWhatsappController extends Controller
{
	public function sendWomensTestData(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        //$whMobileId = "104336669212696";
        $whMobileId = "233602513163523";


    	$apiUrl   = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
    	/*$autToken = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";*/

        $autToken = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";

    	$mobileNo = "918695954966";
    	$userName = "Vendhan";

    	$template = array("name" => "state_level_exam_for_womens_day");
        $langCode = array("code" => "en_GB");

        $params   = [];
        
        $headerParams = [];
        //array_push($headerParams, ["type" => "image", "image" => [ "link" => "https://d3t1ql1vwawnhc.cloudfront.net/whatsapp/whatsapp.jpg"]  ]);
        array_push($headerParams, ["type" => "image", "image" => [ "link" => "https://d2nb9vjpabbtep.cloudfront.net/image/gopi_whatsapp.png"]  ]);


        

        $components = [];
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        //array_push($components, ["type" => "body", "parameters" => $params]);

        $template = array( "name" => "state_level_exam_for_womens_day",
                            "language"   => $langCode,
                            "components" => $components
                            );

         /*$template = array( "name" => "mock_test",
                            "language"   => $langCode,
                            
                            );*/

        $msgData = array( "messaging_product" => "whatsapp",
                          "recipient_type" => "individual",
                          "to"         => $mobileNo,
                          "type"       => "template",
                          "template"   => $template
                        );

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
        CURLOPT_HTTPHEADER => array(
                                'Authorization: Bearer '.$autToken,
                                'Content-Type: application/json'
                                ),
        ));

        $response  = curl_exec($curl);
        $curlError = curl_errno($curl);
        
        file_put_contents("whatsapp.txt", $response.PHP_EOL, FILE_APPEND);


        if ($curlError) {
            $errorMsg = curl_error($curl);
            echo "Whatsapp Error :".$errorMsg."\n";
        }

        $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    
        curl_close($curl);
        echo $httpcode;

        if($httpcode == 200)
        {
        	$result = json_decode($response);
            $reply  = $result->messages;

            $replyData = $reply[0];
            $msgId     = $replyData->id;

            echo $msgId;
        }
    }

    public function sendRepublicWinners(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$id   = trim($request->id);
    	

        $query = "SELECT 
                    a.id,
                    b.id as trans_id,
                    a.user_code,
                    b.user_name,
                    b.user_mobile,
                    a.plan_code
                FROM
                    admin_development.user_plan_details as a
                    left join admin_development.user_details as b on b.user_code = a.user_code
                WHERE
                    a.plan_code = 'PLA202110D70' and
                    b.id > ".$id." order by b.id ASC limit 20 ";
                  

        $userDetail = DB::connection("prod-asp-db")->select($query);


    	$j   = 1;
	    $str = "<table border ='1' cellspacing ='0' cellpadding = '4'>";

	    $whatsapp = new WhatsappDetail("prod-asp-db");
	    $replyMsg = "-";

        $resultArray = array();


    	foreach($userDetail as $user)
    	{
    		if($j > 30){
    			continue;
    		}
    		$mobileNo = $user->user_mobile;
	    	$userName = $user->user_name;
	    	$userCode = $user->user_code;
	    	$userId   = $user->trans_id;
            $userPlan = $user->plan_code;
	        
	        //$replyMsg = $this->sendMessage($mobileNo, $userName);

	        /*$insertStatus = $whatsapp->insert(["user_mobile" => $mobileNo,
	                                                 "msg_id"            => $replyMsg,
	                                                 "msg_type"          => "text",
	                                                 "msg_img_id"        => "",
	                                                 "msg_date"          => date('Y-m-d H:i:s'),
	                                                 "msg_mode"          => "SEND",
	                                                 "msg_data"          => "-",
	                                                 "created_at"        => date('Y-m-d H:i:s'),
	                                                 "updated_at"        => date('Y-m-d H:i:s')
	                                                ]);*/

            array_push($resultArray, ['no' => ($j++), 'userId' => $user->trans_id, 'code' => $userCode, 'name' => $userName, 'mobile' => $mobileNo, 'reply' => $replyMsg ]);
	        
	        //$str .= "<tr><th>" . ($j++) . "</td><td>" . $userId . "</td><td>" . $userCode . "</td>";
	        //$str .= "<td>" . $userName . "</td><td>" . $mobileNo . "</td><td>" . $replyMsg . "</td></tr>";

	        
    	}

    	echo json_encode($resultArray);
       
    	


    }


    public function checkWinners(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $mobileNo = "917305638250";

        //$whMobileId = "104336669212696";
        $whMobileId = "233602513163523";
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $autToken   = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
       
        $headerParams = [];
        $components   = [];
        array_push($headerParams, ["type" => "image", "image" => [ "link" => "https://d3t1ql1vwawnhc.cloudfront.net/Republicwinners/winners.png"]  ]);
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        $template = array( "name" => "republic_day_quiz_winners", "language"   => array("code" => "en_GB"), "components" => $components );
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

        echo $response;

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

    public function sendMessage($mobileNo, $userName)
    {
    	$mobileNo = "91" . $mobileNo;

    	$whMobileId = "233602513163523";
        $apiUrl     = "https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $autToken   = "EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";
       
        $headerParams = [];
        $components   = [];
        array_push($headerParams, ["type" => "image", "image" => [ "link" => "https://d3t1ql1vwawnhc.cloudfront.net/Republicwinners/winners.png"]  ]);
        array_push($components, ["type" => "header", "parameters" => $headerParams]);
        $template = array( "name" => "republic_day_quiz_winners", "language"   => array("code" => "en_GB"), "components" => $components );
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
}