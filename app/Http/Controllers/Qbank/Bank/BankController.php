<?php

namespace App\Http\Controllers\Qbank\Bank;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\QuestionBank\SubjectDetail;
use App\Models\QuestionBank\ChapterDetail;
use App\Models\QuestionBank\QuestionBankDetail;

class BankController extends Controller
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
    	
    	return view('qbank.bank.entry',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Question Bank Entry', 'subDetail' => $data]);
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $bkCode    = "BN" . rand(1000,9999);
        $bkTitle   = trim($request->bank_title);
        $bkYear    = trim($request->bank_year);
        $bkMonth   = trim($request->bank_month);
        $lnCode    = trim($request->ln_code);
        $sbCode    = trim($request->subject_code);
        $bkComment = trim($request->bank_comment);

        $generals = '';
        if (isset($request->chapters)){
          foreach ($request->chapters as $value){
              $generals .= $value . '-';
          }
        }

        $generals1 = $generals;
        if($generals != ''){
            $generals1 = rtrim($generals, "-");
        }

        $insertStatus = QuestionBankDetail::on($ob->db)->insert(['bank_code' => $bkCode, 'bank_title' => $bkTitle,
                                                            'bank_year' => $bkYear, 'bank_month' => $bkMonth,
                                                            'subject_code' => $sbCode, 'ch_code' => $generals1,
                                                            'ln_code' => $lnCode,
                                                            'bank_comment' => $bkComment, 'bank_status' => '1',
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
        
        return view('qbank.bank.view_one', ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Question Bank view',
                                                    'subDetail' => $data]);
    }

    public function viewTwo(Request $request)
    {
        $ob    = GetCommon::getUserDetails($request);
        $data  = SubjectDetail::on($ob->db)->get();
        $data1 = ChapterDetail::on($ob->db)->get(); 

        $bkYear  = trim($request->bank_year);
        $bkMonth = trim($request->bank_month);
        $lnCode  = trim($request->ln_code);
        $sbCode  = trim($request->subject_code);

        $subjects = array();
        $chapters = array();
        foreach($data as $net){
            $subjects[$net->subject_code] = $net->subject_name;
        }

        foreach($data1 as $net){
            $chapters[$net->chapter_code] = $net->chapter_name;
        }

        $bankDetail = QuestionBankDetail::on($ob->db)->where('subject_code', $sbCode)
                                                    ->where('ln_code', $lnCode)
                                                    ->get();
        
        return view('qbank.bank.view_two', ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Question Bank view', 
                                                        'bkYear' => $bkYear, 'bkMonth' => $bkMonth, 'subDetail' => $subjects, 
                                                        'chDetail' => $chapters,  'bankDetail' => $bankDetail]);
    }

    public function edit(Request $request, $code)
    {
        $ob       = GetCommon::getUserDetails($request);
        $bkCode   = base64_decode($code);
        $bkDetail = QuestionBankDetail::on($ob->db)->where('bank_code', $bkCode)->first();

        if(empty($bkDetail)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Error No Record Found!...']);
        }

        $data = SubjectDetail::on($ob->db)->get();
        $data1 = ChapterDetail::on($ob->db)->where('subject_code', $bkDetail->subject_code)->get();
        
        return view('qbank.bank.edit', ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Question Bank Edit', 
                                            'bkDetail' => $bkDetail, 'bkCode' => $bkCode, 'subDetail' => $data, 'chDetail' => $data1]);
    }

    public function update(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $bkCode    = trim($request->bank_code);
        $bkCode    = base64_decode($bkCode);
        $bkTitle   = trim($request->bank_title);
        $bkYear    = trim($request->bank_year);
        $bkMonth   = trim($request->bank_month);
        $lnCode    = trim($request->ln_code);
        $sbCode    = trim($request->subject_code);
        $bkComment = trim($request->bank_comment);

        $generals = '';
        if (isset($request->chapters)){
          foreach ($request->chapters as $value){
              $generals .= $value . '-';
          }
        }

        $generals1 = $generals;
        if($generals != ''){
            $generals1 = rtrim($generals, "-");
        }

        $bkDetail = QuestionBankDetail::on($ob->db)->where('bank_code', $bkCode)->first();

        if(empty($bkDetail)){
            return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'Error No Record Found!...']);
        }

        $updateStatus = QuestionBankDetail::on($ob->db)->where('bank_code', $bkCode)
                                                ->update(['bank_title' => $bkTitle,
                                                            'bank_year' => $bkYear, 'bank_month' => $bkMonth,
                                                            'subject_code' => $sbCode, 
                                                            'ch_code' => $generals1,
                                                            'ln_code' => $lnCode,
                                                            'bank_comment' => $bkComment, 
                                                            'updated_at' => date('Y-m-d H:i:s')]);

        if($updateStatus){
            return redirect()->back()->with('Result', ['Status' => true, 'Message' => 'Entry is updated Successfully...']);
        }
        
        return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'No Action has done...']);
    }
}