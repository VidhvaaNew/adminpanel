<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\Language;
use App\Models\Aspirant\Staging\SubjectDetail;
use App\Models\Aspirant\Staging\ChapterDetail;
use App\Models\Aspirant\Staging\GeneralStudySubject;

class GeneralSubjectController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$category = new ExamCategory($ob->db);
    	$language = new Language($ob->db);

        $categoryDetail = $category->get();
        $languageDetail = $language->where('ln_status', '1')->get();


    	return view('aspirant.material.general.subject.entry',  ['role' => $ob, 'category' => $categoryDetail, 
                                                    'language' => $languageDetail, 'v' => '1', 'pageName' => 'General Study Subject']);
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode  = trim($request->cat_code);
        $exCode   = trim($request->ex_code);
        $lnCode   = trim($request->ln_code);
        $sbCode   = trim($request->sb_code);
        $sbOrder  = trim($request->sb_order);

        $subjects = new SubjectDetail($ob->db);
        $gSubject = new GeneralStudySubject($ob->db);

        $subDetail = $subjects->select('sb_name')->where('trans_id', $sbCode)->first();

        if(empty($subDetail)){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Invalid Subjet Code..."]);
        }

        $sbName = $subDetail->sb_name;
        $gnCode = "GN1";

        // ID Generation
        $getId  = $gSubject->orderBy('id', 'DESC')->limit(1)->get();
        if(!empty($getId) && sizeof($getId) > 0)
        {
            $examId = $getId[0]->id;
            $id     = floatval($examId) +1;
            $gnCode = "GN".$id;
        }

        //Repeat Id Checking
        $gSubjectDetail  = $gSubject->where('gn_code', $gnCode)->first();

        if(!empty($gSubjectDetail)){
            $gnCode = "D".$gnCode."1";
        }

        //Repeat Subject Detail Checking
        $gSubjectDetail1  = $gSubject->where('ct_code', $catCode)->where('ex_code', $exCode)
                                        ->where('ln_code', $lnCode)->where('sb_code', $sbCode)->first();

        if(!empty($gSubjectDetail1)){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "This Subject Code is Already Entered ..."]);
        }

        //Repeat Order Checking
        $gSubjectDetail2  = $gSubject->where('ct_code', $catCode)->where('ex_code', $exCode)
                                        ->where('ln_code', $lnCode)->where('sb_order', $sbOrder)->first();

        if(!empty($gSubjectDetail2)){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "This Subject Order is Already Entered ..."]);
        }

        $insertStatus = $gSubject->insert(['gn_code'     => $gnCode,
                                            'ct_code'    => $catCode,
                                            'ex_code'    => $exCode,
                                            'ln_code'    => $lnCode,
                                            'sb_code'    => $sbCode,
                                            'sb_order'   => $sbOrder,
                                            'sb_name'    => $sbName,
                                            'gn_status'  => '1',
                                            'created_at' => date('Y-m-d H:i:s'),
                                            'updated_at' => date('Y-m-d H:i:s')
                                            ]);

        if($insertStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "General Study Subject is added successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "General Study Subject is not added..."]);
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $category = new ExamCategory($ob->db);
        $language = new Language($ob->db);

        $categoryDetail = $category->get();
        $languageDetail = $language->where('ln_status', '1')->get();

        return view('aspirant.material.general.subject.view_one',  ['role' => $ob, 'category' => $categoryDetail, 'language' => $languageDetail, 'v' => '1', 'pageName' => 'General Study Subject']);
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode  = trim($request->cat_code);
        $exCode   = trim($request->ex_code);
        $lnCode   = trim($request->ln_code);

        $catName  = trim($request->cat_name);
        $exName   = trim($request->ex_name);
        $lnName   = trim($request->ln_name);

        $gSubject = new GeneralStudySubject($ob->db);

        $gSubjectDetail  = $gSubject->where('ct_code', $catCode)->where('ex_code', $exCode)->where('ln_code', $lnCode)->orderByRaw("CAST(sb_order as UNSIGNED) ASC")->get();

        return view('aspirant.material.general.subject.view_two',  ['role' => $ob, 'subjects' => $gSubjectDetail, 
                                                                    'ctCode' => $catCode, 'ctName' => $catName, 'exCode' => $exCode, 'exName' => $exName,
                                                                    'lnCode' => $lnCode, 'lnName' => $lnName,
                                                                    'v' => '1', 'pageName' => 'General Study Subject']);
    }

    public function edit(Request $request, $gnCode)
    {
        $ob = GetCommon::getUserDetails($request);

        if($gnCode == ""){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Empty Code ..."]);
        }

        $gnCode = base64_decode($gnCode);

        $category = new ExamCategory($ob->db);
        $exams    = new Exam($ob->db);
        $language = new Language($ob->db);
        $subjects = new SubjectDetail($ob->db);
        $gSubject = new GeneralStudySubject($ob->db);

        $gSubjectDetail = $gSubject->where('gn_code', $gnCode)->first();
        $categoryDetail = $category->get();
        $languageDetail = $language->where('ln_status', '1')->get();

        if(empty($gSubjectDetail)){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "No Data found for this code ..."]);
        }

        $subCategory = $exams->where('ct_code', $gSubjectDetail->ct_code)->get();
        $subDetail   = $subjects->where('ln_code', $gSubjectDetail->ln_code)->where('sb_status', '1')->get();

        return view('aspirant.material.general.subject.edit',  ['role' => $ob, 'category' => $categoryDetail, 'language' => $languageDetail, 
                                                                  'subDetail' => $subDetail, 'subCategory' => $subCategory,
                                                                  'subjectDetail' => $gSubjectDetail,  'v' => '1', 'pageName' => 'General Study Subject']);

    }

    public function update(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $gnCode   = trim($request->gn_code);
        $catCode  = trim($request->cat_code);
        $exCode   = trim($request->ex_code);
        $lnCode   = trim($request->ln_code);
        $sbCode   = trim($request->sb_code);
        $sbOrder  = trim($request->sb_order);

        $subjects = new SubjectDetail($ob->db);
        $gSubject = new GeneralStudySubject($ob->db);

        $subDetail = $subjects->select('sb_name')->where('trans_id', $sbCode)->first();

        if(empty($subDetail)){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Invalid Subjet Code..."]);
        }

        $sbName = $subDetail->sb_name;
        

        //Repeat Id Checking
        $gSubjectDetail  = $gSubject->where('gn_code', $gnCode)->first();

        if(empty($gSubjectDetail)){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "No Record Found for this subject code ..."]);
        }
       

        $updateStatus = $gSubject->where('gn_code', $gnCode)->update(['ct_code'    => $catCode,
                                                                        'ex_code'    => $exCode,
                                                                        'ln_code'    => $lnCode,
                                                                        'sb_code'    => $sbCode,
                                                                        'sb_order'   => $sbOrder,
                                                                        'sb_name'    => $sbName,
                                                                        'gn_status'  => '1',
                                                                        'updated_at' => date('Y-m-d H:i:s')
                                                                        ]);

        if($updateStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "General Study Subject is updated successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "General Study Subject is not updated..."]);
    }
}