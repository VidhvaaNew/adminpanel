<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class ExamInstructionController extends Controller
{
	private $db = "prayer-db";
	public function __construct()
    {
        $this->middleware('validBible');
        $this->middleware('validRole:ADMIN,DMARKETING,TYPING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examLists   = DB::connection($db)->table('vidhvaa_exam_lists')->get();
        $planDetails = DB::connection($db)->table('plan_details')->where('plan_status', '2')->get();

        return view('bible.plan.instruction.view_one',  ['role' => $ob, 'v' => '5', 'pageName'=> 'Plan Exam Instruction', 
        															'planDetails' => $planDetails, 'examLists' => $examLists]);      
    }
}