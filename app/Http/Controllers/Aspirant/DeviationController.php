<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class DeviationController extends Controller
{
	public $version = '9';
    public $pageName = "Answer Difference";
    public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

        return view('aspirant.plan.result.deviation_one',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode    = trim($request->plan_code);
        $examId      = trim($request->exam_date);
        $planName    = "";
        $examType    = "online";
        $examCode    = "";
        $examDate    = "";
        $examName    = "";
        $examResults = array();

        $planDetail = DB::connection($ob->db)->table('plan_details')->where('plan_code', $planCode)->first();
        if(empty($planDetail)){
            return "No Plans Found....";
        }

        $planName = $planDetail->plan_name;
        if($planDetail->online_exam_status == "1") {
            $examType = "online";
        }
        else if($planDetail->schedule_exam_status == "1") {
            $examType = "schedule";
        }
        else if($planDetail->daily_exam_status == "1") {
            $examType = "daily";
        }
        else if($planDetail->daily_exam_status == "1") {
            $examType = "daily";
        }
        else if($planDetail->model_exam_status == "1") {
            $examType = "model";
        }

        switch ($examType) {
            case 'model':
                $examCodes = DB::connection($ob->db)->table('plan_model_exams')->where('plan_code', $planCode)->where('id', $examId)->first();
                if(!empty($examCodes)){
                    $examCode = $examCodes->model_exam_code;
                    $examDate = $examCodes->exam_date;
                    $examName = $examCodes->exam_name;

                    $examResults = DB::connection($ob->db)->select("SELECT 
                                                        a.user_code,
                                                        a.user_name,
                                                        a.user_mobile,
                                                        b.ln_code as language_code,
                                                        b.correct_answer as user_mark,
                                                        IF(c.correct_answer is not null, c.correct_answer, '') as original_mark,
                                                        IF(c.correct_answer != b.correct_answer, 'NOT', '') as result,
                                                        ROW_NUMBER() OVER (ORDER BY b.correct_answer DESC, b.time_taken ASC) as user_rank,
                                                        b.time_taken,
                                                        a.created_at
                                                    FROM
                                                        admin_development.model_exam_results AS b
                                                            LEFT JOIN
                                                        admin_development.user_details AS a ON a.user_code = b.user_code
                                                            LEFT JOIN 
                                                        admin_development.exam_results as  c ON c.plan_code = b.plan_code and c.exam_code = b.mq_code and c.user_code = b.user_code
                                                            
                                                    WHERE
                                                        b.mq_code = '".$examCode."' and b.plan_code ='".$planCode."'
                                                    ORDER BY b.correct_answer DESC , b.time_taken ASC ");

                }
                break;
            case 'schedule':
                $examCodes = DB::connection($ob->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->where('id', $examId)->first();
                if(!empty($examCodes)){
                    $examCode = $examCodes->schedule_exam_code;
                    $examDate = $examCodes->exam_date;
                    $examName = $examCodes->exam_name;

                    $examResults = DB::connection($ob->db)->select("SELECT 
                                                        a.user_code,
                                                        a.user_name,
                                                        a.user_mobile,
                                                        b.ln_code as language_code,
                                                        b.correct_answer as user_mark,
                                                        IF(c.correct_answer is not null, c.correct_answer, '') as original_mark,
                                                        IF(c.correct_answer != b.correct_answer, 'NOT', '') as result,
                                                        ROW_NUMBER() OVER (ORDER BY b.correct_answer DESC, b.time_taken ASC) as user_rank,
                                                        b.time_taken,
                                                        a.created_at
                                                    FROM
                                                        admin_development.schedule_exam_plan_results AS b
                                                            LEFT JOIN
                                                        admin_development.user_details AS a ON a.user_code = b.user_code
                                                            LEFT JOIN 
                                                        admin_development.exam_results as  c ON c.plan_code = b.plan_code and c.exam_code = b.sh_code and c.user_code = b.user_code
                                                            
                                                    WHERE
                                                        b.sh_code = '".$examCode."' and b.plan_code ='".$planCode."' 
                                                    ORDER BY b.correct_answer DESC , b.time_taken ASC ");
                }
                break;
            case 'online':
                $examCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->where('id', $examId)->first();
                if(!empty($examCodes)){
                    $examCode = $examCodes->online_exam_code;
                    $examDate = $examCodes->exam_date;
                    $examName = $examCodes->exam_name;
                }
                break;
            case 'daily':
                $examCodes = DB::connection($ob->db)->table('plan_daily_tasks')->where('plan_code', $planCode)->where('id', $examId)->first();
                if(!empty($examCodes)){
                    $examCode = $examCodes->daily_exam_code;
                    $examDate = $examCodes->exam_date;
                    $examName = $examCodes->exam_name;
                }
                break;
            
            default:
                // code...
                break;
        }

        if(empty($examResults)) {
            return "No Results Found...";
        }

        return view('aspirant.plan.result.deviation_two',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'examType' => $examType,
                                                                'planCode' => $planCode, 'planName' =>$planName, 'examCode' => $examCode, 'examName' => $examName,
                                                                'examDate' => $examDate,
                                                                'examResults' => $examResults]);
    }

    public function changeMarks(Request $request, $planCode, $examCode, $userCode, $examType)
    {
        $ob = GetCommon::getUserDetails($request);

        $userCode = base64_decode($userCode);
        $planCode = base64_decode($planCode);
        $examCode = base64_decode($examCode);
        $examType = base64_decode($examType);

        switch ($examType) {
            case 'model':
                $examResult = DB::connection($ob->db)->table('model_exam_results')->where('plan_code', $planCode)->where('mq_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();

                $orgResult  = DB::connection($ob->db)->table('exam_results')->where('plan_code', $planCode)->where('exam_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();
                if(!empty($examResult) && !empty($orgResult)){
                   
                   return view('aspirant.plan.result.deviation_three',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'examType' => $examType,
                                                                'planCode' => $planCode, 'examCode' => $examCode, 'userCode' => $userCode,
                                                                'examResult' => $examResult, 'orgResult' => $orgResult]);

                }
                break;
            case 'schedule':
                $examResult = DB::connection($ob->db)->table('schedule_exam_plan_results')->where('plan_code', $planCode)->where('sh_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();

                $orgResult  = DB::connection($ob->db)->table('exam_results')->where('plan_code', $planCode)->where('exam_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();
                if(!empty($examResult) && !empty($orgResult)){
                   
                   return view('aspirant.plan.result.deviation_three',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'examType' => $examType,
                                                                'planCode' => $planCode, 'examCode' => $examCode, 'userCode' => $userCode,
                                                                'examResult' => $examResult, 'orgResult' => $orgResult]);

                }
                break;
            case 'online':
                $examResult = DB::connection($ob->db)->table('online_exam_results')->where('plan_code', $planCode)->where('on_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();

                $orgResult  = DB::connection($ob->db)->table('exam_results')->where('plan_code', $planCode)->where('exam_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();
                if(!empty($examResult) && !empty($orgResult)){
                   
                   return view('aspirant.plan.result.deviation_three',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'examType' => $examType,
                                                                'planCode' => $planCode, 'examCode' => $examCode, 'userCode' => $userCode,
                                                                'examResult' => $examResult, 'orgResult' => $orgResult]);

                }
                break;
            case 'daily':
                $examResult = DB::connection($ob->db)->table('daily_task_results')->where('plan_code', $planCode)->where('dy_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();

                $orgResult  = DB::connection($ob->db)->table('exam_results')->where('plan_code', $planCode)->where('exam_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();
                if(!empty($examResult) && !empty($orgResult)){
                   
                   return view('aspirant.plan.result.deviation_three',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'examType' => $examType,
                                                                'planCode' => $planCode, 'examCode' => $examCode, 'userCode' => $userCode,
                                                                'examResult' => $examResult, 'orgResult' => $orgResult]);

                }
                break;
            
            default:
                return "No Results Found...";
                break;
        }

        return "No Results Found...";
    }


    public function finalChange(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $userPwd = $request->userPwd;

        if($userPwd != "2124"){
             return response()->json(['Status' => false, 'Message' => 'Invalid Password'], 200);
        }

        $userCode = base64_decode($request->userCode);
        $planCode = base64_decode($request->planCode);
        $examCode = base64_decode($request->examCode);
        $examType = base64_decode($request->examType);
        $dateTime = date('Y-m-d H:i:s');

        //return response()->json(['Status' => true, 'Message' => 'success', 'Data' => $userCode."--".$planCode."--".$examCode."--".$examType], 200);

        switch ($examType) {
            case 'model':
                $examResult = DB::connection($ob->db)->table('model_exam_results')->where('plan_code', $planCode)->where('mq_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();

                $orgResult  = DB::connection($ob->db)->table('exam_results')->where('plan_code', $planCode)->where('exam_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();
                if(!empty($examResult) && !empty($orgResult)){

                    $logData = $planCode."-".$examCode."-".$examResult->correct_answer."-".$examResult->time_taken."-".$orgResult->correct_answer;

                    $insertStatus = DB::connection($ob->db)->table('log_details')->insert(['user_code' => $userCode, 'log_type' => 'CHANGE_MARK_MODEL',
                                                                                            'log_data' => $logData, 'created_at' => $dateTime, 'updated_at' => $dateTime  ]);
                   
                    $updateStatus = DB::connection($ob->db)->table('model_exam_results')->where('plan_code', $planCode)->where('mq_code', $examCode)
                                                                                        ->where('user_code', $userCode)
                                                                                        ->update(['correct_answer' => $orgResult->correct_answer,
                                                                                                    'time_taken' => $orgResult->time_taken, 'updated_at' => $dateTime ]);

                    if($updateStatus) {
                        return response()->json(['Status' => true, 'Message' => 'success'], 200);
                    }

                     return response()->json(['Status' => false, 'Message' => 'Failure'], 200);

                }
                break;
            case 'schedule':
                $examResult = DB::connection($ob->db)->table('schedule_exam_plan_results')->where('plan_code', $planCode)->where('sh_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();

                $orgResult  = DB::connection($ob->db)->table('exam_results')->where('plan_code', $planCode)->where('exam_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();
                if(!empty($examResult) && !empty($orgResult)){
                   
                    $logData = $planCode."-".$examCode."-".$examResult->correct_answer."-".$examResult->time_taken."-".$orgResult->correct_answer;

                    $insertStatus = DB::connection($ob->db)->table('log_details')->insert(['user_code' => $userCode, 'log_type' => 'CHANGE_MARK_SCHEDULE',
                                                                                            'log_data' => $logData, 'created_at' => $dateTime, 'updated_at' => $dateTime  ]);
                   
                    $updateStatus = DB::connection($ob->db)->table('schedule_exam_plan_results')->where('plan_code', $planCode)->where('sh_code', $examCode)
                                                                                        ->where('user_code', $userCode)
                                                                                        ->update(['correct_answer' => $orgResult->correct_answer,
                                                                                                    'time_taken' => $orgResult->time_taken, 'updated_at' => $dateTime ]);

                    if($updateStatus) {
                        return response()->json(['Status' => true, 'Message' => 'success'], 200);
                    }

                     return response()->json(['Status' => false, 'Message' => 'Failure'], 200);

                }
                break;
            case 'online':
                $examResult = DB::connection($ob->db)->table('online_exam_results')->where('plan_code', $planCode)->where('on_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();

                $orgResult  = DB::connection($ob->db)->table('exam_results')->where('plan_code', $planCode)->where('exam_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();
                if(!empty($examResult) && !empty($orgResult)){
                   
                    $logData = $planCode."-".$examCode."-".$examResult->correct_answer."-".$examResult->time_taken."-".$orgResult->correct_answer;

                    $insertStatus = DB::connection($ob->db)->table('log_details')->insert(['user_code' => $userCode, 'log_type' => 'CHANGE_MARK_ONLINE',
                                                                                            'log_data' => $logData, 'created_at' => $dateTime, 'updated_at' => $dateTime  ]);
                   
                    $updateStatus = DB::connection($ob->db)->table('online_exam_results')->where('plan_code', $planCode)->where('on_code', $examCode)
                                                                                        ->where('user_code', $userCode)
                                                                                        ->update(['correct_answer' => $orgResult->correct_answer,
                                                                                                    'time_taken' => $orgResult->time_taken, 'updated_at' => $dateTime ]);

                    if($updateStatus) {
                        return response()->json(['Status' => true, 'Message' => 'success'], 200);
                    }

                     return response()->json(['Status' => false, 'Message' => 'Failure'], 200);

                }
                break;
            case 'daily':
                $examResult = DB::connection($ob->db)->table('daily_task_results')->where('plan_code', $planCode)->where('dy_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();

                $orgResult  = DB::connection($ob->db)->table('exam_results')->where('plan_code', $planCode)->where('exam_code', $examCode)
                                                                                ->where('user_code', $userCode)->first();
                if(!empty($examResult) && !empty($orgResult)){
                   
                  $logData = $planCode."-".$examCode."-".$examResult->correct_answer."-".$examResult->time_taken."-".$orgResult->correct_answer;

                    $insertStatus = DB::connection($ob->db)->table('log_details')->insert(['user_code' => $userCode, 'log_type' => 'CHANGE_MARK_ONLINE',
                                                                                            'log_data' => $logData, 'created_at' => $dateTime, 'updated_at' => $dateTime  ]);
                   
                    $updateStatus = DB::connection($ob->db)->table('daily_task_results')->where('plan_code', $planCode)->where('dy_code', $examCode)
                                                                                        ->where('user_code', $userCode)
                                                                                        ->update(['correct_answer' => $orgResult->correct_answer,
                                                                                                    'time_taken' => $orgResult->time_taken, 'updated_at' => $dateTime ]);

                    if($updateStatus) {
                        return response()->json(['Status' => true, 'Message' => 'success'], 200);
                    }

                     return response()->json(['Status' => false, 'Message' => 'Failure'], 200);

                }
                break;
            
            default:
                return "No Results Found...";
                break;
        }

        return "No Results Found...";
    }


     public function reArrange(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = "PLA202503D116";
        $examCode = "ACA64FE";

        $examResult = DB::connection($ob->db)->table('online_exam_results')->where('plan_code', $planCode)->where('on_code', $examCode)->get();
        $examResult1 = json_decode(json_encode($examResult), true);
        $userCodes = array_column($examResult1, 'user_code');

        $userDetails = DB::connection($ob->db)->table('user_details')->select('user_code', 'user_name', 'user_mobile', 'user_district', 'created_at')
                                                                                    ->whereIn('user_code', $userCodes)->get();
        $userDetails = json_decode(json_encode($userDetails), true);

        $leaderToppers = DB::connection($ob->db)->table('leader_board_toppers')->where('plan_code', $planCode)->where('exam_code', $examCode)->get();
        $leaderDetails = DB::connection($ob->db)->table('leader_board_details')->where('plan_code', $planCode)->where('exam_code', $examCode)->get();

        $leaderToppers = json_decode(json_encode($leaderToppers), true);
        $leaderDetails = json_decode(json_encode($leaderDetails), true);
        $leaderBoard   = array_merge($leaderToppers, $leaderDetails);

        $str = "<!doctype html><html lang='en'><head>
        <meta charset='utf-8'><meta name='viewport' content='width=device-width, initial-scale=1'>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin='anonymous'>
        <title>Vidhvaa</title>
        </head><body>";
        $str .= "<div class='container-fluid'><h1>Exam RESULTS</h1><br><div class='row'><div class='col-12 col-xs-12 col-sm-12 col-md-12 col-lg-12'><div class='table-responsive'>";
        $str .= "<table class='table table-striped'>";
        $i = 1;
        $data = array();
        foreach($examResult as $result)
        {
            $userCode = $result->user_code;
            $corrAns  = $result->correct_answer;
            $timeTak  = $result->time_taken;
            $allAns   = $result->all_answer;
            $lnCode   = $result->ln_code;
            $changes  = false;
            $uM  = 0;

           

            if($lnCode == "LN02")
            {
                $allAnswer = json_decode($allAns);
                $one = 0;
                $uT  = 0;
              

                if(!is_scalar($allAnswer))
                {
                    foreach($allAnswer as $all){         
                    
                    if($all->qC == "OL28069"){
                           if($all->uA != "2"){
                                $one = 1;
                           }
                           $uT  = $all->uT;
                           $uM  = $all->uA;
                           break;
                        }
                    }

                    if($one == 1){
                        $changes  = true;
                        $corrAns = floatval($corrAns) + 1;
                        $timeTak = floatval($timeTak) + floatval($uT);
                    }
                }

                

                
            }

            array_push($data, ['code' => $userCode, 'lncode' => $lnCode, 'cAns' =>$corrAns, 'timeT' =>  $timeTak,  'uCh' => $changes, 'uMr' =>$uM ]);
           

        }

        usort($data, array( $this, 'order_by_score_endgame' ));
        $i = 1;
        foreach($data as $d){

            $str .= "<tr>";
            $str .= "<td>" . ($i++) ."</td>";
            $str .= "<td>" . $d['code'] ."</td>";
            $crDate = "";
            $object = array_column($userDetails, null, 'user_code')[$d['code']] ?? false;
            if($object != false){
                $str .= "<td>" . $object['user_name'] ."</td>";
                $str .= "<td>" . $object['user_mobile'] ."</td>";
                $str .= "<td>" . $object['user_district'] ."</td>";
                $str .= "<td>" . $object['created_at'] ."</td>";
                $crDate = $object['created_at'];
            }

            $fTime = "";
            if($d['timeT'] != "0" && $d['timeT'] != "") {
                $fTime = floatval($d['timeT']) / 1000 ;
            }

            $oldRank = "";
            $oldTime = "";
            $object1 = array_column($leaderBoard, null, 'user_code')[$d['code']] ?? false;
            if($object1 != false){
                $oldRank = $object1['user_rank'];
                $oldTime = $object1['time_taken'];
            }

            if($oldTime != "0" && $oldTime != "") {
                $oldTime = floatval($oldTime) / 1000 ;
            }

            $newUser = "";
            $oldData = "2025-03-11 00:00:00";
            if(strtotime($crDate) >=  strtotime($oldData) ){
                $newUser = "YES";
            }
             
            $lnName = ($d['lncode'] == "LN01")? "TAMIL" : "ENGLISH";
            $change = ($d['uCh'])? "YES -" . trim($d['uMr'])  : "";
            $str .= "<td>" . $lnName ."</td>";
            $str .= "<td>" . $d['cAns'] ."</td>";
            $str .= "<td>" . $fTime ."</td>";
            $str .= "<td>" . $change ."</td>";
            $str .= "<td>" . $oldRank ."</td>";
            $str .= "<td>" . $oldTime ."</td>";
            $str .= "<td>" . $newUser ."</td>";
            $str .= "</tr>";
            
        }

        $str .= "</table></div></div></div></body></html>";


        echo $str;
        
        

    }

    public function order_by_score_endgame($a, $b) {
        if ($a['cAns'] == $b['cAns']) {
            // score is the same, sort by endgame
            if ($a['timeT'] > $b['timeT']) {
                return 1;
            }
        }

        // sort the higher score first:
        return $a['cAns'] < $b['cAns'] ? 1 : -1;
    }
}