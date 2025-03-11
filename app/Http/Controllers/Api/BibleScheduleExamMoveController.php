<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use DB;

class BibleScheduleExamMoveController extends Controller
{
    public function mergeResult(Request $request)
    {
        $db         = "prayer-db";
        $planCode   = "PLA2025BIBLE27";
        $moveCode   = "PLA2025BIBLE26";
        $examDate   = date('Y-m-d');
        $batchSize  = 20; // Define batch size
        $insertData = [];

        try {
         
            $scheduleExamResults = DB::connection($db)->select("SELECT trans_id, user_code, @pl := '".$moveCode."' as plan_code, sh_code, ln_code, exam_date, 
                                                                        correct_answer, wrong_answer, not_answer, time_taken,  @all_ans := 'Y' as all_answer, 
                                                                        revision_score, star_count, created_at, updated_at
                                                                FROM prayer_development.schedule_exam_results WHERE
                                                                        plan_code = '".$planCode."' AND exam_date = '".$examDate."' AND all_answer != '-'");
             
            if (count($scheduleExamResults) == 0) {
                return response()->json(['message' => 'No data found to merge!'], 404);
            }
         
            DB::connection($db)->beginTransaction();     
            $existingRecords = DB::connection($db)->table('schedule_exam_results')->where('plan_code', $moveCode)
                                                            ->where('exam_date', $examDate)->where('all_answer','!=', '-')->pluck('trans_id')->toArray();
         
            if(count($existingRecords) > 0){
                foreach ($scheduleExamResults as $value)
                {
                    if (!in_array($value->trans_id, $existingRecords)) {
                        $insertData[] = (array) $value;
                    }
                    if (count($insertData) >= $batchSize) {
                        $inStatus = DB::connection($db)->table('schedule_exam_results')->insert($insertData);
                        $insertData = [];
                    }
                }
            }
         
            // Insert remaining records
            if (!empty($insertData)) {
                DB::connection($db)->table('schedule_exam_results')->insert($insertData);
            }
         
            DB::connection($db)->commit(); // Commit Transaction
            if(count($insertData) == 0){
                return response()->json([ 'message' => 'Record is Already Inserted!', 'InsertedRecords' => count($insertData) ], 200);
            }
         
            return response()->json([ 'message' => 'Data merged successfully!', 'InsertedRecords' => count($insertData) ], 200);
        }
        catch (\Exception $e) {
            DB::connection($db)->rollBack(); // Rollback on failure
            return response()->json(['message' => 'Error merging data!', 'error' => $e->getMessage()], 500);
        }
    }

}