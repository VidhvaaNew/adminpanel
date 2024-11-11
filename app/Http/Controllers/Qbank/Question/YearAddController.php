<?php

namespace App\Http\Controllers\Qbank\Question;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class YearAddController extends Controller
{
    //
    public function __construct() {
        $this->middleware('validQbank');
        $this->middleware('validRole:ADMIN,DMARKETING,TYPING');
    }


    public function index(Request $request) {
        $ob = GetCommon::getUserDetails($request);
        return view('qbank.question.year_add_one',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Year Add']);
    }

    public function view(Request $request) {
        $ob      = GetCommon::getUserDetails($request);
        $keyWord = trim($request->key_word);

        $query = "SELECT 
                    qu_code, bank_code, qu_year, qu_question, answer_1, answer_2, answer_3, answer_4
                FROM
                    question_bank.question_details
                WHERE 
                    answer_1 like '%".$keyWord."%' OR
                    answer_2 like '%".$keyWord."%' OR
                    answer_3 like '%".$keyWord."%' OR
                    answer_4 like '%".$keyWord."%' OR
                    qu_question like '%".$keyWord."%'  ";

        $questionDetail = DB::connection("qbank-db")->select($query);

        return view('qbank.question.year_add_two',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Year Add', 'questionDetail' => $questionDetail, 'keyWord' => $keyWord]);
    }

    public function getChange(Request $request, $code, $newyear)
    {
        $ob      = GetCommon::getUserDetails($request);

        $updateStatus = DB::connection("qbank-db")->table('question_details')->where('qu_code', $code)->update(['qu_year' => $newyear, 'updated_at' => date('Y-m-d H:i:s')]);

        if($updateStatus){
            return redirect()->back()->with('Result', ['Status' => true, 'Message' => 'Entry is updated Successfully...']);
        }
       
        return redirect()->back()->with('Result', ['Status' => false, 'Message' => 'No Action has done...']);
       
    }
}