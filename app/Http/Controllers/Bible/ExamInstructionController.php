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

        $examLists   = DB::connection($this->db)->table('vidhvaa_exam_lists')->get();
        $planDetails = DB::connection($this->db)->table('plan_details')->where('plan_status', '2')->get();

        return view('bible.plan.instruction.view_one',  ['role' => $ob, 'v' => '5', 'pageName'=> 'Plan Exam Instruction', 'planDetails' => $planDetails, 'examLists' => $examLists]);      
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $lnCode   = trim($request->ln_code);
        $exType   = trim($request->ex_type);

        $insDetail =  DB::connection($this->db)->table('plan_instruction_details')->where('plan_code', $planCode)
                                                                        ->where('ln_code', $lnCode)
                                                                        ->where('exam_type_id', $exType)->where('plan_status', '1')->get();

        return view('bible.plan.instruction.view_two',  ['role' => $ob, 'v' => '5', 'pageName'=> 'Plan Exam Instruction', 'insDetail' => $insDetail,
                                                                            'planCode' => $planCode, 'lnCode' => $lnCode, 'exType' => $exType]); 
    }

    public function edit(Request $request, $planCode, $lnCode, $exType, $insId)
    {
        $ob = GetCommon::getUserDetails($request);

        $insDetail =  DB::connection($this->db)->table('plan_instruction_details')->where('plan_code', $planCode)
                                                                        ->where('ln_code', $lnCode)->where('exam_type_id', $exType)->where('id', $insId)
                                                                        ->where('plan_status', '1')->first();

        return view('bible.plan.instruction.edit',  ['role' => $ob, 'v' => '5', 'pageName'=> 'Plan Exam Instruction', 'insDetail' => $insDetail->plan_instruction,
                                                                            'planCode' => $planCode, 'lnCode' => $lnCode, 'exType' => $exType]); 
    }


}