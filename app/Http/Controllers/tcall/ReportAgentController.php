<?php

namespace App\Http\Controllers\tcall;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\TeleCalling\AgentCallDetail;

class ReportAgentController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('validTcall');
        $this->middleware('validRole:ADMIN,DMARKETING,TELECALLING');
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        
        return view('tcall.report.agent_1',  ['role' => $ob, 'output' => '', 'v' => '3', 'pageName' => 'Agentwise CDR Report']);
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $curDate = trim($request->current_date);

        $dateFrom = $curDate . "%2000%3A00%3A00";
        $dateTo   = $curDate . "%2023%3A59%3A59";

        $apiUrl  = "https://in1-ccaas-api.ozonetel.com/cloudAgentRestAPI/index.php/CloudAgent/CloudAgentAPI/getCDR?";
        $apiUrl .= "api_key=KKef1ceb2e7ca3f30d88dba3d869008a55&user_name=nb_media";
        $apiUrl .= "&from_date=" .$dateFrom;
        $apiUrl .= "&to_date=" .$dateTo;
        $apiUrl .= "&format=json";

        

        $agentId = "VIDTC001";

        if($ob->user == "rithika"){
            $agentId = "VIDTC001";
        }
        else if($ob->user == "joylara"){
            $agentId = "VIDTC002";
        }
        else if($ob->user == "nandhini"){
            $agentId = "VIDTC003";
        }
        else if($ob->user == "janet"){
            $agentId = "VIDTC004";
        }

       
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => $apiUrl,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'GET',
          CURLOPT_HTTPHEADER => array('Content-Type: application/json')
        ));

        $response  = curl_exec($curl);
        $curlError = curl_errno($curl);

        if ($curlError) {
            $errorMsg = curl_error($curl);
            echo "Http Error :".$errorMsg."\n";
        }

        $httpcode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        $agentData = array();
        
        if($httpcode == 200)
        {
            $result = json_decode($response);
            $reply  = $result->message;

            if (is_array($reply))
            {
                foreach($reply as $rep){
                  if($rep->AgentID == $agentId){
                    array_push($agentData, $rep);
                  }
               }
            }
           
           
        }

        return view('tcall.report.agent_2',  ['role' => $ob, 'output' => '', 'v' => '3', 'pageName' => 'Agentwise CDR Report',
                                                            'agentData' => $agentData]);
    }

}