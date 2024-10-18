<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\PaytmChecksum;

use App\Models\Aspirant\Staging\UserDetail;
use App\Models\Aspirant\Staging\UserCompaignDetail;
use App\Models\Aspirant\Staging\UserPlanDetail;
use App\Models\Aspirant\Staging\FreeUserExamDetail;

use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PaymentTransaction;

use App\Models\Mongodb\CompaignTnpscGroup4;
use App\Models\Mongodb\EnquiryDetail;
use App\Models\TeleCalling\AgentCallDetail;


use DB;
use StreamedResponse;

use Session;
use Razorpay\Api\Api;


class MongoTestController extends Controller
{
	public $version = '9';
	public $pageName = "DM Enquiry";
	public function __construct()
    {
        //$this->middleware('validAspirant');
       // $this->middleware('validRole:ADMIN,DMARKETING,TYPING');
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $plandetails = new PlanDetail($ob->db);
        $planDetail  = $plandetails->select('plan_code', 'plan_name')->where('plan_status', '2')->get();

        return view('aspirant.dmarketing.enquiry.download_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 
                            'Enquiries' => $planDetail]);
    }

    public function getLastEnquiry(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $tdb = "tcall-db";

        $compName = trim($request->comp_name);

        $enquiryDetail = AgentCallDetail::on($tdb)->where('campaign_name', $compName)->orderBy('id','DESC')->first();
        $enquiryId     = "";

        if(!empty($enquiryDetail)){
            $enquiryId = $enquiryDetail->trans_id;
        }

        echo $enquiryId;
    }

	public function viewTwo(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $staffName  = trim($request->staff_name);
        $passWord   = trim($request->pass_word);
        $agentId    = trim($request->agent_id);
        $compName   = trim($request->page_type);
        $enquiryId  = trim($request->enquiry_id);
        $entryCount = trim($request->no_of_entries);

         if($passWord != "2421"){
            return "<h3>Invalid Password...</h3>";
        }

        $plandetails = new PlanDetail($ob->db);
        $enquiryDetail  = EnquiryDetail::where('plan_code', $compName)->where('_id', '>', $enquiryId)->orderBy('_id', 'ASC')->limit($entryCount)->get();
        $date        = date('Y-m-d H:i:s');

        if(count($enquiryDetail) <= 0){
            return "No record found...";
        }

        $filename =$compName."-".$staffName."-".$date.".xls";
        header('Content-type: application/ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename='.$filename);

        //$contents = "No \t trans_id \t staff_name \t agent_id \t user_name \t user_mobile \t user_email \t  campaign_name \t call_status \t created_at \t updated_at \t \n";
        $contents = "";
        $j = 1;

        foreach ($enquiryDetail as $user) 
        {
            $contents .= "".$j." \t ";
            $contents .= "".$user->_id." \t ";
            $contents .= "".$staffName." \t ";
            $contents .= "".$agentId." \t ";
            $contents .= "".$user->user_name." \t ";
            $contents .= "".$user->user_mobile." \t ";
            $contents .= "".$user->user_email." \t ";
            $contents .= "".$compName." \t ";
            $contents .= " \t ";
            $contents .= "".$user->created_at." \t ";
            $contents .= "".$user->updated_at."";
            $contents .= " \n";

            $j++;
        }

        echo $contents;

       

    }


    public function uploadOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.dmarketing.enquiry.upload_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName]);
    }

    public function uploadTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $tdb = "tcall-db";

        $passWord = trim($request->pass_word);


        if($passWord != "2421"){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => " Invalid Password.."]);
        }

        if($_FILES['excel_csv']['error'] != 0){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => " Excel File Error.."]);
        }

        $name = $_FILES['excel_csv']['name'];
        $ext  = $_FILES["excel_csv"]["type"];

        /*if($ext != 'text/csv'){
            return "File is not in CSV Format...";
        }*/

        $excelData = array();
        $type      = $_FILES['excel_csv']['type'];
        $tmpName   = $_FILES['excel_csv']['tmp_name'];
         print "<pre>";

        if(($handle = fopen($tmpName, 'r')) !== FALSE) 
        {
            set_time_limit(0);
            $row = 0;

            while(($data = fgetcsv($handle, 1000, ',')) !== FALSE) 
            {
                $dataString = $data[0];
                $datas      = explode("\t", $dataString);
                if(sizeof($datas) == 11){
                    array_push($excelData, ['trans_id'     => $datas[1],
                                            'staff_name'    => $datas[2],
                                            'agent_id'      => $datas[3],
                                            'user_name'     => $datas[4],
                                            'user_mobile'   => $datas[5],
                                            'user_email'    => $datas[6],
                                            'campaign_name' => $datas[7],
                                            'call_status'   => "",
                                            'created_at'    => $datas[9],
                                            'updated_at'    => $datas[10],
                                            ]);
                }
                $row++;
            }

            fclose($handle);
        }

        print "<pre>";
        print_r($excelData);

        /*$k = 0;
        foreach($excelData as $dt){

            $agentCheck = AgentCallDetail::on($tdb)->where('campaign_name', trim($dt['campaign_name']))->where('staff_name',trim( $dt['staff_name']))
                                                    ->where('agent_id', trim($dt['agent_id']))->first();

            if(!empty($agentCheck)){
                continue;
            }

            //CHECK PLAN IS ALREADY OPENED IN APP SIDE
            $sql  = "SELECT * FROM admin_development.user_details where user_mobile = '".trim($dt['user_mobile'])."' and user_code  ";
            $sql .= "in (select user_code from admin_development.user_plan_details where plan_code = '".trim($dt['campaign_name'])."' ) ";

            $userDetail = DB::connection($ob->db)->select($sql);

            if(count($userDetail) > 0){
                continue;
            }

            //CHECK PLAN IS ALREADY OPENED IN CAMPAIGN SIDE
            $sql1 = "SELECT * FROM user_compaign_details WHERE page_type = '".trim($dt['campaign_name'])."' AND pay_status = 'PAID' AND ";
            $sql1 .= "(user_mobile = '".trim($dt['user_mobile'])."' OR user_email = '".trim($dt['user_email'])."') ";

            $campDetail = DB::connection($ob->db)->select($sql1);

            if(count($campDetail) > 0){
                continue;
            }

            $insertStatus = AgentCallDetail::on($tdb)->insert(['trans_id'     => trim($dt['trans_id']),
                                                                'staff_name'    => trim($dt['staff_name']),
                                                                'agent_id'      => trim($dt['agent_id']),
                                                                'user_name'     => trim($dt['user_name']),
                                                                'user_mobile'   => trim($dt['user_mobile']),
                                                                'user_email'    => trim($dt['user_email']),
                                                                'campaign_name' => trim($dt['campaign_name']),
                                                                'call_date'     => "",
                                                                'agent_remarks' => "",
                                                                'audio_url'     => "",
                                                                'call_status'   => "",
                                                                'created_at'    => trim($dt['created_at']),
                                                                'updated_at'    => trim($dt['updated_at']),
                                                            ]);

            if($insertStatus){
                $k++;
            }
        }


        return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => $k . " User is added successfully.."]);*/


       
    }


}