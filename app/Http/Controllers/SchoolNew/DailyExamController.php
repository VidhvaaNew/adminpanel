<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\SchoolV2\DailyTask;
use App\Models\SchoolV2\DailyTaskQuestion;
use App\Models\SchoolV2\DailyTaskResult;

use App\Models\SchoolV2\Exam;
use App\Models\SchoolV2\ExamCategory;
use App\Models\SchoolV2\PlanDetail;
use App\Models\SchoolV2\PlanExamDetail;
use App\Models\SchoolV2\PlanDailyTask;

use DB;
use Session;


class DailyExamController extends Controller
{
    public $version = '8';
	public function __construct()
    {
        $this->middleware('validSchoolV2');
        
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $scheduleExams = DB::connection($ob->db)->table('daily_tasks')->orderBy('id', 'DESC')->get();
        $examCategory  = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory   = DB::connection($ob->db)->table('exams')->get();
    	
    	return view('newschool.daily.question.view_code',  ['role' => $ob, 'v' => $this->version, 
                                                                'pageName' => 'Daily Task Code' , 
                                                                'schedules' => $scheduleExams,
                                                                'category' => $examCategory, 'subCategory' =>$subCategory
                                                                ]);
    }


    public function create(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCategory  = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory   = DB::connection($ob->db)->table('exams')->get();

        //print "<pre>";
        //print_r($subCategory);

        return view('newschool.daily.question.create_code',  ['role' => $ob, 'v' => $this->version, 'pageName' => 'Daily Task Code' , 
                                                                    'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode  = trim($request->cat_code);
        $subCode  = trim($request->ex_code);
        $examCode = trim($request->exam_code);
        $examName = trim($request->exam_name);

        $scheduleExams = DB::connection($ob->db)->table('daily_tasks')->where('dy_code', $examCode)->first();

        if(!empty($scheduleExams)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Online Exam Code already added..."]);
        }

        $insertStatus = DB::connection($ob->db)->table('daily_tasks')->insert(['dy_code'    => $examCode,
                                            'ct_code'    => $catCode,
                                            'ex_code'    => $subCode,
                                            'dy_name'    => $examName,
                                            'dy_date'    => date('Y-m-d H:i:s'),
                                            'dy_time'    => date('H:i:s'),
                                            'dy_status'  => '1',
                                            'created_at' => date('Y-m-d H:i:s'),
                                            'updated_at' => date('Y-m-d H:i:s')
                                            ]);

        if($insertStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Daily Task Code is added successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Daily Task Code not is added..."]);


    }

    public function edit(Request $request, $code)
    {
        $ob = GetCommon::getUserDetails($request);
        $scheduleCode = base64_decode($code);
        $examCategory  = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory   = DB::connection($ob->db)->table('exams')->get();
        $scheduleExams = DB::connection($ob->db)->table('daily_tasks')->where('dy_code', $scheduleCode)->first();

        if(empty($scheduleExams)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Daily Task Code is Not Found..."]);
        }


        return view('newschool.daily.question.edit_code',  ['role' => $ob, 'v' => $this->version, 'pageName' => 'Daily Task Code' , 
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
        $examDate = trim($request->exam_date);
        $examTime = trim($request->exam_time);
        $examCode = base64_decode($examCode);
        $scheduleExams = DB::connection($ob->db)->table('daily_tasks')->where('dy_code', $examCode)->first();

        if(!empty($scheduleExams)) {
          
            $updateStatus = DB::connection($ob->db)->table('daily_tasks')->where('dy_code', $examCode)->update([
                                            'ct_code'    => $catCode,
                                            'ex_code'    => $subCode,
                                            'dy_name'    => $examName,
                                            'dy_date'    => $examDate." ".$examTime,
                                            'dy_time'    => $examTime,
                                            'updated_at' => date('Y-m-d H:i:s')
                                            ]);

            if($updateStatus) {
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Daily Task Code is updated successfully.."]);
            }
            else
            {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Daily Task Code not is updated..."]);
            }
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Daily Task Code not is Found..."]);
    }
}