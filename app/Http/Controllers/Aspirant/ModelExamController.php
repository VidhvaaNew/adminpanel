<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;
use Session;

class ModelExamController extends Controller
{
	public function __construct() {
        $this->middleware('validAspirant');
    }

	public function index(Request $request) {
    	$ob = GetCommon::getUserDetails($request);

        $scheduleExams = DB::connection($ob->db)->table('model_exams')->orderBy('id', 'DESC')->get();
        $examCategory  = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory   = DB::connection($ob->db)->table('exams')->get();
    	
    	return view('aspirant.model.question.view_code',  ['role' => $ob, 'v' => '81', 'pageName' => 'Model Exam Code',  'schedules' => $scheduleExams, 'category' => $examCategory, 
                                                                        'subCategory' =>$subCategory ]);
    }


    public function create(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

        return view('aspirant.model.question.create_code',  ['role' => $ob, 'v' => '81', 'pageName' => 'Model Exam Code', 'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode  = trim($request->cat_code);
        $subCode  = trim($request->ex_code);
        $examCode = trim($request->exam_code);
        $examName = trim($request->exam_name);
        $mqDate   = trim($request->mq_date);
        $mqTime   = trim($request->mq_time);
        $totalQues = trim($request->total_question);

        $scheduleExams = DB::connection($ob->db)->table('model_exams')->where('mq_code', $examCode)->first();

        if(!empty($scheduleExams)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Model Exam Code already added..."]);
        }

        $insertStatus = DB::connection($ob->db)->table('model_exams')->insert(['mq_code'    => $examCode, 'ct_code'    => $catCode, 'ex_code'    => $subCode, 'mq_name'    => $examName,
                                                                               'mq_date'    => $mqDate,   'mq_time'=> $mqTime, 'total_question' => $totalQues, 'plan_code' => 'PLA202503D117',
                                                                               'ln_code'    => 'LN01',
                                                                               'mq_status'  => '1', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s') ]);

        if($insertStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Model Exam Code is added successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Model Exam Code not is added..."]);


    }

    public function edit(Request $request, $code)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCategory  = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory   = DB::connection($ob->db)->table('exams')->get();
        $scheduleCode  = base64_decode($code);
        $scheduleExams = DB::connection($ob->db)->table('model_exams')->where('mq_code', $scheduleCode)->first();

        if(empty($scheduleExams)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Model Exam Code is Not Found..."]);
        }


        return view('aspirant.model.question.edit_code',  ['role' => $ob, 'v' => '81', 'pageName' => 'Model Exam Code', 
                                                                    'scheduleExams' => $scheduleExams, 'scheduleCode' => base64_encode($scheduleCode),
                                                                    'category' => $examCategory, 'subCategory' =>$subCategory]);
    }


    public function update(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode   = trim($request->cat_code);
        $subCode   = trim($request->ex_code);
        $examCode  = trim($request->exam_code);
        $examName  = trim($request->exam_name);
        $mqDate    = trim($request->mq_date);
        $mqTime    = trim($request->mq_time);
        $totalQues = trim($request->total_question);
        $examCode  = base64_decode($examCode);

        $scheduleExams = DB::connection($ob->db)->table('model_exams')->where('mq_code', $examCode)->first();

        if(empty($scheduleExams)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Model Exam Code is not found..."]);
        }

        $updateStatus = DB::connection($ob->db)->table('model_exams')->where('mq_code', $examCode)->update([
                                            'ct_code'    => $catCode, 'ex_code' => $subCode, 'mq_name'  => $examName,
                                            'mq_date'    => $mqDate,   'mq_time'=> $mqTime, 'total_question' => $totalQues,
                                            'updated_at' => date('Y-m-d H:i:s') ]);

        if($updateStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Model Exam Code is updated successfully.."]);
        }
        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Model Exam Code not is updated..."]);
    }
}