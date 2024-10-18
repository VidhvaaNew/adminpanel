<?php

namespace App\Http\Controllers\School;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\School\Exam\DailyActivityDetail;
use App\Models\School\BoardDetail;
use App\Models\School\StandardDetail;
use App\Models\School\GroupDetail;
use App\Models\School\SubjectDetail;
use App\Models\School\LanguageDetail;

use DB;

class ActivityController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('validSchool');
    }

    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    	
    	return view('school.activity.dashboard',  ['role' => $ob, 'output' => '', 'v' => '9', 'pageName' => 'Daily Activity']);
    }

    public function entry(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $br = new BoardDetail($ob->db);
        $st = new StandardDetail($ob->db);
        $gr = new GroupDetail($ob->db);
        $sb = new SubjectDetail($ob->db);
        $ln = new LanguageDetail($ob->db);

        $board    = $br->get();
        $standard = $st->get();
        $group    = $gr->get();
        $subject  = $sb->get();
        $language = $ln->get();

        return view('school.activity.code_entry',  ['role' => $ob, 'v' => '9', 'pageName' => 'Daily Activity',
                                                        'language' => $language, 'group' => $group, 
                                                        'standard' => $standard, 'subject' => $subject, 'board' => $board]);

    }

    public function getGroup(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $boardCode  = "";
        if($request->has('board_code')){
            $boardCode  = trim($request->board_code);
        }

        $standardCode  = "";
        if($request->has('standard_code')){
            $standardCode  = trim($request->standard_code);
        }

        $groupDetail = DB::connection($ob->db)->select("SELECT group_code, group_name FROM group_details 
                                                        WHERE standard_code ='".$standardCode."' 
                                                        AND group_status = '1'
                                                        AND board_code like '%".$boardCode."%'");
        
        $str = "<option value = ''>-----Select Plan-----</option>";
        foreach($groupDetail as $group)
        {
            $str .= "<option value ='".$group->group_code."'>".$group->group_name."</option>";
        }

        echo $str;
    }

    public function getExamCode(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $daily      = new DailyActivityDetail($ob->db);
        $dailyCodes = array();

        $boardCode  = "";
        if($request->has('board_code')){
            $boardCode  = trim($request->board_code);
        }

        $standardCode  = "";
        if($request->has('standard_code')){
            $standardCode  = trim($request->standard_code);
        }

        $languageCode  = "";
        if($request->has('language_code')){
            $languageCode  = trim($request->language_code);
        }

        $groupCode  = "";
        if($request->has('group_code')){
            $groupCode  = trim($request->group_code);
        }

        if($groupCode == "")
        {
            $dailyCodes = $daily->where('board_code', $boardCode)->where('standard_code', $standardCode)->where('language_code', $languageCode)->get();
        }
        else
        {
            $dailyCodes = $daily->where('board_code', $boardCode)->where('standard_code', $standardCode)
                                            ->where('language_code', $languageCode)
                                            ->where('group_code', $groupCode)
                                            ->get();
        }

        
        
        $str = "<option value = ''>-----Select Plan-----</option>";
        foreach($dailyCodes as $di)
        {
            $str .= "<option value ='".$di->activity_code."'>".$di->activity_code."-".$di->exam_name."-".$di->set_name."</option>";
        }

        echo $str;
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $date_time = date("Y-m-d H:i:s");
          
        $dailyCode = "AT".rand(10000,99999);

        $boardCode     = trim($request->board_code);
        $standardCode  = trim($request->standard_code);
        $groupCode     = trim($request->group_code);

        $subjectCode   = trim($request->subject_code);
        $languageCode  = trim($request->language_code);
        $examName      = trim($request->exam_name);
        $setName       = trim($request->set_name);
        $activityDate  = trim($request->activity_date);

        $daily = new DailyActivityDetail($ob->db);
        
        $insertStatus = $daily->insert(['activity_code' => $dailyCode,
                                        'activity_date' => $activityDate,
                                        'board_code'    => $boardCode,
                                        'standard_code' => $standardCode,
                                        'group_code'    => $groupCode,
                                        'subject_code'  => $subjectCode,
                                        'language_code' => $languageCode,
                                        'exam_pattern'  => 'OBJECTIVE',
                                        'exam_name'     => $examName,
                                        'set_name'      => $setName,
                                        'activity_status'  => '1',
                                        'created_at'    => date('Y-m-d H:i:s'),
                                        'updated_at'    => date('Y-m-d H:i:s')]);
            
        if($insertStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Daily Activity Code is added successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Daily Activity Code Code not is added..."]);
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $br = new BoardDetail($ob->db);
        $st = new StandardDetail($ob->db);
        $ln = new LanguageDetail($ob->db);

        $board    = $br->get();
        $standard = $st->get();
        $language = $ln->get();
        
        return view('school.activity.code_view_one',  ['role' => $ob, 'v' => '9', 'pageName' => 'Daily Activity', 
                                                            'board' => $board, 'standard' => $standard, 
                                                            'languages' => $language ]);
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $daily = new DailyActivityDetail($ob->db);
        $br    = new BoardDetail($ob->db);
        $st    = new StandardDetail($ob->db);
        $gr    = new GroupDetail($ob->db);
        $sb    = new SubjectDetail($ob->db);
        $ln    = new LanguageDetail($ob->db);

        $boardCode    = trim($request->board_code);
        $standardCode = trim($request->standard_code);
        $languageCode = trim($request->language_code);

        ///echo $boardCode."---".$standardCode;

        $dailyTasks     = $daily->where('board_code', $boardCode)->where('standard_code', $standardCode)
                                ->where('language_code', $languageCode)
                                ->orderBy('activity_status', 'ASC')
                                ->get();
        $boardDetail    = $br->where('board_code', $boardCode)->first();
        $standardDetail = $st->where('standard_code', $standardCode)->first();
        $language       = $ln->where('language_code', $languageCode)->first();
        $group          = $gr->get();
        $subject        = $sb->get();
       

        if(empty($boardDetail)){
            return "Empty Board Detail";
        }

        if(empty($standardDetail)){
            return "Empty Standard Detail";
        }

        if(empty($dailyTasks)){
            return "Empty Daily Activity Codes";
        }
  
        return view('school.activity.code_view_two',  ['role' => $ob, 'v' => '9', 'pageName' => 'Daily Activity', 
                                                                'board' => $boardDetail, 'standard' => $standardDetail, 
                                                                'group' => $group, 'subject' => $subject, 'languages' => $language,
                                                                'dailyTasks' => $dailyTasks ]);
    }


    public function edit(Request $request, $dailyCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $dailyCode = base64_decode($dailyCode);

        $daily = new DailyActivityDetail($ob->db);
        $br    = new BoardDetail($ob->db);
        $st    = new StandardDetail($ob->db);
        $gr    = new GroupDetail($ob->db);
        $sb    = new SubjectDetail($ob->db);
        $ln    = new LanguageDetail($ob->db);

        $dailyTasks = $daily->where('activity_code', $dailyCode)->first();
       

        if(empty($dailyTasks)) {
            return "Daily Activity Code is not found..";
        }

        $boardCode    = $dailyTasks->board_code;
        $standardCode = $dailyTasks->standard_code;

        $board    = $br->get();
        $standard = $st->get();
        $group    = $gr->where('standard_code', $standardCode)->get();
        $subject  = $sb->get();
        $language = $ln->get();

      
        
         return view('school.activity.code_edit',  ['role' => $ob, 'v' => '9', 'pageName' => 'Daily Activity Code Edit', 'examCode' =>$dailyCode,
                                                        'language' => $language, 'group' => $group, 
                                                        'standard' => $standard, 'subject' => $subject, 
                                                        'board' => $board, 'dailyTasks' => $dailyTasks]);
    }


     public function update(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $date_time = date("Y-m-d H:i:s");
          
        $dailyCode     = trim($request->exam_code);
        $boardCode     = trim($request->board_code);
        $standardCode  = trim($request->standard_code);
        $groupCode     = trim($request->group_code);

        $subjectCode   = trim($request->subject_code);
        $languageCode  = trim($request->language_code);
        $examName      = trim($request->exam_name);
        $setName       = trim($request->set_name);
        $dailyStatus   = trim($request->daily_status);
        $activityDate  = trim($request->activity_date);

        $daily = new DailyActivityDetail($ob->db);

        $dailyTasks = $daily->where('activity_code', $dailyCode)->first();
       

        if(empty($dailyTasks)) {
            return "Daily Activity Code is not found..";
        }
        
        $updateStatus = $daily->where('activity_code', $dailyCode)->update([
                                                                        'board_code'    => $boardCode,
                                                                        'standard_code' => $standardCode,
                                                                        'group_code'    => $groupCode,
                                                                        'subject_code'  => $subjectCode,
                                                                        'language_code' => $languageCode,
                                                                        'activity_date' => $activityDate,
                                                                        'exam_name'     => $examName,
                                                                        'set_name'      => $setName,
                                                                        'activity_status'  => $dailyStatus,
                                                                        'updated_at'    => date('Y-m-d H:i:s')]);
            
        if($updateStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Daily Activity Code is updated successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Daily Activity Code Code not is updated..."]);
    }

    public function changeStatus(Request $request, $dailyCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $dailyCode = base64_decode($dailyCode);

        $daily      = new DailyActivityDetail($ob->db);
        $dailyTasks = $daily->where('activity_code', $dailyCode)->first();
       
        if(empty($dailyTasks)) {
            return "Daily Activity Code is not found..";
        }

        $dailyStatus = $dailyTasks->activity_status;

        if($dailyStatus == "1") {
            $dailyStatus = "2";
        }
        else if($dailyStatus == "2") {
            $dailyStatus = "1";
        }

        $updateStatus = $daily->where('activity_code', $dailyCode)->update(['activity_status' => $dailyStatus, 'updated_at' => date('Y-m-d H:i:s')]);
             
        if($updateStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Daily Activity Status is changed successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Daily Activity Status not is changed..."]);
    }


}