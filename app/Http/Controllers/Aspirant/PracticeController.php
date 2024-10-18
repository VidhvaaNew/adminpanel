<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\PracticeDetail;
use App\Models\Aspirant\Staging\PracticeDetailQuestion;
use App\Models\Aspirant\Staging\PracticeDetailResult;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\UnitMaterial;
use App\Models\Aspirant\Staging\SubjectDetail;
use App\Models\Aspirant\Staging\Chapter;
use App\Models\Aspirant\Staging\MaterialGeneralDetail;
use App\Models\Aspirant\Staging\PlanPracticeDetail;

use DB;
use Session;


class PracticeController extends Controller
{
	public function __construct() {
        $this->middleware('validAspirant');
    }

	public function indexOne(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $categories = new ExamCategory($ob->db);
        $exams      = new Exam($ob->db);

        $examCategory  = $categories->get();
        $subCategory   = $exams->get();
    	
    	return view('aspirant.material.practice.view_code_1',  ['role' => $ob, 'v' => '3', 
                                                                'pageName' => 'Practice Exam Code', 
                                                                'category' => $examCategory, 'subCategory' =>$subCategory
                                                                ]);
    }

    public function indexTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode = trim($request->cat_code);
        $exCode  = trim($request->ex_code);
        $lnCode  = trim($request->language_code);

        $schedules  = new PracticeDetail($ob->db);
        $categories = new ExamCategory($ob->db);
        $exams      = new Exam($ob->db);

        $scheduleExams = $schedules->where('ct_code', $catCode)->where('ex_code', $exCode)->where('ln_code', $lnCode)
                                                            ->orderBy('id', 'DESC')->get();
        $examCategory  = $categories->get();
        $subCategory   = $exams->get();
        
