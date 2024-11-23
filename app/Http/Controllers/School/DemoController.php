<?php

namespace App\Http\Controllers\School;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\School\Exam\DemoDetail;
use App\Models\School\BoardDetail;
use App\Models\School\StandardDetail;
use App\Models\School\GroupDetail;
use App\Models\School\SubjectDetail;
use App\Models\School\LanguageDetail;

use DB;

class DemoController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('validSchool');
    }

    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    	
    	return view('school.demo_exam.dashboard',  ['role' => $ob, 'output' => '', 'v' => '10', 'pageName' => 'Demo Detail']);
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

        return view('school.demo_exam.code_entry',  ['role' => $ob, 'v' => '10', 'pageName' => 'Demo Detail',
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

        $daily      = new DemoDetail($ob->db);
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

        $str = $boardCode."--".$standardCode."--".$languageCode."--".$groupCode;
        
        //$str = "<option value = ''>-----Select Plan-----</option>";
        foreach($dailyCodes as $di)
        {
            $str .= "<option value ='".$di->demo_code."'>".$di->demo_code."-".$di->demo_date."-".$di->exam_name."-".$di->set_name."</option>";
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
        $demoDate      = trim($request->demo_date);

        $subjectCode   = trim($request->subject_code);
        $languageCode  = trim($request->language_code);
        $examName      = trim($request->exam_name);
        $setName       = trim($request->set_name);
        $examPattern   = trim($request->exam_pattern);

        $daily = new DemoDetail($ob->db);
        
        $insertStatus = $daily->insert(['demo_code'     => $dailyCode,
                                        'demo_date'     => $demoDate,
                                        'board_code'    => $boardCode,
                                        'standard_code' => $standardCode,
                                        'group_code'    => $groupCode,
                                        'subject_code'  => $subjectCode,
                                        'language_code' => $languageCode,
                                        'exam_pattern'  => $examPattern,
                                        'exam_name'     => $examName,
                                        'set_name'      => $setName,
                                        'demo_status'   => '1',
                                        'created_at'    => date('Y-m-d H:i:s'),
                                        'updated_at'    => date('Y-m-d H:i:s')]);
            
        if($insertStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Demo Detail Code is added successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Demo Detail Code Code not is added..."]);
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
   
        return view('school.demo_exam.code_view_one',  ['role' => $ob, 'v' => '10', 'pageName' => 'Demo Detail', 
                                                            'board' => $board, 'standard' => $standard, 
                                                            'languages' => $language ]);
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $daily = new DemoDetail($ob->db);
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
                                ->orderBy('demo_status', 'ASC')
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
            return "Empty Demo Detail Codes";
        }
  
        return view('school.demo_exam.code_view_two',  ['role' => $ob, 'v' => '10', 'pageName' => 'Demo Detail', 
                                                                'board' => $boardDetail, 'standard' => $standardDetail, 
                                                                'group' => $group, 'subject' => $subject, 'languages' => $language,
                                                                'dailyTasks' => $dailyTasks ]);
    }


    public function edit(Request $request, $dailyCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $dailyCode = base64_decode($dailyCode);

        $daily = new DemoDetail($ob->db);
        $br    = new BoardDetail($ob->db);
        $st    = new StandardDetail($ob->db);
        $gr    = new GroupDetail($ob->db);
        $sb    = new SubjectDetail($ob->db);
        $ln    = new LanguageDetail($ob->db);

        $dailyTasks = $daily->where('demo_code', $dailyCode)->first();
       

        if(empty($dailyTasks)) {
            return "Demo Detail Code is not found..";
        }

        $boardCode    = $dailyTasks->board_code;
        $standardCode = $dailyTasks->standard_code;

        $board    = $br->get();
        $standard = $st->get();
        $group    = $gr->where('standard_code', $standardCode)->get();
        $subject  = $sb->get();
        $language = $ln->get();

      
        
         return view('school.demo_exam.code_edit',  ['role' => $ob, 'v' => '10', 'pageName' => 'Demo Detail Code Edit', 'examCode' =>$dailyCode,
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
        $demoDate      = trim($request->demo_date);

        $subjectCode   = trim($request->subject_code);
        $languageCode  = trim($request->language_code);
        $examName      = trim($request->exam_name);
        $setName       = trim($request->set_name);
        $dailyStatus   = trim($request->daily_status);
        $examPattern   = trim($request->exam_pattern);

        $daily = new DemoDetail($ob->db);

        $dailyTasks = $daily->where('demo_code', $dailyCode)->first();
       

        if(empty($dailyTasks)) {
            return "Demo Detail Code is not found..";
        }
        
        $updateStatus = $daily->where('demo_code', $dailyCode)->update([
                                                                        'demo_date'     => $demoDate,
                                                                        'board_code'    => $boardCode,
                                                                        'standard_code' => $standardCode,
                                                                        'group_code'    => $groupCode,
                                                                        'subject_code'  => $subjectCode,
                                                                        'language_code' => $languageCode,
                                                                        'exam_pattern'  => $examPattern,
                                                                        'exam_name'     => $examName,
                                                                        'set_name'      => $setName,
                                                                        'demo_status'  => $dailyStatus,
                                                                        'updated_at'    => date('Y-m-d H:i:s')]);
            
        if($updateStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Demo Detail Code is updated successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Demo Detail Code Code not is updated..."]);
    }

    public function changeStatus(Request $request, $dailyCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $dailyCode = base64_decode($dailyCode);

        $daily      = new DemoDetail($ob->db);
        $dailyTasks = $daily->where('demo_code', $dailyCode)->first();
       
        if(empty($dailyTasks)) {
            return "Demo Detail Code is not found..";
        }

        $dailyStatus = $dailyTasks->demo_status;

        if($dailyStatus == "1") {
            $dailyStatus = "2";
        }
        else if($dailyStatus == "2") {
            $dailyStatus = "1";
        }

        $updateStatus = $daily->where('demo_code', $dailyCode)->update(['demo_status' => $dailyStatus,  'updated_at' => date('Y-m-d H:i:s')]);
             
        if($updateStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Demo Detail Status is changed successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Demo Detail Status not is changed..."]);
    }


}