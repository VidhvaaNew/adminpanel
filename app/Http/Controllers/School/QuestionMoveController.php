<?php

namespace App\Http\Controllers\School;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\ImageUpload;

use App\Models\School\Exam\OnlineExam;
use App\Models\School\Exam\OnlineExamQuestion;
use App\Models\School\BoardDetail;
use App\Models\School\StandardDetail;
use App\Models\School\GroupDetail;
use App\Models\School\SubjectDetail;
use App\Models\School\LanguageDetail;

use DB;

class QuestionMoveController extends Controller
{
    //
    public $version = '7';
    public $title   = 'Online Exam Question';
    public function __construct()
    {
        $this->middleware('validSchool');
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $codeOne = trim($request->from);
        //$codeTwo = "OE58857";
        //$codeTee = "OE91230";
        //$codeFor = "OE45114";
        //$codeFiv = "OE34897";
        //$codeSix = "OE78439";

        $onCode    = trim($request->to);
        $qsCode1   = trim($request->series);
        $rangeFrom = trim($request->range_from);
        $rangeTo   = trim($request->range_to);
        $startingOrder = trim($request->start);


        $query = "  
                    SELECT
                        qs_order,
                        qs_pattern,
                        qs_seconds,
                        qs_question,
                        qs_image_url,
                        ans_1,
                        ans_1_image,
                        ans_2,
                        ans_2_image,
                        ans_3,
                        ans_3_image,
                        ans_4,
                        ans_4_image,
                        correct_ans,
                        qs_explain,
                        qs_explain_image,
                        qs_status
                    FROM
                        school_development.online_exam_questions
                    WHERE
                    exam_code = '".$codeOne."'  AND  cast(qs_order as unsigned) between ".$rangeFrom." AND ".$rangeTo." ";


        $examQuestions  = DB::connection($ob->db)->select($query);
        $onlineQuestion = new OnlineExamQuestion($ob->db);

        //$str = "<h3>".$codeOne."---".$codeTwo."---".$codeTee."---".$codeFor."---".$codeFiv."---".$codeSix."</h3>";
        $str = "<table border = '1' cellspacing = '0' cellpadding = '4'>";
        
        
        $x = 1;
        $c = 0;
        foreach($examQuestions as $qs)
        {

            $qsOrder = $startingOrder;
            $qsCode  = $qsCode1."".$x;

            $str .= "<tr><td>".($x++)."</td>";
            $str .= "<td>".$qsCode."</td>";
            $str .= "<td>".$onCode."</td>";
            $str .= "<td>".$qsOrder."</td>";
            $str .= "<td>".$qs->qs_pattern."</td>";
            $str .= "<td>".$qs->qs_seconds."</td>";
            $str .= "<td>".$qs->qs_question."</td>";
            $str .= "<td>".$qs->qs_image_url."</td>";
            $str .= "<td>".$qs->ans_1."</td>";
            $str .= "<td>".$qs->ans_1_image."</td>";
            $str .= "<td>".$qs->ans_2."</td>";
            $str .= "<td>".$qs->ans_2_image."</td>";
            $str .= "<td>".$qs->ans_3."</td>";
            $str .= "<td>".$qs->ans_3_image."</td>";
            $str .= "<td>".$qs->ans_4."</td>";
            $str .= "<td>".$qs->ans_4_image."</td>";
            $str .= "<td>".$qs->correct_ans."</td>";
            $str .= "<td>".$qs->qs_explain."</td>";
            $str .= "<td>".$qs->qs_explain_image."</td>";
            $str .= "<td>".$qs->qs_status."</td>";
            $str .= "</tr>";

            $rowCount = $onlineQuestion->where('qs_code', $qsCode)->where('exam_code', $onCode)->first();

            if(empty($rowCount))
            {
                $insertStatus = $onlineQuestion->insert([
                                                'qs_code'     => $qsCode,
                                                'exam_code'   => $onCode,
                                                'qs_order'    => $qsOrder,
                                                'qs_pattern'  => $qs->qs_pattern,
                                                'qs_seconds'  => $qs->qs_seconds,
                                                'qs_image_url' => $qs->qs_image_url,
                                                'qs_question' => $qs->qs_question,
                                                'ans_1'       => $qs->ans_1,
                                                'ans_1_image' => $qs->ans_1_image,
                                                'ans_2'       => $qs->ans_2,
                                                'ans_2_image' => $qs->ans_2_image,
                                                'ans_3'       => $qs->ans_3,
                                                'ans_3_image' => $qs->ans_3_image,
                                                'ans_4'       => $qs->ans_4,
                                                'ans_4_image' => $qs->ans_4_image,
                                                'correct_ans' => $qs->correct_ans,
                                                'qs_explain'  => $qs->qs_explain,
                                                'qs_explain_image'  => $qs->qs_explain_image,
                                                'qs_status'   => "1",
                                                'created_at'  => date('Y-m-d H:i:s'),
                                                'updated_at'  => date('Y-m-d H:i:s')
                                                ]);

                if($insertStatus){
                    $c++;
                }
            }

            $startingOrder++;

        }

        $str .= "</table>";
        $str .= "<h3>".$c. "Records are inserted Successfully...";

        echo $str;
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $codeOne = "AT41996";
        $onCode  = "OE419961";
        

        $query = "  SELECT 
                        qs_code, 
                        exam_code,
                        qs_order,
                        qs_pattern,
                        qs_seconds,
                        qs_image_url,
                        qs_question,
                        ans_1,
                        ans_1_image,
                        ans_2,
                        ans_2_image,
                        ans_3,
                        ans_3_image,
                        ans_4,
                        ans_4_image,
                        correct_ans,
                        qs_explain,
                        qs_explain_image,
                        qs_status
                    FROM
                        school_development.demo_questions
                    WHERE exam_code = '".$codeOne."' and cast(qs_order as unsigned) between 26 AND 45
                    order by qs_order ASC; ";

        $devDB = "dev-sch-db";

        $examQuestions  = DB::connection($devDB)->select($query);
        $onlineQuestion = new OnlineExamQuestion($ob->db);

        //$str = "<h3>".$codeOne."---".$codeTwo."---".$codeTee."---".$codeFor."---".$codeFiv."</h3>";
        $str = "<table border = '1' cellspacing = '0' cellpadding = '4'>";
        
        
        $x = 1;
        $c = 0;
        foreach($examQuestions as $qs)
        {

            $qsOrder = $x;
            $qsCode  = $qs->qs_code;

            $str .= "<tr><td>".($x++)."</td>";
            $str .= "<td>".$qsCode."</td>";
            $str .= "<td>".$onCode."</td>";
            $str .= "<td>".$qsOrder."</td>";
            $str .= "<td>".$qs->qs_order."</td>";
            $str .= "<td>".$qs->qs_pattern."</td>";
            $str .= "<td>".$qs->qs_seconds."</td>";
            $str .= "<td>".$qs->qs_question."</td>";
            $str .= "<td>".$qs->qs_image_url."</td>";
            $str .= "<td>".$qs->ans_1."</td>";
            $str .= "<td>".$qs->ans_1_image."</td>";
            $str .= "<td>".$qs->ans_2."</td>";
            $str .= "<td>".$qs->ans_2_image."</td>";
            $str .= "<td>".$qs->ans_3."</td>";
            $str .= "<td>".$qs->ans_3_image."</td>";
            $str .= "<td>".$qs->ans_4."</td>";
            $str .= "<td>".$qs->ans_4_image."</td>";
            $str .= "<td>".$qs->correct_ans."</td>";
            $str .= "<td>".$qs->qs_explain."</td>";
            $str .= "<td>".$qs->qs_explain_image."</td>";
            $str .= "<td>".$qs->qs_status."</td>";
            $str .= "</tr>";

            $rowCount = $onlineQuestion->where('qs_code', $qsCode)->where('exam_code', $onCode)->first();

            if(empty($rowCount))
            {
                $insertStatus = $onlineQuestion->insert([
                                                'qs_code'     => $qsCode,
                                                'exam_code'   => $onCode,
                                                'qs_order'    => $qsOrder,
                                                'qs_pattern'  => $qs->qs_pattern,
                                                'qs_seconds'  => $qs->qs_seconds,
                                                'qs_image_url' => $qs->qs_image_url,
                                                'qs_question' => $qs->qs_question,
                                                'ans_1'       => $qs->ans_1,
                                                'ans_1_image' => $qs->ans_1_image,
                                                'ans_2'       => $qs->ans_2,
                                                'ans_2_image' => $qs->ans_2_image,
                                                'ans_3'       => $qs->ans_3,
                                                'ans_3_image' => $qs->ans_3_image,
                                                'ans_4'       => $qs->ans_4,
                                                'ans_4_image' => $qs->ans_4_image,
                                                'correct_ans' => $qs->correct_ans,
                                                'qs_explain'  => $qs->qs_explain,
                                                'qs_explain_image'  => $qs->qs_explain_image,
                                                'qs_status'   => "1",
                                                'created_at'  => date('Y-m-d H:i:s'),
                                                'updated_at'  => date('Y-m-d H:i:s')
                                                ]);

                if($insertStatus){
                    $c++;
                }
            }

        }

        $str .= "</table>";
        $str .= "<h3>".$c. "Records are inserted Successfully...";

        echo $str;
    }

