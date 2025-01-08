<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamInstruction;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\VidhvaaExamList;
use App\Models\Aspirant\Staging\Language;

use DB;
use Session;
use Log;
class ExamInstructionController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING,TYPING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $categories  = new ExamCategory();
        $categories->setConnection($ob->db);
        $exams  = new Exam();
        $exams->setConnection($ob->db);
        $examlist  = new VidhvaaExamList();
        $examlist->setConnection($ob->db);

        $examCategory = $categories->get();
        $subCategory  = $exams->get();
        $examLists    = $examlist->get();

        return view('aspirant.plan.instruction.view_one',  ['role' => $ob, 'v' => '5', 'pageName'    => 'Plan Exam Instruction', 
                                                            'category'    => $examCategory, 'subCategory' => $subCategory, 
                                                                              'examLists' => $examLists]);      
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $ctCode = trim($request->cat_code);
        $exCode = trim($request->ex_code);
        $exType = trim($request->ex_type);

        $categories  = new ExamCategory();
        $categories->setConnection($ob->db);
        $exams  = new Exam();
        $exams->setConnection($ob->db);
        $examlist  = new VidhvaaExamList();
        $examlist->setConnection($ob->db);
        $examinstr   = new ExamInstruction();
        $examinstr->setConnection($ob->db);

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

        return view('aspirant.plan.instruction.view_two',  ['role' => $ob, 'v' => '5', 'pageName'    => 'Plan Exam Instruction', 
                                                            'ctCode' => $ctCode, 'ctName' => $catName, 'exCode' => $exCode, 'exName' => $exName,
                                                            'exType' => $exType, 'typeName' => $exTypeName, 'instructions' => $instructions]);      
    }

    public function add(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $categories  = new ExamCategory();
        $categories->setConnection($ob->db);
        $exams  = new Exam();
        $exams->setConnection($ob->db);
        $examlist  = new VidhvaaExamList();
        $examlist->setConnection($ob->db);
        $languages   = new Language();
        $languages->setConnection($ob->db);

        $examCategory = $categories->get();
        $subCategory  = $exams->get();
        $examLists    = $examlist->get();
        $language     = $languages->get();

        return view('aspirant.plan.instruction.add',  ['role' => $ob, 'v' => '5', 'pageName'    => 'Plan Exam Instruction', 
                                                            'category'    => $examCategory, 'subCategory' => $subCategory, 
                                                                              'examLists' => $examLists, 'language' => $language]);      
    }

    public function edit(Request $request, $ctCode, $exCode, $exType, $insId)
    {
        $ob = GetCommon::getUserDetails($request);

        $categories  = new ExamCategory();
        $categories->setConnection($ob->db);
        $exams  = new Exam();
        $exams->setConnection($ob->db);
        $examlist  = new VidhvaaExamList();
        $examlist->setConnection($ob->db);
        $examinstr   = new ExamInstruction();
        $examinstr->setConnection($ob->db);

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

        return view('aspirant.plan.instruction.edit',  ['role' => $ob, 'v' => '5', 'pageName'    => 'Plan Exam Instruction', 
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

        $examinstr   = new ExamInstruction($ob->db);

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

        $categories  = new ExamCategory();
        $categories->setConnection($ob->db);
        $exams  = new Exam();
        $exams->setConnection($ob->db);
        $examlist  = new VidhvaaExamList();
        $examlist->setConnection($ob->db);
        $examinstr   = new ExamInstruction();
        $examinstr->setConnection($ob->db);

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