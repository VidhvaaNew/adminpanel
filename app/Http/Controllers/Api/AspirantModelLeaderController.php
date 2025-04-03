<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use DB;

class AspirantModelLeaderController extends Controller
{

    /**
     * Title  : Current Affairs Free Demo Exam Leader board Process
     * Detail :Move Model Exam Results to Leader Board Toppers and Leader Board Details
     * */

    public function moveResult(Request $request)
    {
        $db          = "mysql";
        $planCode    = "";
        $examCode    = "";
        $currentDate = date('Y-m-d');
        $batchSize   = 20; // Define batch size
        $totStatus   = 0;
        $rank        = 1;
        
        $leaderboardTopData = [];
        $leaderboardRemData = [];

        try {

            $examCodes = DB::connection($db)->table('model_exams')->select('mq_code','plan_code')->where('mq_date', $currentDate)->first(); // current exam date
            if(empty($examCodes)){
                return response()->json(['Status'=> false, 'Message'=> 'Sorry please check exam date']);
            }

            $planCode = $examCodes->plan_code;
            $examCode = $examCodes->mq_code;
         
            $modelExamResults    = DB::connection($db)->select("SELECT
                                                                    a.user_code,
                                                                    a.user_name,
                                                                    b.plan_code,
                                                                    b.mq_code as exam_code,
                                                                    @exd := '".$currentDate."' as exam_date,
                                                                    b.ln_code as language_code,
                                                                    b.correct_answer as user_mark,
                                                                    IF(c.user_rank is not null, c.user_rank, '') as old_rank,
                                                                    b.time_taken,
                                                                    a.user_photo_url,
                                                                    a.created_at
                                                                FROM
                                                                    admin_development.model_exam_results AS b
                                                                LEFT JOIN
                                                                    admin_development.user_details AS a ON a.user_code = b.user_code
                                                                LEFT JOIN
                                                                    admin_development.leader_board_toppers as c ON c.plan_code = b.plan_code AND c.user_code = b.user_code
                                                                    AND c.exam_code != '".$examCode."'
                                                                WHERE b.mq_code = '".$examCode."' and b.plan_code ='".$planCode."'
                                                                    ORDER BY cast(b.correct_answer as unsigned) DESC , cast(b.time_taken as unsigned) ASC");
             
            if (count($modelExamResults) == 0) {
                return response()->json(['message' => 'No data found to merge!'], 404);
            }
         
            DB::connection($db)->beginTransaction();     
           
            foreach ($modelExamResults as $result) {
                if($rank <= 10){
                    if($result->old_rank == ""){
                        array_push($leaderboardTopData, [
                            'user_code'      => $result->user_code,
                            'user_name'      => $result->user_name,
                            'plan_code'      => $result->plan_code,
                            'exam_code'      => $result->exam_code,
                            'exam_date'      => $result->exam_date,
                            'language_code'  => $result->language_code,
                            'user_mark'      => $result->user_mark,
                            'user_rank'      => $rank,
                            'time_taken'     => $result->time_taken,
                            'user_photo_url' => $result->user_photo_url,
                            'created_at'     => now(),
                            'updated_at'     => now(),
                        ]);
                        $rank++;
                    }
                }
                else
                {
                    array_push($leaderboardRemData, [
                            'user_code'      => $result->user_code,
                            'user_name'      => $result->user_name,
                            'plan_code'      => $result->plan_code,
                            'exam_code'      => $result->exam_code,
                            'exam_date'      => $result->exam_date,
                            'language_code'  => $result->language_code,
                            'user_mark'      => $result->user_mark,
                            'user_rank'      => $rank,
                            'time_taken'     => $result->time_taken,
                            'user_photo_url' => $result->user_photo_url,
                            'created_at'     => now(),
                            'updated_at'     => now(),
                        ]);
                        $rank++;
                }

                if($rank == 11){
                    $totStatus1 = DB::connection($db)->table('leader_board_toppers')->insert($leaderboardTopData);
                    $totStatus  = floatval($totStatus) + floatval($totStatus1);
                }

                if(count($leaderboardRemData) >= $batchSize){
                    $totStatus1 = DB::connection($db)->table('leader_board_details')->insert($leaderboardRemData);
                    $totStatus  = floatval($totStatus) + floatval($totStatus1);
                    $leaderboardRemData = [];
                }
            }

            // Insert remaining records
            if (!empty($leaderboardRemData)) {
                $totStatus1 = DB::connection($db)->table('leader_board_details')->insert($leaderboardRemData);
                $totStatus  = floatval($totStatus) + floatval($totStatus1);
                $leaderboardRemData = [];
            }

          
            DB::connection($db)->commit(); // Commit Transaction
            if($totStatus == 0){
                return response()->json([ 'message' => 'Record is Already Inserted!', 'InsertedRecords' => $totStatus ], 200);
            }
         
            return response()->json([ 'message' => 'Data merged successfully!', 'InsertedRecords' => $totStatus ], 200);
        }
        catch (\Exception $e) {
            DB::connection($db)->rollBack(); // Rollback on failure
            return response()->json(['message' => 'Error merging data!', 'error' => $e->getMessage()], 500);
        }
    }

}