    public function viewThree(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $codeOne = "OE419961";
        $codeTwo = "1";
        $codeTee = "1";
        $codeFor = "1";
        $codeFiv = "1";

        $onCode  = "ON55023";
        $qsCode1  = "O12C9Q";


        $query = "  
                    SELECT
                        @count AS qs_order,
                        qs_pattern,
                        qs_seconds,
                        qs_question,
                        qs_image_url,
                        ans_1,
                        ans_1_image,
                        ans_2,
                        ans_2_image,
                        ans_3,
                        ans_3_image,
                        ans_4,
                        ans_4_image,
                        correct_ans,
                        qs_explain,
                        qs_explain_image,
                        qs_status
                    FROM
                        school_development.online_exam_questions
                    WHERE
                    exam_code = '".$codeOne."' OR exam_code = '".$codeTwo."' OR exam_code = '".$codeTee."' 
                                        OR exam_code = '".$codeFor."' OR exam_code = '".$codeFiv."' ";


        $examQuestions  = DB::connection($ob->db)->select($query);
        $onlineQuestion = new OnlineExamQuestion($ob->db);

        $str = "<h3>".$codeOne."---".$codeTwo."---".$codeTee."---".$codeFor."---".$codeFiv."</h3>";
        $str .= "<table border = '1' cellspacing = '0' cellpadding = '4'>";

        $onlineQues = $onlineQuestion->where('exam_code', $onCode)
                                        ->orderByRaw("CAST(qs_order as UNSIGNED) DESC")->limit(1)->get();

        $lastOrder = 1;
        if(!empty($onlineQues)){

            foreach($onlineQues as $ques){
                $lastOrder = $ques->qs_order;
            }
        }
        
        
        $x = intval($lastOrder) + 1;
        $c = 0;
        foreach($examQuestions as $qs)
        {

            $qsOrder = $x;
            $qsCode  = $qsCode1."".$x;

            $str .= "<tr><td>".($x++)."</td>";
            $str .= "<td>".$qsCode."</td>";
            $str .= "<td>".$onCode."</td>";
            $str .= "<td>".$qsOrder."</td>";
            $str .= "<td>".$qs->qs_pattern."</td>";
            $str .= "<td>".$qs->qs_seconds."</td>";
            $str .= "<td>".$qs->qs_question."</td>";
            $str .= "<td>".$qs->qs_image_url."</td>";
            $str .= "<td>".$qs->ans_1."</td>";
            $str .= "<td>".$qs->ans_1_image."</td>";
            $str .= "<td>".$qs->ans_2."</td>";
            $str .= "<td>".$qs->ans_2_image."</td>";
            $str .= "<td>".$qs->ans_3."</td>";
            $str .= "<td>".$qs->ans_3_image."</td>";
            $str .= "<td>".$qs->ans_4."</td>";
            $str .= "<td>".$qs->ans_4_image."</td>";
            $str .= "<td>".$qs->correct_ans."</td>";
            $str .= "<td>".$qs->qs_explain."</td>";
            $str .= "<td>".$qs->qs_explain_image."</td>";
            $str .= "<td>".$qs->qs_status."</td>";
            $str .= "</tr>";

            $rowCount = $onlineQuestion->where('qs_code', $qsCode)->where('exam_code', $onCode)->first();

            if(empty($rowCount))
            {
                $insertStatus = $onlineQuestion->insert([
                                                'qs_code'     => $qsCode,
                                                'exam_code'   => $onCode,
                                                'qs_order'    => $qsOrder,
                                                'qs_pattern'  => $qs->qs_pattern,
                                                'qs_seconds'  => $qs->qs_seconds,
                                                'qs_image_url' => $qs->qs_image_url,
                                                'qs_question' => $qs->qs_question,
                                                'ans_1'       => $qs->ans_1,
                                                'ans_1_image' => $qs->ans_1_image,
                                                'ans_2'       => $qs->ans_2,
                                                'ans_2_image' => $qs->ans_2_image,
                                                'ans_3'       => $qs->ans_3,
                                                'ans_3_image' => $qs->ans_3_image,
                                                'ans_4'       => $qs->ans_4,
                                                'ans_4_image' => $qs->ans_4_image,
                                                'correct_ans' => $qs->correct_ans,
                                                'qs_explain'  => $qs->qs_explain,
                                                'qs_explain_image'  => $qs->qs_explain_image,
                                                'qs_status'   => "1",
                                                'created_at'  => date('Y-m-d H:i:s'),
                                                'updated_at'  => date('Y-m-d H:i:s')
                                                ]);

                if($insertStatus){
                    $c++;
                }
            }

        }

        $str .= "</table>";
        $str .= "<h3>".$c. "Records are inserted Successfully...";

        echo $str;
    }
}
