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

use App\Models\Aspirant\Staging\Subject;
use App\Models\Aspirant\Staging\Chapter;
use App\Models\Aspirant\Staging\MaterialGeneralStudy;

class GeneralChapterOldController extends Controller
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

        return view('aspirant.material.general.chapter.old_entry',  ['role' => $ob, 'category' => $categoryDetail, 'language' => $languageDetail, 'v' => '1', 'pageName' => 'General Study Chapter']);
    }

    public function getGeneralOldSubject(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $ctCode   = trim($request->ct_code);
        $exCode   = trim($request->ex_code);
        $lnCode   = trim($request->ln_code);
        $subjects = new Subject($ob->db);
        
        $subDetail  = $subjects->where('sb_type', 'gs')
                                ->where('sb_status', '1')->orderByRaw("CAST(sb_order as UNSIGNED) ASC")->get();

        $str = "<option value =''>---Select Chapter--</option>";
        if(!empty($subDetail))
        {
            foreach($subDetail as $ext)
            {
                if($lnCode == "LN01"){
                    $str .= "<option value ='".$ext->sb_code."'>".$ext->sb_code."-".$ext->sb_name_tamil."</option>";
                }
                else{
                    $str .= "<option value ='".$ext->sb_code."'>".$ext->sb_code."-".$ext->sb_name."</option>";
                }
                
            }
        }
        
        echo $str;
    }

     public function getGeneralOldChapter(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $sbCode   = trim($request->sb_code);
        $ctCode   = trim($request->ct_code);
        $exCode   = trim($request->ex_code);
        $lnCode   = trim($request->ln_code);
        
        $subDetail  = Chapter::on($ob->db)->where('ex_code', $exCode)
                                            ->where('ct_code', $ctCode)
                                            ->where('sb_code', $sbCode)
                                            ->where('ch_status', '1')->get();

        $str = "<option value =''>---Select Chapter--</option>";
        if(!empty($subDetail))
        {
            foreach($subDetail as $ext)
            {
                if($lnCode == "LN01"){
                    $str .= "<option value ='".$ext->ch_code."'>".$ext->ch_name_tamil."</option>";
                }
                else{
                    $str .= "<option value ='".$ext->ch_code."'>".$ext->ch_name_english."</option>";
                }
                
            }
        }
        
        echo $str;
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $category = new ExamCategory($ob->db);
        $language = new Language($ob->db);

        $categoryDetail = $category->get();
        $languageDetail = $language->where('ln_status', '1')->get();

        return view('aspirant.material.general.chapter.old_view_one',  ['role' => $ob, 'category' => $categoryDetail, 'language' => $languageDetail, 'v' => '1', 'pageName' => 'General Study Chapter']);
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

        $gSubject = new Subject($ob->db);
        
        $subDetail  = $gSubject->where('sb_code', $sbCode)->first();

        if(empty($subDetail)){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Invalid Subjet Code..."]);
        }

        $gChapterDetail  = MaterialGeneralStudy::on($ob->db)->where('ex_code', $exCode)
                                            ->where('ct_code', $catCode)->where('sb_code', $sbCode)
                                            ->where('ln_code', $lnCode)
                                            ->get();


        $chapDetail  = Chapter::on($ob->db)->where('ex_code', $exCode)
                                            ->where('ct_code', $catCode)
                                            ->where('sb_code', $sbCode)
                                            ->where('ch_status', '1')->get();
        $chapArray = array();
        if(!empty($chapDetail))
        {
            foreach($chapDetail as $ext)
            {
                if($lnCode == "LN01"){
                    $chapArray[$ext->ch_code] = $ext->ch_name_tamil;
                }
                else{
                    $chapArray[$ext->ch_code] = $ext->ch_name_english;
                }
                
            }
        }



        return view('aspirant.material.general.chapter.old_view_two',  ['role' => $ob, 'chapters' => $gChapterDetail, 'chapArray' => $chapArray,
                                                                    'ctCode' => $catCode, 'ctName' => $catName, 'exCode' => $exCode, 'exName' => $exName,
                                                                    'lnCode' => $lnCode, 'lnName' => $lnName, 'sbCode' => $sbCode, 'sbName' => $sbName,
                                                                    'v' => '1', 'pageName' => 'General Study Chapters']);
    }

    public function edit(Request $request, $transId)
    {
        $ob = GetCommon::getUserDetails($request);

        if($transId == ""){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Empty Code ..."]);
        }

        $transId   = base64_decode($transId);
        $chapters  = new GeneralStudyChapter($ob->db);
        $matDetail = MaterialGeneralStudy::on($ob->db)->where('gs_code', $transId)->first();
        $chCode    = "";
        $ctCode    = "";
        $exCode    = "";
        $sbCode    = "";
        $lnCode    = "LN01";
        $chapName  = "";

        if(!empty($matDetail)){
            $chCode = $matDetail->ch_code;
            $ctCode = $matDetail->ct_code;
            $exCode = $matDetail->ex_code;
            $sbCode = $matDetail->sb_code;
            $lnCode = $matDetail->ln_code;
        }

        $chapDetail  = Chapter::on($ob->db)->where('ex_code', $exCode)
                                            ->where('ct_code', $ctCode)
                                            ->where('sb_code', $sbCode)
                                            ->where('ch_code', $chCode)->first();

        if(!empty($chapDetail)){
            if($lnCode == "LN01"){
                $chapName = $chapDetail->ch_name_tamil;
            }
            else{
                $chapName = $chapDetail->ch_name_english;
            }
           
        }

        return view('aspirant.material.general.chapter.old_edit',  ['role' => $ob, 
                                        'chapters' => $matDetail, 'v' => '1', 'chapName' => $chapName,
                                        'pageName' => 'General Study Chapters']);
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
        $gChapterDetail  = MaterialGeneralStudy::on($ob->db)->where('gs_code', $transId)->where('ch_code', $chCode)->first();

        if(empty($gChapterDetail)){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Chapter Code is Not Found ..."]);
        }

        $finalUrl = $gChapterDetail->gs_material_url;

        $catCode = $gChapterDetail->ct_code;
        $exCode  = $gChapterDetail->ex_code;
        $lnCode  = $gChapterDetail->ln_code;
        $sbCode  = $gChapterDetail->sb_code;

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

        $updateStatus = MaterialGeneralStudy::on($ob->db)->where('gs_code', $transId)->where('ch_code', $chCode)
                                    ->update([
                                            'gs_material_url' => $finalUrl,
                                            'updated_at'   => date('Y-m-d H:i:s')
                                            ]);

        if($updateStatus) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "General Study Chapter PDF is updated successfully.."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "General Study Chapter PDF is not updated..."]);


    }

    public function viewPdf(Request $request, $transId)
    {
        $ob = GetCommon::getUserDetails($request);

        $pdfCode     = base64_decode($transId);
        $pdfUrl      = "";
        $chapDetail  = MaterialGeneralStudy::on($ob->db)->where('gs_code', $pdfCode)->first();

        if(!empty($chapDetail)) {
            $pdfUrl = $chapDetail->gs_material_url;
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
}