<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class LeaderBoardController extends Controller
{
	public function __construct() {
        $this->middleware('validAspirant');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
        
        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

    	return view('aspirant.leader_board.view_one',  ['role' => $ob, 'v' => '11', 'pageName' => 'Leader Board Move', 'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function moveData(Request $request)
    {

    	$ob = GetCommon::getUserDetails($request);

        $catCode    = trim($request->cat_code);
        $subCatCode = trim($request->ex_code);
        $planCode   = trim($request->plan_code);
        $examId     = trim($request->exam_date);
        $examType   = trim($request->exam_type);

        if($examType == "1") {
            $examDetail = DB::connection($ob->db)->table('plan_online_exams')->select('online_exam_code', 'exam_date')
                                                                        ->where('plan_code', $planCode)->where('id', $examId)->first();

            if(empty($examDetail)){
               return redirect()->back()->with('warning', "No Exam code is found...");
            }

            $examCode = $examDetail->online_exam_code;
            $examDate = $examDetail->exam_date;

            $lbCount = DB::connection($ob->db)->table('leader_board_toppers')->->where('plan_code', $planCode)->where('exam_code', $examCode)->count();
            if($lbCount > 0){
                 return redirect()->back()->with('warning', "Already Moved to Leader Board Toppers...");
            }

            $lbdCount = DB::connection($ob->db)->table('leader_board_details')->->where('plan_code', $planCode)->where('exam_code', $examCode)->count();
            if($lbdCount > 0){
                 return redirect()->back()->with('warning', "Already Moved to Leader Board Details...");
            }

            $examResults = DB::connection($ob->db)->select("SELECT  user_code, ln_code, correct_answer, time_taken  FROM
                                                                    admin_development.online_exam_results WHERE on_code = '".$examCode."' AND plan_code = '".$planCode."' 
                                                                    ORDER BY correct_answer DESC , time_taken ASC;");

            $examResults1 = json_decode(json_encode($examResults), true);
            $userCodes    = array_column($examResults1, 'user_code');
            $userDetails1  = DB::connection($ob->db)->table('user_details')->select('user_code', 'user_name', 'user_photo_url')->whereIn('user_code', $userCodes)->get();
            $userDetails  = json_decode(json_encode($userDetails1), true);

            $i =1;
            $lbToppers = array();
            $lbDetails = array();
            foreach($examResults as $result)
            {
                $userCode = $result->user_code;
                $userName = "";
                $prPhoto  = "";
                $object = array_column($userDetails, null, 'user_code')[$userCode] ?? false;
                if($object != false){
                    $userName = $object['user_name'];
                    $prPhoto  = $object['user_photo_url'];
                }

                $tempData = ['user_code' => $userCode, 'user_name' => $userName, 'plan_code' => $planCode, 'exam_code' => $examCode,
                                            'exam_date' => $examDate, 'language_code' => $result->ln_code, 'user_mark' => $result->correct_answer,
                                            'user_rank' => $i, 'time_taken' => $result->time_taken, 'user_photo_url' => $prPhoto, 
                                            'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];

                if($i <= 10) {
                    array_push($lbToppers, $tempData);
                }
                else {
                    array_push($lbDetails, $tempData);
                }
                $i++;
            }

            //Data Insertion
            $irOneStatus = DB::connection($ob->db)->table('leader_board_toppers')->insert($lbToppers);

            if($irOneStatus){
                if(count($lbDetails) > 10){
                    $collection = collect($lbDetails);   
                    $chunks     = $collection->chunk(150); 
                    $chunks->toArray(); 

                    foreach($chunks as $chunk)
                    {
                        $chunkData   = json_decode(json_encode($chunk), true);
                        $irTwoStatus = DB::connection($ob->db)->table('leader_board_details')->insert($chunkData);
                        $irOneStatus = intval($irOneStatus) + intval($irTwoStatus);
                    }
                }
            }

            if($irOneStatus > 0){
                return redirect()->back()->with('success', $irOneStatus . '-Data moved successfully!');
            }

        }
        else if($examType == "2") {
            //Schedule
            $examDetail = DB::connection($ob->db)->table('plan_schedule_exams')->select('schedule_exam_code', 'exam_date')
                                                                        ->where('plan_code', $planCode)->where('id', $examId)->first();

            if(empty($examDetail)){
                return redirect()->back()->with('warning', "No Exam code is found...");
            }

            $examCode = $examDetail->schedule_exam_code;
            $examDate = $examDetail->exam_date;

            $examResults = DB::connection($ob->db)->select("SELECT  trans_id, user_code, plan_code, sh_code, ln_code, @exd := '".$examDate."' as exam_date,
                                                                    correct_answer, time_taken, 
                                                                    @rev := '0' as revision_only,  @rvs := '0' as revision_score, @str := '0' as star_count, 
                                                                    created_at, updated_at
                                                                    FROM
                                                                    admin_development.schedule_exam_results WHERE sh_code = '".$examCode."' AND 
                                                                    plan_code = '".$planCode."' AND all_answer != '-' ORDER BY correct_answer DESC , time_taken ASC;");

            $examResults = json_decode(json_encode($examResults), true);
            $irOneStatus = 0;

            if(count($examResults) > 0){
                $collection = collect($examResults);   
                $chunks     = $collection->chunk(150); 
                $chunks->toArray(); 

                foreach($chunks as $chunk)
                {
                    $chunkData   = json_decode(json_encode($chunk), true);
                    $irTwoStatus = DB::connection($ob->db)->table('schedule_exam_plan_results')->insert($chunkData);
                    $irOneStatus = intval($irOneStatus) + intval($irTwoStatus);
                }
            }

            if($irOneStatus > 0){
                return redirect()->back()->with('success', $irOneStatus . '-Data moved successfully!');
            }

        }
        else if($examType == "3") {
            return redirect()->back()->with('warning', 'Under Construction....');
        }

        return redirect()->back()->with('warning', $irOneStatus . '-Data is not moved');
        
    }

    public function checkOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        
        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

        return view('aspirant.leader_board.check_one',  ['role' => $ob, 'v' => '11', 'pageName' => 'Leader Board Check', 'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function checkTwo(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);

        $catCode    = trim($request->cat_code);
        $subCatCode = trim($request->ex_code);
        $planCode   = trim($request->plan_code);
        $examId     = trim($request->exam_date);
        $examType   = trim($request->exam_type);

        if($examType == "1") {
            $examDetail = DB::connection($ob->db)->table('plan_online_exams')->select('online_exam_code', 'exam_date')
                                                                        ->where('plan_code', $planCode)->where('id', $examId)->first();

            if(empty($examDetail)){
               return redirect()->back()->with('warning', "No Exam code is found...");
            }

            $examCode = $examDetail->online_exam_code;
            $examDate = $examDetail->exam_date;

            $examResults = DB::connection($ob->db)->select("SELECT  user_code, ln_code, correct_answer, time_taken  FROM
                                                                    admin_development.online_exam_results WHERE on_code = '".$examCode."' AND plan_code = '".$planCode."' 
                                                                    ORDER BY correct_answer DESC , time_taken ASC;");

            $examResults1 = json_decode(json_encode($examResults), true);
            $userCodes    = array_column($examResults1, 'user_code');
            $userDetails1  = DB::connection($ob->db)->table('user_details')->select('user_code', 'user_name', 'user_mobile')->whereIn('user_code', $userCodes)->get();
            $userDetails  = json_decode(json_encode($userDetails1), true);

            $lbToppers = DB::connection($ob->db)->table('leader_board_toppers')->select('user_code', 'user_mark', 'user_rank', 'time_taken')
                                                                    ->where('plan_code', $planCode)->where('exam_code', $examCode)->get();

            $lbDetails = DB::connection($ob->db)->table('leader_board_details')->select('user_code', 'user_mark', 'user_rank', 'time_taken')
                                                                    ->where('plan_code', $planCode)->where('exam_code', $examCode)->get();

            $lbToppers  = json_decode(json_encode($lbToppers), true);
            $lbDetails  = json_decode(json_encode($lbDetails), true);
            $lbTotal    = array_merge($lbToppers, $lbDetails);

            $str = "<!doctype html><html lang='en'><head>
            <meta charset='utf-8'><meta name='viewport' content='width=device-width, initial-scale=1'>
            <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin='anonymous'>
            <title>Vidhvaa</title>
            </head><body><br><br>";
            $str .= "<div class='container'><h1>LEADE BOARD CHECK</h1>";
            $str .= "<a class='btn btn-outline-primary btn-sm mb-0' href ='".url('aspirant/leader/board/check-one')."''>Back</a>";
            $str .= "<div class='row'><div class='col-12 col-xs-12 col-sm-12 col-md-12 col-lg-12'><div class='table-responsive'>";
            $str .= "<table class='table table-striped'>";
            $str .= "<tr><th>NO</th><th>USER CODE</th><th>USER NAME</th><th>USER MOBILE</th><th>Mark</th><th>Time</th><th>Rank</th>";
            $str .= "<th>LB Mark</th><th>LB Time</th><th>Difference</th></tr>";


            $i =1;
            $lbToppers = array();
            $lbDetails = array();
            foreach($examResults as $result)
            {
                $userCode   = $result->user_code;
                $userName   = "";
                $userMobile = "";
                $lbMark     = "";
                $lbTime     = "";
                $lbRank     = "";

                $object = array_column($userDetails, null, 'user_code')[$userCode] ?? false;
                if($object != false){
                    $userName   = $object['user_name'];
                    $userMobile = $object['user_mobile'];
                }

                $object1 = array_column($lbTotal, null, 'user_code')[$userCode] ?? false;
                if($object1 != false){
                    $lbMark = $object1['user_mark'];
                    $lbTime = $object1['time_taken'];
                    $lbRank = $object1['user_rank'];
                }

                $str .= "<tr>";
                $str .= "<td>" . ($i++) ."</td>";
                $str .= "<td>" . $userCode ."</td>";
                $str .= "<td>" . $userName ."</td>";
                $str .= "<td>" . $userMobile ."</td>";
                $str .= "<td>" . $result->correct_answer ."</td>";
                $str .= "<td>" . $result->time_taken ."</td>";
                $str .= "<td>" . $lbRank ."</td>";
                $str .= "<td>" . $lbMark ."</td>";
                $str .= "<td>" . $lbTime ."</td>";

                if($result->correct_answer != $lbMark || $result->time_taken != $lbTime){
                    $str .= "<td> Diff</td>";
                }
                else {
                     $str .= "<td></td>";
                }

                $str .= "</tr>";
            }

            echo $str;
        }
        else if($examType == "2") {
            //Schedule
            echo "Under Construction....";

        }
        else if($examType == "3") {
            echo "Under Construction....";
        }

        //echo "No Data Found.......";
        
    }
    
}