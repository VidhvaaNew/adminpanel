<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\MaterialModel;
use App\Models\Aspirant\Staging\DailyTaskQuestion;
use App\Models\Aspirant\Staging\DailyTaskResult;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;
use App\Models\Aspirant\Staging\PlanDailyTask;

use DB;
use Session;

class MaterialModelController extends Controller
{
    public $version = '8';
    public $name    = "Material Model Exam";
	public function __construct()
    {
        $this->middleware('validAspirant');
        
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$schedules  = new MaterialModel($ob->db);
        $categories = new ExamCategory($ob->db);
        $exams      = new Exam($ob->db);

        $scheduleExams = $schedules->orderBy('id', 'DESC')->get();
        $examCategory  = $categories->get();
        $subCategory   = $exams->get();
    	
    	return view('aspirant.material.model.question.view_code',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->name, 
                                                                'schedules' => $scheduleExams, 'category' => $examCategory, 'subCategory' =>$subCategory ]);
    }


    public function create(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $categories  = new ExamCategory($ob->db);
        $exams       = new Exam($ob->db);

        $examCategory = $categories->get();
        $subCategory  = $exams->get();

        return view('aspirant.material.model.question.create_code',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->name , 
                                                                    'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode  = trim($request->cat_code);
        $subCode  = trim($request->ex_code);
        $examCode = trim($request->exam_code);
        $examName = trim($request->exam_name);
        $mmOrder  = trim($request->mm_order);

        $schedules  = new MaterialModel($ob->db);

        $scheduleExams = $schedules->where('mm_code', $examCode)->first();

        if(!empty($scheduleExams)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Material Model Exam Code already added..."]);
        }

        $insertStatus = $schedules->insert(['mm_code'    => $examCode,
                                            'ex_type'    => $catCode,
                                            'ex_code'    => $subCode,
                                            'mm_order'   => $mmOrder,
                                            'mm_date'    => date('Y-m-d H:i:s'),
                                            'mm_status'  => '1',
                                            'created_at' => date('Y-m-d H:i:s'),
                                            'updated_at' => date('Y-m-d H:i:s')
                                            ]);

        if($insertStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Material Model Exam Code is added successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Material Model Exam Code not is added..."]);


    }

    public function edit(Request $request, $code)
    {
        $ob = GetCommon::getUserDetails($request);

        $categories  = new ExamCategory($ob->db);
        $exams       = new Exam($ob->db);

        $examCategory = $categories->get();
        $subCategory  = $exams->get();

        $scheduleCode = base64_decode($code);

        $schedules  = new MaterialModel($ob->db);

        $scheduleExams = $schedules->where('mm_code', $scheduleCode)->first();

        if(empty($scheduleExams)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Material Model Exam Code is Not Found..."]);
        }


        return view('aspirant.material.model.question.edit_code',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->name , 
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
        $mmOrder  = trim($request->mm_order);
        $mmStatus = trim($request->mm_status);

        $examCode = base64_decode($examCode);

        $schedules  = new MaterialModel($ob->db);

        $scheduleExams = $schedules->where('mm_code', $examCode)->first();

        if(!empty($scheduleExams)) {
          
            $updateStatus = $schedules->where('mm_code', $examCode)->update([
                                            'ex_type'    => $catCode,
                                            'ex_code'    => $subCode,
                                            'mm_order'   => $mmOrder,
                                            'mm_status'  => $mmStatus,
                                            'updated_at' => date('Y-m-d H:i:s')
                                            ]);

            if($updateStatus) {
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Material Model Exam Code is updated successfully.."]);
            }
            else
            {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Material Model Exam Code not is updated..."]);
            }
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Material Model Exam Code not is Found..."]);
    }
}