        return view('aspirant.material.practice.view_code',  ['role' => $ob, 'v' => '3', 
                                                                'pageName' => 'Practice Exam Code', 
                                                                'schedules' => $scheduleExams,
                                                                'category' => $examCategory, 'subCategory' =>$subCategory
                                                                ]);
    }

    public function getSubjects(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode = trim($request->cat_code);
        $exCode  = trim($request->ex_code);
        $exCate  = trim($request->exam_category);
        $lnCode  = trim($request->ln_code);
        $str     = "<optin value =''>---Select-Subject---</option>";

        $subjects = new SubjectDetail($ob->db);
        $subjectDetail = $subjects->select('sb_code','ln_code', 'sb_name')->get();

        switch ($exCate) {
            case 'GENERAL':
                // code...
                $units = new MaterialGeneralDetail($ob->db);
                $unitDetail = $units->select('sb_code')->where('ct_code', $catCode)
                                                                ->where('ex_code', $exCode)
                                                                ->get();

                if(count($unitDetail) > 0){
                    foreach($unitDetail as $un){
                        $subName = "";
                        foreach($subjectDetail as $sub){
                            if($sub->sb_code == $un->sb_code && $sub->ln_code == $lnCode){
                                $subName = $sub->sb_name;
                                break;
                            }
                        }

                        $str .= "<option value = '" . $un->sb_code . "'>" . $un->sb_code ."-".$subName. "</option>";
                    }
                }
                break;

            case 'LANGUAGE':
                // code...
                break;

            case 'CURRENT':
                // code...
                break;

            case 'UNIT':
                // code...
                $units = new UnitMaterial($ob->db);
                $unitDetail = $units->select('sb_code', 'sb_name')->where('ct_code', $catCode)
                                                                ->where('ex_code', $exCode)
                                                                ->where('ln_code', $lnCode)->get();

                if(count($unitDetail) > 0){
                    foreach($unitDetail as $un){
                        $str .= "<option value = '" . $un->sb_code . "'>" . $un->sb_name . "</option>";
                    }
                }
                break;
            
            default:
                // code...
                break;
        }

        echo $str;
    }


    public function create(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $categories  = new ExamCategory($ob->db);
        $exams       = new Exam($ob->db);

        $examCategory = $categories->get();
        $subCategory  = $exams->get();

        return view('aspirant.material.practice.create_code',  ['role' => $ob, 'v' => '3', 'pageName' => 'Schedule Exam Code', 
                                                                    'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode    = trim($request->cat_code);
        $subCode    = trim($request->ex_code);
        $examCode   = trim($request->exam_code);
        $examName   = trim($request->exam_name);
        $prCategory = trim($request->exam_category);
        $prSet      = trim($request->exam_set);
        $lnCode     = trim($request->language_code);
        $sbCode     = trim($request->subject_code);
        $chCode     = trim($request->chapter_code);

        $schedules  = new PracticeDetail($ob->db);

        $scheduleExams = $schedules->where('pr_code', $examCode)->first();

        if(!empty($scheduleExams)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Practice Exam Code already added..."]);
        }

        $insertStatus = $schedules->insert(['pr_code'     => $examCode,
                                            'ct_code'     => $catCode,
                                            'ex_code'     => $subCode,
                                            'pr_name'     => $examName,
                                            'pr_category' => $prCategory,
                                            'pr_set'      => $prSet,
                                            'pr_date'     => date('H:i:s'),
                                            'ln_code'     => $lnCode,
                                            'sb_code'     => $sbCode,
                                            'ch_code'     => $chCode,
                                            'pr_status'  => '1',
                                            'created_at' => date('Y-m-d H:i:s'),
                                            'updated_at' => date('Y-m-d H:i:s')
                                            ]);

        if($insertStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Practice Exam Code is added successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Practice Exam Code not is added..."]);


    }

    public function edit(Request $request, $code)
    {
        $ob = GetCommon::getUserDetails($request);

        $categories  = new ExamCategory($ob->db);
        $exams       = new Exam($ob->db);

        $examCategory = $categories->get();
        $subCategory  = $exams->get();

        $scheduleCode = base64_decode($code);

        $schedules  = new PracticeDetail($ob->db);

        $scheduleExams = $schedules->where('pr_code', $scheduleCode)->first();

        if(empty($scheduleExams)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Practice Exam Code is Not Found..."]);
        }


        return view('aspirant.schedule.question.edit_code',  ['role' => $ob, 'v' => '3', 'pageName' => 'Practice Exam Code', 
                                                                    'scheduleExams' => $scheduleExams, 'scheduleCode' => base64_encode($scheduleCode),
                                                                    'category' => $examCategory, 'subCategory' =>$subCategory]);
    }


    public function update(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode  = trim($request->cat_code);
        $subCode  = trim($request->ex_code);
        $examCode = trim($request->exam_code);
        $examName = trim($request->exam_name);
        $prCategory = trim($request->exam_category);
        $prSet      = trim($request->exam_set);
        $lnCode     = trim($request->language_code);
        $sbCode     = trim($request->subject_code);
        $chCode     = trim($request->chapter_code);

        $examCode = base64_decode($examCode);

        $schedules  = new PracticeDetail($ob->db);

        $scheduleExams = $schedules->where('pr_code', $examCode)->first();

        if(!empty($scheduleExams)) {
          
            $updateStatus = $schedules->where('pr_code', $examCode)->update([
                                            'ct_code'    => $catCode,
                                            'ex_code'    => $subCode,
                                            'exam_name'  => $examName,
                                            'pr_category' => $prCategory,
                                            'pr_set'      => $prSet,
                                            'ln_code'     => $lnCode,
                                            'sb_code'     => $sbCode,
                                            'ch_code'     => $chCode,
                                            'updated_at' => date('Y-m-d H:i:s')
                                            ]);

            if($updateStatus) {
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Practice Exam Code is updated successfully.."]);
            }
            else
            {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Practice Exam Code not is updated..."]);
            }
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Practice Exam Code not is Found..."]);
    }
}