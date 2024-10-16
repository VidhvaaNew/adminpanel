<?php

namespace App\Http\Controllers\Aspirant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class ScheduleExamResultController extends Controller
{

    public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

    	return view('aspirant.schedule.exam_result',  ['role' => $ob, 'v' => '5', 'pageName' => 'Exam Results', 'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function viewResult(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $examId   = trim($request->exam_date);

        $examCodes = DB::connection($ob->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->where('id', $examId)->first();
        $examType  = "-";
        $examDate  = "-";
        $examName  = "-";

        if(!empty($examCodes)){
            $examType  = "schedule";

            $examCode = $examCodes->schedule_exam_code;
            $examDate = $examCodes->exam_date;
            $examName = $examCodes->exam_name;
        }

        if($examType == "-")
        {
            $examCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

            if(!empty($examCodes)){
                $examType  = "online";

                $examCode = $examCodes->online_exam_code;
                $examDate = $examCodes->exam_date;
                $examName = $examCodes->exam_name;
            }
        }

        if($examType == "-")
        {
            $examCodes = DB::connection($ob->db)->table('plan_daily_tasks')->where('plan_code', $planCode)->where('id', $examId)->first();

            if(!empty($examCodes)){
                $examType  = "daily";

                $examCode = $examCodes->daily_task_code;
                $examDate = $examCodes->exam_date;
                $examName = $examCodes->exam_name;
            }
        }

        if($examType == "-")
        {
            $examCodes = DB::connection($ob->db)->table('plan_model_exams')->where('plan_code', $planCode)->where('id', $examId)->first();

            if(!empty($examCodes)){
                $examType  = "model";

                $examCode = $examCodes->model_exam_code;
                $examDate = $examCodes->exam_date;
                $examName = $examCodes->exam_name;
            }
        }


        if($examType == "-"){
            return "no Exam codes found";
        }

        $revisionResults = null;
        $examResults = null;

    if($examType == "schedule")
    {

        $examResults = DB::connection($ob->db)
        ->table('schedule_exam_results as a')
        ->select('a.*', 'b.user_name', 'b.user_mobile', 'b.user_email', 'b.user_district', 'b.user_state')
        ->leftJoin('user_details as b', 'b.user_code', '=', 'a.user_code')
        ->where('a.plan_code', $planCode)
        ->where('a.sh_code', $examCode)
        ->where('a.exam_date', $examDate)
        ->where('a.all_answer', '!=', '-')
        ->orderBy('a.correct_answer', 'DESC')
        ->orderBy('a.time_taken', 'ASC')
        ->get();
       
    // Prepare arrays for unique values
     $userCodes = $examResults->pluck('user_code')->unique();
     $planCodes = $examResults->pluck('plan_code')->unique();
     $shCodes = $examResults->pluck('sh_code')->unique();


     // Get existing records to avoid duplicates
     $existingRecords = DB::connection($ob->db)
         ->table('schedule_exam_plan_results')
         ->whereIn('user_code', $userCodes)
         ->whereIn('plan_code', $planCodes)
         ->whereIn('sh_code', $shCodes)
         ->get()
         ->keyBy(function ($item) {
             return $item->user_code . '-' . $item->plan_code . '-' . $item->sh_code; // Create a unique key
         });

        // Prepare the data for insertion
        $insertData = [];
        foreach ($examResults as $value) {
            $uniqueKey = $value->user_code . '-' . $value->plan_code . '-' . $value->sh_code;
        
            if (!isset($existingRecords[$uniqueKey])) {
                $insertData[] = [
                    'trans_id'       => $value->trans_id,
                    'user_code'      => $value->user_code,
                    'plan_code'      => $value->plan_code,
                    'sh_code'        => $value->sh_code,
                    'ln_code'        => $value->ln_code,
                    'exam_date'      => $value->exam_date,
                    'correct_answer'  => $value->correct_answer,
                    'time_taken'     => $value->time_taken,
                    'revision_only'  => $value->all_answer = '-' ? 0 : 1,
                    'revision_score' => $value->revision_score,
                    'star_count'     => $value->star_count,
                    'created_at'     => now(),
                    'updated_at'     => now()
                ];
            }

        }

         // Insert in batches
         $batchSize = 100; // Adjust the batch size as needed
         for ($i = 0; $i < count($insertData); $i += $batchSize) {
         DB::connection($ob->db)->table('schedule_exam_plan_results')->insert(array_slice($insertData, $i, $batchSize));
         // Optional: Add a small delay to reduce load
         usleep(500000); // 500ms delay
        }
        

    }else{

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "No Record Found!"]);

    }

    
    if(count($examResults) == 0){

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "No Record Found!"]);

    }else{

        return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Schedule Exam Plan Result is updated successfully.."]);

    }

    }

    public function detailList(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
    	return view('aspirant.schedule.details_view', ['role' => $ob, 'v' => '5', 'pageName' => 'Exam Details']);
    }

   

}
