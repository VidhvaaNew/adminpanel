<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;
use Carbon\Carbon;

class LeaderBoardController extends Controller
{
	public function __construct() {
        $this->middleware('validAspirant');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
        
        $planDetails = DB::connection($ob->db)->table('plan_details')->select('plan_code','plan_name','sub_title')->where('plan_status',2)->get();
        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();
        
    	return view('aspirant.leader_board.view_one',  ['role' => $ob, 'v' => '11', 'pageName' => 'Current Affair Detais', 'category' => $examCategory, 'subCategory' =>$subCategory, 'planDetails' => $planDetails]);
    }

    public function getOnDyShExamCode(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
        
        if($request->exam_type == 1){

            $examsCode = DB::connection($ob->db)->table('online_exams')->select('on_code as ex_code','on_name as ex_name')->where('on_status','1')->get();

            $plan = DB::connection($ob->db)->table('plan_details')->select('id','plan_code','plan_name','sub_title')->where('online_exam_status','1')->get();

        }elseif($request->exam_type == 2){

            $examsCode = DB::connection($ob->db)->table('schedule_exams')->select('sh_code as ex_code','exam_name as ex_name')->where('sh_status','1')->get();

            $plan = DB::connection($ob->db)->table('plan_details')->select('id','plan_code','plan_name','sub_title')->where('schedule_exam_status','1')->get();

        }else{

            $examsCode = DB::connection($ob->db)->table('daily_tasks')->select('dy_code as ex_code','dy_name as ex_name')->where('dy_status','1')->get();

            $plan = DB::connection($ob->db)->table('plan_details')->select('id','plan_code','plan_name','sub_title')->where('daily_exam_status','1')->get();

        }

        $str = "<option value = ''>-----Select Exam Code-----</option>";
        foreach($examsCode as $value)
        {
            $str .= "<option value ='".$value->ex_code."'>".$value->ex_code."-".$value->ex_name."</option>";
        }

        $str2 = "<option value = ''>-----Select Plan-----</option>";
        foreach($plan as $val)
        {
            $str2 .= "<option value ='".$val->plan_code."'>".$val->plan_name."-".$val->sub_title."</option>";
        }
        
        return [$str, $str2];
    }

