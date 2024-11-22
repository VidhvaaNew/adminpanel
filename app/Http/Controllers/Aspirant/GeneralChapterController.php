<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\ImageUpload;
use Response;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\Language;
use App\Models\Aspirant\Staging\SubjectDetail;
use App\Models\Aspirant\Staging\ChapterDetail;
use App\Models\Aspirant\Staging\GeneralStudySubject;
use App\Models\Aspirant\Staging\GeneralStudyChapter;

class GeneralChapterController extends Controller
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

    	return view('aspirant.material.general.chapter.entry',  ['role' => $ob, 'category' => $categoryDetail, 'language' => $languageDetail, 'v' => '1', 'pageName' => 'General Study Chapter']);
    }

    public function getGeneralSubject(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $ctCode   = trim($request->ct_code);
        $exCode   = trim($request->ex_code);
        $lnCode   = trim($request->ln_code);
        $subjects = new GeneralStudySubject($ob->db);
        
        $subDetail  = $subjects->where('ct_code', $ctCode)
                                ->where('ex_code', $exCode)
                                ->where('ln_code', $lnCode)
                                ->where('gn_status', '1')->orderByRaw("CAST(sb_order as UNSIGNED) ASC")->get();

        $str = "<option value =''>---Select Chapter--</option>";
        if(!empty($subDetail))
        {
            foreach($subDetail as $ext)
            {
                $str .= "<option value ='".$ext->sb_code."'>".$ext->sb_code."-".$ext->sb_name."</option>";
            }
        }
        
        echo $str;
    }

     public function getGeneralChapter(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $sbCode   = trim($request->sb_code);
        $exCode   = trim($request->ex_code);
        $lnCode   = trim($request->ln_code);
        $chapters = new ChapterDetail($ob->db);
        
        $subDetail  = $chapters->where('sb_code', $sbCode)->where('ch_status', '1')->get();

        $str = "<option value =''>---Select Chapter--</option>";
        if(!empty($subDetail))
        {
            foreach($subDetail as $ext)
            {
                $str .= "<option value ='".$ext->ch_code."'>".$ext->ch_name."</option>";
            }
        }
        
        echo $str;
    }


    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode  = trim($request->cat_code);
        $exCode   = trim($request->ex_code);
        $lnCode   = trim($request->ln_code);
        $sbCode   = trim($request->sb_code);
        $chCode   = trim($request->ch_code);
        $chName   = trim($request->ch_name);
        $chOrder  = trim($request->ch_order);
        $pdfUrl   = trim($request->pdf_url);
        $pdfPwd   = trim($request->pdf_password);
        $dnStatus = trim($request->dn_status);
        $lkStatus = trim($request->lk_status);
        $finalUrl = "";

        if($pdfPwd != "PassW0rd"){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Invalid Password Value.."]);
        }

        $subjects = new GeneralStudySubject($ob->db);
        $chapters = new GeneralStudyChapter($ob->db);
        
        $subDetail  = $subjects->where('ct_code', $catCode)->where('ex_code', $exCode)->where('ln_code', $lnCode)->where('sb_code', $sbCode)->first();

        if(empty($subDetail)){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Invalid Subjet Code..."]);
        }

        $gnCode = $subDetail->gn_code;

        //PDF Uploading Process
        if(is_file($request->file('new_image')) )
        {
            $file     = $request->file('new_image');
            $finalUrl = ImageUpload::addS3PdfUpload($chCode, $file, '/generalStudies/'.$catCode.'/'.$exCode."/".$lnCode."/".$sbCode."/");
        }
        else {
            $finalUrl = $pdfUrl;
        }

        $transId = "GS1";

        // ID Generation
        $getId  = $chapters->orderBy('id', 'DESC')->limit(1)->get();
        if(!empty($getId) && sizeof($getId) > 0)
        {
            $examId = $getId[0]->id;
            $id     = floatval($examId) +1;
            $transId = "GS".$id;
        }

        //Repeat Id Checking
        $gChapterDetail  = $chapters->where('trans_id', $transId)->first();

        if(!empty($gChapterDetail)){
            $transId = "D".$transId."1";
        }

        //Repeat Chapter Detail Checking
        $gChapterDetail1  = $chapters->where('gn_code', $gnCode)->where('ch_code', $chCode)->first();

        if(!empty($gChapterDetail1)){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "This Chapter Code is Already Entered ..."]);
        }

        //Repeat Chapter Order Checking
        $gChapterDetail2  = $chapters->where('gn_code', $gnCode)->where('ch_order', $chOrder)->first();

        if(!empty($gChapterDetail2)){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "This Chapter Order is Already Entered ..."]);
        }


        $insertStatus = $chapters->insert(['trans_id'      => $transId,
                                            'gn_code'      => $gnCode,
                                            'ch_code'      => $chCode,
                                            'ch_order'     => $chOrder,
                                            'ch_name'      => $chName,
                                            'material_url' => $finalUrl,
                                            'audio_url'    => '-',
                                            'pdf_download_status'  => $dnStatus,
                                            'lock_status'  => $lkStatus,
                                            'gs_status'    => '1',
                                            'created_at'   => date('Y-m-d H:i:s'),
                                            'updated_at'   => date('Y-m-d H:i:s')
                                            ]);

        if($insertStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "General Study Chapter PDF is added successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "General Study Chapter PDF is not added..."]);
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $category = new ExamCategory($ob->db);
        $language = new Language($ob->db);

        $categoryDetail = $category->get();
        $languageDetail = $language->where('ln_status', '1')->get();

        return view('aspirant.material.general.chapter.view_one',  ['role' => $ob, 'category' => $categoryDetail, 'language' => $languageDetail, 'v' => '1', 'pageName' => 'General Study Chapter']);
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $catCode  = trim($request->cat_code);
        $exCode   = trim($request->ex_code);
        $lnCode   = trim($request->ln_code);
        $sbCode   = trim($request->sb_code);

        $catName  = trim($request->cat_name);
        $exName   = trim($request->ex_name);
        $lnName   = trim($request->ln_name);
        $sbName   = trim($request->sb_name);

        $gSubject = new GeneralStudySubject($ob->db);
        $chapters = new GeneralStudyChapter($ob->db);
        
        $subDetail  = $gSubject->where('ct_code', $catCode)->where('ex_code', $exCode)->where('ln_code', $lnCode)->where('sb_code', $sbCode)->first();

        if(empty($subDetail)){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Invalid Subjet Code..."]);
        }

        $gnCode = $subDetail->gn_code;

        $gChapterDetail  = $chapters->where('gn_code', $gnCode)->orderByRaw("CAST(ch_order as UNSIGNED) ASC")->get();

        return view('aspirant.material.general.chapter.view_two',  ['role' => $ob, 'chapters' => $gChapterDetail, 
                                                                    'ctCode' => $catCode, 'ctName' => $catName, 'exCode' => $exCode, 'exName' => $exName,
                                                                    'lnCode' => $lnCode, 'lnName' => $lnName, 'sbCode' => $sbCode, 'sbName' => $sbName,
                                                                    'v' => '1', 'pageName' => 'General Study Chapters']);
    }

    public function viewPdf(Request $request, $transId)
    {
        $ob = GetCommon::getUserDetails($request);

        $pdfCode = base64_decode($transId);
        $pdfUrl  = "";

        $chapters = new GeneralStudyChapter($ob->db);

        $chapDetail  = $chapters->where('trans_id', $pdfCode)->first();

        if(!empty($chapDetail)) {
            $pdfUrl = $chapDetail->material_url;
        }

        if($pdfUrl != "")
        {
            return Response::make(file_get_contents($pdfUrl), 200, [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'inline; filename="viewfile"'
            ]);
        }

        echo "No File Found..";
    }

    public function edit(Request $request, $transId)
    {
        $ob = GetCommon::getUserDetails($request);

        if($transId == ""){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Empty Code ..."]);
        }

        $transId    = base64_decode($transId);
        $chapters   = new GeneralStudyChapter($ob->db);
        $chapDetail = $chapters->where('trans_id', $transId)->first();

        return view('aspirant.material.general.chapter.edit',  ['role' => $ob, 'chapters' => $chapDetail, 'v' => '1', 'pageName' => 'General Study Chapters']);
    }

    public function update(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $transId  = trim($request->trans_id);
        $gnCode   = trim($request->gn_code);
        $chCode   = trim($request->ch_code);
        $chOrder  = trim($request->ch_order);
        $pdfPwd   = trim($request->pdf_password);
        $dnStatus = trim($request->dn_status);
        $lkStatus = trim($request->lk_status);
        $pdfUrl   = trim($request->pdf_url);
        $finalUrl = "";

        if($pdfPwd != "PassW0rd"){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Invalid Password Value.."]);
        }

        $subjects = new GeneralStudySubject($ob->db);
        $chapters = new GeneralStudyChapter($ob->db);

        //Repeat Chapter Detail Checking
        $gChapterDetail  = $chapters->where('trans_id', $transId)->where('gn_code', $gnCode)->where('ch_code', $chCode)->first();

        if(empty($gChapterDetail)){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Chapter Code is Not Found ..."]);
        }

        $finalUrl = $gChapterDetail->material_url;

        $subDetail  = $subjects->where('gn_code', $gnCode)->first();

        if(empty($subDetail)){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Invalid Subjet Code..."]);
        }

        $catCode = $subDetail->ct_code;
        $exCode  = $subDetail->ex_code;
        $lnCode  = $subDetail->ln_code;
        $sbCode  = $subDetail->sb_code;

        //PDF Uploading Process
        if(is_file($request->file('new_image')) )
        {
            $file     = $request->file('new_image');
            $finalUrl = ImageUpload::addS3PdfUpload($chCode."_U", $file, '/generalStudies/'.$catCode.'/'.$exCode."/".$lnCode."/".$sbCode."/");
        }
        else {
            if($pdfUrl != "") {
                $finalUrl = $pdfUrl;
            }
        }

        $updateStatus = $chapters->where('trans_id', $transId)->where('gn_code', $gnCode)->where('ch_code', $chCode)
                                    ->update([
                                            'ch_order'  => $chOrder,
                                            'material_url' => $finalUrl,
                                            'pdf_download_status'  => $dnStatus,
                                            'lock_status'  => $lkStatus,
                                            'updated_at'   => date('Y-m-d H:i:s')
                                            ]);

        if($updateStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "General Study Chapter PDF is updated successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "General Study Chapter PDF is not updated..."]);


    }
}