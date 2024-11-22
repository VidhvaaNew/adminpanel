<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;



use DB;

class BoardController extends Controller
{
    private $db = "prayer-db";
	public function __construct()
    {
        $this->middleware('validBible');
    }

    public function getExam(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode = trim($request->cat_code);  
        $subCategory  = DB::connection($this->db)->table('exams')->where('ct_code', $catCode)->get();

        $str = "<option value =''>---Select sub Category--</option>";
        if(!empty($subCategory))
        {
            foreach($subCategory as $ext)
            {
                $str .= "<option value ='".$ext->ex_code."'>".$ext->ex_code."--".$ext->ex_name."</option>";
            }
        }
        
        echo $str;
    }

    public function getSubject(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $lnCode   = trim($request->ln_code);
        $subDetail  = DB::connection($this->db)->table('subject_details')->where('ln_code', $lnCode)->where('sb_status', '1')->get();

        $str = "<option value =''>---Select Subject--</option>";
        if(!empty($subDetail))
        {
            foreach($subDetail as $ext)
            {
                $str .= "<option value ='".$ext->trans_id."'>".$ext->sb_name."</option>";
            }
        }
        
        echo $str;
    }

    public function getChapter(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $transId  = trim($request->sb_code);
        $chapDetail  = DB::connection($this->db)->table('chapter_details')->where('sb_code', $transId)->where('ch_status', '1')->get();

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

        switch ($exType) {
            case 'ONLINE_EXAM':
                $examCodes = DB::connection($this->db)->table('online_exams')->where('ct_code', $catCode)
                                        ->where('ex_code', $exCode)->orderby('on_code', 'ASC')->get();

                if(!empty($examCodes)) {
                    foreach($examCodes as $ext) {
                        $str .= "<option value ='".$ext->on_code."'>".$ext->on_code."-".$ext->on_name."</option>";
                    }
                }
                break;
            case 'SCHEDULE_EXAM':
                $examCodes = DB::connection($this->db)->table('schedule_exams')->where('ct_code', $catCode)
                                                ->where('ex_code', $exCode)->orderby('sh_code', 'ASC')->get();

                if(!empty($examCodes)) {
                    foreach($examCodes as $ext) {
                        $str .= "<option value ='".$ext->sh_code."'>".$ext->sh_code."-".$ext->exam_name."</option>";
                    }
                }
                break;
            
            default:
                // code...
                break;
        }
        
        echo $str;
    }

    public function getPlan(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode = ($request->has('cat_code')) ? trim($request->cat_code) : "";
        $exCode  = ($request->has('ex_code')) ? trim($request->ex_code) : "";
        $exType  = ($request->has('ex_type')) ? trim($request->ex_type) : "schedule";

        $planDetail = array();
        if($exType == "schedule"){
            $planDetail = DB::connection($this->db)
                        ->select("SELECT A.plan_code, A.plan_name FROM plan_exam_details as B
                                    LEFT JOIN plan_details as A ON A.plan_code = B.plan_code
                                    WHERE B.ct_code = '".$catCode."' and B.ex_code = '".$exCode."' 
                                            and A.schedule_exam_status = '1' ");
        }
        else if($catCode == "" && $exCode == "" && $exType == "all"){
            $planDetail = DB::connection($this->db)
                        ->select("SELECT A.plan_code, A.plan_name FROM plan_exam_details as B
                                    LEFT JOIN plan_details as A ON A.plan_code = B.plan_code
                                    ");
        }
        else if($exType == "all"){
            $planDetail = DB::connection($this->db)
                        ->select("SELECT A.plan_code, A.plan_name FROM plan_exam_details as B
                                    LEFT JOIN plan_details as A ON A.plan_code = B.plan_code
                                    WHERE B.ct_code = '".$catCode."' and B.ex_code = '".$exCode."' ");
        }
        
        $str = "<option value = ''>-----Select Plan-----</option>";
        foreach($planDetail as $plan) {
            $str .= "<option value ='".$plan->plan_code."'>".$plan->plan_code."-".$plan->plan_name."</option>";
        }

        echo $str;
    }

    public function getExamDate(Request $request)
    {
        $ob  = GetCommon::getUserDetails($request);
        $str = "";
        $planCode   = trim($request->plan_code);
        $planDetail = DB::connection($this->db)->table('plan_details')->where('plan_code', $planCode)->first();
        $exanDates  = array();
        $title      = "Online-";

        if(empty($planDetail)){
            return $str;
        }

        if($planDetail->online_exam_status == "1") {
            $examDates = DB::connection($this->db)->table('plan_online_exams')->where('plan_code', $planCode)->get();
            $title     = "Online-";
        }
        else if($planDetail->model_exam_status == "1"){
            $examDates = DB::connection($this->db)->table('plan_model_exams')->where('plan_code', $planCode)->get();
            $title     = "Model Exam-";
        }
        else if($planDetail->daily_exam_status == "1"){
            $examDates = DB::connection($this->db)->table('plan_daily_tasks')->where('plan_code', $planCode)->get();
            $title     = "DailyTask-";
        }
        else if($planDetail->schedule_exam_status == "1"){
            $examDates = DB::connection($this->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->get();
            $title     = "Schedule-";
        }

        if(count($examDates) > 0){
            foreach($examDates as $dates) {
                $dateAndTime = $dates->exam_date." ".$dates->exam_time;
                $str .= "<option value ='".$dates->id."'>". $title . "" .$dates->exam_name."-".$dateAndTime."</option>";
            }
        }

        echo $str;
    }
}