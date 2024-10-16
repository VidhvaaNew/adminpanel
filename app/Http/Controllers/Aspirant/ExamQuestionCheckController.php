<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class ExamQuestionCheckController extends Controller
{
	  public function __construct() {
        $this->middleware('validAspirant');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
       	return view('aspirant.exam.question_check_1',  ['role' => $ob, 'v' => '5', 'pageName' => 'Exam Question Check']);      
    }

    public function viewData(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $keyWord = trim($request->ques_word);

        $query = "SELECT a.sh_ques_id, a.sh_code, b.exam_name, a.ln_code, a.sh_order, a.sh_seconds, a.sh_question, 
                          a.sh_ans_1, a.sh_ans_2, a.sh_ans_3, a.sh_ans_4, a.sh_explain
                  FROM
                      admin_development.schedule_exam_questions as a
                  LEFT JOIN admin_development.schedule_exams as b ON b.sh_code = a.sh_code
                  WHERE a.sh_question LIKE '%".$keyWord."%' OR a.sh_ans_1 LIKE '%".$keyWord."%' OR 
                        a.sh_ans_2 LIKE '%".$keyWord."%' OR a.sh_ans_3 LIKE '%".$keyWord."%' OR a.sh_ans_4 LIKE '%".$keyWord."%' order by a.id DESC";

        $quesDetail = DB::connection($ob->db)->select($query);
        $totalCount = count($quesDetail);

        return view('aspirant.exam.question_check_2',  ['role' => $ob, 'v' => '5', 'pageName' => 'Exam Question Check', 'Data' => $quesDetail]);      
    }
}
