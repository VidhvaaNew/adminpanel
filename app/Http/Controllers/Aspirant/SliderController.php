<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\ImageUpload;
use DB;

class SliderController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
        $sliderDetail = DB::connection($ob->db)->table('dashboard_slider_details')->orderBy('img_status', 'DESC')->orderBy('img_order', 'ASC')->get();

    	return view('aspirant.notification.slider.view',  ['role' => $ob, 'v' => '6', 'pageName' => 'Slider Details', 'sliders' => $sliderDetail]);
    }

    public function create(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        return view('aspirant.notification.slider.create',  ['role' => $ob, 'v' => '6', 'pageName' => 'Slider Add']);
    }

    public function edit(Request $request, $imgCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $imgCode = base64_decode($imgCode);
        $sliderDetail = DB::connection($ob->db)->table('dashboard_slider_details')->where('img_code', $imgCode)->first();

        if(empty($sliderDetail)){
            return "No Image Code..";
        }

        $planCode   = $sliderDetail->plan_code;
        $planDetail = DB::connection($ob->db)->table('plan_details')->where('plan_status', '2')->get();

        $plans = [];
        if(!empty($planDetail)){
            foreach($planDetail as $plan){
                array_push($plans, ['plCode' => $plan->plan_code, 'plName' => $plan->plan_name]);
            }
        }

        $examCodes = [];

        if($planCode != "")
        {
            $scDetail = DB::connection($ob->db)->table('plan_schedule_exams')->where('plan_code', $planCode)->get();

            if(!empty($scDetail)){
                foreach($scDetail as $pl){
                    array_push($examCodes, ['id' => $pl->id, 'exDate1' => $pl->exam_date, 'exDate' => $pl->exam_date."-".$pl->exam_time, 'type' => 'Schedule' , 'name' => $pl->exam_name]);
                }
            }

            $onDetail = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->get();

            if(!empty($onDetail)){
                foreach($onDetail as $pl){
                    array_push($examCodes, ['id' => $pl->id, 'exDate1' => $pl->exam_date, 'exDate' => $pl->exam_date."-".$pl->exam_time, 'type' => 'Online' , 'name' => $pl->exam_name]);
                }
            }

            $daDetail = DB::connection($ob->db)->table('plan_daily_tasks')->where('plan_code', $planCode)->get();

            if(!empty($daDetail)){
                foreach($daDetail as $pl){
                    array_push($examCodes, ['id' => $pl->id, 'exDate1' => $pl->exam_date, 'exDate' => $pl->exam_date."-".$pl->exam_time, 'type' => 'DailyTask' , 'name' => $pl->exam_name]);
                }
            }
        }

        return view('aspirant.notification.slider.edit',  ['role' => $ob, 'v' => '6', 'pageName' => 'Slider Edit', 
                                                                                    'slider' => $sliderDetail, 
                                                                                    'imgCode' => $imgCode,
                                                                                    'plans' => $plans, 'examDates' => $examCodes]);
    }

    public function update(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $imgCode     = trim($request->img_code);
        $imgName     = trim($request->img_name);
        $imgAction   = trim($request->img_action);
        $imgCategory = trim($request->img_category);
        $imgType     = trim($request->img_type);
        $imgOrder    = trim($request->img_order);
        $imgStatus   = trim($request->img_status);
        $planCode    = trim($request->plan_code);
        $examId      = trim($request->exam_date);
        $sliderType  = trim($request->slider_type);
        $sliderPwd   = trim($request->slider_password);
        $examType    = trim($request->exam_type);

        if($sliderPwd != "PassW0rd"){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Invalid Password Value.."]);
        }

       
        $sliderDetail = DB::connection($ob->db)->table('dashboard_slider_details')->where('img_code', $imgCode)->first();

        $sliderUrl = "-";
        if(empty($sliderDetail)){
             return view('error.view',  ['errorMsg' => "No Image Code"]);
        }

        if($sliderType == "1")
        {
            if(is_file($request->file('new_image')) )
            {
                $file      = $request->file('new_image');
                //$sliderUrl = ImageUpload::addImage($imgCode, $file, 'slider/aspirant');
                $sliderUrl = ImageUpload::addS3Upload($imgCode, $file, '/dashboard_slider/careermate/');
            }
            else {
                $sliderUrl = $sliderDetail->img_url;
            }

            $examDate    = "2022-02-02";
            $examTime    = "00:00:00";
            $publishDate = "2022-02-02";
            $publishTime = "00:00:00";
            $ctCode      = "-";
            $exCode      = "-";
            $examCode    = "-";

            //Get Plan Detail
            if($imgCategory == "leaderboard")
            {
                if($examType == "Schedule"){
                    $examDetail = DB::connection($ob->db)->table('plan_schedule_exams')->select('exam_date','exam_time', 'schedule_exam_code',
                                    'publish_date', 'publish_time', 'ct_code', 'ex_code')->where('plan_code', $planCode)->where('id', $examId)->first();

                    if(!empty($examDetail))
                    {
                        $examDate    = $examDetail->exam_date;
                        $examTime    = $examDetail->exam_time;
                        $publishDate = $examDetail->publish_date;
                        $publishTime = $examDetail->publish_time;
                        $ctCode      = $examDetail->ct_code;
                        $exCode      = $examDetail->ex_code;
                        $examCode    = $examDetail->schedule_exam_code;
                    }
                }

                if($examType == "Online"){
                    $examDetail = DB::connection($ob->db)->table('plan_online_exams')->select('exam_date','exam_time', 'online_exam_code',
                        'publish_date', 'publish_time', 'ct_code', 'ex_code')->where('plan_code', $planCode)->where('id', $examId)->first();

                    if(!empty($examDetail))
                    {
                        $examDate    = $examDetail->exam_date;
                        $examTime    = $examDetail->exam_time;
                        $publishDate = $examDetail->publish_date;
                        $publishTime = $examDetail->publish_time;
                        $ctCode      = $examDetail->ct_code;
                        $exCode      = $examDetail->ex_code;
                        $examCode    = $examDetail->online_exam_code;
                    }
                }

                if($examType == "DailyTask"){
                    $examDetail = DB::connection($ob->db)->table('plan_daily_tasks')->select('exam_date','exam_time', 'daily_task_code',
                                    'publish_date', 'publish_time', 'ct_code', 'ex_code')->where('plan_code', $planCode)->where('id', $examId)->first();

                    if(!empty($examDetail))
                    {
                        $examDate    = $examDetail->exam_date;
                        $examTime    = $examDetail->exam_time;
                        $publishDate = $examDetail->publish_date;
                        $publishTime = $examDetail->publish_time;
                        $ctCode      = $examDetail->ct_code;
                        $exCode      = $examDetail->ex_code;
                        $examCode    = $examDetail->daily_task_code;
                    }
                }

            }

            $updateStatus = DB::connection($ob->db)->table('dashboard_slider_details')->where('img_code', $imgCode)
                                ->update([ 'img_name'      => $imgName,
                                            'img_url'      => $sliderUrl,
                                            'img_action'   => $imgAction,
                                            'img_category' => $imgCategory,
                                            'img_type'     => $imgType,
                                            'img_order'    => $imgOrder,
                                            'plan_code'    => $planCode,
                                            'exam_code'    => $examCode,
                                            'exam_date'    => $examDate,
                                            'exam_time'    => $examTime,
                                            'publish_date' => $publishDate,
                                            'publish_time' => $publishTime,
                                            'ct_code'      => $ctCode,
                                            'ct_name'      => "-",
                                            'ex_code'      => $exCode,
                                            'ex_name'      => "-",
                                            'img_status'   => $imgStatus
                                    ]);

            if($updateStatus) {
                
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Slider is updated successfully.."]);
            }
        }
        else if($sliderType == "2")
        {
            $deleteStatus = DB::connection($ob->db)->table('dashboard_slider_details')->where('img_code', $imgCode)->delete();

            if($deleteStatus) {
                return redirect('aspirant/slider/view')->with('Result', [ 'Status' => true, 'Message' => "Slider is deleted successfully.."]);
            }

        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Slider is not updated.."]);
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $imgCode     = trim($request->img_code);
        $imgName     = trim($request->img_name);
        $imgAction   = trim($request->img_action);
        $imgCategory = trim($request->img_category);
        $imgType     = trim($request->img_type);
        $imgStatus   = trim($request->img_status);
        $imgOrder    = trim($request->img_order);
        $planCode    = trim($request->plan_code);
        $examIdOne   = trim($request->exam_date);
        $sliderType  = trim($request->slider_type);
        $sliderPwd   = trim($request->slider_password);
        $examType    = trim($request->exam_type);

        if($sliderPwd != "PassW0rd"){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Invalid Password Value.."]);
        }
        
        $sliderUrl   = "-";
        $examDate    = "2022-02-02";
        $examTime    = "00:00:00";
        $publishDate = "2022-02-02";
        $publishTime = "00:00:00";
        $ctCode      = "-";
        $exCode      = "-";
        $imgCode     = "IMG1001";
        $examCode    = "-";

        $getId       = DB::connection($ob->db)->table('dashboard_slider_details')->orderBy('id', 'DESC')->limit(1)->get();

        if(!empty($getId))
        {
            if(sizeof($getId) > 0)
            {
                $examId   = $getId[0]->id;
                $idValue  = 10000;
                $id       = floatval($idValue) + floatval($examId) + 1;
                $imgCode = "IMG".$id;
            }
            
        }

        if(is_file($request->file('new_image')) )
        {
            $file      = $request->file('new_image');
            //$sliderUrl = ImageUpload::addImage($imgCode, $file, 'slider/aspirant');
            $sliderUrl = ImageUpload::addS3Upload($imgCode, $file, '/dashboard_slider/careermate/');
        }
        
 
        //Get Plan Detail
        if($imgCategory == "leaderboard")
        {
            if($examType == "Schedule"){
                $examDetail = DB::connection($ob->db)->table('plan_schedule_exams')->select('exam_date','exam_time', 'publish_date', 'schedule_exam_code',
                                'publish_time', 'ct_code', 'ex_code')->where('plan_code', $planCode)->where('id', $examIdOne)->first();

                if(!empty($examDetail))
                {
                    $examDate    = $examDetail->exam_date;
                    $examTime    = $examDetail->exam_time;
                    $publishDate = $examDetail->publish_date;
                    $publishTime = $examDetail->publish_time;
                    $ctCode      = $examDetail->ct_code;
                    $exCode      = $examDetail->ex_code;
                    $examCode    = $examDetail->schedule_exam_code;
                }
            }

            if($examType == "Online"){
                $examDetail = DB::connection($ob->db)->table('plan_online_exams')->select('exam_date','exam_time', 'publish_date', 'online_exam_code',
                            'publish_time', 'ct_code', 'ex_code')->where('plan_code', $planCode)->where('id', $examIdOne)->first();

                if(!empty($examDetail))
                {
                    $examDate    = $examDetail->exam_date;
                    $examTime    = $examDetail->exam_time;
                    $publishDate = $examDetail->publish_date;
                    $publishTime = $examDetail->publish_time;
                    $ctCode      = $examDetail->ct_code;
                    $exCode      = $examDetail->ex_code;
                    $examCode    = $examDetail->online_exam_code;
                }
            }

            if($examType == "DailyTask"){
                $examDetail = DB::connection($ob->db)->table('plan_daily_tasks')->select('exam_date','exam_time', 'publish_date', 'daily_task_code',
                            'publish_time', 'ct_code', 'ex_code')->where('plan_code', $planCode)->where('id', $examIdOne)->first();

                if(!empty($examDetail))
                {
                    $examDate    = $examDetail->exam_date;
                    $examTime    = $examDetail->exam_time;
                    $publishDate = $examDetail->publish_date;
                    $publishTime = $examDetail->publish_time;
                    $ctCode      = $examDetail->ct_code;
                    $exCode      = $examDetail->ex_code;
                    $examCode    = $examDetail->daily_task_code;
                }
            }

        }

       

        //Add New Entry
        $insertStatus = DB::connection($ob->db)->table('dashboard_slider_details')->insert([ 'img_code' => $imgCode,
                                           'img_name'      => $imgName,
                                            'img_url'      => $sliderUrl,
                                            'img_action'   => $imgAction,
                                            'img_category' => $imgCategory,
                                            'img_type'     => $imgType,
                                            'img_order'    => $imgOrder,
                                            'plan_code'    => $planCode,
                                            'exam_date'    => $examDate,
                                            'exam_time'    => $examTime,
                                            'publish_date' => $publishDate,
                                            'publish_time' => $publishTime,
                                            'exam_code'    => $examCode,
                                            'ct_code'      => $ctCode,
                                            'ct_name'      => "-",
                                            'ex_code'      => $exCode,
                                            'ex_name'      => "-",
                                            'img_status'   => $imgStatus
                                    ]);

        if($insertStatus) {
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Slider is Added successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Slider is not Added.."]);
    }

   
}