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
        // dd($request->exam_type);




        if($request->exam_type == "1"){
            // dd(1);
            $getExamDate = DB::connection("prod-asp-db")->table("plan_schedule_exams")->where('plan_code',$request->plan_code)->where('schedule_exam_code', $request->exam_code)->select('exam_date','plan_code')->first();
            
        }else if($request->exam_type =="2"){
            // dd(2);
            $getExamDate = DB::connection("prod-asp-db")->table("plan_online_exams")->where('plan_code',$request->plan_code)->where('online_exam_code', $request->exam_code)->select('exam_date','plan_code')->first();
        }/*else if($request->exam_type == "3"){
            $getExamDate = DB::connection("prod-asp-db")->table("model_exams")->where('mq_code', $request->exam_code)->select('mq_code')->first();
            // dd(3);
        }*/
      
   
           

        $examDate           = @$getExamDate->exam_date;
        $planCode           = $request->plan_code;
        $examCode           = $request->exam_code;
        // $modelExamCode      = @$getExamDate->mq_code;
// dd($examDate);
        if($request->status == 1 ){
            if($request->exam_type == 1 ){
            $results =  DB::connection($db)->table('admin_development.schedule_exam_results as a')
                    ->select(
                        'c.user_name',
                        'c.user_mobile',
                        'a.user_code',
                        'b.plan_code',
                        'b.time_taken as c_time_taken',
                        'a.time_taken',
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
                    // dd($results);
            }else if ($request->exam_type == 2 ){
                $results =  DB::connection($db)->table('admin_development.online_exam_results as a')
                            ->select(
                                'c.user_name',
                                'c.user_mobile',
                                'a.user_code',
                                'b.plan_code',
                                'b.time_taken as c_time_taken',
                                'a.time_taken',
                                'a.correct_answer',
                                'b.correct_answer as new_answer',
                                DB::raw('IF(a.correct_answer != b.correct_answer, "different", "same") as result'),
                                'a.wrong_answer',
                                'b.wrong_answer as new_wrong_ans',
                                DB::raw('IF(a.wrong_answer != b.wrong_answer, "different", "same") as correct_result'),
                                'a.not_answer',
                                'b.not_answer as res_notans',
                                DB::raw('IF(a.not_answer != b.not_answer, "different", "same") as not_ans_result'),
                            )
                            ->leftJoin('admin_development.exam_results as b', function($join) {
                            $join->on('b.user_code', '=', 'a.user_code')
                                 ->on('b.exam_code', '=', 'a.on_code');
                            })
                            ->leftJoin('admin_development.user_details as c', function($join) {
                                $join->on('c.user_code','=', 'a.user_code');
                            })
                            ->where('a.plan_code', $planCode)
                            ->where('a.on_code', $examCode)
                            ->whereNotNull('b.correct_answer')
                            ->having('result', 'different')
                            ->orHaving('correct_result', 'different')
                            ->orHaving('not_ans_result', 'different')
                            ->orderBy('result')
                            ->orderBy('correct_result')
                            ->orderBy('not_ans_result')
                            ->get();

            }else{
                 $results =  DB::connection($db)->table('admin_development.model_exam_results as a')
                            ->select(
                                'c.user_name',
                                'c.user_mobile',
                                'a.user_code',
                                'b.plan_code',
                                'b.time_taken as c_time_taken',
                                'a.time_taken',
                                'a.correct_answer',
                                'b.correct_answer as new_answer',
                                DB::raw('IF(a.correct_answer != b.correct_answer, "different", "same") as result'),
                                'a.wrong_answer',
                                'b.wrong_answer as new_wrong_ans',
                                DB::raw('IF(a.wrong_answer != b.wrong_answer, "different", "same") as correct_result'),
                                'a.not_answer',
                                'b.not_answer as res_notans',
                                DB::raw('IF(a.not_answer != b.not_answer, "different", "same") as not_ans_result'),
                            )
                            ->leftJoin('admin_development.exam_results as b', function($join) {
                            $join->on('b.user_code', '=', 'a.user_code')
                                 ->on('b.exam_code', '=', 'a.mq_code');
                            })
                            ->leftJoin('admin_development.user_details as c', function($join) {
                                $join->on('c.user_code','=', 'a.user_code');
                            })
                            ->where('a.plan_code', $planCode)
                            ->where('a.mq_code', $examCode)
                            ->whereNotNull('b.correct_answer')
                            ->having('result', 'different')
                            ->orHaving('correct_result', 'different')
                            ->orHaving('not_ans_result', 'different')
                            ->orderBy('result')
                            ->orderBy('correct_result')
                            ->orderBy('not_ans_result')
                            ->get();
            }
        }
        else if ($request->status == 2) { // handels null values
            if($request->exam_type == 1 ){ //exam type = 1 schedule exam result
            $query = "SELECT a.user_code, 
                         c.user_name,
                         c.user_mobile, 
                         b.time_taken as c_time_taken,
                         a.time_taken,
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
            }else if($request->exam_type == 2 ){ //exam type = 2 online exam result
                $query = "SELECT a.user_code, 
                         c.user_name,
                         c.user_mobile, 
                         b.time_taken as c_time_taken,
                         a.time_taken,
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
                      FROM admin_development.online_exam_results as a 
                      LEFT JOIN admin_development.exam_results as b ON b.user_code = a.user_code AND b.exam_code = a.on_code 
                      LEFT JOIN admin_development.user_details as c ON c.user_code = a.user_code 
                      WHERE a.on_code = '" . $examCode . "'
                      AND a.all_answer != '-'
                      AND b.correct_answer IS NULL
                      ORDER BY result ASC";
            }else if($request->exam_type == 3 ){ //exam type = 3 Model exam result
                     $query = "SELECT a.user_code, 
                         c.user_name,
                         c.user_mobile, 
                         b.time_taken as c_time_taken,
                         a.time_taken,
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
                      FROM admin_development.model_exam_results as a 
                      LEFT JOIN admin_development.exam_results as b ON b.user_code = a.user_code AND b.exam_code = a.mq_code 
                      LEFT JOIN admin_development.user_details as c ON c.user_code = a.user_code 
                      WHERE a.mq_code = '" . $examCode . "'
                      AND a.all_answer != '-'
                      AND b.correct_answer IS NULL
                      ORDER BY result ASC";
            }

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

        return view('aspirant.examresults.exam_result_compare.view_two',  ['role' => $ob, 'v' => '11', 'pageName' => $this->pageName, 'pageType' => $this->pageType, 'results'=> $results, 'examDate'=>@$examDate, 'planCode'=>$planCode,'examCode' =>$examCode,'examType'=>$request->exam_type,'status'=>$request->status]);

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
        if($request->exam_type == 1 ){
            $getExamDate = DB::connection("prod-asp-db")->table("plan_schedule_exams")->where('plan_code',$request->plan_code)->where('schedule_exam_code',$request->exam_code)->select('exam_date','plan_code')->first();
        }
        else{
            $getExamDate = DB::connection("prod-asp-db")->table("plan_online_exams")->where('plan_code',$request->plan_code)->where('online_exam_code',$request->exam_code)->select('exam_date','plan_code')->first();
        }


        $examDate           = $getExamDate->exam_date;
        $planCode           = $request->plan_code;
        $examCode           = $request->exam_code;
// dd($examCode);
                        if($request->status == 1){
                            if($request->exam_type == 1 ){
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
                            }else{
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
                                       admin_development.online_exam_results AS a
                                       LEFT JOIN admin_development.firebase_exam_results AS b 
                                           ON b.user_code = a.user_code AND b.exam_code = a.on_code
                                       LEFT JOIN admin_development.user_details AS c 
                                           ON c.user_code = a.user_code 
                                   WHERE 
                                       a.on_code = '".$examCode."'
                                       AND a.all_answer != '-'
                                       AND b.correct_answer IS NOT NULL
                                   ORDER BY 
                                       result ASC ,
                                       correct_result ASC,
                                       not_ans_result ASC";
                            }

                             $results = DB::connection("prod-asp-db")->select($query);
                        }
                        else if ($request->status == 2) {

                            if($request->exam_type == 1 ){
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
                            }else{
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
                                       admin_development.online_exam_results AS a
                                       LEFT JOIN admin_development.firebase_exam_results AS b 
                                           ON b.user_code = a.user_code AND b.exam_code = a.on_code
                                       LEFT JOIN admin_development.user_details AS c 
                                           ON c.user_code = a.user_code 
                                   WHERE 
                                       a.on_code = '".$examCode."'
                                       AND a.all_answer != '-'
                                       AND b.correct_answer IS NULL
                                   ORDER BY 
                                       result ASC ,
                                       correct_result ASC,
                                       not_ans_result ASC";
                            }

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

        return view('aspirant.examresults.firebase_result_compare.view_two',  ['role' => $ob, 'v' => '11', 'pageName' => $this->pageName, 'pageType' => $this->pageType, 'results'=> $results, 'examDate'=>$examDate, 'planCode'=>$planCode,'exam_code'=> $examCode]);

    }


    public function updateMark(Request $request)
    {
        $db = "prod-asp-db";
        $ob = GetCommon::getUserDetails($request);
        // dd($request->all());
        $correct_ans       = $request->correct_ans;
        $wrong_ans         = $request->wrong_ans;
        $not_ans           = $request->not_ans;
        $user_code         = $request->user_code;
        $time_taken        = $request->time_taken;
        // $plan_code         = $request->plan_code;
        $examCode          = $request->exam_code;


        $getExamDate = DB::connection("prod-asp-db")->table("schedule_exam_results")->where('user_code',$user_code)->where('sh_code',$examCode)->update(['correct_answer' => $correct_ans,'wrong_answer' => $wrong_ans,'not_answer' => $not_ans,'time_taken'=>$time_taken ]);


       // $getExamDate = DB::connection("prod-asp-db")->table("online_exam_results")->where('user_code',$user_code)->where('user_code',$examCode)->update(['correct_answer' => $correct_ans,'wrong_answer' => $wrong_ans,'not_answer' => $not_ans ]);
   

        return response()->json(["status" => true, "message" => 'Updated Successfully' ]);
    
// dd($examCode);


    }

     public function getAllSummary(Request $request)
    {

        // dd("123");
        $ob = GetCommon::getUserDetails($request);

        $planCode1 = $request->plan_code;
        $examCode1 = $request->exam_code;
        $userCode = $request->user_code;

        // $jsonData = $this->loadJsonData();

        $getFireBase = DB::connection("prod-asp-db")->table("user_details")->where('user_code',$userCode)->select('firebase_token','user_name')->first();
        $fireBase = $getFireBase->firebase_token;
        $userName = $getFireBase->user_name;
        $planCode = $planCode1;
        $examCode = $examCode1;
        $path     = resource_path() . '/certificates/nbmedia-d6c7b-5b217888db72.json';
        $token    = $this->getAccessToken($path);
        $dataNotfication = array (
                                    'title'               => "Vidhvaa", 
                                    'message'             => "All The Best For Upcoming Exams",
                                    'background_color'    => "#f8c471",
                                    'title_color'         => "#000000",
                                    'message_color'       => '#000000',
                                    'title_size'          => '18',
                                    'message_size'        => '16',
                                    "open_direct"         => "1",
                                    'flag'                => "exam_summary",
                                    'type'                => "",
                                    "plan_code"           => $planCode,
                                    "exam_code"           => $examCode,
                                    'action'              => 'okay',
                                    'show_action'         => '1',
                                    'for'                 => 'careermate',
                                    'notification_design_type' => '3');

       
           
        // dd($dataNotfication);
            $message = [ 'token' => $fireBase, 'data' => $dataNotfication ];
            $client = new \GuzzleHttp\Client;;
                $response = $client->post('https://fcm.googleapis.com/v1/projects/nbmedia-d6c7b/messages:send', [
                    'headers' => ['Authorization' => 'Bearer ' . $token, 'Content-Type' => 'application/json', ],
                    'json' => [ 'message' => $message, ],
                ]);

           $message=$userName ."--".$response->getBody()->getContents()."\n";


       return response()->json(["status" => true, "message" => 'Sent Successfully' ]);

        // echo "completed..";

    }

    public function getAccessToken($serviceAccountPath) {
       $client = new Client();
       $client->setAuthConfig($serviceAccountPath);
       $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
       $client->useApplicationDefaultCredentials();
       $token = $client->fetchAccessTokenWithAssertion();
       return $token['access_token'];
    }


}