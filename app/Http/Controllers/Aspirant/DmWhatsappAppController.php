<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\WhatsappDetail;

use App\Models\Aspirant\Staging\UserDetail;

use DB;
use Session;


class DmWhatsappAppController extends Controller
{

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.dmarketing.whatsapp.send_individual',  ['role' => $ob, 'output' => '', 'v' => '57', 'pageName' => 'Whatsapp Mobile No']);
    }
    public function sendMessage(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        
        $mobileNo = trim($request->mobile_no);
        $passWord = trim($request->pass_word);
        $transId  = "INV" . rand(10000, 99999);
        $whatsapp = new WhatsappDetail("prod-asp-db");

        if($passWord != "2421"){
            return "<h3>Invalid Password...</h3>";
        }

        $replyMsg = $this->callMessage($mobileNo, "Ind-User");

        $insertStatus = $whatsapp->insert(["user_mobile" => $mobileNo,
                                         "msg_id"            => $replyMsg,
                                         "msg_type"          => "text",
                                         "msg_img_id"        => "",
                                         "msg_date"          => date('Y-m-d H:i:s'),
                                         "msg_mode"          => "SEND",
                                         "msg_data"          => "INDIVIDUAL_USER",
                                         "created_at"        => date('Y-m-d H:i:s'),
                                         "updated_at"        => date('Y-m-d H:i:s')
                                        ]);

        return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => 'Reply .'.$replyMsg]);

    }

    public function callMessage($mobileNo, $userName)
    {
         $mobileNo="91". $mobileNo;

        $whMobileId="233602513163523";
        $apiUrl="https://graph.facebook.com/v15.0/".$whMobileId."/messages";
        $autToken="EAARG0LZB4ZB8ABABqzmel0bmuC3ImGQfBgW1MjRfZALYwBFkpGZBsVgHHJf1lbuyLZBsyAnpcbZCqOLfUJGvjx7siGZBNQYubBr8ZC5yx94HqXR0gtoraTiXns3OM7JTZC0GyeIxZBrlbPWCiafHtLk2lebnuJu4uuMZCODmZCi77iZCY51XW6jSs2PKB";

        $headerParams=[];
        $components=[];
        array_push($headerParams, ["type"=> "image", "image"=> [ "link"=> "https://d10bf8cnrku3w7.cloudfront.net/dashboard_slider/careermate/CAOffer.png"]]);
        array_push($components, ["type"=> "header", "parameters"=> $headerParams]);
        $template=array("name"=> "current_affairs_six_months", "language"=> array("code"=> "en_GB"), "components"=> $components);
        //$template = array( "name" => "womens_day_demo_exam", "language"   => array("code" => "en_GB") );
        $msgData=array("messaging_product"=> "whatsapp", "recipient_type"=> "individual", "to"=> $mobileNo, "type"=> "template", "template"=> $template);

        $curl=curl_init();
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