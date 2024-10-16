<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\BookBackQuestion;

use DB;

use Session;
use Response;


class MaterialBookController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,TYPING');
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $categories = new ExamCategory($ob->db);
        $exams      = new Exam($ob->db);

        $examCategory  = $categories->get();
        $subCategory   = $exams->get();

        return view('aspirant.material.book.view_one',  ['role' => $ob, 'v' => '1', 'pageName' => 'Book Back Questions', 
                                                                    'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode = trim($request->cat_code);
        $exCode  = trim($request->ex_code);
        $catName = "-";
        $exName  = "-";

        $bookback   = new BookBackQuestion($ob->db);
        $categories = new ExamCategory($ob->db);
        $exams      = new Exam($ob->db);

        $bookBackQues = $bookback->where('ct_code', $catCode)
                                 ->where('ex_code', $exCode)
                                 ->orderBy('ln_code', 'ASC')
                                 ->orderBy('st_code', 'ASC')
                                 ->orderBy('sb_order', 'ASC')->get();

        $examCategory  = $categories->where('ct_code', $catCode)->first();
        $subCategory   = $exams->where('ex_code', $exCode)->first();

        if(!empty($examCategory)) {
            $catName = $examCategory->ct_name;
        }

        if(!empty($subCategory)) {
            $exName = $subCategory->ex_name;
        }


        return view('aspirant.material.book.view_two',  ['role' => $ob, 'v' => '1', 'pageName' => 'Book Back Questions', 
                                                                    'catCode' => $catCode, 'catName' =>$catName,
                                                                    'exCode' => $exCode, 'exName' => $exName,
                                                                    'bookBack' => $bookBackQues]);
    }

    public function viewPdf(Request $request, $code)
    {
        $ob = GetCommon::getUserDetails($request);

        $pdfCode = base64_decode($code);
        $pdfUrl  = "";

        $bookback   = new BookBackQuestion($ob->db);

        $bookBackQues = $bookback->where('bk_code', $pdfCode)->first();

        if(!empty($bookBackQues)) {
            $pdfUrl = $bookBackQues->bk_material_url;
        }

        if($pdfUrl != "")
        {
            return Response::make(file_get_contents($pdfUrl), 200, [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'inline; filename="viewfile"'
            ]);
        }

        echo "No File Found..";
                               
    }
}