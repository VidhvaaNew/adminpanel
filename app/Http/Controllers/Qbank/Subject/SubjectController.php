<?php

namespace App\Http\Controllers\Qbank\Subject;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\QuestionBank\SubjectDetail;

class SubjectController extends Controller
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
    	
    	return view('qbank.subject.entry',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Subject Entry']);
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $sbName = trim($request->subject_name);
        $sbCode = "SB" . rand(1000,9999);

        $subDetail = SubjectDetail::on($ob->db)->whereRaw("UPPER('subject_name') ='". strtoupper($sbName)."'")->first(); 

        if(!empty($subDetail)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Subject Name is already found...']);
        }

        $insertStatus = SubjectDetail::on($ob->db)->insert(['subject_code' => $sbCode, 'subject_name' => $sbName,
                                                            'image_url' => '-', 'subject_status' => '1',
                                                            'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);

        if($insertStatus){
            return redirect()->back()->with('Result', ['Status' => true, 'Message' => 'Entry is added Successfully...']);
        }
        
        return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'No Action has done...']);
    }

    public function view(Request $request)
    {
        $ob   = GetCommon::getUserDetails($request);
        $data = SubjectDetail::on($ob->db)->get();
        
        return view('qbank.subject.view', ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Subject view', 'subDetail' => $data]);
    }

    public function edit(Request $request, $code)
    {
        $ob        = GetCommon::getUserDetails($request);
        $sbCode    = base64_decode($code);
        $subDetail = SubjectDetail::on($ob->db)->where('subject_code', $sbCode)->first();

        if(empty($subDetail)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Error No Record Found!...']);
        }
        
        return view('qbank.subject.edit', ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Subject Edit', 
                                            'subDetail' => $subDetail, 'sbCode' => $sbCode]);
    }

    public function update(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $sbName = trim($request->subject_name);
        $sbCode = trim($request->subject_code);
        $sbCode = base64_decode($sbCode);

        $subDetail = SubjectDetail::on($ob->db)->where('subject_code', $sbCode)->first(); 

        if(empty($subDetail)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Subject is not found...']);
        }

        $updateStatus = SubjectDetail::on($ob->db)->where('subject_code', $sbCode)
                                                ->update(['subject_name' => $sbName, 'updated_at' => date('Y-m-d H:i:s')]);

        if($updateStatus){
            return redirect()->back()->with('Result', ['Status' => true, 'Message' => 'Entry is updated Successfully...']);
        }
        
        return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'No Action has done...']);
    }
}