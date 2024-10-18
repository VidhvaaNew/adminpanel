<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\SchoolV2\ScheduleExam;
use App\Models\SchoolV2\ScheduleExamQuestion;
use App\Models\SchoolV2\ScheduleExamResult;

use App\Models\SchoolV2\Exam;
use App\Models\SchoolV2\ExamCategory;
use App\Models\SchoolV2\PlanDetail;
use App\Models\SchoolV2\PlanExamDetail;
use App\Models\SchoolV2\PlanScheduleExam;

use DB;
use Session;


class ScheduleExamController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchoolV2');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$scheduleExams = DB::connection($ob->db)->table('schedule_exams')->orderBy('id', 'DESC')->get();
        $examCategory  = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory   = DB::connection($ob->db)->table('exams')->get();
    	
    	return view('newschool.schedule.question.view_code',  ['role' => $ob, 'v' => '3', 
                                                                'pageName' => 'Schedule Exam Code', 
                                                                'schedules' => $scheduleExams,
                                                                'category' => $examCategory, 'subCategory' =>$subCategory
                                                                ]);
    }


    public function create(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

        return view('newschool.schedule.question.create_code',  ['role' => $ob, 'v' => '3', 'pageName' => 'Schedule Exam Code', 
                                                                    'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode  = trim($request->cat_code);
        $subCode  = trim($request->ex_code);
        $examCode = trim($request->exam_code);
        $examName = trim($request->exam_name);

        $scheduleExams = DB::connection($ob->db)->table('schedule_exams')->where('sh_code', $examCode)->first();

        if(!empty($scheduleExams)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Schedule Exam Code already added..."]);
        }

        $insertStatus = DB::connection($ob->db)->table('schedule_exams')->insert(['sh_code'    => $examCode,
                                            'ct_code'    => $catCode,
                                            'ex_code'    => $subCode,
                                            'exam_name'  => $examName,
                                            'sh_date'    => date('Y-m-d H:i:s'),
                                            'sh_time'    => date('H:i:s'),
                                            'sh_status'  => '1',
                                            'created_at' => date('Y-m-d H:i:s'),
                                            'updated_at' => date('Y-m-d H:i:s')
                                            ]);

        if($insertStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Schedule Exam Code is added successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Schedule Exam Code not is added..."]);


    }

    public function edit(Request $request, $code)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCategory  = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory   = DB::connection($ob->db)->table('exams')->get();
        $scheduleCode  = base64_decode($code);
        $scheduleExams = DB::connection($ob->db)->table('schedule_exams')->where('sh_code', $scheduleCode)->first();

        if(empty($scheduleExams)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Schedule Exam Code is Not Found..."]);
        }


        return view('newschool.schedule.question.edit_code',  ['role' => $ob, 'v' => '3', 'pageName' => 'Schedule Exam Code', 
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
        $scheduleExams = DB::connection($ob->db)->table('schedule_exams')->where('sh_code', $examCode)->first();

        if(!empty($scheduleExams)) {
          
            $updateStatus = DB::connection($ob->db)->table('schedule_exams')->where('sh_code', $examCode)->update([
                                            'ct_code'    => $catCode,
                                            'ex_code'    => $subCode,
                                            'exam_name'  => $examName,
                                            'updated_at' => date('Y-m-d H:i:s')
                                            ]);

            if($updateStatus) {
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Schedule Exam Code is updated successfully.."]);
            }
            else
            {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Schedule Exam Code not is updated..."]);
            }
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Schedule Exam Code not is Found..."]);
    }
}