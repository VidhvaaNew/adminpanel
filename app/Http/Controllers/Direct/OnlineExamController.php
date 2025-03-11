<?php

namespace App\Http\Controllers\Direct;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use DB;
use Session;


class OnlineExamController extends Controller
{
    private $db = "prod-asp-db";
	public function __construct()
    {
        $this->middleware('validDirect');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $scheduleExams = DB::connection($this->db)->table('online_exams')->orderBy('id', 'DESC')->get();
        $examCategory  = DB::connection($this->db)->table('exam_categories')->get();
        $subCategory   = DB::connection($this->db)->table('exams')->get();
    	
    	return view('direct.online.question.view_code',  ['role' => $ob, 'v' => '7', 
                                                                'pageName' => 'Online Exam Code', 
                                                                'schedules' => $scheduleExams,
                                                                'category' => $examCategory, 'subCategory' =>$subCategory
                                                                ]);
    }


    public function create(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCategory = DB::connection($this->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($this->db)->table('exams')->get();

        return view('direct.online.question.create_code',  ['role' => $ob, 'v' => '7', 'pageName' => 'Online Exam Code', 
                                                                    'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode  = trim($request->cat_code);
        $subCode  = trim($request->ex_code);
        $examCode = trim($request->exam_code);
        $examName = trim($request->exam_name);

        $scheduleExams = DB::connection($this->db)->table('online_exams')->where('on_code', $examCode)->first();

        if(!empty($scheduleExams)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Online Exam Code already added..."]);
        }

        $insertStatus = DB::connection($this->db)->table('online_exams')->insert(['on_code'    => $examCode,
                                            'ct_code'    => $catCode,
                                            'ex_code'    => $subCode,
                                            'on_name'    => $examName,
                                            'on_date'    => date('Y-m-d H:i:s'),
                                            'on_time'    => date('H:i:s'),
                                            'on_status'  => '1',
                                            'created_at' => date('Y-m-d H:i:s'),
                                            'updated_at' => date('Y-m-d H:i:s')
                                            ]);

        if($insertStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Online Exam Code is added successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Online Exam Code not is added..."]);


    }

    public function edit(Request $request, $code)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCategory  = DB::connection($this->db)->table('exam_categories')->get();
        $subCategory   = DB::connection($this->db)->table('exams')->get();
        $scheduleCode  = base64_decode($code);
        $scheduleExams = DB::connection($this->db)->table('online_exams')->where('on_code', $scheduleCode)->first();

        if(empty($scheduleExams)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Online Exam Code is Not Found..."]);
        }


        return view('direct.online.question.edit_code',  ['role' => $ob, 'v' => '7', 'pageName' => 'Online Exam Code', 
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
        $examCode = base64_decode($examCode);

        $scheduleExams = DB::connection($this->db)->table('online_exams')->where('on_code', $examCode)->first();

        if(!empty($scheduleExams)) {
          
            $updateStatus = DB::connection($this->db)->table('online_exams')->where('on_code', $examCode)->update([
                                            'ct_code'    => $catCode, 'ex_code' => $subCode, 'on_name'  => $examName,
                                            'updated_at' => date('Y-m-d H:i:s') ]);

            if($updateStatus) {
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Online Exam Code is updated successfully.."]);
            }
            else{
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Online Exam Code not is updated..."]);
            }
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Online Exam Code not is Found..."]);
    }
}