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
        $examCode = "SE50009";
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
  array("val0"=>"RekhaKumari", "val1"=>"fva3xF1dRmmFg1hUphIbmG:APA91bFAwEcumXVcpAL2Z4aAtALae5EAAcTimKHLSfusmHjP0QzFIRiiEEy0CACxxMRL_4iEuWX6RZbDqEnB_bfTNqnVSh2e5Hsru4LgWGC-7s_JOF7pma2tCiN04G7LmnPr3lk3Qn-q"),
    array("val0"=>"Thamira bharuni S.S", "val1"=>"f3l45l2WSGS58HHJPvirU1:APA91bHDaKLKlhzH-aI0ghIyfAIIoEaZ4b2PuPwew_Id5oTsJpPd2SAZ_Z8KhvjbpXr0S3ruPhRUkSEns8wjH4pbAhLxUL0qy_OL6bD6r7a8hBB2c_gKIdP1RnrUGEXSnACmg0rA_dKe"),
    array("val0"=>"AKSHAYA S", "val1"=>"fVeZNEnDRiaIlwVHHf-DPE:APA91bHnYUIBafCXBDYw3s0T8FWB5NM-Hkef64KE3LfNjB2JEgDBjjunXcTqa6XmzyC1Ia9GoFGR4TiNaL2_27hVm0f3y1tEuF44yTqfEiktJEcYcmz4K_6DKVaI9AQY99DipQBsgoes"),
    array("val0"=>"Mahindhavani", "val1"=>"fQKiVc89Qhid9E8fMjBmF1:APA91bEcod_RL1nKyOLQvxQG3SGO8yvn4X6qlV5Nv2QeEvOFIXqQ2kKeykZtPre4aLJpqz6iNh8BSwsrZAQ66kRDHgUTPx5WJCqMl68xMXMZNK5aRJd43fiWsFPEeNahchugWZOch6-I"),
    array("val0"=>"VEDHAVALLI C", "val1"=>"cNvwu4FNRZKFxkfIL1t5u6:APA91bHmYVrEln4z254g8C_lZ46VthU8NVIT9VDSOKhyspBKLBIYPNRpiF_ejV9NWjtWgr5xCTo6jCZBYn4ainEi2OPZhaLcd4JbWpbODhEoWDatP1KhnXmNt99Um8vVL5c3uuRAl1hQ"),
    array("val0"=>"Palpandi", "val1"=>"fwBbO2T3SbShMxyyZDBrvT:APA91bHbeX1HK2uSmzvwV3IoXf-L6J2yPj9B_V3MvX7Pm-NxRc01HUQW3EFk678tEmjcORBsqi2agppH0YCD-wE46Va1IPDvD93FxvCLof2uOXeBl18M3ecMAARs-dGU1xMCgqPkRcPf"),
    array("val0"=>"lakshmi", "val1"=>"dZIyM2ZTSkqByKET3mEiKU:APA91bEzpXSDKTwlZuXRBVcb6kpEidYHlrmv93627gIhFYiuExvJl4cceLLMTibWv3nvC0OrrI-4Zgsjus5XsbgvZipQ-PWKYocS5pMuP3N-EL_wRTnpCtsi4npgG8fk1AW8wrRZtKHW"),
    array("val0"=>"T.SUSHMITHA", "val1"=>"dk9yExSbRKSnVT753x0Ir2:APA91bFPbrjECtp106TuSb9RNe8RW6y5MX_UA0yHnhgOXhbB9O35x7vbwuc24ObPwqvOfjRR9twFO6VlMBZr3gZsQfd5qBTKV4suFhTdogNJDLpfIlclaflGMlBTKqWbberCM0i2jnMh"),
    array("val0"=>"malini k", "val1"=>"fSDnMrVuQg-1wIEiDxg39F:APA91bEkQAGyF2jcIc1N7_Ald2FyM-gm5uG14oLysuYnAtyLDEpCORWSP2b1TZhKRtInpz5ZhvHDy0fsTkhV5U8OKRB4iuL-FBA-JS31qecxcfRQYIHdlFe6GNurXrJc0GYoYGTQSNJf"),
    array("val0"=>"pavithra", "val1"=>"eEPVrDRtTWOunu1m9x_uO3:APA91bEBQnrlOwE1Il6sKNhMitclPRFRrF4JAgn8Jn8SPcKzJe2HJ4n2hRkcSY3JXFYynVrRK-tUeEXEirQVzjhHBeKvZRJYQD3awWR2IB-ui8mqIUU6FIN62JwQ8FeoseGPwDyafd9d"),
    array("val0"=>"K Sathya", "val1"=>"dvKjLYVaQUeRI0qbRm8T2s:APA91bFIf1_00sMbfZnIxQ_eF_JwQaO1XQG8bttiM3zTONR2iZWXtqnsmTE1iRC7pECT3B0SNURKm3X6uktTc13oolLzbLdIQM1yuSbfjfkmkXjbzqxnSEsN_SKZBy4gIUj762erfVTt"),
    array("val0"=>"Ramya Baskar", "val1"=>"ddjIsLR-TjSoeznsVHCniV:APA91bHGtY0cM3aYlfZX-744u7DVXhGZ1Z2Kz0VPYgs8njVnzHI1yOtLMSn3jHfU9m0S7C9Jj5FBgnjDZBQz4MTKnW4YDloDND_ZABigJaSNFicpuGCPZeFOAuUcw_iKuYJUpfK5WYH6"),
    array("val0"=>"Safiga Banu", "val1"=>"dP36fQ_fR2SUP2G67IrEkQ:APA91bFr4HpY_yN279YGd8wNCN38rlrX2acd2cOlFnNsnVhkJJOpCSiCy6Bb26bbqjNUJUqfpAwO1nVXLsdLpI27HVSquM5g9HcCuXMKFv01X0nyp8-wv-35sS9azpZsPsj50KwssyTB"),
    array("val0"=>"Kalaiyarasi sekar", "val1"=>"ecvYKRvpTjaHbmjtOxbzTM:APA91bH6NNNnIzj3rNHh52WSquuNCxU4L8P560Lp3sDQfI4iD-BIHuFImCh8YmWuQCQpTKmygfjuINICwNRkyWXKxQ64bs7Hf6WuWC5JmSyzVzvEfn6AB__egKrgiXf3yfBJmnQ70YnU"),
    array("val0"=>"A.Nandhini", "val1"=>"eBj9hIfzTyKcaBzfdQXIlm:APA91bGqFKlgBnRaz82vWEP6-3ZHjDyE-0gDoA22LsxmTN9V391QXdTrZ_Fm6hxIz29hNwtqXEsDZrMpAz9tWEJ7phQ6CzT8BXsp57UZKC3Gn5haQG5LhzCab_qTCmlvVQQRaVpkg832"),
    array("val0"=>"Mani", "val1"=>"e-sAxv0MRA2VnZb3JjIOW7:APA91bGGjjzSM466YOv_lfrlZCtcBq0eZM-AhUGRxEVCLKN-BRixXdLXB60isvzPGoyfqlXk8yHUKfPoIDlGsDG37rvsiyZ8f01tEue7TIabd_UYPcAnOybmmkSFCxtxx5tkAhAEwuFR"),
    array("val0"=>"sandhiya .s", "val1"=>"eof2VtghSbu-vhkhXQ0NKM:APA91bErVvtJTai3f_23UxzPErnhgGxBR70czFKTe-J3kwy0aqlLaXXqi80W-irFWuIj__UFrKKgWXSkswQM2iD_cOO1BzmTg65aAWkmnUfUYGXY2a3j7CWO7efma6-wV1uGqhhPIT7q"),
    array("val0"=>"k.Arunadevi", "val1"=>"cHpM2AL8TBC6YMmiizd2UV:APA91bHpRdYkBAZ9SLTwU4rz64FbeR9gg9XgmeE15ZNysnfJpmjAUtwXUf_6bkIyzqCc9TgDqfoN8E-y_glr1DA1mSpvXxW8Ce16Uk2FsYVkxOg-wa8SbT4cxq6EWBUBp--rL_n9inSC"),
    array("val0"=>"Vanitha", "val1"=>"cN0Ev9HUTvWnuJ-UMLNXMk:APA91bGgpvSbOmjHKkSnF6uSZuSnYuzC4RY0k-RdiU_C_1W1Gmz8ghZFTMIdi81_GcmIbi3bK81YjDUT9Bd2VFff4nptpZEuEinSEGj39uAuKlCoNtpaLaSzRyLrnR6lP7N6AdAlC9FG"),
    array("val0"=>"Brindha A", "val1"=>"eFDN-ss9S6qhvA3ppFdvq-:APA91bHMSgnD26HvgwUWBuJHEW7l9PhwpLDNiWI32-_ew0Mwd1El5jOCBax_qTXbJlK-_ObwYxKZ1vLjy3RW4shSD8I6EaD3hB3aLddQ0mOszljZpb4wFqfXVUHD7EargQB56Mgtf2bB"),
    array("val0"=>"Abirami G", "val1"=>"c2TeQkNbSySGSjjOuHU04X:APA91bHeovCYPCG6YOsoE-Gt5TLQgs9KdtK1nb0aPBVvwjiocL6hqZaN8pooTkXWkG5IdMxFtPbqndmQ-Ga7A9sZUH87uvliYCQd6-t5YwtEme21_R3duhlwnISWKT_grFMjkhVJZERT"),
    array("val0"=>"Rajkumar", "val1"=>"f_nMBtdZRvS_asis8ndE3M:APA91bE9Uo3Xo3IC2p8dAT-Bw-z7LbyXqebadXvjYS_kO7ebRIE0wYNmyOXzKWqbKnNlBny-yvHftVfxLpz1ZwCS8mpco0m5-TCokt94ZXS0LgCa1sFdahCBjctf5Dvnfol_Je-HIb5H"),
    array("val0"=>"P.Gopika", "val1"=>"fV8nMUNQS0eL-iIO5FbeHV:APA91bFNT9Ym_kytzhJyt0hRZsNHHGxuUtk3ycdwMNHEEhji2toxJoPd2a1okj_NH1EqqYtgdx1B-7eWgaUB6FQ8xdHLQd8RyJRvWK2cflsYW57U3VPO5DLGfTB9Mdp78NLwjD37odR8"),
    array("val0"=>"Varathan I", "val1"=>"cM6ToafmTjyi-0XACbXc1Y:APA91bFI-ooSqGi-dFb5pT6qAhYTt167iHrKTBNXAbTjIt9rC0rYnR9yxEuac0w6AOiL9f3JyFjUKpgwDWrrox0laDLMtwd1_wdP2Rsj2CkEXn0W9Il-_P85RaKQ4fJLqDRqJXXoc-el"),
    array("val0"=>"s.jothilakshmi", "val1"=>"fp4zDbwyS5iL_cC-TTTkCy:APA91bEon0wPIGHqFprcxu3hhcsoshHRcUgaH5N9xGnVfgQ_9la2zREutMYZvzMVMt3B6-7V1996RrkdFxBv1ow37fDlmfgMSh8-1diYTVN2UYyGyBym9wj8GQhM49IAYhSUNb4h0pRS"),
    array("val0"=>"Suthanthira Devi", "val1"=>"fgQ83u6gSLKNcKOKqTH_4Z:APA91bHaa6c3mmIcHkU8WDvOq9osMqslcnR6FVNAe9TFxYfU4-jc3BgbQrM-4oHVQsnwbQ789QmokdVGToV9WUi-fBnnidoEEH8TcqiscOgDn1CH8VwasovXYiat_How36A8354KBMkq"),
    array("val0"=>"R. Priyanka", "val1"=>"fFu5Dp-BRy6aBZs9MEmMDP:APA91bFTYidVUZ0blDPUgGKUHa_ZTxiY_mzv9JuHeLT-SB1K1ZmaX7_7lO9vYF5XsAy6dt_3tTUhL2Es5OQTfmbzQIHtgxPLbzxX2FnY0d_qOxzHKn8k6uShVgZAOvpEkQggnEqQy7Fz"),
    array("val0"=>"GOKULNAATH G S", "val1"=>"c2tWltKKTra-Kcj88KJPBQ:APA91bEWkrZZSiysEsbDm7j64Xw3ww_eC3Y3waUBK4e3OukplJjkM8zyRaD8VvlYew4snnVtI-t9MdtJENDQjhn30K8fAqds2aW3kkhwoH4jDVpkwUeF4fjSz_a--UAk6pCsTZ5tCISD"),
    array("val0"=>"P. Vijaylakshmi", "val1"=>"dPrmeUPyTH6cw_D8AEG3tx:APA91bGFF7QykhbBRH00h6Ekw9xAuBrxnFyjXy2VqROu7GEBXfuWc4HhW76vxBRfureUVVeJehxGknUYpUV8PqjdOiCwwJl9IN7y224Qg3THcqTgz0soA56K-HchL-WEXOjIXqWgKIch"),
    array("val0"=>"J. bharathi", "val1"=>"c5NIZz7URwWXt8gpTmtbUp:APA91bEjK4YwfSjtMGKTJ1lFOqDqsznDAp_SXExKLTW_Cj0_z10HDvnHC7ETAVLaAiTSiz-gYw4oeNNrY5SAFFHDfCaeGH7CJ12qdXVd2ofYJgNRL_eJB_ayiNlxf2Kf1CJ1HIvDy0a_"),
    array("val0"=>"Aswini J", "val1"=>"eEXCIr8lRiqXBoVEc_Pw4x:APA91bGHvwifOGqtEtzIFT9XlvtkYikX1I2usEGy7x83vt6ehm5y2sivKwtRSgu4QXbck7jIhpF9Z3A7UQ8OHJZjwOorrCmJHMsICpDW4KUFTgZVqOsantnIZNCdq-TTkRHj_zhwT2fE"),
    array("val0"=>"s.sutha", "val1"=>"fRzhNwjLT4awy-MnNAPS_E:APA91bGq-hadXTm7KXUPKmIRSB8T60M_aPXOxaiqfxMWHkhoi8FBITvLBW9JVWoTRaWu_BFGTQIEBTShTMUgWEOkwdyxyGawv9yMEi4iVcXAdNIUDSSc4RYRvURxu9Qqv9Gx2VoM5SM3"),
    array("val0"=>"singaravelan. k", "val1"=>"f00in5vdQh-bkxYdWNFdu8:APA91bH98Jj3UWk91BYIj3Dt4TDpvfAcjpObfzweo8s3Zy2bWga8T3E3p68EeJxlZHaud3a9spuG7FdffRSILnioK1w5RvAzx_xGzp0Te0YTKZtKnjwfuLzJwdnofx1NfqZbDML-l-jX"),
    array("val0"=>"Rajesh", "val1"=>"e-XTtGsLTDqD_mjy1fXXpa:APA91bF47tqu3Vk-jDZCj-9Y_vjzf3doBdPml-wN0m34Aj8ScRQHekrjcPj6nIzivcLgAfir4nl6vI4pa0T6DPW3P2rF78mM1Lxx219YqO_F1ky7-VbbivdizlkxB4Ifsq8MFoO2td5A"),
    array("val0"=>"P.Nivetha", "val1"=>"eHlxg7W9Qq2hTvKMZB4X4Y:APA91bE6aWudWluz9P4l4liO7uaAu-kFH_3txOJhVRUGJIyvD8Grf4nalXoHV4O8bf1xpLGkKo2Y7jDao_GlfewcNpy3ZTURbjFU1rk00afHlfxlceznnINKyDFb0KAHNIG7tX_eFc4Z"),
    array("val0"=>"Ilavarasi K", "val1"=>"csPK4O4aQHytIZv6A9VtMZ:APA91bHDo1ZX9-BLsTCu0FT3GN92b1mZn218WUu70LoJrj4HGFmEhRCo32IJk6m3cqs4TyOUozTUjsf3lvZtmCGk6LgEFSJ4aMsXHDGlDokyJ97_ozWsxcZ-jBhmrQ5GXXW-Fty4Atec"),
    array("val0"=>"M. Ramu", "val1"=>"eLcsdeipTPi8opyhIdKcs_:APA91bH4qoGlHmFey-YdyJL62feWAHybTLQlVs5CNfVTS5uoNqYzu7O8cLI5ZXA9830kcGA8PgVMAyPQauaugN2f8TOd1-6Td9nGG4_0TjF0jAiap4tqlm3TfstQiAgIovRLBw8JP0Jr"),
    array("val0"=>"Parthiban Ramalingam", "val1"=>"c17OmvACRUS014EhDjD9tb:APA91bFCtBjI7oRyCsl9cNnKr6kt45lXkEMdhycEvdF2wp32ygnkU3rOvwdL1oyI0Xyso3oHJmcMY9Hs2EsSVoiQ3zcf53vChFWBuq71lBLHYUjHit2O7-d9-a1r1n-V_IRKFAekChi4"),
    array("val0"=>"maheswariJagatheeshwaran@ SR", "val1"=>"dgXfb48JSH6klqqnFQDCtW:APA91bGeTD3S3RmXa39pZDPxtBYKuF3joe652wOBsZQmMpHN57oE2VWW1eOk6TzABRkEQ0mWDmDcBlo_kUVbDR_KmC8ewayP_O-oH2-LpmA6ualZtXctn2MG7GIVPamE4JNI1DJ-DThV"),
    array("val0"=>"Harini", "val1"=>"c5zU8BwtRPmW05Qy4hvNoj:APA91bG6WpCjlnGP5j9yX5RUFCVDuTRRX-OvLNk1s9pvBC_271N939i-iF95YHJndHvpKSBbzp8yhimmvNhW0FfKOmBhJpE7bejv7b436_F-pCkFFDsu66T33f_l-ypJn0KVy60SJ2eu"),
    array("val0"=>"Dhanushya K", "val1"=>"fetpKeqTRX2xYyxxjtD-6U:APA91bHUHbQhcjTYwS6zJv0E2YQQZbMHhC5cVt95Yx_uisg6WM4gvo2zdobjoN0TIWp7U8JHMI1y7aqvRhnE2zGBQvnkk1fNMOVqaguqG_QvLr57vTKwc2UBNQqmh_e-IyJlXGI43hKz"),
    array("val0"=>"Mariammal. M", "val1"=>"dxbotFe9QPmtRDEo78ryEJ:APA91bH96R9C6UsOCiC07btfi3r6L2_uDkGt7HcI7dGV6ZpXFTSgJBXvOU-M_mOzccqZxDxJWhOBsf3OR7v-ln1rA6wBBW_Zo-r0bxfpYlrZhu9DY8Vtt9pLtH8vL_DJu52b_ctC6ZAI"),
    array("val0"=>"p.omsakthi", "val1"=>"dH6UFUDOSoyeNQPU9e-_-l:APA91bER6rvTYnwFPjKk3Ze6yvKeQRKxI6TCBIbR4T6PLxgEmtgnviUkHEu0pifiyhtfRvUpuhyGTkO2HrcWbaUntrrgrOhd8B-qwK8LOSXP91xbwSQmg8K94d0YR25JRq3uFU9Hgl8b"),
    array("val0"=>"Induja. s", "val1"=>"doI4fQEITkm-jLx52Db7ER:APA91bG4QpomZyvlUbaIirjc69n1WB43f4W2-ETafyvSqVhxcmNfyz71fOm8-HXWq969FcJ12MAgrw4YAqbw9p8d8UwcaNnn0aFl68WaKxutpB28JfMQBp-YessbmgWEq8KjJGjGMpG-"),
    array("val0"=>"PREMA P", "val1"=>"eN4xR-SDTFaMcyZE8ASOAx:APA91bGlPDQ1YF8jL9-A3uLFOGjXttVVLCjpC_sKqUHkN3kqNFZ-dkVWMAkUHGRIK0CsXgU-j8ulsvdboumSP2mLFGOTGT8b_h595NhfISw7Cahg3pvpxgA3Rj5hkEBrnpWmDSRCm5x8"),
    array("val0"=>"GAYATHRI S", "val1"=>"NULL"),
    array("val0"=>"Marigomathi", "val1"=>"cdIP0AxoQ2ah06E8mRIno4:APA91bFZIio78SyQY6x5dXYCRlh3XjcoRPjNmOaPcI1fSf-KM9XMI1Esd2HLuqplTrtWXF3I5nAmPWAbe-GeBsK7i5eTKOtlUPx6u1rvqzrA1V9y5FM7s706SgOmGZmQjm7813XFUW27"),
    array("val0"=>"Akila. A", "val1"=>"dPKRHUvdRY2GX5hMQ577tH:APA91bFWKajOFCgSE8pvbY0DVsMJrR54Siw_tBPqgSxTxe3ga4p1h8g5o_a_lQR4M5rESqdZzu0-k0DoG88e_ZPLvCd2feMwpx4zJluwSVyzfS5mfi88iK0xSFlhwxY5BiOabZ7Rvc5O"),
    array("val0"=>"kowsalya S", "val1"=>"fr5JeYY5TsGet_vcIYa415:APA91bHWUOYnesEp71A4SMcW7fmvwWrxq89kbK9rRkhFkx4RQzqjWGnS4GgRSNCcsEqcXSE0AfQCMnxPSaJQRM0KPbp2toRkGNFRPEqMofomsZ1c5mQwfVp-n_nNr1000ZaK2ffebZi3"),
    array("val0"=>"P SANDHIYA", "val1"=>"eKLKBfGWSDy9vAmL1ur7sf:APA91bES6l6_RFwl8CDzRKwNns9sn3a_2ssHG-yX5qN65N-W1j-Pa5XOcaMOrnrmzIToW0HHo68SS0_ICPqZ1Osu6maCze2TVNRb1MriGbFHW5Gch5q9nFZeRqh75HgHa5ZPU-JtxG7Q"),
    array("val0"=>"sophi.E", "val1"=>"ckHoibbyTiOfNvTgfMloFG:APA91bEuts90U1aQAW-Qnqv7mZ8shjTNfn6HhgOA1e_O_3r4hj-An1ycY-MTfaIlT9RkchM-GuEMjW2SV-ZnLeb-ZoOsWa8eLG6oJa6MpCdZiqH0mdUbWj71cRu2MssxCeEDEHdrr6zt"),
    array("val0"=>"p.Lakshmi devi", "val1"=>"d2r7Qp0DQC-wTT3bRBFKf-:APA91bEK_kwMtGcOgK3s1DCgOHZHUNxUbmiANIC34t1RiipXbPFd59wGkUOC6EBcqIk5K546ZKaSeIGhmPT1fMlRhDG5k9AIMl6yz-e2twkiFGSRLaJuLgZcyzYz9DTyF5I6f2pA97S9"),
    array("val0"=>"Nandhini.M", "val1"=>"eVBBGT0ZTeSmA0UjQT5dYP:APA91bEFpFo9iYBuPHr0CNNWoSmnzvfIFZv8qng-VVH7efZuGEPTeuED3pIDViUbYGvSFdV2GOpn2jU58aemY_z4k0-fJeYwzZp_og5Bj5_mbloqZuy4pwHiYm_K9dwjHQBbJE1j5Zif"),
    array("val0"=>"Praveena.R", "val1"=>"dD6ujPCQRBKDGyMjmH99-h:APA91bEd53I-_qCHeGIBhjSSoZDOoE1KP7DY3ieiKbQlSfs7TF_ftD7JXWWJeUEXSEeXAGQB9Kaq4gBmRH1YdKPmhCZduO2U_HtzoccP51itSqpn9oV6D68042HOhHp0gUJLK2giLr_J"),
    array("val0"=>"priya", "val1"=>"fS64OmYOSFqobslL4fbXr2:APA91bEXVtjRckrRVIObUm1WqiIRIvMc6_WJa9WbP9Q97SGfl_4k3uFYJhCyquykM019XSYAkbR8iuWpXM_TZh35P3YIXojS_bQZS8Cr-o1YFMb0f9vcYfs7tT-wt7ldv-JjHkeeIfMA"),
    array("val0"=>"Abi", "val1"=>"dadD4jE9SKiUaMrQANXJgL:APA91bFYjKpAenkpoVBD6OrTO7_gaCKZNWiZ7EPiOVbhUtN1XA1JUnLFmfhMLsflJjxeiR-tZVwXeCT15IrnXT7i52ep6fUImSUKmP68iYsiG1kfw9wZMp62p0QGlc-jx_DuzIrKuuzh"),
    array("val0"=>"Raji", "val1"=>"dsIYKO_rR96_W1yCHKyr6H:APA91bGVRJAQOqG6-JvEiUIBAroDw4jpkxLv-rdAAMwWRJzAH6arct7xyP0HSKC9fbmDA6rUK0-w3a21ETQTQKR7DpPKsE_W8eMjodPhF69i9zF4CvKn29IXYK4eUJp9L0QN4rSFtO8U"),
    array("val0"=>"Sakthidevi", "val1"=>"cucjvLOoQtSYEEFeVo5Lel:APA91bEG55TwZTgfMQ3IKbWLJeOWIcvgWYyJhGTGq3B3ZsEOyJXzwfwvaX_u-46UN4jdbsqAmVBcQb3HumXN0MTUJJ-VbnlU828AgQcT1d6wK533GHWNueIJQehWBuiLmtUxoTXyU5c8"),
    array("val0"=>"Vijayalakshmi K", "val1"=>"dG_XWd8hQO2CufkfPiDZlX:APA91bExe_pDlWkR_V1zaV0i07V1u6PEogE_w8m4vItKKuvQzr6KsWt69eBrHCXa324mtd9DrsZygdzUx8uLWDMP-H3Emgr_qGCRZ-vgo6ffkrYy4nadl7CWyYMvSwRnpYcPw9MGVP1t"),
    array("val0"=>"L.Kavipriya", "val1"=>"fONkzq0NTuC4E17INFxtK5:APA91bGehnOREYHzmSd26AGU-QOqSOy5k5e-vFF2OLHofIYn6L7uAwrL5JLcWjwnF1hmeZkxT6sCmoaDULi1XV_MJCOwL5EO-5fxkKzK5JANg3aha_ANuIvnBXRX-rx9sNQwjrYA-WpW"),
    array("val0"=>"Nahini. G", "val1"=>"eF6IxMjKSr6YL75LlPakTC:APA91bFdCrzdkRw-ur2ini5NWEPXLAxVAPQB9w9aFRhpCF1LKXccZJ-Pdr20ea-4L8Y53kmYYVLRgEf1Nb13Zmxa9G0lt7Y0igXGYZ5QBRVLEwYV3tJbjxwClh_jMf-asMfrM7EeM0R1"),
    array("val0"=>"mahalakshmi", "val1"=>"ew-D_JY6R5-vPhz8uoUwNK:APA91bFMNn7ji1mt0JS4Z5jUkLrsakjgB2pZzD9_Mq5kweHbv0piPZbjrkWuUzH4eLiCwwGmrFnpzoPxvJTjsff3NIbgZB1GXdzQ_nEydHUjRIteszHWKxUnyq-f4Ab_2kiKeDiXZ-xH"),
    array("val0"=>"S. Divyaramalakshmi", "val1"=>"dTl9L2KvTVuqLPc3gYkidi:APA91bGqZgMl9rhVBog9cQ8rvEpu0GxQsLBiCQnQ-3FouzffZb16bY6APSD52TwZ59YdqKxg5TCvMOChxUMRygAY6V7GEAGEWVpcFw6V1ifrp-seNf2AkSMXZMTY1OUKQLyJrJPYb5ez"),
    array("val0"=>"Kalaivanan", "val1"=>"dZs4m2T4Qeqkz1oULX9rKA:APA91bHzm9ABxsvqfVJV8cWUbhlG8wOYl7gpNirEWgDp4meBNRXaU-3vo3jPSMc4aebV5rIlagES70Nwvvej-pqpvq5kUfqTnq1xDGWyYIWXKB8EFhWW45fRT1As2H5sBKRJwAxqKjyv"),
    array("val0"=>"A Tamilarasan", "val1"=>"eTcZPQD0TVWLd3wM2uzEHU:APA91bGUezlut4Y96k_jugQQCnXl8h96eQZ9al99jKFFElm-sn9xbCMp_nDGir-e7_xuB0SVe5WwKd_PXeGa_8ShmYzauibDKtFWW7qQEJ_nH14iN27A2aVBQisczaJI5Unzz5pBQ1CY"),
    array("val0"=>"varsha saravanan", "val1"=>"NULL"),
    array("val0"=>"kokila", "val1"=>"e0dlGRmiTWmfCCYlra28P8:APA91bF_p0pkVNmPniMlOG_2u_4Y36OnreluTS4W0xNYNgkjBU1owU-kuddbaXLRKTGfx5nHuB9LXJFm_RBnOiSb3jRWHcsJs0bcakkUSFsSIpQGLES4-dx53GUPxfljps4MEvQo5b6-"),
    array("val0"=>"Anupriya", "val1"=>"fNHrRI12QpithEzsuvmObx:APA91bHalKmGchdjtZdTu_H0eBbLYzrONOoAaUlMbEtRogYCgAViQMH9WV1my4HTCX5-LfpeISs7J0QbWa7Onizf4GWomG0t-eHx7Ho6JvTnGBCfG7iacsxq3hSI2jCV1WDuszwhFneP"),
    array("val0"=>"Mohamed Thasneem", "val1"=>"dmll4zXaQq6zfLzQ9NO90X:APA91bFsO_DB1sdH4MbIt-6jiYR_gZWNtuBgvUic4poIKnnl2yPq3ruHaa9AxjsOSQwNDK-LEm2axl5CsxcntTCK5nepVUK__QnuuSTk1c4wfZz38xOL1UC0JE4ICCs7sFnHofsv0OsS"),
    array("val0"=>"sowmiya R", "val1"=>"duXzg0-iQDyzHXr6Upmwa_:APA91bEhra7hs4gNpMQ-O70bK-kW6GLOjsBTf3q3tYcUR4_BPTRXhYnv5xcQ6GIVsk4uIu2aJLXqwF_DOsHBW90R8QRjnjpVZ59S2HwQoN9h4lK0JC6-dYZwJ1qBP82bsURppYTHSnbC"),
    array("val0"=>"C.Muppidathy", "val1"=>"drnmX5r-TE-KxRv-RuLsmz:APA91bEIt-kHUmXZLOhzfCKd0gZ9gY5hcjangoNnpaNJj2ExZdNJfSctDqr_Y-GYKviK1Al5eTsAhCN3biYscaZjxVYuuhz0KTn8VPRuxVtF8GYOJYS8jkLBcNKT4ofGbovviX2bfDvF"),
    array("val0"=>"Prakash", "val1"=>"dCi2ylw6SUKb8kpeDSrXi1:APA91bExwOBla_EzK4Klgw1H1Ca2wnrHNxxZQH6kWJ4Yv_m2cWbGdB2ZD7WC-IbZ5YLpdg7ePDmLOXXhFrDygN2FnuFJG7Lo7fBd6KZkHU9tuIDW7lLr02xnp1C_u0ZZFvtUs9IxXOoQ"),
    array("val0"=>"M. Dhanalakshmi", "val1"=>"dqod_I7qSxmtku0bkEoBiY:APA91bGNoRQBeVDr7eDplOXLslogZo2MT6EUm8NT8qhsuk4LeEm1lwC2qKJ7dhQt7-7G_5epRTdPGmgFLniCoXtgcA_RK8XjEsFFUjRMUdfaBkMnFAZ6KDmhdeMLEbDHkYg7m4GB7znu"),
    array("val0"=>"YUVARANI S", "val1"=>"fH-DF0_kRuSd8Q4eT0AYFk:APA91bH7iHC20ceEPp49cZsQutkTzu_gftxF_PdmBQ_kaGqmIiiRwrJfXcI7u04HkQhHSOeQ_zo1FYcIfTdc0GfpfSvSKy8C9ka-ruG6OPY1sGWMXHzm_LfZARu7seVoYux8uqISKqdM"),
    array("val0"=>"Bhavani", "val1"=>"dh0m58a5SZ63SOXxhDz9Jm:APA91bGWX2AHZK531MKyzb4p1nXIw6r9l4gS0LW5M6HxfSR5jDGmUsfUrU7LYlgvhzoYaa2nNm4ZJ8Zk7shuMtpRUFSgmLke0rG307V4v2p7yRcBjGSvRJpYgpzhGnMI5-sgQ9PYXbWT"),
    array("val0"=>"Sangeetha", "val1"=>"dU2Ud5IdSKWqnwAS1YBG7z:APA91bEVS_1-b4WkxMRyfiyaBqouwrpvOm-6nJVQ7WTNvl6nMzhERRKqXRZ42qoW02SXJTz3lE-iWvbwzMggHV3L5Qh2jMC98oioqGZvFZ73QUhXL1DItrUV7b6StEDy-qibIMXH-hDw"),
    array("val0"=>"Abarna S", "val1"=>"dNzwMWD5TxCUNYtmhVrSEE:APA91bFLqSNM-i-na4Bx2LoMRBJ0bqx0NpfieqLoanJoISEm5O05GhqWiLBNKomanr8UKFvWyvq6J6oys8H2L_9fg8ClzDw_fXw5no3OzV4x3XXZGJZbEfyAsmc3hPaDRQWyagwrRiH0"),
    array("val0"=>"M.ESWARI", "val1"=>"foQtIxR5Tv6TItkmL8lo3d:APA91bHcrgI0KqwGgUm4kxnUvzK0XYplBixrvOlRoIbcxcB-v4fs5nAwOU54lPgkAzoE7lpX6cl4fK9_CuAO0a6uWk3SS3z_l3VAp-__Vu_qvR2KtcHo-rU9o0tWkARQ2_nbR0sbdidp"),
    array("val0"=>"A . palaniyammal", "val1"=>"fDOZR8EtSHSSHbR4J5r46G:APA91bHpU82XX4W8pcxa4oKvXd4t-TPsedqq1IlXunCe3xda_mzqzlF-EQ4VWunn1-CoEyF13dPj2Ygn1Wo9WMzGOP94ge8v8JCyYxAONFtvk2m9de1oSyI1_JBmVLk0ZbIV-nAG_rsJ"),
    array("val0"=>"Rishipa Thirukkumaran", "val1"=>"ez3hQAJ1T8uWu_vMrVNIi9:APA91bEh5vpkjqjjWuyXgFatJrfWURN8bi7w1TTndnJx__IHMQoIV83zTIzWc4CAEgOIofb4u8MLRjXXDg1CWJfwOn4hXVdpM1WGRUQBF3gDNvaoszE7eJbsTq7vRdEE4vaByx2tmmMF"),
    array("val0"=>"N.Madhubala", "val1"=>"dSNtG_UARR2Kos4Kel9cv0:APA91bEmOsVAX7x7M2-hVAnfpiVVKF-LqPz5AY8BRNZIaAtww7C96MIEzo4P2IeweWC6Koy93xNJ_nvbvl6kiuWZGlw1yw4lajGeX0Rp_C6qcthrkj_ImQj-wCHIFedkh5ouwHw6BNxe"),
    array("val0"=>"NIRMALA DEVI U", "val1"=>"c0MCmNYjR5GnjRcMtV0mhW:APA91bGh958ojfcOHH8eolIHufvb2Sk4Kb5zYBPMPdGMXXBAA10A__W6q6zSD2ioLSRZfmDGxJ1_YJ6bxB84DbZBMkpXaPJqkNMwhwDEk-Tq7wIOPo4HwfmkIzqSyjs8mIOgWnm91QgA"),
    array("val0"=>"kalaimagal  s", "val1"=>"eRmYwKb_QtS748bchBbE6f:APA91bFmmL7Z9jhWvoi43RJFUTKcl3fdYOJLNWGKbCDQuEbIMvVDwnVLoL1bKB5bIFHO_P4dN__jaKPb7GKHBdeHs7Hke1mKApOd5jHphPFSru-2B2Uf_WuiQCpRB-OAHkGzBhKmQLCW"),
    array("val0"=>"kayalvizhi", "val1"=>"d_F4Dk5vSd6IkdhJ0XXEbu:APA91bF5j04VANTfQEhgolsmnonFqmtVGQ2-vytyMOmHWBbHx973DMLeeCqm4QJqEe11w4cbJaXEDsURnZ8gIlX5gVCfqJc-9TVax5bBoehq3aLc3BtMgEqas4bG61VaVXlloyeX9ynA"),
    array("val0"=>"Aishwarya R", "val1"=>"f9Z4Sl1MTsiE8ZcYJmZ5u2:APA91bHF41G82U9xG-CG1lb20aJBkq0aFWkooGzHqTi0GsUGsoaRInybkfY42jw93YuarRqvIekk0d2YJypdID63EPX1whtZTlRJcS6Ld1UOJ3xP9W2WoeF-_IzjJEvF1ODqt9_wUfn3"),
    array("val0"=>"Vishal M", "val1"=>"e-HX3Y0HQc6YfzL-UNzb2U:APA91bFw9CKCRDu4yoopfk7471v7VrtbMERbzpOXqALmA_Vf8KpeQZpzy8xc2aaE3m8EydRcvDylq8jFy9-Mapvx36n_9ll9rGxGHBjBgWCCEvJ95qFwyxB-HQpmQs-9OsBNZ195HtWn"),
    array("val0"=>"S.SUGANYA", "val1"=>"eTDOH5x2TFWN7htfCRndOk:APA91bH09xTP9fGo9YH7MGSR9Ge1mvvhMrbNiUInxIN_TkjzzcEP1DzoplIqpf2dkZ7PwbbDbc-jkfPsn65tQ5wYfR67P4tK9o3NdImD055Aq29U8NLFqNd4uqTtJ5PjNGC6qZPrqnRE"),
    array("val0"=>"Jeeva s l", "val1"=>"cZoAKCE1Qx6r4wJWCd1nyC:APA91bFzBm3_dGU4zhUFafKhxwPTjSDl9Lw8Jxm4vdsVzqyFiNYZbBnaDPtkMEncUCRHRdu_D9zGIewsOHco1NLtmUmNG4p1HPsz6b9JziJidFVkiiCNYHZ6fRHGixnTc17nUG9g8L3y"),
    array("val0"=>"Kokila Sekar", "val1"=>"e2xZcL1DRoaivqteFn0Lp3:APA91bFLXs_k055ZeUrC0G2hqDjMUXZ6X8GG50SEX-tcQhMy0QyRw-KQJvBRuuLdx6vg7fnPhOTNAMM3U314ECThXr_zrT-y729DaI2mtWOfOrthLr5zWeI1A3BL8dnBkSodZLqjCXFi"),
    array("val0"=>"V.Harshini Thazhai", "val1"=>"fCZBtvF5TN2GKZkd_kmTIY:APA91bG_4G5BdcU2adAdasM6sa1Dn8z8I7xJnytx9mfahoK9WJ_bu5F7QRXFFC2iGFkGqMDGq7Fw3MzhNxJILMlWkCmfGjJJ8nG1Egl1JJD53ZYuAKzjqaxrCvxUZHVa7RamJon9Z2b_"),
    array("val0"=>"Peter", "val1"=>"dmFfpt6TRiedofl5VZsxfW:APA91bGsXLba1dtq1z-yfUN7utjIXeFW-gqKkJMejGnAYSOP5U71ESR-QGd0ak6tLFClezUD6llqdJz_uP6_lteU2t2aAySB0GqmaSbgZirBCJeiT6kjnZMaYVs9tr97d-jrDi4Vkfxz"),
    array("val0"=>"A.Subitsha", "val1"=>"fHubMsutRH2HKbLx7DlOsh:APA91bEAdSFomMeYwxyG6die269nJ6rvBj-dLRLJoBiIcg8NOnV8lSM6aXiLMX-vz23QzXHL81Z_gXCEk73tVmyD6ioluh3TQMRF3qpNOQst72d3BDxz7DzOCcIZtncwKYDX--uffpyK"),
    array("val0"=>"AMSAVARTHINI.T", "val1"=>"c2_95i8WRJuIbgAyyu0H4r:APA91bEC-iZbD1tNBCZmy5yCKoAf_XWzZtm7jicPXH2KYJrhq3t1T5xO8nG6iQR4jdynM9eAudkyOMv4OJ6Ah7OIys3hqcS_0XAbghyDZMeilTqla-j_3vCxvBL7dSrWb7ZCJIbY-to3"),
    array("val0"=>"usha", "val1"=>"e49prlLqTX-3gzRRXIGJ4A:APA91bF_lXJ88L9u-3S8ddYGSYa3rGhxqLFVC1rskjv0rdw3la5KM4mFiYktfomFdf31_eqibAQRDTpC6ItdWuNSO3HEY1iBGkzfbGbYfGLm4KIE5DG2ClwKSxOKGivSy3neF86SDWQ-"),
    array("val0"=>"Janani", "val1"=>"cL5m2d7YQ-aJD2mNZLmiw1:APA91bFADmIGNZPSTRMFIZLRwiW3OG_maDIspYmMCnENpTlybtgFUfb0NnaS1MvjzLiHxwG8G57JlTO9yDlqt4IZL6_O808GK_XW6LNQaPNBOnFrMbbLyUN-nQ9SnJPtxtvAfB-31vHO"),
    array("val0"=>"Hari", "val1"=>"deOy3el8QA2oCA91Sbtg1c:APA91bGOil_UKP7q843iK6NWFI1RKDwN5ahfaAkboPxP2vJTs1Y8SnBsBmo57y4Kq1eiiK_WvTKSyNNEsjxNKhCojRX0i11HQygfnuRYavvEDo-5rSuME6PlvjFm5_GrJFoFDFY9xvCR"),
    array("val0"=>"sathyadevi P", "val1"=>"fj1UItzuR2ib-3jjiMAtlL:APA91bFt12qUFa-Jbga2cXddcLgugRpcpyEXp8WVt77WA_PS9Z5yfSqCTIZ3Tv4M5YooupZ9pB2XjhUWDnveed5H7fxlI4yKWugTZ4Pd0JW_4QtPHI5en9i7dcZ9j08wyaSPIgGuvBZ5"),
    array("val0"=>"Joanna Sharon J", "val1"=>"duZcmfAJTWuBJSstWQSPhk:APA91bEwfVt7kXwe1Pr0VMu08Q4VmTpxgq30IHfvTAeXlFElKU-yJ6CaKYzi3ino0f3R6QAxoEEL0whZv65mFjg1wDjyWUu5IDfeh6vgysXJrXh6jAqDkrXwrR3p8At-e3TPQGotLxXT"),
    array("val0"=>"devaraj j", "val1"=>"cPYJrPm2QpWBGLfDLIOZgR:APA91bEsirLd3ff-IFQFmbg79RANO7T913GvA5Ng60AbslWfQmXAO1XswXMafMgEtNElyeMKaE_C8nn9RvQbG5eV-XOb1xXSJFQEgnUPJNKbQlNUxfB5R1ApU6EUVzCM2kBnFwOrQLh5"),
    array("val0"=>"Nithya John Evanious", "val1"=>"eACswJWPRbaKoXkAz2U21u:APA91bG4hPn_Urp_hvL9E6w4R2SeWBFZC-WHmdjmb2W9QO5k5L4ypAFjWVMPmVR9z_kpdfoVBvUhZDdf0jvD6JdnJRtoyRV6qc4BLrOkAlJiWJZbBDiMS-nQLbVJP_C-8frlRKsFx4LM"),
    array("val0"=>"N Chandrapriya", "val1"=>"fQT-HRQcTpSuHzuzv9vkZX:APA91bF0zri4z6mTdozjkzcCE6jqwf00BXHhE6tLeZoGsxh9pVoPn-d-FWEuEfrDHwqtmVyo4RPUoj8TH0K78819jOSPbG05vCAtmGr1Ct_8eYFy9IMzo-S_BcEY8XAe6ZvsaPQT04xp"),
    array("val0"=>"Nandhakumar", "val1"=>"flX5NZiWTgmv2pFiu5Stz8:APA91bFIN1gqGTJN2f7nOBFWdCr0VikMHNQ0otAU2JhNuCnrFH1txE10LQDxz5Nebjx5Xr3hqiV7IP7UnJdqTcU1Fzcf3PM-9uIQ8hRpo_3Vz4JZw0FJdgjdMMtPoNJMgnj5I0D6LmPn"),
    array("val0"=>"sarath kumar", "val1"=>"cAk0WklwRc-rtFuy7QN46e:APA91bEitg2reOQCjvmH4t8fiDLR0bv_PAObrEIAIirU4Nbl5giV70pDYnfT78c2mKj9GXGWiWa1FkybGVxOhrPNJsNgm_YzMjHW3Jf7VxhLNiJjuvhcLEPYC53kAHS1OMmM4ruM8pu5"),
    array("val0"=>"Dharani S", "val1"=>"fvKczkhARyCcurVBh25vP4:APA91bEOzkzQi0Q7EzPiket_4cxO8p-oKXSBHCBtCUCOGUYG_8_LfAKgtFd6J3wQvhoTpz0IZQ2kE0NrkyWzGAebXKZRZWIqFtPkpvmtfwc5T01t19IVed-n3QfUVxutlKl8PoSV4AXm"),
    array("val0"=>"U. Subhasri", "val1"=>"e0wJgTwcTUekGcrW3uuwwX:APA91bFtLLVtZ1TWa0Q_v8C9I79bfxrZXkYabV6oP7B39pXQcwKPtG_9d85H6Rk_g6kk1-XBuLjF9b8IiM1uuN84HX5aaaYvUgsJDSWUradLM2BbTOHRGS_9H-KYGRz4hkLCNkj_VBUZ"),
    array("val0"=>"Saranya Bala", "val1"=>"eYTl-dDaQN-ihk55E2BSUI:APA91bHC0KDjP1kxuZvUckaAJXF3tQqjlKccxUQqG2sJjILbdvd3sAFGxcW-JWAwA2JcaPSbqMXQBwT5Emf-gmB8Vq7RvqnVd9fXvuc-BldaGbrClB4roa62oC9hOMIm8smFUHNxTCbr"),
    array("val0"=>"Nejiya banu", "val1"=>"dvbe5TWMTOGukvB8yuoQ_l:APA91bGt5ArdgzP5qNPphLjBU7XUhTLtRsEezhscS516sGIMx7TDXIQgG9mpgdGrxdjBGemfh9pET8l5aWIK4MEYulE1sxWYXS_P1hZiLVU3ukkzo7s6igT4exIVuQbA5PC2ArLCjL_X"),
    array("val0"=>"V. Charumathi", "val1"=>"dRwAP3D-S3aT2BGWoSAEo_:APA91bHRH88ZIPHfSfv_7Imx3DuYctGUyQj1LtLaET3sNk4adatQ_qEpTkZk_tDWwb6KptM55DavXzaOmTGIqomd_UOlmdyBYSVTsm8CfFFasw9iBLZw-IAOt8TEAwG9Ce4t8CKURm4H"),
    array("val0"=>"Joslin", "val1"=>"fCecUaoCSXqay_zSz4WcXs:APA91bEfG32QUSadeeB6wFu9xWy3d2KX9zMhlpP_gEMLp9C159DwmklNZzp20yq6U4c4IIifuHSnhOs_nJQN7CCwXVycfAIKiF4JJSdJ7wCHb8S-50yZx3-JbYBIs3aFwROE6MePK5BM"),
    array("val0"=>"Johnson Antony", "val1"=>"czJ3AsEJTC2odUTw9Aqg9d:APA91bHCGLw10KeUKrIBJOd9DbRdBl2upbGLg81Q626espB0YI65RycfYfPx9NJYOYU0AVRshAOlyBOGFJxGDZYRLNdVPuKMePafU_dmvd9nYDjhLO1VucfzzARFVgqBCImQ_PYGjMjj"),
    array("val0"=>"pavithra", "val1"=>"di9BhFw_R-uuqoKaE563ID:APA91bEEUv4bp0CsGE6vFF4by9Z1n4RlG5bgOgsDFdPfUEny7TYIq2XvwfH2qPdl0hLhb4B1L3vWM1dnevhyen1wuEs7ZK9bBvw719zLdovhKI1pD3tAoJ9PT4WvzX7S8jNh5PHuFpZe"),
    array("val0"=>"deepaandavar", "val1"=>"dtJGW97ZSbmp_H5qPPoD9z:APA91bGW3xEEWWusleZABOwCIjZec1EvS8RlREanyL3E53wUJhhlloZ1JUeB66RESqBkTgz8vJ8A4egjW-ScJlyP55ZojOeZGA7DY6OfXQ0TfNKudV-1J7oYEqDOiPSNIIlLo1uMqgVi")
);
        return $array;
    }


}
