<?php

namespace App\Http\Controllers\CRM;
use App\Http\Controllers\Controller;
use DB;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use Carbon\Carbon;

class LeadsController extends Controller
{
    //
    public $chat_app = "media-enquiry-db";
    public function __construct()
    {
        $this->middleware('validCRM');
    }

    public function getUserCount(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $plan_code = $request->plan_code;
        $from_date_time = $request->from_date_time;
        $to_date_time = $request->to_date_time;


        $enquiryCount = DB::connection($this->chat_app)
        ->table('enquiry_details')
        ->select('from_user_name', 'from_user_mobile', 'created_at')
        ->where('plan_code', $plan_code)
        ->when($request->from_date_time, function ($query) use ($request) {
            return $query->where('created_at', '>=', $request->from_date_time);
        })
        ->when($request->to_date_time, function ($query) use ($request) {
            return $query->where('created_at', '<=', $request->to_date_time);
        })
        ->count();
      
    	return response()->json(['dataCount' => $enquiryCount]);
    }


    public function staffEnquires(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = $request->plan_code;
        $from_date_time = $request->from_date_time;
        $to_date_time = $request->to_date_time;
        $limit = $request->limit;
        $totalCount = $request->dataCount;

        $buttonCountDecimal = ($totalCount / $limit);

        $buttonCount = round($buttonCountDecimal);

        if($buttonCountDecimal > $buttonCount){

            $buttonCount = $buttonCount + 1;

        }else{

            $buttonCount = $buttonCount;
        }

        $buttonCount = ($buttonCount == 0) ? 1 : $buttonCount;
       
        $result = [];
        $firstId = '';
        $lastId = '';
        for ($i = 1; $i <= $buttonCount; $i++) {

            if($i == 1){
            $limitedRecords = DB::connection($ob->db)->table('enquiry_details')
                ->where('plan_code', $planCode)
                ->limit($limit)
                ->get();

                if ($limitedRecords->isNotEmpty()) {
                    $firstId = $limitedRecords->first()->id; // Get the first record ID
                    $lastId = $limitedRecords->last()->id; // Get the last record ID
                } 

                $result[$i]['buttonId'] = $i;
                $result[$i]['planCode'] = $planCode;
                $result[$i]['limit'] = $limit;
                $result[$i]['firstId'] = $firstId;
                $result[$i]['lastId'] = $lastId;

            }elseif($i < $buttonCount){

                $limitedRecords = DB::connection($ob->db)->table('enquiry_details')
                ->where('plan_code', $planCode)
                ->where('id', '>', $lastId) // Corrected the method name and added column name
                ->limit($limit)
                ->get();

                if ($limitedRecords->isNotEmpty()) {
                    $firstId = $limitedRecords->first()->id; // Get the first record ID
                    $lastId = $limitedRecords->last()->id; // Get the last record ID
                } 

                $result[$i]['buttonId'] = $i;
                $result[$i]['planCode'] = $planCode;
                $result[$i]['limit'] = $limit;
                $result[$i]['firstId'] = $firstId;
                $result[$i]['lastId'] = $lastId;

            }else{
                
                $limitedRecords = DB::connection($ob->db)->table('enquiry_details')
                ->where('plan_code', $planCode)
                ->where('id', '>', $lastId) // Corrected the method name and added column name
                ->get();

                if ($limitedRecords->isNotEmpty()) {
                    $firstId = $limitedRecords->first()->id; // Get the first record ID
                    $lastId = $limitedRecords->last()->id; // Get the last record ID
                } 

                $result[$i]['buttonId'] = $i;
                $result[$i]['planCode'] = $planCode;
                $result[$i]['limit'] = $limit;
                $result[$i]['firstId'] = $firstId;
                $result[$i]['lastId'] = $lastId;

            }

        }

        return view('crm.leads.staffList', ['result' => $result, 'role' => $ob, 'v' => '5', 'pageName' => 'Exam Users']);
       
    }


}