<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\Language;
use App\Models\Aspirant\Staging\SubjectDetail;
use App\Models\Aspirant\Staging\ChapterDetail;
use App\Models\Aspirant\Staging\ExamCategory;

use App\Models\Aspirant\Staging\DailyTask;
use App\Models\Aspirant\Staging\OnlineExam;
use App\Models\Aspirant\Staging\ModelExam;
use App\Models\Aspirant\Staging\ScheduleExam;

use DB;

class BoardController extends Controller
{
	public function __construct() {
        $this->middleware('validAspirant');
    }

    public function getExam(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $catCode = trim($request->cat_code);
        $subCategory  = DB::connection($ob->db)->table('exams')->where('ct_code', $catCode)->get();

        $str = "<option value =''>---Select sub Category--</option>";
        if(count($subCategory) > 0) {
            foreach($subCategory as $ext) {
                $str .= "<option value ='".$ext->ex_code."'>".$ext->ex_code."--".$ext->ex_name."</option>";
            }
        }
        
        echo $str;
    }

    public function getSubject(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $lnCode   = trim($request->ln_code);
        $subDetail  = DB::connection($ob->db)->table('subject_details')->where('ln_code', $lnCode)->where('sb_status', '1')->get();

        $str = "<option value =''>---Select Subject--</option>";
        if(count($subDetail) > 0) {
            foreach($subDetail as $ext) {
                $str .= "<option value ='".$ext->trans_id."'>".$ext->sb_name."</option>";
            }
        }
        
        echo $str;
    }

    public function getChapter(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $transId  = trim($request->sb_code);
        $chapDetail  = DB::connection($ob->db)->table('chapter_details')->where('sb_code', $transId)->where('ch_status', '1')->get();

        $str = "<option value =''>---Select Chapter--</option>";
        if(!empty($chapDetail))
        {
            foreach($chapDetail as $ext)
            {
                $str .= "<option value ='".$ext->ch_code."'>".$ext->ch_name."</option>";
            }
        }
        
        echo $str;
    }

    public function getExamCodes(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode = trim($request->cat_code);
        $exCode  = trim($request->ex_code);
        $exType  = trim($request->ex_type);
        $str     = "<option value =''>---Select Exam Code--</option>";
        

        if($exType == "DAILY_TASK")
        {
           
            $examCodes = DB::connection($ob->db)->table('dail_tasks')->where('ct_code', $catCode)->where('ex_code', $exCode)
                                                    ->orderby('dy_code', 'ASC')->get();

            if(!empty($examCodes)) {
                foreach($examCodes as $ext) {
                    $str .= "<option value ='".$ext->dy_code."'>".$ext->dy_code."-".$ext->dy_name."</option>";
                }
            }
        }
        else if($exType == "MODEL_EXAM")
        {
            
            $examCodes =DB::connection($ob->db)->table('model_exams')->where('ct_code', $catCode)->where('ex_code', $exCode)
                                        ->orderby('mq_code', 'ASC')->get();

            if(!empty($examCodes)) {
                foreach($examCodes as $ext) {
                    $str .= "<option value ='".$ext->mq_code."'>".$ext->mq_code."-".$ext->mq_name."</option>";
                }
            }
        }
        else if($exType == "ONLINE_EXAM")
        {
           
            $examCodes = DB::connection($ob->db)->table('online_exams')->where('ct_code', $catCode)->where('ex_code', $exCode)
                                        ->orderby('on_code', 'ASC')->get();

            if(!empty($examCodes)) {
                foreach($examCodes as $ext) {
                    $str .= "<option value ='".$ext->on_code."'>".$ext->on_code."-".$ext->on_name."</option>";
                }
            }
        }
        else if($exType == "SCHEDULE_EXAM")
        {
        
            $examCodes = DB::connection($ob->db)->table('schedule_exams')->where('ct_code', $catCode)->where('ex_code', $exCode)
                                                    ->orderby('sh_code', 'ASC')->get();

            if(!empty($examCodes)) {
                foreach($examCodes as $ext) {
                    $str .= "<option value ='".$ext->sh_code."'>".$ext->sh_code."-".$ext->exam_name."</option>";
                }
            }
        }
        

        echo $str;
    }
}