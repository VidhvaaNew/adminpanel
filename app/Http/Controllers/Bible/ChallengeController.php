<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class ChallengeController extends Controller
{
    private $db = "prayer-db";
    private $mdb = "mongodb";
    private $chtdb = "chat-db";
    public function __construct() {
        $this->middleware('validBible');
    }

    public function viewTwo(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $planCode = "PLA2024BIBLE20";
        $query    = "SELECT 
                        a.user_code, b.user_name, b.user_mobile
                    FROM
                        prayer_development.user_plan_details as a
                        left join prayer_development.user_details as b on b.user_code = a.user_code
                    WHERE
                        a.plan_code = '".$planCode."' order by b.id;";

        $plannedUsers = DB::connection($this->db)->select($query);
        $examResults  = DB::connection($this->db)->table('schedule_exam_results')->select('user_code', 'sh_code', 'ln_code', 'correct_answer', 'not_answer')
                                                    ->where('plan_code', $planCode)->where('all_answer',"!=", "-")->get();
        $planExams    = DB::connection($this->db)->table('plan_schedule_exams')->select('exam_name', 'schedule_exam_code', 'exam_date', 'exam_time')
                                                    ->where('plan_code', $planCode)->orderBy('exam_date', 'ASC')->get();

        if(count($planExams) <= 0){
            return "No Exams Found...";
        }
        if(count($examResults) <= 0){
            return "No Results Found...";
        }

        $userResults = array();
        foreach($examResults as $lng){
            array_push($userResults, ['uCode' => $lng->user_code, 'eCode' => $lng->sh_code, 'cAns' => $lng->correct_answer, 'nAns' => $lng->not_answer ]);
        }

      
        $finalData = array();

        //SUBSCRIBED USERS
        foreach($plannedUsers as $user)
        {
            //EXAMS
            $examData = array();
            $i = 1;
            foreach($planExams as $exam)
            {
                $exDateTime = $exam->exam_date ." ".$exam->exam_time;
                if(strtotime($exDateTime) <= strtotime(date('Y-m-d H:i:s'))){
                   
                    //RESULTS
                    $examCode = $exam->schedule_exam_code;
                    $userCode = $user->user_code;
                    $criteria = ['uCode' => $userCode, 'eCode' => $examCode];

                    $results = array_filter($userResults, function ($person) use ($criteria) {
                        return count(array_intersect_assoc($criteria, $person)) == count($criteria);
                    });

                    if(!empty($results))
                    {
                        foreach($results as $rs){
                            array_push($examData, ['inD' => $i, 'exC' => $examCode, 'cA' => $rs['cAns'], 'nA' => $rs['nAns'] ]);
                            //echo $rs['uCode'] ."--" .$rs['eCode'] ."--" . $rs['cAns'] ."--" .$rs['nAns'] ."<br>";;
                        }
                    }
                    $i++;
                }
            }

            if(!empty($examData)){
                array_push($finalData, ['uCode' => $user->user_code, 'uName' => $user->user_name, 'uMobile' => $user->user_mobile, 'exams' => $examData]);
            }
            
        }

       
       /* $str = "<table border = 1 cellspacing = 0 cellpadding =4>";

        foreach($finalData as $dt){
            $str .= "<tr>";
            $str .= "<td>" .$dt['uCode'] . "</td>";
            $str .= "<td>" .$dt['uName'] . "</td>";
            $str .= "<td>" .$dt['uMobile'] . "</td>";
            $ex  = $dt['exams'];

            $obj = array_column($ex, null, 'inD')[1] ?? false;
            if($obj != false){
                $str .= "<td>" .$obj['cA'] ."/". $obj['nA'] . "</td>";
            }
            else{
                $str .= "<td>-</td>";
            }

            $obj = array_column($ex, null, 'inD')[2] ?? false;
            if($obj != false){
                $str .= "<td>" .$obj['cA'] ."/". $obj['nA'] . "</td>";
            }
            else{
                $str .= "<td>-</td>";
            }

            $obj = array_column($ex, null, 'inD')[3] ?? false;
            if($obj != false){
                $str .= "<td>" .$obj['cA'] ."/". $obj['nA'] . "</td>";
            }
            else{
                $str .= "<td>-</td>";
            }
            $str .= "</tr>";
        }

        echo $str;*/
        

    	return view('bible.challenge.view_two',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Challenge Exams', 'finalData' => $finalData ]);
    }
}