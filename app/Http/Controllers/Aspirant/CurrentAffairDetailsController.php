<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class CurrentAffairDetailsController extends Controller
{
	public function __construct() {
        $this->middleware('validAspirant');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	return view('aspirant.current_affair.view_one',  ['role' => $ob, 'v' => '11', 'pageName' => 'Current Affair Detais' ]);
    }

    public function getDetails(Request $request)
    {
       
    	$ob = GetCommon::getUserDetails($request);

        if($request->pwd != 2421){

            return response()->json(['status' => false, 'Message' => 'Invalid Password!']);
        }

        $curAffairCounts = DB::connection($ob->db)
        ->table('daily_current_affair_details')
        ->selectRaw('
            COALESCE(SUM(CASE WHEN cur_status = "1" AND ln_code = "LN01" THEN 1 ELSE 0 END), 0) AS active_count_tamil,
            COALESCE(SUM(CASE WHEN cur_status = "2" AND ln_code = "LN01" THEN 1 ELSE 0 END), 0) AS inactive_count_tamil,
            COALESCE(SUM(CASE WHEN cur_status = "1" AND ln_code = "LN02" THEN 1 ELSE 0 END), 0) AS active_count_english,
            COALESCE(SUM(CASE WHEN cur_status = "2" AND ln_code = "LN02" THEN 1 ELSE 0 END), 0) AS inactive_count_english
        ')
        ->where('cur_date', $request->date)
        ->first();
    

    	return response()->json(['status' => true, 'role' => $ob, 'v' => '11', 'pageName' => 'Current Affair Detais', 'currentAffairCount' => $curAffairCounts]);

    
    }

    public function changeStatus(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);

        if($request->pwd != 2421){

            return response()->json(['status' => false, 'Message' => 'Invalid Password!']);
        }


        $curAffair = DB::connection($ob->db)
        ->table('daily_current_affair_details')
        ->select('id')
        ->where('cur_date', $request->date)
        ->get();
    
        DB::connection($ob->db)
        ->table('daily_current_affair_details')
        ->whereIn('id', $curAffair->pluck('id')) // Use pluck to get an array of IDs
        ->update(['cur_status' => $request->status]); // Corrected the syntax for update
    
        $curAffairCounts = DB::connection($ob->db)
        ->table('daily_current_affair_details')
        ->selectRaw('
            COALESCE(SUM(CASE WHEN cur_status = "1" AND ln_code = "LN01" THEN 1 ELSE 0 END), 0) AS active_count_tamil,
            COALESCE(SUM(CASE WHEN cur_status = "2" AND ln_code = "LN01" THEN 1 ELSE 0 END), 0) AS inactive_count_tamil,
            COALESCE(SUM(CASE WHEN cur_status = "1" AND ln_code = "LN02" THEN 1 ELSE 0 END), 0) AS active_count_english,
            COALESCE(SUM(CASE WHEN cur_status = "2" AND ln_code = "LN02" THEN 1 ELSE 0 END), 0) AS inactive_count_english
        ')
        ->where('cur_date', $request->date)
        ->first();

    	return response()->json(['status' => true, 'role' => $ob, 'v' => '11', 'pageName' => 'Current Affair Detais', 'currentAffairCount' => $curAffairCounts, 'message' => "Status Changed Successfully"]);

    }
    

}