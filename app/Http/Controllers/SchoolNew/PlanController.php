<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\SchoolV2\ScheduleExam;
use App\Models\SchoolV2\ScheduleExamQuestion;
use App\Models\SchoolV2\ScheduleExamResult;

use App\Models\SchoolV2\Exam;
use App\Models\SchoolV2\Language;
use App\Models\SchoolV2\ExamCategory;
use App\Models\SchoolV2\PlanDetail;
use App\Models\SchoolV2\PlanExamDetail;

use App\Models\SchoolV2\PlanDailyTask;
use App\Models\SchoolV2\PlanModelExam;
use App\Models\SchoolV2\PlanOnlineExam;
use App\Models\SchoolV2\PlanScheduleExam;

use DB;
use Session;
use Log;
class PlanController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchoolV2');
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();
        

        return view('newschool.plan.detail.view_one',  ['role' => $ob, 'v' => '5', 'pageName'    => 'Plan Detail', 'category'    => $examCategory, 
                                                                              'subCategory' => $subCategory ]);      
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $boardCode    = trim($request->cat_code);
        $standardCode = trim($request->ex_code);
        $boardName    = "-";
        $standardName = "-";

        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();
        $planDetails  = DB::connection($ob->db)->table('plan_details')->select('plan_details.*')
                                                ->leftJoin('plan_exam_details', function($join)
                                                         {
                                                             $join->on('plan_exam_details.plan_code', '=', 'plan_details.plan_code');
                                                         })

                                                ->where('plan_details.plan_course', $boardCode)
                                                ->where('plan_exam_details.ct_code', $boardCode)
                                                ->where('plan_exam_details.ex_code', $standardCode)
                                                ->orderby('plan_details.plan_code', 'DESC')->get();


        if(count($examCategory) > 0){
            foreach ($examCategory as $cat) {
                if($cat->ct_code == $boardCode){
                    $boardName = $cat->ct_name;
                }
            }
        }

        if(count($subCategory) > 0){
            foreach ($subCategory as $cat) {
                if($cat->ex_code == $standardCode){
                    $standardName = $cat->ex_name;
                }
            }
        }
        
       	return view('newschool.plan.detail.view_two',  ['role' => $ob, 'v' => '5', 'pageName'    => 'Plan Detail', 'boardCode' => $boardCode, 'boardName' => $boardName,
       																	      'standardCode' => $standardCode, 'standardName' => $standardName, 
                                                                              'planDetails' => $planDetails]);      
    }

    public function create(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        //$id = base64_decode($id);

        $examCategories = DB::connection($ob->db)->table('exam_categories')->where('ct_status', '1')->get();
        $subCategories  = DB::connection($ob->db)->table('exams')->get();
        $languages      = DB::connection($ob->db)->table('languages')->where('ln_status', '1')->get();
        $v = 5;
        $pageName = 'Plan Detail';

        return view('newschool.plan.detail.entry', ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Detail', 'examCategories' => $examCategories,
                                                        'subCategories' => $subCategories, 
                                                        'languages' => $languages]);
    }

    public function edit(Request $request, $id)
    {
        $ob = GetCommon::getUserDetails($request);
        $id = base64_decode($id);

        $planDetail     = DB::connection($ob->db)->table('plan_details')->where('id', $id)->first();
        $examCategories = DB::connection($ob->db)->table('exam_categories')->where('ct_status', '1')->get();
        $subCategories  = DB::connection($ob->db)->table('exams')->get();

        if(empty($planDetail)) {
            return "Plan Not Found......";
        }

        $planCode       = $planDetail->plan_code;
        $planExamDetail = DB::connection($ob->db)->table('plan_exam_details')->where('plan_code', $planCode)->first();
        $ctCode = $planExamDetail->ct_code;
        $exCode = $planExamDetail->ex_code;

        return view('newschool.plan.detail.edit',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Detail', 'planDetail' => $planDetail,
                                                    'examCategories' => $examCategories, 'subCategories' => $subCategories,
                                                    'ctCode' => $ctCode, 'exCode' => $exCode]); 
    }

    public function changeStatus(Request $request, $id, $code)
    {
        $ob = GetCommon::getUserDetails($request);
        $id = base64_decode($id);

        if(empty($id) && empty($code)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' =>"Data Not Found......"]); 
        }

        $planDetail  = DB::connection($ob->db)->table('plan_details')->where('id', $id)->first();

        if(empty($planDetail)) {
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' =>"Data Not Found......"]);
        }

        if($code == 2) {
            if(strtotime($planDetail->plan_start_date) < strtotime(date('Y-m-d'))) {
                if(strtotime($planDetail->plan_end_date) < strtotime(date('Y-m-d'))) {
                    return redirect()->back()->with('Result', [ 'Status' => false, 'Message' =>"Plan Date Expired......"]); 
                }
            }
        }

        $insertStatus = DB::connection($ob->db)->table('plan_details')->where('id', $id)->update(['plan_status' => $code, 
                                                                'updated_at' => date('Y-m-d H:i:s')]);

        if($insertStatus) {
             return redirect()->back()->with('Result', [ 'Status' => true, 'Message' =>"Plan Status Changed......"]); 
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' =>"Plan Status is not Changed......"]); 
    }

    public function changeResultStatus(Request $request, $id, $code)
    {
        $ob = GetCommon::getUserDetails($request);
        $id = base64_decode($id);

        if(empty($id) && empty($code)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' =>"Data Not Found......"]); 
        }

        $planDetail  = DB::connection($ob->db)->table('plan_details')->where('id', $id)->first();
        if(empty($planDetail)){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' =>"Data Not Found......"]);
        }

        $insertStatus = DB::connection($ob->db)->table('plan_details')->where('id', $id)
                                        ->update(['result_status' => $code, 'updated_at' => date('Y-m-d H:i:s')]);

        if($insertStatus) {
             return redirect()->back()->with('Result', [ 'Status' => true, 'Message' =>"Leader Board Publish Status Changed......"]); 
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' =>"Leader Board Publish is not Changed......"]); 
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        //Log::info($request->all());
        $this->validate($request,[
            "plan_name"              => "required",
            "plan_amount"            => "required",
            "plan_type"              => "required",
            "plan_days"              => "sometimes|nullable|integer",
            "start_date"             => "required",
            "end_date"               => "required",
            "subscribe_date"         => "required",
            "subscribe_time"         => "required",
            "examcategory_code"      => "required",
            "examsubcategory_code"   => "required",
            "register_title"         => "required",
            "register_sub_title"     => "required",
            "timer_info"             => "required",
            "timer_info_status"      => "required",
            "payment_instruction"    => "required",
            "payment_action_name"    => "required",
            "question_timer_instruction"    => "required",
            "exam_delay_minutes"     => "required",
            "analytics_status"       => "required",
            "explanation_status"     => "required",
            "feedback_status"        => "required",
            "analytics_timer_status" => "required",
            "sub_title"              => "required",
            "sub_title_size"         => "required",
            "sub_title_color"        => "required",
            "title_color"            => "required",
            "title_size"             => "required",
            "view_action_name"       => "required",
            "view_action_color"      => "required",
            "back_color"             => "required",
            "action_text_size"       => "required",
            "action_color"           => "required",
            "tag_one"                => "required",
            "tag_one_size"           => "required",
            "tag_one_color"          => "required",
            "tag_one_text_color"     => "required",
            "tag_two"                => "required",
            "tag_two_size"           => "required",
            "tag_two_color"          => "required",
            "tag_two_text_color"     => "required"
        ]);  

        $pl_name        = trim($request->plan_name); 
        $pl_amount      = trim($request->plan_amount);
        $pl_type        = trim($request->plan_type);
        $pl_days        = (!empty(trim($request->plan_days)))?trim($request->plan_days):0;        
        $start_date     = trim($request->start_date);
        $end_date       = trim($request->end_date);

        $subscribe_date             = trim($request->subscribe_date);
        $subscribe_time             = trim($request->subscribe_time);
        $register_title             = trim($request->register_title);
        $register_sub_title         = trim($request->register_sub_title);
        $timer_info_status          = trim($request->timer_info_status);
        $timer_info                 = trim($request->timer_info);
        $payment_instruction        = trim($request->payment_instruction);
        $payment_action_name        = trim($request->payment_action_name);
        $question_timer_instruction = trim($request->question_timer_instruction);
        $exam_delay_minutes         = trim($request->exam_delay_minutes);

        $analyticsStatus      = trim($request->analytics_status);
        $analyticsTimerStatus = trim($request->analytics_timer_status);
        $explanationStatus    = trim($request->explanation_status);
        $feedbackStatus       = trim($request->feedback_status);

        $ct_code        = trim($request->examcategory_code);
        $ex_code        = trim($request->examsubcategory_code);

        $sub_title              = trim($request->sub_title);
        $sub_title_size         = trim($request->sub_title_size);
        $sub_title_color        = trim($request->sub_title_color);
        $title_color            = trim($request->title_color);
        $title_size             = trim($request->title_size);
        $view_action_name       = trim($request->view_action_name);
        $view_action_text_size  = trim($request->view_action_text_size);
        $view_action_color      = trim($request->view_action_color);
        $back_color             = trim($request->back_color);
        $action_text_size       = trim($request->action_text_size);
        $action_color           = trim($request->action_color);
        $plan_icon              = trim($request->plan_icon);
        $tag_one                = trim($request->tag_one);
        $tag_one_size           = trim($request->tag_one_size);
        $tag_one_color          = trim($request->tag_one_color);
        $tag_one_text_color     = trim($request->tag_one_text_color);
        $tag_two                = trim($request->tag_two);
        $tag_two_size           = trim($request->tag_two_size);
        $tag_two_color          = trim($request->tag_two_color);
        $tag_two_text_color     = trim($request->tag_two_text_color);

        $on_ex_status   = isset($request->online_exam_status)?$request->online_exam_status:'off';
        $md_ex_status   = isset($request->model_exam_status)?$request->model_exam_status:'off';
        $dy_ex_status   = isset($request->daily_exam_status)?$request->daily_exam_status:'off';
        $sh_ex_status   = isset($request->schedule_exam_status)?$request->schedule_exam_status:'off';
        $li_ex_status   = isset($request->live_exam_status)?$request->live_exam_status:'off';
        $mat_status     = isset($request->material_status)?$request->material_status:'off';

        $discount_type  = trim($request->discount_type);
        $discount_value = trim($request->discount_value);
        $offer_type     = trim($request->offer_type);
        $offer_value    = trim($request->offer_value);

        

        $pl_codes = DB::connection($ob->db)->table('plan_details')->orderBy('id', 'DESC')->first();
        $pl_code = 'PLA'.date('Ym').'D001';
        if(!empty($pl_codes))
        {
            $temp       = explode('PLA', $pl_codes->plan_code);
            $newTemp    = explode('D', $temp[1]);
            $newTemp[1] = intval($newTemp[1]) + 1;
            $pl_code    = 'PLA'.date('Ym').'D';
            if(intval($newTemp[1]) < 10)
                $pl_code .= '00';
            $pl_code .= intval($newTemp[1]);
        }

        //change black color codes
        $sub_title_color     = ($sub_title_color == "black")? "#000000" : $sub_title_color;
        $title_color         = ($title_color == "black")? "#000000" : $title_color;
        $view_action_color   = ($view_action_color == "black")? "#000000" : $view_action_color;
        $back_color          = ($back_color == "black")? "#000000" : $back_color;
        $action_color        = ($action_color == "black")? "#000000" : $action_color;
        $tag_one_color       = ($tag_one_color == "black")? "#000000" : $tag_one_color;
        $tag_one_text_color  = ($tag_one_text_color == "black")? "#000000" : $tag_one_text_color;
        $tag_two_color       = ($tag_two_color == "black")? "#000000" : $tag_two_color;
        $tag_two_text_color  = ($tag_two_text_color == "black")? "#000000" : $tag_two_text_color;

        //change white color codes
        $sub_title_color     = ($sub_title_color == "white")? "#FFFFFF" : $sub_title_color;
        $title_color         = ($title_color == "white")? "#FFFFFF" : $title_color;
        $view_action_color   = ($view_action_color == "white")? "#FFFFFF" : $view_action_color;
        $back_color          = ($back_color == "white")? "#FFFFFF" : $back_color;
        $action_color        = ($action_color == "white")? "#FFFFFF" : $action_color;
        $tag_one_color       = ($tag_one_color == "white")? "#FFFFFF" : $tag_one_color;
        $tag_one_text_color  = ($tag_one_text_color == "white")? "#FFFFFF" : $tag_one_text_color;
        $tag_two_color       = ($tag_two_color == "white")? "#FFFFFF" : $tag_two_color;
        $tag_two_text_color  = ($tag_two_text_color == "white")? "#FFFFFF" : $tag_two_text_color;


        $iArray = array();
        $iArray = ['plan_code'     => $pl_code,
        'plan_name'     => $pl_name,
        'plan_duration' => $pl_type,
        'plan_amount'   => $pl_amount,
        'plan_course'   => $ct_code,
        'no_of_days'    => $pl_days,
        'plan_details'  => '-',
        'discount_type' => 0,  'discount' => '0.0',
        'offer_type'    => 0,  'offer'    => '0.0',
        'plan_start_date'      => date('Y-m-d', strtotime($start_date)),
        'plan_end_date'        => date('Y-m-d', strtotime($end_date)),
        'online_exam_status'   => ($on_ex_status == 'on')?1:0,
        'model_exam_status'    => ($md_ex_status == 'on')?1:0,
        'daily_exam_status'    => ($dy_ex_status == 'on')?1:0,
        'live_exam_status'     => ($li_ex_status == 'on')?1:0,
        'schedule_exam_status' => ($sh_ex_status == 'on')?1:0,
        'material_status'      => ($mat_status == 'on')?1:0,
        'analytics_status'       => $analyticsStatus,
        'analytics_timer_status' => $analyticsTimerStatus,
        'explanation_status'     => $explanationStatus,
        'feedback_status'     => $feedbackStatus,
        'plan_subscribe_date' => date('Y-m-d', strtotime($subscribe_date)). " " .$subscribe_time,
        'register_title'      => $register_title,
        'register_sub_title'  => $register_sub_title,
        'timer_info_status'   => $timer_info_status,
        'timer_info'          => $timer_info,
        'payment_instruction' => $payment_instruction,
        'payment_action_name'        => $payment_action_name,
        'question_timer_instruction' => $question_timer_instruction,
        'exam_start_delay_minutes'   => $exam_delay_minutes,
        'plan_action_name'           => "View Details",
        'sub_title'              => $sub_title,
        'sub_title_size'         => $sub_title_size,
        'sub_title_color'        => $sub_title_color,
        'title_color'            => $title_color,
        'title_size'             => $title_size,
        'view_action_name'       => $view_action_name,
        'view_action_color'      => $view_action_color,
        'view_action_text_color' => $view_action_text_size,
        'back_color'             => $back_color,
        'action_text_size'       => $action_text_size,
        'action_color'           => $action_color,
        'plan_icon'              => ($plan_icon == "")?"-":$plan_icon,
        'tag_one'                => $tag_one,
        'tag_one_size'           => $tag_one_size,
        'tag_one_color'          => $tag_one_color,
        'tag_one_text_color'     => $tag_one_text_color,
        'tag_two'                => $tag_two,
        'tag_two_size'           => $tag_two_size,
        'tag_two_color'          => $tag_two_color,
        'tag_two_text_color'     => $tag_two_text_color,
        'created_at'             => date('Y-m-d H:i:s'),
        'updated_at'             => date('Y-m-d H:i:s'),
        'plan_gst'               => (!empty($request->plan_gst))?$request->gst:'0.0',
        'new_plan'               => '1' ];
        
        $insertStatus = DB::connection($ob->db)->table('plan_details')->save();

        if($insertStatus)
        {
            $newInsertStatus =  DB::connection($ob->db)->table('plan_exam_details')
                                                        ->insert(['plan_code' => $pl_code, 'ct_code' => $ct_code, 'ex_code' => $ex_code,
                                                'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);

            if($newInsertStatus){
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan is created Successfully......"]);
            }
            else {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Plan is Partially created......"]);
            }
        }

          return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Plan is not created......"]);
    }

    public function update(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        //Log::info($request->all());
        $this->validate($request,[
            "planCode"               => "required",
            "plan_name"              => "required",
            "plan_amount"            => "required",
            "plan_type"              => "required",
            "plan_days"              => "sometimes|nullable|integer",
            "start_date"             => "required",
            "end_date"               => "required",
            "subscribe_date"         => "required",
            "subscribe_time"         => "required",
            "examcategory_code"      => "required",
            "examsubcategory_code"   => "required",
            "register_title"         => "required",
            "register_sub_title"     => "required",
            "timer_info"             => "required",
            "timer_info_status"      => "required",
            "payment_instruction"    => "required",
            "payment_action_name"    => "required",
            "question_timer_instruction"    => "required",
            "exam_delay_minutes"     => "required",
            "analytics_status"       => "required",
            "explanation_status"     => "required",
            "feedback_status"        => "required",
            "analytics_timer_status" => "required",
            "sub_title"              => "required",
            "sub_title_size"         => "required",
            "sub_title_color"        => "required",
            "title_color"            => "required",
            "title_size"             => "required",
            "view_action_name"       => "required",
            "view_action_color"      => "required",
            "back_color"             => "required",
            "action_text_size"       => "required",
            "action_color"           => "required",
            "tag_one"                => "required",
            "tag_one_size"           => "required",
            "tag_one_color"          => "required",
            "tag_one_text_color"     => "required",
            "tag_two"                => "required",
            "tag_two_size"           => "required",
            "tag_two_color"          => "required",
            "tag_two_text_color"     => "required"
        ]);  

        $pl_code        = trim($request->planCode); 
        $pl_name        = trim($request->plan_name); 
        $pl_amount      = trim($request->plan_amount);
        $pl_type        = trim($request->plan_type);
        $pl_days        = (!empty(trim($request->plan_days)))?trim($request->plan_days):0;        
        $start_date     = trim($request->start_date);
        $end_date       = trim($request->end_date);

        $subscribe_date             = trim($request->subscribe_date);
        $subscribe_time             = trim($request->subscribe_time);
        $register_title             = trim($request->register_title);
        $register_sub_title         = trim($request->register_sub_title);
        $timer_info_status          = trim($request->timer_info_status);
        $timer_info                 = trim($request->timer_info);
        $payment_instruction        = trim($request->payment_instruction);
        $payment_action_name        = trim($request->payment_action_name);
        $question_timer_instruction = trim($request->question_timer_instruction);
        $exam_delay_minutes         = trim($request->exam_delay_minutes);

        $analyticsStatus      = trim($request->analytics_status);
        $analyticsTimerStatus = trim($request->analytics_timer_status);
        $explanationStatus    = trim($request->explanation_status);
        $feedbackStatus       = trim($request->feedback_status);

        $ct_code        = trim($request->examcategory_code);
        $ex_code        = trim($request->examsubcategory_code);

        $sub_title              = trim($request->sub_title);
        $sub_title_size         = trim($request->sub_title_size);
        $sub_title_color        = trim($request->sub_title_color);
        $title_color            = trim($request->title_color);
        $title_size             = trim($request->title_size);
        $view_action_name       = trim($request->view_action_name);
        $view_action_text_size  = trim($request->view_action_text_size);
        $view_action_color      = trim($request->view_action_color);
        $back_color             = trim($request->back_color);
        $action_text_size       = trim($request->action_text_size);
        $action_color           = trim($request->action_color);
        $plan_icon              = trim($request->plan_icon);
        $tag_one                = trim($request->tag_one);
        $tag_one_size           = trim($request->tag_one_size);
        $tag_one_color          = trim($request->tag_one_color);
        $tag_one_text_color     = trim($request->tag_one_text_color);
        $tag_two                = trim($request->tag_two);
        $tag_two_size           = trim($request->tag_two_size);
        $tag_two_color          = trim($request->tag_two_color);
        $tag_two_text_color     = trim($request->tag_two_text_color);

        $on_ex_status   = isset($request->online_exam_status)?$request->online_exam_status:'off';
        $md_ex_status   = isset($request->model_exam_status)?$request->model_exam_status:'off';
        $dy_ex_status   = isset($request->daily_exam_status)?$request->daily_exam_status:'off';
        $sh_ex_status   = isset($request->schedule_exam_status)?$request->schedule_exam_status:'off';
        $li_ex_status   = isset($request->live_exam_status)?$request->live_exam_status:'off';
        $mat_status     = isset($request->material_status)?$request->material_status:'off';

        $discount_type  = trim($request->discount_type);
        $discount_value = trim($request->discount_value);
        $offer_type     = trim($request->offer_type);
        $offer_value    = trim($request->offer_value);

       $planDetails = DB::connection($ob->db)->table('plan_details')->where('plan_code', $pl_code)->first();

        if(empty($planDetails)) {
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Plan Code is Not Found......"]);
        }
        

        //change black color codes
        $sub_title_color     = ($sub_title_color == "black")? "#000000" : $sub_title_color;
        $title_color         = ($title_color == "black")? "#000000" : $title_color;
        $view_action_color   = ($view_action_color == "black")? "#000000" : $view_action_color;
        $back_color          = ($back_color == "black")? "#000000" : $back_color;
        $action_color        = ($action_color == "black")? "#000000" : $action_color;
        $tag_one_color       = ($tag_one_color == "black")? "#000000" : $tag_one_color;
        $tag_one_text_color  = ($tag_one_text_color == "black")? "#000000" : $tag_one_text_color;
        $tag_two_color       = ($tag_two_color == "black")? "#000000" : $tag_two_color;
        $tag_two_text_color  = ($tag_two_text_color == "black")? "#000000" : $tag_two_text_color;

        //change white color codes
        $sub_title_color     = ($sub_title_color == "white")? "#FFFFFF" : $sub_title_color;
        $title_color         = ($title_color == "white")? "#FFFFFF" : $title_color;
        $view_action_color   = ($view_action_color == "white")? "#FFFFFF" : $view_action_color;
        $back_color          = ($back_color == "white")? "#FFFFFF" : $back_color;
        $action_color        = ($action_color == "white")? "#FFFFFF" : $action_color;
        $tag_one_color       = ($tag_one_color == "white")? "#FFFFFF" : $tag_one_color;
        $tag_one_text_color  = ($tag_one_text_color == "white")? "#FFFFFF" : $tag_one_text_color;
        $tag_two_color       = ($tag_two_color == "white")? "#FFFFFF" : $tag_two_color;
        $tag_two_text_color  = ($tag_two_text_color == "white")? "#FFFFFF" : $tag_two_text_color;

        //Updates
        $updateStatus = DB::connection($ob->db)->table('plan_details')->where('plan_code', $pl_code)
                            ->update([ 'plan_name'                   => $pl_name,
                                        'plan_duration'              => $pl_type,
                                        'plan_amount'                => $pl_amount,
                                        'plan_course'                => $ct_code,
                                        'no_of_days'                 => $pl_days,
                                        'discount_type'              => $discount_type,
                                        'discount'                   => (empty($discount_value))?$discount_value:'0.0',
                                        'offer_type'                 => intval($offer_type),
                                        'offer'                      => (empty($offer_value))?$offer_value:'0.0',
                                        'plan_start_date'            => date('Y-m-d', strtotime($start_date)),
                                        'plan_end_date'              => date('Y-m-d', strtotime($end_date)),
                                        'online_exam_status'         => ($on_ex_status == 'on')?1:0,
                                        'model_exam_status'          => ($md_ex_status == 'on')?1:0,
                                        'daily_exam_status'          => ($dy_ex_status == 'on')?1:0,
                                        'live_exam_status'           => ($li_ex_status == 'on')?1:0,
                                        'schedule_exam_status'       => ($sh_ex_status == 'on')?1:0,
                                        'material_status'            => ($mat_status == 'on')?1:0,
                                        'analytics_status'           => $analyticsStatus,
                                        'analytics_timer_status'     => $analyticsTimerStatus,
                                        'explanation_status'         => $explanationStatus,
                                        'feedback_status'            => $feedbackStatus,
                                        'plan_subscribe_date'        => date('Y-m-d', strtotime($subscribe_date)). " " .$subscribe_time,
                                        'register_title'             => $register_title,
                                        'register_sub_title'         => $register_sub_title,
                                        'timer_info_status'          => $timer_info_status,
                                        'timer_info'                 => $timer_info,
                                        'payment_instruction'        => $payment_instruction,
                                        'payment_action_name'        => $payment_action_name,
                                        'question_timer_instruction' => $question_timer_instruction,
                                        'exam_start_delay_minutes'   => $exam_delay_minutes,
                                        'plan_action_name'           => "View Details",
                                        'sub_title'                  => $sub_title,
                                        'sub_title_size'             => $sub_title_size,
                                        'sub_title_color'            => $sub_title_color,
                                        'title_color'                => $title_color,
                                        'title_size'                 => $title_size,
                                        'view_action_name'           => $view_action_name,
                                        'view_action_color'          => $view_action_color,
                                        'view_action_text_color'     => $view_action_text_size,
                                        'back_color'                 => $back_color,
                                        'action_text_size'           => $action_text_size,
                                        'action_color'               => $action_color,
                                        'plan_icon'                  => ($plan_icon == "")?"-":$plan_icon,
                                        'tag_one'                    => $tag_one,
                                        'tag_one_size'               => $tag_one_size,
                                        'tag_one_color'              => $tag_one_color,
                                        'tag_one_text_color'         => $tag_one_text_color,
                                        'tag_two'                    => $tag_two,
                                        'tag_two_size'               => $tag_two_size,
                                        'tag_two_color'              => $tag_two_color,
                                        'tag_two_text_color'         => $tag_two_text_color,
                                        'plan_gst'                   => (!empty($request->plan_gst))?$request->gst:'0.0',
                                        'updated_at'                 => date('Y-m-d H:i:s')
                            ]);

    

        if($updateStatus)
        {

            $planExamDetail  = new PlanExamDetail($ob->db);
            $planExamDetails = $planExamDetail->where('plan_code', $pl_code)->first();

            if(empty($planExamDetails)) {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Plan is Partially updated......"]);
            }

            $newUpdateStatus = $planExamDetail->where('plan_code', $pl_code)
                                ->update([
                                    'ct_code' => $ct_code,
                                    'ex_code' => $ex_code,
                                    'updated_at' => date('Y-m-d H:i:s')
                                ]);

            if($newUpdateStatus){
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan is updated Successfully......"]);
            }
            else {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Plan is Partially updated......"]);
            }
        }

          return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Plan is not updated......"]);
    }
}