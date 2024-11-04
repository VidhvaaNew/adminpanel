<?php

namespace App\Http\Controllers\Qbank\Chapter;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\QuestionBank\SubjectDetail;
use App\Models\QuestionBank\ChapterDetail;

class ChapterController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('validQbank');
        $this->middleware('validRole:ADMIN,DMARKETING,TYPING');
    }


    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
        $data = SubjectDetail::on($ob->db)->get();
    	
    	return view('qbank.chapter.entry',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Chapter Entry', 'subDetail' => $data]);
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $chCode = "CH" . rand(1000,9999);
        $chName = trim($request->chapter_name);
        $sbCode = trim($request->subject_code);

        $chDetail = SubjectDetail::on($ob->db)->where('subject_code', $sbCode)
                                        ->whereRaw("UPPER('chapter_name') ='". strtoupper($chName)."'")->first(); 

        if(!empty($chDetail)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Chapter Name is already found...']);
        }

        $insertStatus = ChapterDetail::on($ob->db)->insert(['chapter_code' => $chCode, 'chapter_name' => $chName,
                                                            'subject_code' => $sbCode, 'chapter_status' => '1',
                                                            'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);

        if($insertStatus){
            return redirect()->back()->with('Result', ['Status' => true, 'Message' => 'Entry is added Successfully...']);
        }
        
        return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'No Action has done...']);
    }

    public function viewOne(Request $request)
    {
        $ob   = GetCommon::getUserDetails($request);
        $data = SubjectDetail::on($ob->db)->get();
        
        return view('qbank.chapter.view_one', ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Chapter view', 'subDetail' => $data]);
    }

    public function viewTwo(Request $request)
    {
        $ob   = GetCommon::getUserDetails($request);
        $data = SubjectDetail::on($ob->db)->get();

        $sbCode   = trim($request->subject_code);
        $sbCode    = base64_decode($sbCode);
        $chDetail = ChapterDetail::on($ob->db)->where('subject_code', $sbCode)->get();

        $subjects = array();
        foreach($data as $net){
            $subjects[$net->subject_code] = $net->subject_name;
        }
        
        return view('qbank.chapter.view_two', ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Chapter view', 
                                                        'subDetail' => $subjects, 'chDetail' => $chDetail]);
    }

    public function edit(Request $request, $code)
    {
        $ob       = GetCommon::getUserDetails($request);
        $chCode   = base64_decode($code);
        $chDetail = ChapterDetail::on($ob->db)->where('chapter_code', $chCode)->first();

        if(empty($chDetail)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Error No Record Found!...']);
        }

        $data = SubjectDetail::on($ob->db)->get();
        
        return view('qbank.chapter.edit', ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Chapter Edit', 
                                            'chDetail' => $chDetail, 'chCode' => $chCode, 'subDetail' => $data]);
    }

    public function update(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $chName = trim($request->chapter_name);
        $chCode = trim($request->chapter_code);
        $chCode = base64_decode($chCode);
        $sbCode = trim($request->subject_code);

        $chDetail = ChapterDetail::on($ob->db)->where('chapter_code', $chCode)->first(); 

        if(empty($chDetail)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Chapter is not found...']);
        }

        $updateStatus = ChapterDetail::on($ob->db)->where('chapter_code', $chCode)
                                                ->update(['chapter_name' => $chName, 'subject_code' => $sbCode,
                                                    'updated_at' => date('Y-m-d H:i:s')]);

        if($updateStatus){
            return redirect()->back()->with('Result', ['Status' => true, 'Message' => 'Entry is updated Successfully...']);
        }
        
        return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'No Action has done...']);
    }

    public function getChapters(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $sbCode   = trim($request->subject_code);
        $chDetail = ChapterDetail::on($ob->db)->where('subject_code', $sbCode)->get(); 
        $sbDetail = SubjectDetail::on($ob->db)->where('subject_code', $sbCode)->first();

        $str = "<optgroup label='".$sbDetail->subject_name."'>";

        if(empty($chDetail)){
            return $str;
        }

        foreach($chDetail as $ch){
            $str .= "<option value ='".$ch->chapter_code."'>".$ch->chapter_code ."-" .$ch->chapter_name ."</option>";
        }

        return $str;
    }
}