    public function moveData(Request $request)
    {

    	$ob = GetCommon::getUserDetails($request);

        if($request->exam_type == 1){

            $exams = DB::connection($ob->db)->table('plan_online_exams')->select('exam_date')->where('id', $request->exam_date)->first();

        }elseif($request->exam_type == 2){

            $exams = DB::connection($ob->db)->table('plan_schedule_exams')->select('exam_date')->where('id', $request->exam_date)->first();

        }else{

            $exams = DB::connection($ob->db)->table('plan_daily_tasks')->select('exam_date')->where('id', $request->exam_date)->first();

        }
 
        $examCode = $request->ex_code;
        $planCode = $request->plan_code;
        $examDate = $exams->exam_date;


        if($request->exam_type == 1){

            $results = DB::connection($ob->db)->table('online_exam_results as b')
            ->select([
                'a.user_code',
                'a.user_name',
                'b.plan_code',
                'b.on_code as exam_code',
                DB::raw("'$examDate' as exam_date"),
                'b.ln_code as language_code',
                'b.correct_answer as user_mark',
                DB::raw("ROW_NUMBER() OVER (ORDER BY b.correct_answer DESC, b.time_taken ASC) as user_rank"),
                'b.time_taken',
                'a.user_photo_url'
            ])
            ->leftJoin('user_details as a', 'a.user_code', '=', 'b.user_code')
            ->where('b.on_code', $examCode)
            ->where('b.plan_code', $planCode)
            ->orderByDesc('b.correct_answer')
            ->orderBy('b.time_taken')
            ->get();

        }elseif($request->exam_type == 2){

            $results = DB::connection($ob->db)->table('schedule_exam_results as b')
            ->select([
                'a.user_code',
                'a.user_name',
                'b.plan_code',
                'b.on_code as exam_code',
                DB::raw("'$examDate' as exam_date"),
                'b.ln_code as language_code',
                'b.correct_answer as user_mark',
                DB::raw("ROW_NUMBER() OVER (ORDER BY b.correct_answer DESC, b.time_taken ASC) as user_rank"),
                'b.time_taken',
                'a.user_photo_url'
            ])
            ->leftJoin('user_details as a', 'a.user_code', '=', 'b.user_code')
            ->where('b.sh_code', $examCode)
            ->where('b.plan_code', $planCode)
            ->orderByDesc('b.correct_answer')
            ->orderBy('b.time_taken')
            ->get();

        }else{

            $results = DB::connection($ob->db)->table('daily_task_results as b')
            ->select([
                'a.user_code',
                'a.user_name',
                'b.plan_code',
                'b.on_code as exam_code',
                DB::raw("'$examDate' as exam_date"),
                'b.ln_code as language_code',
                'b.correct_answer as user_mark',
                DB::raw("ROW_NUMBER() OVER (ORDER BY b.correct_answer DESC, b.time_taken ASC) as user_rank"),
                'b.time_taken',
                'a.user_photo_url'
            ])
            ->leftJoin('user_details as a', 'a.user_code', '=', 'b.user_code')
            ->where('b.dy_code', $examCode)
            ->where('b.plan_code', $planCode)
            ->orderByDesc('b.correct_answer')
            ->orderBy('b.time_taken')
            ->get();

        }
        
        $batchSize = 1000; // Process data in chunks (adjust as needed)
        $leaderBoardToppers = [];
        $leaderBoardDetails = [];
        
        collect($results)->chunk($batchSize)->each(function ($chunk) use (&$leaderBoardToppers, &$leaderBoardDetails, $ob) {
            // Get user codes & exam dates from the chunk
            $userCodes = $chunk->pluck('user_code')->toArray();
            $examDates = $chunk->pluck('exam_date')->toArray();
        
            // Fetch existing records in bulk to avoid multiple queries
            $existingToppers = DB::connection($ob->db)->table('leader_board_toppers')
                ->whereIn('user_code', $userCodes)
                ->whereIn('exam_date', $examDates)
                ->pluck('user_code')
                ->toArray();
        
            $existingDetails = DB::connection($ob->db)->table('leader_board_details')
                ->whereIn('user_code', $userCodes)
                ->whereIn('exam_date', $examDates)
                ->pluck('user_code')
                ->toArray();
        
            foreach ($chunk as $value) {
                // Skip existing records
                if (in_array($value->user_code, $existingToppers) || in_array($value->user_code, $existingDetails)) {
                    continue;
                }
        
                $data = [
                    'user_code' => $value->user_code,
                    'user_name' => $value->user_name,
                    'plan_code' => $value->plan_code,
                    'exam_date' => $value->exam_date,
                    'language_code' => $value->language_code,
                    'user_mark' => $value->user_mark,
                    'user_rank' => $value->user_rank,
                    'time_taken' => $value->time_taken,
                    'user_photo_url' => $value->user_photo_url,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ];
        
                if ($value->user_rank <= 10) {
                    $leaderBoardToppers[] = $data;
                } else {
                    $leaderBoardDetails[] = $data;
                }
            }
        
            // Insert in chunks to prevent memory overflow
            if (!empty($leaderBoardToppers)) {
                DB::connection($ob->db)->table('leader_board_toppers')->insert($leaderBoardToppers);
                $leaderBoardToppers = []; // Clear memory
            }
        
            if (!empty($leaderBoardDetails)) {
                DB::connection($ob->db)->table('leader_board_details')->insert($leaderBoardDetails);
                $leaderBoardDetails = []; // Clear memory
            }
        });
        
        // Return appropriate message
        if (empty($leaderBoardToppers) && empty($leaderBoardDetails)) {
            return redirect()->back()->with('warning', 'The data has already been moved!');
        }
        
        return redirect()->back()->with('success', 'Data moved successfully!');
        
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