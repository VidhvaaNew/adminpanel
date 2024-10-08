<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendPushNotification;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;

use App\Models\Aspirant\Staging\UserDetail;
use App\Models\Aspirant\Staging\UserPaymentDetail;
use App\Models\Aspirant\Staging\PushNotification;
use App\Models\Aspirant\Staging\UserNotification;

use DB;
use Session;
use Google\Client;

class SendNotifyController extends Controller
{
   
    public function __construct()
    {
       
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $fireBase = trim($request->firebase_id);

        /*if($fireBase == ""){
            return "Empty firebase id..";
        }*/

        $fireBase = "f8NdDdbISkaEzRg_QZjQ_l:APA91bGGMQOEtur-xWeZDDxCXWBv_KHFU8So52c_llhRvdBQOlKNK1DOQVNjI0LM8R4MJi4FsMR1CrLplQ6plssHHSbHiRpMAcHhKPTGMV40bMsgr5R0FyTQovuDn-SRgh3OPwfYnlAt";

        $path = resource_path() . '/certificates/nbmedia-d6c7b-5b217888db72.json';

        $token = $this->getAccessToken($path);

        echo $token;

        $dataNotfication = array (
                                    'title'               => "50-days challenge", 
                                    'message'             => "Material available!",
                                    'background_color'    => "#f8c471",
                                    'title_color'         => "#000000",
                                    'message_color'       => '#000000',
                                    'title_size'          => '18',
                                    'message_size'        => '16',
                                    "open_direct"         => "1",
                                    'flag'                => "50_days_challenge",
                                    'type'                => "103",
                                    "planCode"            => "PLA202409D94",
                                    'action'              => 'okay',
                                    'show_action'         => '1',
                                    'for'                 => 'careermate',
                                    'notification_design_type' => '3');

        //echo json_encode($dataNotfication);

        $message = [
 'token' => $fireBase,
 

 'data' => $dataNotfication

];

$client = new \GuzzleHttp\Client;;
        $response = $client->post('https://fcm.googleapis.com/v1/projects/nbmedia-d6c7b/messages:send', [
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'message' => $message,
            ],
        ]);

        return $response;

         //$noteResult   = $this->sendMessage($token, "50-days challenge", "nbmedia-d6c7b", $message);

