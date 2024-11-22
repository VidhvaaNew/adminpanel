<?php

namespace App\Http\Controllers\SchoolResult;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class SchoolExamResultController extends Controller
{

    public function __construct()
    {
        $this->middleware('validSchoolResult');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

	public function index(Request $request)
    {

    	$ob = GetCommon::getUserDetails($request);


    	return view('schoolresult.exams.schoolExamResult.school_exam_result',  ['role' => $ob, 'v' => '1', 'pageName' => 'Exam Results']);
    }

    public function getResult(Request $request)
    {

       
        $ob = GetCommon::getUserDetails($request);


        $examCode = trim($request->exam_code);
        $password = trim($request->password);

        if($password != 2421){

        return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Invalid Password!"]);
       
        }

       $getResult = DB::connection($ob->db)
       ->table('exam_results as a')
       ->leftJoin('user_details as b','b.user_code','a.user_code')
       ->select('a.user_code', 'b.user_name', 'b.board_code', 'b.standard_code', 'b.medium_code', 'a.correct_answer', 'a.wrong_answer', 'a.not_answer', DB::raw('SEC_TO_TIME(a.time_taken) as time_taken'))
       ->where('exam_code',$examCode)
       ->orderByRaw('CAST(correct_answer AS UNSIGNED) DESC')
       ->orderByRaw('CAST(time_taken AS UNSIGNED) ASC')
       ->get(); 
       
       if(count($getResult) == 0){

        return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Record Not Found!"]);

       }
     
       return view('schoolresult.exams.schoolExamResult.exam_result_list',  ['role' => $ob, 'v' => '2', 'pageName' => 'Exam Results', 'data' => $getResult]);
      
    }

}
