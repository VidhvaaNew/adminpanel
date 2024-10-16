<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\ImageUpload;

use App\Models\SchoolV2\UserDetail;
use App\Models\SchoolV2\DashboardSliderDetail;

use App\Models\SchoolV2\PlanDetail;
use App\Models\SchoolV2\PlanScheduleExam;
use App\Models\SchoolV2\PlanOnlineExam;
use App\Models\SchoolV2\PlanDailyTask;

use DB;
use Session;
use Log;

class SliderController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchoolV2');
        $this->middleware('validRole:ADMIN');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $sliders      = new DashboardSliderDetail($ob->db);
        $sliderDetail = $sliders->orderBy('id', 'DESC')->get();

    	return view('newschool.notification.slider.view',  ['role' => $ob, 'v' => '6', 'pageName' => 'Slider Details', 'sliders' => $sliderDetail]);
    }

    public function create(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('newschool.notification.slider.create',  ['role' => $ob, 'v' => '6', 'pageName' => 'Slider Add']);
    }

    public function edit(Request $request, $imgCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $imgCode = base64_decode($imgCode);

        $sliders      = new DashboardSliderDetail($ob->db);
        $sliderDetail = $sliders->where('img_code', $imgCode)->first();

        if(empty($sliderDetail)){
            return "No Image Code..";
        }

        $planCode = $sliderDetail->plan_code;

        $plandetails = new PlanDetail($ob->db);
        $planDetail  = $plandetails->where('plan_status', '2')->get();

        $plans = [];
        if(!empty($planDetail)){
            foreach($planDetail as $plan){
                array_push($plans, ['plCode' => $plan->plan_code, 'plName' => $plan->plan_name]);
            }
        }

        $schedule  = new PlanScheduleExam($ob->db);
        $online    = new PlanOnlineExam($ob->db);
        $daily     = new PlanDailyTask($ob->db);
        $examCodes = [];

        if($planCode != "")
        {
            $scDetail = $schedule->where('plan_code', $planCode)->get();

            if(!empty($scDetail)){
                foreach($scDetail as $pl){
                    array_push($examCodes, ['id' => $pl->id, 'exDate1' => $pl->exam_date, 'exDate' => $pl->exam_date."-".$pl->exam_time, 'type' => 'Schedule' , 'name' => $pl->exam_name]);
                }
            }

            $onDetail = $online->where('plan_code', $planCode)->get();

            if(!empty($onDetail)){
                foreach($onDetail as $pl){
                    array_push($examCodes, ['id' => $pl->id, 'exDate1' => $pl->exam_date, 'exDate' => $pl->exam_date."-".$pl->exam_time, 'type' => 'Online' , 'name' => $pl->exam_name]);
                }
            }

            $daDetail = $daily->where('plan_code', $planCode)->get();

            if(!empty($daDetail)){
                foreach($daDetail as $pl){
                    array_push($examCodes, ['id' => $pl->id, 'exDate1' => $pl->exam_date, 'exDate' => $pl->exam_date."-".$pl->exam_time, 'type' => 'DailyTask' , 'name' => $pl->exam_name]);
                }
            }
        }

        return view('newschool.notification.slider.edit',  ['role' => $ob, 'v' => '6', 'pageName' => 'Slider Edit', 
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

       
        $sliders      = new DashboardSliderDetail($ob->db);
        $sliderDetail = $sliders->where('img_code', $imgCode)->first();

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

            //Get Plan Detail
            if($imgCategory == "leaderboard")
            {
                if($examType == "Schedule"){
                    $exams      = new PlanScheduleExam($ob->db);
                    $examDetail = $exams->select('exam_date','exam_time', 'publish_date', 'publish_time', 'ct_code', 'ex_code')
                                        ->where('plan_code', $planCode)->where('id', $examId)->first();

                    if(!empty($examDetail))
                    {
                        $examDate    = $examDetail->exam_date;
                        $examTime    = $examDetail->exam_time;
                        $publishDate = $examDetail->publish_date;
                        $publishTime = $examDetail->publish_time;
                        $ctCode      = $examDetail->ct_code;
                        $exCode      = $examDetail->ex_code;
                    }
                }

                if($examType == "Online"){
                    $exams      = new PlanOnlineExam($ob->db);
                    $examDetail = $exams->select('exam_date','exam_time', 'publish_date', 'publish_time', 'ct_code', 'ex_code')
                                        ->where('plan_code', $planCode)->where('id', $examId)->first();

                    if(!empty($examDetail))
                    {
                        $examDate    = $examDetail->exam_date;
                        $examTime    = $examDetail->exam_time;
                        $publishDate = $examDetail->publish_date;
                        $publishTime = $examDetail->publish_time;
                        $ctCode      = $examDetail->ct_code;
                        $exCode      = $examDetail->ex_code;
                    }
                }

                if($examType == "DailyTask"){
                    $exams      = new PlanOnlineExam($ob->db);
                    $examDetail = $exams->select('exam_date','exam_time', 'publish_date', 'publish_time', 'ct_code', 'ex_code')
                                        ->where('plan_code', $planCode)->where('id', $examId)->first();

                    if(!empty($examDetail))
                    {
                        $examDate    = $examDetail->exam_date;
                        $examTime    = $examDetail->exam_time;
                        $publishDate = $examDetail->publish_date;
                        $publishTime = $examDetail->publish_time;
                        $ctCode      = $examDetail->ct_code;
                        $exCode      = $examDetail->ex_code;
                    }
                }

            }

            $updateStatus = $sliders->where('img_code', $imgCode)
                                ->update([ 'img_name'      => $imgName,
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
                                            'ct_code'      => $ctCode,
                                            'ct_name'      => "-",
                                            'ex_code'      => $exCode,
                                            'ex_name'      => "-",
                                            'img_status'   => $imgStatus
                                    ]);

            if($updateStatus) {
                Log::info("SLIDER:ADD+---+".$ob->user."+---+".GetCommon::getAgent($request)."+---+".$imgCode."+---+".date("Y-m-d H:i:s"));
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Slider is updated successfully.."]);
            }
        }
        else if($sliderType == "2")
        {
            $deleteStatus = $sliders->where('img_code', $imgCode)->delete();

            if($deleteStatus) {
                Log::info("SLIDER:DEL+---+".$ob->user."+---+".GetCommon::getAgent($request)."+---+".$imgCode."+---+".date("Y-m-d H:i:s"));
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

        $sliders      = new DashboardSliderDetail($ob->db);
        
        $sliderUrl   = "-";
        $examDate    = "2022-02-02";
        $examTime    = "00:00:00";
        $publishDate = "2022-02-02";
        $publishTime = "00:00:00";
        $ctCode      = "-";
        $exCode      = "-";
        $imgCode     = "IMG1001";

        $getId       = $sliders->orderBy('id', 'DESC')->limit(1)->get();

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
                $exams      = new PlanScheduleExam($ob->db);
                $examDetail = $exams->select('exam_date','exam_time', 'publish_date', 'publish_time', 'ct_code', 'ex_code')
                                    ->where('plan_code', $planCode)->where('id', $examIdOne)->first();

                if(!empty($examDetail))
                {
                    $examDate    = $examDetail->exam_date;
                    $examTime    = $examDetail->exam_time;
                    $publishDate = $examDetail->publish_date;
                    $publishTime = $examDetail->publish_time;
                    $ctCode      = $examDetail->ct_code;
                    $exCode      = $examDetail->ex_code;
                }
            }

            if($examType == "Online"){
                $exams      = new PlanOnlineExam($ob->db);
                $examDetail = $exams->select('exam_date','exam_time', 'publish_date', 'publish_time', 'ct_code', 'ex_code')
                                    ->where('plan_code', $planCode)->where('id', $examIdOne)->first();

                if(!empty($examDetail))
                {
                    $examDate    = $examDetail->exam_date;
                    $examTime    = $examDetail->exam_time;
                    $publishDate = $examDetail->publish_date;
                    $publishTime = $examDetail->publish_time;
                    $ctCode      = $examDetail->ct_code;
                    $exCode      = $examDetail->ex_code;
                }
            }

            if($examType == "DailyTask"){
                $exams      = new PlanOnlineExam($ob->db);
                $examDetail = $exams->select('exam_date','exam_time', 'publish_date', 'publish_time', 'ct_code', 'ex_code')
                                    ->where('plan_code', $planCode)->where('id', $examIdOne)->first();

                if(!empty($examDetail))
                {
                    $examDate    = $examDetail->exam_date;
                    $examTime    = $examDetail->exam_time;
                    $publishDate = $examDetail->publish_date;
                    $publishTime = $examDetail->publish_time;
                    $ctCode      = $examDetail->ct_code;
                    $exCode      = $examDetail->ex_code;
                }
            }

        }

       

        //Add New Entry
        $insertStatus = $sliders->insert([ 'img_code'      => $imgCode,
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
                                            'ct_code'      => $ctCode,
                                            'ct_name'      => "-",
                                            'ex_code'      => $exCode,
                                            'ex_name'      => "-",
                                            'img_status'   => $imgStatus
                                    ]);

        if($insertStatus) {
                Log::info("SLIDER:ADD+---+".$ob->user."+---+".GetCommon::getAgent($request)."+---+".$imgCode."+---+".date("Y-m-d H:i:s"));
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Slider is Added successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Slider is not Added.."]);
    }

   
}