         //echo "Result :" . $noteResult;

         
    }

    public function getSummary(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $fireBase = trim($request->firebase_id);
        $planCode = trim($request->plan_code);
        $examCode = trim($request->exam_code);
        $path     = resource_path() . '/certificates/nbmedia-d6c7b-5b217888db72.json';
        $token    = $this->getAccessToken($path);
        $dataNotfication = array (
                                    'title'               => "50-days challenge", 
                                    'message'             => "Today Material available!",
                                    'background_color'    => "#f8c471",
                                    'title_color'         => "#000000",
                                    'message_color'       => '#000000',
                                    'title_size'          => '18',
                                    'message_size'        => '16',
                                    "open_direct"         => "1",
                                    'flag'                => "exam_summary",
                                    'type'                => "",
                                    "plan_code"           => $planCode,
                                    "exam_code"           => $examCode,
                                    'action'              => 'okay',
                                    'show_action'         => '1',
                                    'for'                 => 'careermate',
                                    'notification_design_type' => '3');

        $message = [ 'token' => $fireBase, 'data' => $dataNotfication ];
        $client = new \GuzzleHttp\Client;;
                $response = $client->post('https://fcm.googleapis.com/v1/projects/nbmedia-d6c7b/messages:send', [
                    'headers' => ['Authorization' => 'Bearer ' . $token, 'Content-Type' => 'application/json', ],
                    'json' => [ 'message' => $message, ],
                ]);

        return $response;

    }

    public function getAllSummary(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $jsonData = $this->loadJsonData();

        $planCode = "PLA202409D94";
        $examCode = "SE50008";
        $path     = resource_path() . '/certificates/nbmedia-d6c7b-5b217888db72.json';
        $token    = $this->getAccessToken($path);
        $dataNotfication = array (
                                    'title'               => "50-days challenge", 
                                    'message'             => "Today Material available!",
                                    'background_color'    => "#f8c471",
                                    'title_color'         => "#000000",
                                    'message_color'       => '#000000',
                                    'title_size'          => '18',
                                    'message_size'        => '16',
                                    "open_direct"         => "1",
                                    'flag'                => "exam_summary",
                                    'type'                => "",
                                    "plan_code"           => $planCode,
                                    "exam_code"           => $examCode,
                                    'action'              => 'okay',
                                    'show_action'         => '1',
                                    'for'                 => 'careermate',
                                    'notification_design_type' => '3');

        foreach ($jsonData as $dt) 
        {
            $fireBase = $dt['val1'];
            $userName = $dt['val0'];

            $message = [ 'token' => $fireBase, 'data' => $dataNotfication ];
            $client = new \GuzzleHttp\Client;;
                $response = $client->post('https://fcm.googleapis.com/v1/projects/nbmedia-d6c7b/messages:send', [
                    'headers' => ['Authorization' => 'Bearer ' . $token, 'Content-Type' => 'application/json', ],
                    'json' => [ 'message' => $message, ],
                ]);

            echo $userName ."--".$response->getBody()->getContents()."\n";
        }



      
       

        echo "completed..";

    }

    public function changeMarks(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $db = 'prod-asp-db';

        $jsonData = $this->loadJsonData();

        $planCode = "PLA202409D94";
        $examCode = "SE50007";

        $i =0;
          foreach ($jsonData as $dt) 
        {
            $userCode = $dt['val0'];
            $correct = $dt['val1'];
            $wrong = $dt['val2'];
            $not = $dt['val3'];
            $time = $dt['val4'];

            echo $userCode."----".$correct."----".$wrong."---".$not. "---".$time. "--";

            $updateStatus = DB::connection($db )->table('schedule_exam_results')->where('user_code', $userCode)
                                                        ->where('plan_code', $planCode)->where('sh_code', $examCode)
                                                        ->update(['correct_answer' => $correct, 'wrong_answer' => $wrong, 'not_answer' => $not,
                                                                    'time_taken' => $time, 'updated_at' => date("Y-m-d H:i:s")]);

            if($updateStatus){
                echo "completed---".$i++."\n";
            }

        }
        

        echo $i."-completed..";

    }

    public function getAccessToken($serviceAccountPath) {
       $client = new Client();
       $client->setAuthConfig($serviceAccountPath);
       $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
       $client->useApplicationDefaultCredentials();
       $token = $client->fetchAccessTokenWithAssertion();
       return $token['access_token'];
    }

    function sendMessage($accessToken, $projectId, $message) {
      $url = 'https://fcm.googleapis.com/v1/projects/' . $projectId . '/messages:send';
      $headers = [
       'Authorization: Bearer ' . $accessToken,
       'Content-Type: application/json',
       ];
      $ch = curl_init();
      curl_setopt($ch, CURLOPT_URL, $url);
      curl_setopt($ch, CURLOPT_POST, true);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
      curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['message' => $message]));
      $response = curl_exec($ch);
       if ($response === false) {
       echo curl_error($ch);
       }
      curl_close($ch);
      return json_decode($response, true);
    }

     public function loadJsonData()
    {

        $array = array(

   
    array("val0"=>"mahalakshmi", "val1"=>"ew-D_JY6R5-vPhz8uoUwNK:APA91bFMNn7ji1mt0JS4Z5jUkLrsakjgB2pZzD9_Mq5kweHbv0piPZbjrkWuUzH4eLiCwwGmrFnpzoPxvJTjsff3NIbgZB1GXdzQ_nEydHUjRIteszHWKxUnyq-f4Ab_2kiKeDiXZ-xH"),
    array("val0"=>"Infant Honest Raj", "val1"=>"eXmL57hMRAK3QHXFYu3Ms0:APA91bHg84z4NXB_9aXwMcCku0zRyOpXbyqOVGt4DY7wpxmR98UJbxCzRWHFdb4mAkk8LPkVIRhTrThmSCsnue0gUHB_d5n7DVBOmScSFI110pVNXpT9wAiX2_xMKb9eEi2I5OTMZPVf"),
    array("val0"=>"Anupriya", "val1"=>"fNHrRI12QpithEzsuvmObx:APA91bHalKmGchdjtZdTu_H0eBbLYzrONOoAaUlMbEtRogYCgAViQMH9WV1my4HTCX5-LfpeISs7J0QbWa7Onizf4GWomG0t-eHx7Ho6JvTnGBCfG7iacsxq3hSI2jCV1WDuszwhFneP"),
    array("val0"=>"A Tamilarasan", "val1"=>"eTcZPQD0TVWLd3wM2uzEHU:APA91bGUezlut4Y96k_jugQQCnXl8h96eQZ9al99jKFFElm-sn9xbCMp_nDGir-e7_xuB0SVe5WwKd_PXeGa_8ShmYzauibDKtFWW7qQEJ_nH14iN27A2aVBQisczaJI5Unzz5pBQ1CY"),
    array("val0"=>"kokila", "val1"=>"e0dlGRmiTWmfCCYlra28P8:APA91bF_p0pkVNmPniMlOG_2u_4Y36OnreluTS4W0xNYNgkjBU1owU-kuddbaXLRKTGfx5nHuB9LXJFm_RBnOiSb3jRWHcsJs0bcakkUSFsSIpQGLES4-dx53GUPxfljps4MEvQo5b6-"),
    array("val0"=>"Deepika M", "val1"=>"ee3x4DBQQKGDaJZynxEwxZ:APA91bHsBDxGkR8RsX16nUJOlJ_Y4iATUMTSRk4MWJnJvYIt6ihknY2EzJsMYBgWoMQg5-l4U3HMNVSEFN3hS6e5yQwdq2D_X0QXpdAsFJbIQ7-QKfVqsa1T-nDTWAEA-J0Uj8pbuudo"),
    array("val0"=>"Dharaniya Dinesh Kumar", "val1"=>"dO3usjeCSJuT3oZjeMCRvN:APA91bH9UUNZsnd8f_Ed5S3DP4qxAY0G02Hm1y6N9sdZuekWrXUbeBoDMErgLBEbOXQyCr711gBPbtW8O7Ak0CK5cv_1pe6v-RURBz7jlVgqx2ryWXGU_01xVfEg8liXQIwELYiCbimW"),
    array("val0"=>"keerthana", "val1"=>"dtGWsrIUTQC35WcCsu6ua5:APA91bETu-3Vv6g2VYRcAPJn6HpWd0T8VUz7Avm3kP1xmOWI4nK93dbtd4Ebj33iJ4cGTEcLi3gI_HJorO3vnALzVS6sIj2vmHdNe3ibkpusXA6BWclMSAlYZQaxk6q-zo63-RNVQUKQ"),
    array("val0"=>"J.divya pushpam", "val1"=>"cScHZliFT0a-UbHDVUXfUm:APA91bEo_6713WfvXL6oqZjlfdfcaNuXUKH56526LTEdRvzEZidL80FfycMrY8BUqXucLkZnXaPHJJPwarF5YyNbswfyrr-1uCUSHuRXnXDAmeI8o0Rl7XLxMOqG1fklaHA9XWzP_mz8"),
    array("val0"=>"A . palaniyammal", "val1"=>"fDOZR8EtSHSSHbR4J5r46G:APA91bHpU82XX4W8pcxa4oKvXd4t-TPsedqq1IlXunCe3xda_mzqzlF-EQ4VWunn1-CoEyF13dPj2Ygn1Wo9WMzGOP94ge8v8JCyYxAONFtvk2m9de1oSyI1_JBmVLk0ZbIV-nAG_rsJ"),
    array("val0"=>"kayalvizhi", "val1"=>"d_F4Dk5vSd6IkdhJ0XXEbu:APA91bF5j04VANTfQEhgolsmnonFqmtVGQ2-vytyMOmHWBbHx973DMLeeCqm4QJqEe11w4cbJaXEDsURnZ8gIlX5gVCfqJc-9TVax5bBoehq3aLc3BtMgEqas4bG61VaVXlloyeX9ynA"),
    array("val0"=>"Vishal M", "val1"=>"e-HX3Y0HQc6YfzL-UNzb2U:APA91bFw9CKCRDu4yoopfk7471v7VrtbMERbzpOXqALmA_Vf8KpeQZpzy8xc2aaE3m8EydRcvDylq8jFy9-Mapvx36n_9ll9rGxGHBjBgWCCEvJ95qFwyxB-HQpmQs-9OsBNZ195HtWn"),
    array("val0"=>"Bhavani", "val1"=>"dh0m58a5SZ63SOXxhDz9Jm:APA91bGWX2AHZK531MKyzb4p1nXIw6r9l4gS0LW5M6HxfSR5jDGmUsfUrU7LYlgvhzoYaa2nNm4ZJ8Zk7shuMtpRUFSgmLke0rG307V4v2p7yRcBjGSvRJpYgpzhGnMI5-sgQ9PYXbWT"),
    array("val0"=>"kaviya", "val1"=>"f_h_ZpgLTN-mGEVmnOobOT:APA91bFmw_nT8UH7EU-_PQ3zW8sABvEeWVhnHxwOwCdLUDwytCvpG2IQidgZraq15sBiJenRQyVSS23U0DyIm8Lb4EEfhQpcP_-IRBzl8XRI0UCxKb7jmEva9qPmghR4ZeSv6ppDQA3K"),
    array("val0"=>"Rishipa Thirukkumaran", "val1"=>"ez3hQAJ1T8uWu_vMrVNIi9:APA91bEh5vpkjqjjWuyXgFatJrfWURN8bi7w1TTndnJx__IHMQoIV83zTIzWc4CAEgOIofb4u8MLRjXXDg1CWJfwOn4hXVdpM1WGRUQBF3gDNvaoszE7eJbsTq7vRdEE4vaByx2tmmMF"),
    array("val0"=>"PAVITHRA. N.R", "val1"=>"cHcwsXLWRpW_DRKezyTO5c:APA91bEoslWA7BrVwOG7dYSABsM9cloeeKB4uoZEUHSWRvUhxSAzqHIpJmT8vImCNvZ9jxnqvThfi3SR-fmpC8xuDGBlrIQIGRlDzbeN46e5vpxTHRMhJOIwUh8zepAfNMaO2ESMOjiT"),
    array("val0"=>"M.ESWARI", "val1"=>"foQtIxR5Tv6TItkmL8lo3d:APA91bHcrgI0KqwGgUm4kxnUvzK0XYplBixrvOlRoIbcxcB-v4fs5nAwOU54lPgkAzoE7lpX6cl4fK9_CuAO0a6uWk3SS3z_l3VAp-__Vu_qvR2KtcHo-rU9o0tWkARQ2_nbR0sbdidp"),
    array("val0"=>"M.Amutha priya", "val1"=>"fywOtT4MQAi2wj7hXDbnxV:APA91bG9y2-BCQ_7R-AFKGaWVQtB1J4ZJ8-kcUB0pWDitasQbIjfUJGhadWuBsdsYZBfG4SYzWdNjt7p96e9SZHXxuh8k_AV5LFyd7RX7C7dNhbTqS-BZpSXJQYISHvFpROdE4xvvVcG"),
    array("val0"=>"YUVARANI S", "val1"=>"fH-DF0_kRuSd8Q4eT0AYFk:APA91bH7iHC20ceEPp49cZsQutkTzu_gftxF_PdmBQ_kaGqmIiiRwrJfXcI7u04HkQhHSOeQ_zo1FYcIfTdc0GfpfSvSKy8C9ka-ruG6OPY1sGWMXHzm_LfZARu7seVoYux8uqISKqdM"),
    array("val0"=>"M. Dhanalakshmi", "val1"=>"dqod_I7qSxmtku0bkEoBiY:APA91bGNoRQBeVDr7eDplOXLslogZo2MT6EUm8NT8qhsuk4LeEm1lwC2qKJ7dhQt7-7G_5epRTdPGmgFLniCoXtgcA_RK8XjEsFFUjRMUdfaBkMnFAZ6KDmhdeMLEbDHkYg7m4GB7znu"),
    array("val0"=>"N.Madhubala", "val1"=>"dSNtG_UARR2Kos4Kel9cv0:APA91bEmOsVAX7x7M2-hVAnfpiVVKF-LqPz5AY8BRNZIaAtww7C96MIEzo4P2IeweWC6Koy93xNJ_nvbvl6kiuWZGlw1yw4lajGeX0Rp_C6qcthrkj_ImQj-wCHIFedkh5ouwHw6BNxe"),
    array("val0"=>"Malathi", "val1"=>"fuTlBqlZT3uu1Y46HthupD:APA91bFxC89fbtkH9hyBMdHEclJswMyi7Xu1xEd2NFWsTstGnCotgWNcX-gj_QEAZED3Z1U8X9q0s4LzTlJfVr-kruEJ_0o93WUgEmprJMrhUTKQzyemLYuy70Kxu_-xJaQrc36MLcMc"),
    array("val0"=>"Suresh", "val1"=>"dmFfpt6TRiedofl5VZsxfW:APA91bGsXLba1dtq1z-yfUN7utjIXeFW-gqKkJMejGnAYSOP5U71ESR-QGd0ak6tLFClezUD6llqdJz_uP6_lteU2t2aAySB0GqmaSbgZirBCJeiT6kjnZMaYVs9tr97d-jrDi4Vkfxz"),
    array("val0"=>"AVINASH V", "val1"=>"fC0sTP_7T_Cu8XGoopKt1k:APA91bE7in75TW1n9Rr3wpn91ObQS-X8x5U_3gKmLBLq1BkWSYD-E-rg-4asogukHQlGWOaPuEhOV5uq99ETf-DcBcZer9q1sTwyPvLWZC36DFhjLA7lS0GJ9mYs1Q3pJ7Q-ym838fND"),
    array("val0"=>"Bismi Fairose", "val1"=>"cgvBaEdgRbeedVN-YEm_OX:APA91bHpr5sGJjcEULcroSYUmXHF5jcE7XBeNnRjuSu7heEYGu5Jkp8PHegqELUEjrqUgXnN7cEakO0f9lfs8GP9_3zyhpodGMcmVWRnFtDltplOS_pFGmKbdedgMcLj8vxaGaL03Hyu"),
    array("val0"=>"c.Thulasimani", "val1"=>"crYwHyXsQlKztZfZceL4Ja:APA91bFKpWT7Nbz2D6QfJSE1sy31ZozAYH0XOL8jhRr26GkrK4tRa8EqFigum6NrX2Ljc7oHNxJnJuGBugrC5WUrMRLDBuhh4lgWxMlqINA7ax-_eYRhkpvBlcZnIF6_UrNZSNEMwUzK"),
    array("val0"=>"ALEXANTONYPACKIAM", "val1"=>"dt5WwH9mQim7fCJr7P35s-:APA91bEUKnG5VPUPCWIIGgDTUY3mi_2BbIBJ_qYVT2gZI4_Jl5z0UOdRgEfzVu-AP3_qbKVyy3skU-QkoxgxYphklGyRptCayZlAYRYkqwZHrLBan-4ISdHHm7pip9MbNLRWOapWej51"),
    array("val0"=>"s.Abirami", "val1"=>"dde8xu1rR3Ozvl8BVnPaRT:APA91bE_8f3jwbfWVoxnPhvarCsWTG_DB8OQ3GlCBS8ujQAvgtEo9vsRIQmm7uhJlhXO1DQdRNFeyEU30IJ-jQeLPeYhQBT19H48cQIE0tmAto9OVcHKp3XtxGoCS5-eQUdCAr70oPFP"),
    array("val0"=>"S.SUGANYA", "val1"=>"eTDOH5x2TFWN7htfCRndOk:APA91bH09xTP9fGo9YH7MGSR9Ge1mvvhMrbNiUInxIN_TkjzzcEP1DzoplIqpf2dkZ7PwbbDbc-jkfPsn65tQ5wYfR67P4tK9o3NdImD055Aq29U8NLFqNd4uqTtJ5PjNGC6qZPrqnRE"),
    array("val0"=>"V.Harshini Thazhai", "val1"=>"fCZBtvF5TN2GKZkd_kmTIY:APA91bG_4G5BdcU2adAdasM6sa1Dn8z8I7xJnytx9mfahoK9WJ_bu5F7QRXFFC2iGFkGqMDGq7Fw3MzhNxJILMlWkCmfGjJJ8nG1Egl1JJD53ZYuAKzjqaxrCvxUZHVa7RamJon9Z2b_"),
    array("val0"=>"Kokila Sekar", "val1"=>"e2xZcL1DRoaivqteFn0Lp3:APA91bFLXs_k055ZeUrC0G2hqDjMUXZ6X8GG50SEX-tcQhMy0QyRw-KQJvBRuuLdx6vg7fnPhOTNAMM3U314ECThXr_zrT-y729DaI2mtWOfOrthLr5zWeI1A3BL8dnBkSodZLqjCXFi"),
    array("val0"=>"kalaimagal  s", "val1"=>"eRmYwKb_QtS748bchBbE6f:APA91bFmmL7Z9jhWvoi43RJFUTKcl3fdYOJLNWGKbCDQuEbIMvVDwnVLoL1bKB5bIFHO_P4dN__jaKPb7GKHBdeHs7Hke1mKApOd5jHphPFSru-2B2Uf_WuiQCpRB-OAHkGzBhKmQLCW"),
    array("val0"=>"Jeeva s l", "val1"=>"cZoAKCE1Qx6r4wJWCd1nyC:APA91bFzBm3_dGU4zhUFafKhxwPTjSDl9Lw8Jxm4vdsVzqyFiNYZbBnaDPtkMEncUCRHRdu_D9zGIewsOHco1NLtmUmNG4p1HPsz6b9JziJidFVkiiCNYHZ6fRHGixnTc17nUG9g8L3y"),
    array("val0"=>"Sangeetha", "val1"=>"dU2Ud5IdSKWqnwAS1YBG7z:APA91bEVS_1-b4WkxMRyfiyaBqouwrpvOm-6nJVQ7WTNvl6nMzhERRKqXRZ42qoW02SXJTz3lE-iWvbwzMggHV3L5Qh2jMC98oioqGZvFZ73QUhXL1DItrUV7b6StEDy-qibIMXH-hDw"),
    array("val0"=>"Abarna S", "val1"=>"dNzwMWD5TxCUNYtmhVrSEE:APA91bFLqSNM-i-na4Bx2LoMRBJ0bqx0NpfieqLoanJoISEm5O05GhqWiLBNKomanr8UKFvWyvq6J6oys8H2L_9fg8ClzDw_fXw5no3OzV4x3XXZGJZbEfyAsmc3hPaDRQWyagwrRiH0"),
    array("val0"=>"Hari", "val1"=>"deOy3el8QA2oCA91Sbtg1c:APA91bGOil_UKP7q843iK6NWFI1RKDwN5ahfaAkboPxP2vJTs1Y8SnBsBmo57y4Kq1eiiK_WvTKSyNNEsjxNKhCojRX0i11HQygfnuRYavvEDo-5rSuME6PlvjFm5_GrJFoFDFY9xvCR"),
    array("val0"=>"Joanna Sharon J", "val1"=>"duZcmfAJTWuBJSstWQSPhk:APA91bEwfVt7kXwe1Pr0VMu08Q4VmTpxgq30IHfvTAeXlFElKU-yJ6CaKYzi3ino0f3R6QAxoEEL0whZv65mFjg1wDjyWUu5IDfeh6vgysXJrXh6jAqDkrXwrR3p8At-e3TPQGotLxXT"),
    array("val0"=>"Janani", "val1"=>"cL5m2d7YQ-aJD2mNZLmiw1:APA91bFADmIGNZPSTRMFIZLRwiW3OG_maDIspYmMCnENpTlybtgFUfb0NnaS1MvjzLiHxwG8G57JlTO9yDlqt4IZL6_O808GK_XW6LNQaPNBOnFrMbbLyUN-nQ9SnJPtxtvAfB-31vHO"),
    array("val0"=>"usha", "val1"=>"e49prlLqTX-3gzRRXIGJ4A:APA91bF_lXJ88L9u-3S8ddYGSYa3rGhxqLFVC1rskjv0rdw3la5KM4mFiYktfomFdf31_eqibAQRDTpC6ItdWuNSO3HEY1iBGkzfbGbYfGLm4KIE5DG2ClwKSxOKGivSy3neF86SDWQ-"),
    array("val0"=>"AMSAVARTHINI.T", "val1"=>"c2_95i8WRJuIbgAyyu0H4r:APA91bEC-iZbD1tNBCZmy5yCKoAf_XWzZtm7jicPXH2KYJrhq3t1T5xO8nG6iQR4jdynM9eAudkyOMv4OJ6Ah7OIys3hqcS_0XAbghyDZMeilTqla-j_3vCxvBL7dSrWb7ZCJIbY-to3"),
    array("val0"=>"Nandhakumar", "val1"=>"flX5NZiWTgmv2pFiu5Stz8:APA91bFIN1gqGTJN2f7nOBFWdCr0VikMHNQ0otAU2JhNuCnrFH1txE10LQDxz5Nebjx5Xr3hqiV7IP7UnJdqTcU1Fzcf3PM-9uIQ8hRpo_3Vz4JZw0FJdgjdMMtPoNJMgnj5I0D6LmPn"),
    array("val0"=>"A.Subitsha", "val1"=>"fHubMsutRH2HKbLx7DlOsh:APA91bEAdSFomMeYwxyG6die269nJ6rvBj-dLRLJoBiIcg8NOnV8lSM6aXiLMX-vz23QzXHL81Z_gXCEk73tVmyD6ioluh3TQMRF3qpNOQst72d3BDxz7DzOCcIZtncwKYDX--uffpyK"),
    array("val0"=>"S. PUSHPA", "val1"=>"dZm8s1OQS-ufKIgFY0JjK3:APA91bGu1j3wIb3kKyBWXZPducvUQ5v7ME01ABIX3S65vSDy4xjrvCQN3SCSVZFY5Fbc_jVrYGKgyXqk5iT8ZOCrzwQFsUrXdSsBRjKBEmUjQ4EOjg84lxzNBhatLXETBPvFVJSp3K8X"),
    array("val0"=>"N Chandrapriya", "val1"=>"fQT-HRQcTpSuHzuzv9vkZX:APA91bF0zri4z6mTdozjkzcCE6jqwf00BXHhE6tLeZoGsxh9pVoPn-d-FWEuEfrDHwqtmVyo4RPUoj8TH0K78819jOSPbG05vCAtmGr1Ct_8eYFy9IMzo-S_BcEY8XAe6ZvsaPQT04xp"),
    array("val0"=>"J JAYASHREE", "val1"=>"eq0UBIxKSE2AplZs_NHKuF:APA91bEQutTJIbrP7gANUToGl-R7iyzNIg34yqnpJSoZwFmXEfOGDtDzd8B6FLYBJGKGiO-GVFITOHGNFbepnKlIxqsuxMS0yjUMhriKDFs5C63WNZ_Zrg94bCvNlt_bfiK4pPXEkpqJ"),
    array("val0"=>"devaraj j", "val1"=>"cPYJrPm2QpWBGLfDLIOZgR:APA91bEsirLd3ff-IFQFmbg79RANO7T913GvA5Ng60AbslWfQmXAO1XswXMafMgEtNElyeMKaE_C8nn9RvQbG5eV-XOb1xXSJFQEgnUPJNKbQlNUxfB5R1ApU6EUVzCM2kBnFwOrQLh5"),
    array("val0"=>"nowfal", "val1"=>"dRiMHKFnTBOLyLnw3qqBLR:APA91bGvaqeLdvuNf_SsYk4vOUfh0DpzkidiJekZ4sen_HI6VhiJw1K1dJkQ6qOJiXcEIU8GDBWZPMADnahwvrwhsT8KIyRiHsKG0YXG14wdPkZTz6MAnTz34QX-iwEPVaO_ooGes_7U"),
    array("val0"=>"Dharani S", "val1"=>"fvKczkhARyCcurVBh25vP4:APA91bEOzkzQi0Q7EzPiket_4cxO8p-oKXSBHCBtCUCOGUYG_8_LfAKgtFd6J3wQvhoTpz0IZQ2kE0NrkyWzGAebXKZRZWIqFtPkpvmtfwc5T01t19IVed-n3QfUVxutlKl8PoSV4AXm"),
    array("val0"=>"Dr. Priyadharshini Arasu", "val1"=>"fF2woqd7Rx2oRH3VzFdBt2:APA91bF8dWUFRaPFfzTqQjcQHOWp7OuUGIff1kkXQFXKA05adFxUQqTQ4hCMHRopKkuL7seCR-oaTWwwIiNvRjsAJbjxMD8lZdCWISbzVFzKlKN5bDPZXY_jk93cT3im6vhvusFHygEK"),
    array("val0"=>"J.CHITRA", "val1"=>"chKE7nRcSV-6euNgJciOo5:APA91bFBe--mya0aUlJKXyWxjYfnfK-WnL8qO8SsLiuUyJ1qs9N_fqwtzNRXGx39mx226qdqy7DtdmC8JQyYVoLWIzevAw4nfzb6Cd3TcXVyiMFiUvBMBdXU6JwNU4G5MWgik3Ne0wGN"),
    array("val0"=>"Saranya Bala", "val1"=>"eYTl-dDaQN-ihk55E2BSUI:APA91bHC0KDjP1kxuZvUckaAJXF3tQqjlKccxUQqG2sJjILbdvd3sAFGxcW-JWAwA2JcaPSbqMXQBwT5Emf-gmB8Vq7RvqnVd9fXvuc-BldaGbrClB4roa62oC9hOMIm8smFUHNxTCbr"),
    array("val0"=>"VIGNESH", "val1"=>"e4DhEQq5RDGZYHAAs52zz1:APA91bH_h6sT7zr56pyOKnyNI_IEeFeTBWQS7tmr48EoWcykU7oF40PSm17Ypz_XYutor8sq3445392WIbwn3wzrPIhvsYiG6hbj4ojQA3K9A-DVqhCI4hwQNLrJMuIUSXOphHcpLJqd"),
    array("val0"=>"Johnson Antony", "val1"=>"czJ3AsEJTC2odUTw9Aqg9d:APA91bHCGLw10KeUKrIBJOd9DbRdBl2upbGLg81Q626espB0YI65RycfYfPx9NJYOYU0AVRshAOlyBOGFJxGDZYRLNdVPuKMePafU_dmvd9nYDjhLO1VucfzzARFVgqBCImQ_PYGjMjj"),
    array("val0"=>"sarath kumar", "val1"=>"cAk0WklwRc-rtFuy7QN46e:APA91bEitg2reOQCjvmH4t8fiDLR0bv_PAObrEIAIirU4Nbl5giV70pDYnfT78c2mKj9GXGWiWa1FkybGVxOhrPNJsNgm_YzMjHW3Jf7VxhLNiJjuvhcLEPYC53kAHS1OMmM4ruM8pu5"),
    array("val0"=>"V. Charumathi", "val1"=>"dRwAP3D-S3aT2BGWoSAEo_:APA91bHRH88ZIPHfSfv_7Imx3DuYctGUyQj1LtLaET3sNk4adatQ_qEpTkZk_tDWwb6KptM55DavXzaOmTGIqomd_UOlmdyBYSVTsm8CfFFasw9iBLZw-IAOt8TEAwG9Ce4t8CKURm4H"),
    array("val0"=>"deepaandavar", "val1"=>"dtJGW97ZSbmp_H5qPPoD9z:APA91bGW3xEEWWusleZABOwCIjZec1EvS8RlREanyL3E53wUJhhlloZ1JUeB66RESqBkTgz8vJ8A4egjW-ScJlyP55ZojOeZGA7DY6OfXQ0TfNKudV-1J7oYEqDOiPSNIIlLo1uMqgVi"),
    array("val0"=>"Babu", "val1"=>"cG9CIxKHR6-8x3BYUT2RHp:APA91bHiny0uL1smQKvokMvwn2A2b0WPKj5EdhOiiPkqUTy1_WkEwrZjJq1R9911cDy5Fgmz6Q-QzkhwVFmQWgf7V5Z4BpCBtIbsloLkWzDH4n-zq8qA5npydCVqBWJApEtcgLw921WP")
);
        return $array;
    }


}
