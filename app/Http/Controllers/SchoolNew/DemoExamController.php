<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use DB;
use Session;


class DemoExamController extends Controller
{
    public $version = '81';
	public function __construct() {
        $this->middleware('validSchoolV2');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $scheduleExams = DB::connection($ob->db)->table('demo_exams')->orderBy('id', 'DESC')->get();
        $examCategory  = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory   = DB::connection($ob->db)->table('exams')->get();
    	
    	return view('newschool.demo.question.view_code',  ['role' => $ob, 'v' => $this->version, 
                                                                'pageName' => 'Demo Exam Code' , 
                                                                'schedules' => $scheduleExams,
                                                                'category' => $examCategory, 'subCategory' =>$subCategory
                                                                ]);
    }


    public function create(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCategory  = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory   = DB::connection($ob->db)->table('exams')->get();

        return view('newschool.demo.question.create_code',  ['role' => $ob, 'v' => $this->version, 'pageName' => 'Demo Exam Code' , 
                                                                    'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        
        $examCode = trim($request->exam_code);
        $examName = trim($request->dem_name);
        $lnCode    = trim($request->ln_code);
        $demStatus = trim($request->dem_status);

        $scheduleExams = DB::connection($ob->db)->table('demo_exams')->where('dem_code', $examCode)->first();

        if(!empty($scheduleExams)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Demo Exam Code already added..."]);
        }

        $insertStatus = DB::connection($ob->db)->table('demo_exams')->insert(['dem_code'    => $examCode, 'dem_name'    => $examName,
                                            'ln_code'    => $lnCode, 'dem_status' => $demStatus, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s') ]);

        if($insertStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Demo Exam Code is added successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Demo Exam Code not is added..."]);


    }

    public function edit(Request $request, $code)
    {
        $ob = GetCommon::getUserDetails($request);
        $scheduleCode = base64_decode($code);
        $scheduleExams = DB::connection($ob->db)->table('demo_exams')->where('dem_code', $scheduleCode)->first();

        if(empty($scheduleExams)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Demo Exam Code is Not Found..."]);
        }

        return view('newschool.demo.question.edit_code',  ['role' => $ob, 'v' => $this->version, 'pageName' => 'Demo Exam Code' , 
                                                                    'scheduleExams' => $scheduleExams, 'scheduleCode' => base64_encode($scheduleCode) ]);
    }


    public function update(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCode  = trim($request->exam_code);
        $examName  = trim($request->dem_name);
        $lnCode    = trim($request->ln_code);
        $demStatus = trim($request->dem_status);
        $scheduleExams = DB::connection($ob->db)->table('demo_exams')->where('dem_code', $examCode)->first();

        if(!empty($scheduleExams)) {
          
            $updateStatus = DB::connection($ob->db)->table('demo_exams')->where('dem_code', $examCode)->update([
                                            'dem_name'   => $examName, 'ln_code'    => $lnCode,  'dem_status' => $demStatus, 'updated_at' => date('Y-m-d H:i:s') ]);

            if($updateStatus) {
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Demo Exam Code is updated successfully.."]);
            }
            else {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Demo Exam Code not is updated..."]);
            }
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Demo Exam Code not is Found..."]);
    }
}