<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\SchoolV2\Exam;
use App\Models\SchoolV2\ExamInstruction;
use App\Models\SchoolV2\ExamCategory;
use App\Models\SchoolV2\VidhvaaExamList;
use App\Models\SchoolV2\Language;

use DB;
use Session;
use Log;
class ExamInstructionController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchoolV2');
        $this->middleware('validRole:ADMIN,DMARKETING,TYPING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $examCategory  = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory   = DB::connection($ob->db)->table('exams')->get();
        $examLists     = DB::connection($ob->db)->table('vidhvaa_exam_lists')->get();


        return view('newschool.plan.instruction.view_one',  ['role' => $ob, 'v' => '5', 'pageName'    => 'Plan Exam Instruction', 
                                                            'category'    => $examCategory, 'subCategory' => $subCategory, 
                                                                              'examLists' => $examLists]);      
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $ctCode = trim($request->cat_code);
        $exCode = trim($request->ex_code);
        $exType = trim($request->ex_type);

        $categories  = DB::connection($ob->db)->table('exam_categories');
        $exams       = DB::connection($ob->db)->table('exams');
        $examlist    = DB::connection($ob->db)->table('vidhvaa_exam_lists');
        $examinstr   = DB::connection($ob->db)->table('exam_instructions');

        $examCategory = $categories->where('ct_code', $ctCode)->first();

        if(empty($examCategory)) {
           return "Invalid Category..."; 
        }

        $catId   = $examCategory->id;
        $catName = $examCategory->ct_name;

        $subCategory  = $exams->where('ex_code', $exCode)->first();

        if(empty($subCategory)) {
           return "Invalid Sub Category..."; 
        }

        $exId   = $subCategory->id;
        $exName = $subCategory->ex_name;

        $examLists    = $examlist->where('id', $exType)->first();

        if(empty($examLists)) {
           return "Invalid Exam Type..."; 
        }

        $exTypeName =  $examLists->exam_name;

        $instructions = $examinstr->where('exam_category_id', $catId)
                                ->where('exam_subcategory_id', $exId)
                                ->where('exam_type_id', $exType)->get();

        return view('newschool.plan.instruction.view_two',  ['role' => $ob, 'v' => '5', 'pageName'    => 'Plan Exam Instruction', 
                                                            'ctCode' => $ctCode, 'ctName' => $catName, 'exCode' => $exCode, 'exName' => $exName,
                                                            'exType' => $exType, 'typeName' => $exTypeName, 'instructions' => $instructions]);      
    }

    public function add(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $categories = DB::connection($ob->db)->table('exam_categories');
        $exams      = DB::connection($ob->db)->table('exams');
        $examlist   = DB::connection($ob->db)->table('vidhvaa_exam_lists');
        $languages  = DB::connection($ob->db)->table('languages');


        $examCategory = $categories->get();
        $subCategory  = $exams->get();
        $examLists    = $examlist->get();
        $language     = $languages->get();

        return view('newschool.plan.instruction.add',  ['role' => $ob, 'v' => '5', 'pageName'    => 'Plan Exam Instruction', 
                                                            'category'    => $examCategory, 'subCategory' => $subCategory, 
                                                                              'examLists' => $examLists, 'language' => $language]);      
    }

    public function edit(Request $request, $ctCode, $exCode, $exType, $insId)
    {
        $ob = GetCommon::getUserDetails($request);

        $categories  = DB::connection($ob->db)->table('exam_categories');
        $exams       = DB::connection($ob->db)->table('exams');
        $examlist    = DB::connection($ob->db)->table('vidhvaa_exam_lists');
        $examinstr   = DB::connection($ob->db)->table('exam_instructions');

        $examCategory = $categories->where('ct_code', $ctCode)->first();

        if(empty($examCategory)) {
           return "Invalid Category..."; 
        }

        $catId   = $examCategory->id;
        $catName = $examCategory->ct_name;

        $subCategory  = $exams->where('ex_code', $exCode)->first();

        if(empty($subCategory)) {
           return "Invalid Sub Category..."; 
        }

        $exId   = $subCategory->id;
        $exName = $subCategory->ex_name;

        $examLists    = $examlist->where('id', $exType)->first();

        if(empty($examLists)) {
           return "Invalid Exam Type..."; 
        }

        $exTypeName =  $examLists->exam_name;

        $instructions = $examinstr->where('id', $insId)->first();

        if(empty($instructions)) {
           return "Invalid Instruction Code..."; 
        }

        return view('newschool.plan.instruction.edit',  ['role' => $ob, 'v' => '5', 'pageName'    => 'Plan Exam Instruction', 
                                                            'ctCode' => $ctCode, 'ctName' => $catName, 'exCode' => $exCode, 'exName' => $exName,
                                                            'exType' => $exType, 'typeName' => $exTypeName, 
                                                            'insId' => $insId,  'instructions' => $instructions]);      
    }


    public function update(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $ctCode = trim($request->cat_code);
        $exCode = trim($request->ex_code);
        $exType = trim($request->ex_type);
        $insId  = trim($request->in_id);
        $inDetail = trim($request->ins_detail);

        echo $insId."---".$inDetail;

        $examinstr  = DB::connection($ob->db)->table('exam_instructions');

        $instructions = $examinstr->where('id', $insId)->first();

        if(empty($instructions)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Invalid Exam Instruction code......"]);
        }

        $updateStatus = $examinstr->where('id', $insId)->update(['instructions' => $inDetail, 'updated_at' => date("Y-m-d H:i:is")]);

        if($updateStatus){
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Exam Instruction is updated Successfully......"]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Exam Instruction is not updated......"]);
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $ctCode = trim($request->cat_code);
        $exCode = trim($request->ex_code);
        $exType = trim($request->ex_type);
        $lnCode  = trim($request->ln_code);
        $inDetail = trim($request->ins_detail);

        $categories   = DB::connection($ob->db)->table('exam_categories');
        $exams        = DB::connection($ob->db)->table('exams');
        $examlist     = DB::connection($ob->db)->table('vidhvaa_exam_lists');
        $examinstr    = DB::connection($ob->db)->table('exam_instructions');


        $examCategory = $categories->where('ct_code', $ctCode)->first();

        if(empty($examCategory)) {
           return "Invalid Category..."; 
        }

        $catId   = $examCategory->id;
        $catName = $examCategory->ct_name;

        $subCategory  = $exams->where('ex_code', $exCode)->first();

        if(empty($subCategory)) {
           return "Invalid Sub Category..."; 
        }

        $exId   = $subCategory->id;
        $exName = $subCategory->ex_name;

        $examLists    = $examlist->where('id', $exType)->first();

        if(empty($examLists)) {
           return "Invalid Exam Type..."; 
        }

        $exTypeName =  $examLists->exam_name;

        $instructions = $examinstr->where('exam_category_id', $catId)
                                ->where('exam_subcategory_id', $exId)
                                ->where('exam_type_id', $exType)->where('language_id', $lnCode)->first();

        if(!empty($instructions)) {
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Instructions are Already Entered......"]);
        }

        $insertStatus = $examinstr->insert(['exam_category_id' => $catId,
                                            'exam_subcategory_id' => $exId,
                                            'exam_type_id' => $exType,
                                            'language_id' => $lnCode,
                                            'instructions' => $inDetail, 
                                            'created_at' => date("Y-m-d H:i:is"),
                                            'updated_at' => date("Y-m-d H:i:is")]);

        if($insertStatus){
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Exam Instruction is added Successfully......"]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Exam Instruction is not added......"]);
    }
}