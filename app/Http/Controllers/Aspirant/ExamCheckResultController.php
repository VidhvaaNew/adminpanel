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

use Kreait\Firebase;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;
use Kreait\Firebase\Database;


class ExamCheckResultController extends Controller
{   
    public $version = '9';
    public $pageName = "Find User";
    public $pageType = "Find User";
   
    public function __construct(){
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function checkPlan(Request $request)
    {


        $ob = GetCommon::getUserDetails($request);
        $db = "prod-asp-db";
        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

        return view('aspirant.examresults.exam_result_compare.view_one',['role' => $ob, 'v' => '11', 'pageName' => 'Exam Results', 'category' => $examCategory, 'subCategory' =>$subCategory]);


    }

    public function compareExamResult(Request $request)
    {
        $db = "prod-asp-db";
        $ob = GetCommon::getUserDetails($request);
        $getExamDate = DB::connection("prod-asp-db")->table("plan_schedule_exams")->where('plan_code',$request->plan_code)->where('schedule_exam_code',$request->exam_code)->select('exam_date','plan_code')->first();


        $examDate           = $getExamDate->exam_date;
        $planCode           = $request->plan_code;
        $examCode           = $request->exam_code;


        if($request->status == 1){
            $results =  DB::connection($db)->table('admin_development.schedule_exam_results as a')
                    ->select(
                        'c.user_name',
                        'c.user_mobile',
                        'a.user_code',
                        'a.correct_answer',
                        'b.correct_answer as new_answer',
                        DB::raw('IF(a.correct_answer != b.correct_answer, "different", "same") as result'),
                        'a.wrong_answer',
                        'b.wrong_answer as new_wrong_ans',
                        DB::raw('IF(a.wrong_answer != b.wrong_answer, "different", "same") as correct_result'),
                        'a.not_answer',
                        'b.not_answer as res_notans',
                        DB::raw('IF(a.not_answer != b.not_answer, "different", "same") as not_ans_result'),

                        'a.time_taken',
                        'b.time_taken as orginal_time_taken',
                        DB::raw('IF(a.not_answer != b.not_answer, "different", "same") as exact_time_taken')

                    )
                    ->leftJoin('admin_development.exam_results as b', function($join) {
                    $join->on('b.user_code', '=', 'a.user_code')
                         ->on('b.exam_code', '=', 'a.sh_code');
                    })
                    ->leftJoin('admin_development.user_details as c', function($join) {
                        $join->on('c.user_code','=', 'a.user_code');
                    })
                    ->where('a.plan_code', $planCode)
                    ->where('a.sh_code', $examCode)
                    ->whereNotNull('b.correct_answer')
                    ->having('result', 'different')
                    ->orHaving('correct_result', 'different')
                    ->orHaving('not_ans_result', 'different')
                    ->orderBy('result')
                    ->orderBy('correct_result')
                    ->orderBy('not_ans_result')
                    ->get();
        }
        else if ($request->status == 2) {
            $query = "SELECT a.user_code, 
                         c.user_name,
                         c.user_mobile, 
                         a.correct_answer, 
                         b.correct_answer as new_answer, 
                         a.wrong_answer,
                         b.wrong_answer as new_wrong_ans, 
                         a.not_answer,
                         b.not_answer as res_notans, 
                         b.time_taken, 
                         IF(a.correct_answer != b.correct_answer, 'DIFF', 'SAME') AS result,
                         IF(a.wrong_answer != b.wrong_answer, 'DIFF', 'SAME') AS correct_result,
                         IF(a.not_answer != b.not_answer, 'DIFF', 'SAME') AS not_ans_result
                      FROM admin_development.schedule_exam_results as a 
                      LEFT JOIN admin_development.exam_results as b ON b.user_code = a.user_code AND b.exam_code = a.sh_code 
                      LEFT JOIN admin_development.user_details as c ON c.user_code = a.user_code 
                      WHERE a.sh_code = '" . $examCode . "'
                      AND a.all_answer != '-'
                      AND b.correct_answer IS NULL
                      ORDER BY result ASC";

            $results = DB::connection("prod-asp-db")->select($query);
            // dd($results);
        }

                /*foreach ($results as $result) {
                         DB::connection($db)->table('admin_development.schedule_exam_results')
                             ->where('user_code', $result->user_code)
                             ->where('sh_code',  $getShCode->schedule_exam_code)  // You can modify this if needed
                             ->update([
                                 'correct_answer' => $result->new_answer,
                                 'wrong_answer'   => $result->new_wrong_ans,
                                 'not_answer'     => $result->res_notans,
                                 'time_taken'     => $result->orginal_time_taken
                     ]);
                    }*/

        return view('aspirant.examresults.exam_result_compare.view_two',  ['role' => $ob, 'v' => '11', 'pageName' => $this->pageName, 'pageType' => $this->pageType, 'results'=> $results, 'examDate'=>$examDate, 'planCode'=>$planCode]);

    }


    public function checkPlanFb(Request $request)
    {


        $ob = GetCommon::getUserDetails($request);
        $db = "prod-asp-db";
        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

        return view('aspirant.examresults.firebase_result_compare.view_one',['role' => $ob, 'v' => '11', 'pageName' => 'Exam Results', 'category' => $examCategory, 'subCategory' =>$subCategory]);


    }

    public function compareExamResult1(Request $request)
    {
        //To compare schedule with FB result
        $db = "prod-asp-db";
        $ob = GetCommon::getUserDetails($request);
        $getExamDate = DB::connection("prod-asp-db")->table("plan_schedule_exams")->where('plan_code',$request->plan_code)->where('schedule_exam_code',$request->exam_code)->select('exam_date','plan_code')->first();


        $examDate           = $getExamDate->exam_date;
        $planCode           = $request->plan_code;
        $examCode           = $request->exam_code;

                        if($request->status == 1){
                              $query = "SELECT 
                                       a.user_code, 
                                       c.user_name,
                                       c.user_mobile, 
                                       a.correct_answer, 
                                       b.correct_answer AS new_answer,
                                       a.wrong_answer,
                                       b.wrong_answer AS new_wrong_ans, 
                                       a.not_answer,
                                       b.not_answer AS res_notans, 
                                       b.time_taken, 
                                       IF(a.correct_answer != b.correct_answer, 'DIFF', 'SAME') AS result,
                                       IF(a.wrong_answer != b.wrong_answer, 'DIFF', 'SAME') AS correct_result,
                                       IF(a.not_answer != b.not_answer, 'DIFF', 'SAME') AS not_ans_result
                                   FROM 
                                       admin_development.schedule_exam_results AS a
                                       LEFT JOIN admin_development.firebase_exam_results AS b 
                                           ON b.user_code = a.user_code AND b.exam_code = a.sh_code
                                       LEFT JOIN admin_development.user_details AS c 
                                           ON c.user_code = a.user_code 
                                   WHERE 
                                       a.sh_code = '".$examCode."'
                                       AND a.all_answer != '-'
                                       AND b.correct_answer IS NOT NULL
                                   ORDER BY 
                                       result ASC ,
                                       correct_result ASC,
                                       not_ans_result ASC";


                             $results = DB::connection("prod-asp-db")->select($query);
                        }
                        else if ($request->status == 2) {

                                $query = "SELECT 
                                       a.user_code, 
                                       c.user_name,
                                       c.user_mobile, 
                                       a.correct_answer, 
                                       b.correct_answer AS new_answer,
                                       a.wrong_answer,
                                       b.wrong_answer AS new_wrong_ans, 
                                       a.not_answer,
                                       b.not_answer AS res_notans, 
                                       b.time_taken, 
                                       IF(a.correct_answer != b.correct_answer, 'DIFF', 'SAME') AS result,
                                       IF(a.wrong_answer != b.wrong_answer, 'DIFF', 'SAME') AS correct_result,
                                       IF(a.not_answer != b.not_answer, 'DIFF', 'SAME') AS not_ans_result
                                   FROM 
                                       admin_development.schedule_exam_results AS a
                                       LEFT JOIN admin_development.firebase_exam_results AS b 
                                           ON b.user_code = a.user_code AND b.exam_code = a.sh_code
                                       LEFT JOIN admin_development.user_details AS c 
                                           ON c.user_code = a.user_code 
                                   WHERE 
                                       a.sh_code = '".$examCode."'
                                       AND a.all_answer != '-'
                                       AND b.correct_answer IS NULL
                                   ORDER BY 
                                       result ASC ,
                                       correct_result ASC,
                                       not_ans_result ASC";


                             $results = DB::connection("prod-asp-db")->select($query);
                        }
      

                /*foreach ($results as $result) {
                         DB::connection($db)->table('admin_development.schedule_exam_results')
                             ->where('user_code', $result->user_code)
                             ->where('sh_code',  $getShCode->schedule_exam_code)  // You can modify this if needed
                             ->update([
                                 'correct_answer' => $result->new_answer,
                                 'wrong_answer'   => $result->new_wrong_ans,
                                 'not_answer'     => $result->res_notans,
                                 'time_taken'     => $result->orginal_time_taken
                     ]);
                    }*/

        return view('aspirant.examresults.firebase_result_compare.view_two',  ['role' => $ob, 'v' => '11', 'pageName' => $this->pageName, 'pageType' => $this->pageType, 'results'=> $results, 'examDate'=>$examDate, 'planCode'=>$planCode]);

    }
}