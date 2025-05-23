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
    public $staffDb = "staff-db";
    public $enqDB = "media-enquiry-db";
    public function __construct()
    {
        $this->middleware('validCRM');
    }

    public function getUserCount(Request $request)
    {
    	// $ob = GetCommon::getUserDetails($request);

        $plan_code = $request->plan_code;
        $from_date_time = $request->from_date_time;
        $to_date_time = $request->to_date_time;


        $enquiryCount = DB::connection($this->enqDB)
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
        // dd($enquiryCount);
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

        $staffs = DB::connection($this->staffDb)
        ->table('staff')
        ->select('user_code','user_name')
        ->where('user_status', 1)
        ->where('user_role', 'TELECALLING')
        ->limit($buttonCount)
        ->get();

        for ($i = 1; $i <= $buttonCount; $i++) {

                $j = $i - 1;

            if($i == 1){
            $limitedRecords = DB::connection($ob->db)->table('enquiry_details')
                ->where('plan_code', $planCode)
                ->limit($limit)
                ->get();

                if ($limitedRecords->isNotEmpty()) {
                    $firstId = $limitedRecords->first()->id; // Get the first record ID
                    $lastId = $limitedRecords->last()->id; // Get the last record ID
                } 

                if(isset($staffs[$j])){
                    $buttonName = $staffs[$j]->user_name;
                }else{
                    $buttonName = $i;
                }

                $result[$i]['buttonId'] = $buttonName;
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

                if(isset($staffs[$j])){
                    $buttonName = $staffs[$j]->user_name;
                }else{
                    $buttonName = $i;
                }

                $result[$i]['buttonId'] = $buttonName;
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

                if(isset($staffs[$j])){
                    $buttonName = $staffs[$j]->user_name;
                }else{
                    $buttonName = $i;
                }

                $result[$i]['buttonId'] = $buttonName;
                $result[$i]['planCode'] = $planCode;
                $result[$i]['limit'] = $limit;
                $result[$i]['firstId'] = $firstId;
                $result[$i]['lastId'] = $lastId;

            }

        }

        return view('CRM.leads.staffList', ['result' => $result, 'role' => $ob, 'v' => '5', 'pageName' => 'Exam Users']);
       
    }


    public function staffEnquiryList(Request $request)
    {

        // Get user details
        $ob = GetCommon::getUserDetails($request);
        
        $limit = $request->limit;
        $planCode = $request->planCode;
        $startId = $request->startId;
        $endId = $request->endId;
    
        // Fetch plan details
        $planDetails = DB::table('plan_details')
            ->select('plan_name', 'sub_title')
            ->where('plan_code', $planCode)
            ->first();

        $description = DB::connection($ob->db)
            ->table('master_description')
            ->select('id','description')
            ->get();
    
           
        // Fetch message details with dynamic filtering
        $messageDetails = DB::connection($ob->db)
        ->table('enquiry_details')
        ->select('from_user_name', 'from_user_mobile', 'created_at')
        ->when($request->from_date_time, function ($query) use ($request) {
            return $query->where('created_at', '>=', $request->from_date_time);
        })
        ->when($request->to_date_time, function ($query) use ($request) {
            return $query->where('created_at', '<=', $request->to_date_time);
        })
        ->when($request->startId && $request->endId, function ($query) use ($request) {
            return $query->whereBetween('id', [$request->startId, $request->endId]);
        })
        ->limit($limit)
        ->get();
    

       
        // Get all paid user mobile numbers in a single query
        $paidUsers = DB::connection($ob->db)
            ->table('admin_development.user_details')
            ->whereIn('user_code', function ($query) use ($planCode) {
                $query->select('user_code')
                    ->from('admin_development.user_plan_details')
                    ->where('plan_code', $planCode);
            })
            ->pluck('user_mobile')
            ->toArray();
    
        // Fetch call statuses in a single query
        $callStatuses = DB::table('facebookenquiry_call_status')
            ->whereIn('mobile_number', $messageDetails->pluck('from_user_mobile'))
            ->pluck('status', 'mobile_number')
            ->toArray();
    
        $descriptions = DB::table('facebookenquiry_call_status')
            ->whereIn('mobile_number', $messageDetails->pluck('from_user_mobile'))
            ->pluck('description', 'mobile_number')
            ->toArray();
    
        // Process message details
        foreach ($messageDetails as $enq) {
            $enq->payment_status = in_array($enq->from_user_mobile, $paidUsers) ? 'Subscribed' : 'UnSubscribed';
            $enq->status = $callStatuses[$enq->from_user_mobile] ?? "No Record Found";
            $enq->description = $descriptions[$enq->from_user_mobile] ?? "No Record Found";
        }
    
       
        return view('CRM.leads.enquiryList', ['role' => $ob, 'v' => '5', 'pageName' => 'Exam Users','messageDetails' => $messageDetails,'planCode' => $planCode,'planDetails' => $planDetails,'from_date_time' => $request->from_date_time,'to_date_time' => $request->to_date_time,'msgData' => $request->msg_data, 'descriptions' => $description]);
    }

    public function addDescription(Request $request){

        $ob = GetCommon::getUserDetails($request);

        DB::connection($ob->db)->table('master_description')->updateOrInsert(
            ['id' => $request->id], // Condition to check if the record exists
            [
                "description" => $request->description,
                "updated_at"  => now(), 
                "created_at"  => now()  
            ]
        );

     return response()->json(['success' => true, 'message' => 'Status updated successfully!']);

    }

    public function deleteDescription(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        DB::connection($ob->db)
            ->table('master_description')
            ->where('id', $request->id)
            ->delete();
        
        return response()->json(['success' => true, 'message' => 'Description deleted']);
        
    }

    public function statusUpdate(Request $request){
        
        $ob = GetCommon::getUserDetails($request);

        DB::table('facebookenquiry_call_status')->updateOrInsert(
            ['mobile_number' => $request->messageId], // Condition to check if the record exists
            [
                "status"      => $request->status,
                "description" => $request->description,
                "updated_at"  => now(), 
                "created_at"  => now()  
            ]
        );

     return response()->json(['success' => true, 'message' => 'Status updated successfully!']);
    }

}