<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\ImageUpload;

use DB;

class PrayerMaterialController extends Controller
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

        $prayerMaterial = DB::connection($this->db)->table('prayer_material')->orderBy('created_at','desc')->get();

        return view('bible.material.prayerMaterial.index',  ['role' => $ob, 'v' => '21', 'pageName'=> 'Prayer Material', 'prayerMaterial' => $prayerMaterial]);      
    }

    public function dashboardMaterialcreate(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);

        $churchCategory = DB::connection($this->db)->table('exam_categories')->select('id','ct_code','ct_name')->where('ct_status', '1')->get();

        return view('bible.material.prayerMaterial.create',  ['role' => $ob, 'output' => '', 'v' => '21', 'pageName' => 'Material|Dashboard', 'category' => $churchCategory ]);
    }

    public function dashMaterialStoreUpdate(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $passWord = $request->password;
    
        if($passWord != "2421"){
            return response()->json(['Status' => false, 'Message' => 'Invalid password...'], 200);
        }
       
        $transId = 'button' . rand(10000, 99999);
        $pdfUrl = '';
    
        if ($request->hasFile('pdf') && $request->file('pdf')->isValid()) {
            $file = $request->file('pdf');
            $file = [$file];
            $pdfUrl = ImageUpload::addS3ImgUploadAdmin($transId, $file, '/jesusthemessenger/PDF/');
        }
    
        if (is_null($request->editId)) {
            // Insert new record
            DB::connection($this->db)->table('prayer_material')->insert([
                "title"       => $request->title,
                "pdf_url"     => $pdfUrl[0],
                "bg_color"    => $request->back_color,
                "status"      => $request->status,
                "created_at"  => now(),
                "updated_at"  => now()
            ]);
        } else {
            // Update existing record
            $updateData = [
                "title"       => $request->title,
                "bg_color"    => $request->back_color,
                "status"      => $request->status,
                "updated_at"  => now()
            ];
    
            if (!empty($pdfUrl)) {
                $updateData['pdf_url'] = $pdfUrl[0];
            }
    
            DB::connection($this->db)
                ->table('prayer_material')
                ->where('id', $request->editId)
                ->update($updateData);
        }
    
        return redirect('bible/prayer/material')->with('success', 'Prayer Material saved successfully!');
    }
    

    
    public function edit(Request $request, $id)
    {

        $ob = GetCommon::getUserDetails($request);


        $prayerMaterial = DB::connection($this->db)->table('prayer_material')->where('id', $id)->first();

        return view('bible.material.prayerMaterial.create',  ['role' => $ob, 'output' => '', 'v' => '21', 'pageName' => 'Material|Dashboard', 'edit' => $prayerMaterial]);
    }

    public function getMaterials(Request $request, $type)
{
    $materials = [];

    $ob = GetCommon::getUserDetails($request);

    if ($type === 'rc') {
        $materials = DB::connection($this->db)->table('button_category')->leftJoin('exam_categories','exam_categories.ct_code','button_category.ct_code')->leftJoin('languages','languages.ln_type','button_category.lang')->select('button_category.id','title','ct_name','show_status','button_type','languages.ln_name as language')->where('button_category.ct_code', 'RCCT01')->where('status', '1')->where('button_type', '1')->orderBy('button_category.lang','desc')->get();
    } elseif ($type === 'csi') {
        $materials = DB::connection($this->db)->table('button_category')->leftJoin('exam_categories','exam_categories.ct_code','button_category.ct_code')->leftJoin('languages','languages.ln_type','button_category.lang')->select('button_category.id','title','ct_name','show_status','button_type','languages.ln_name as language')->where('button_category.ct_code', 'RCCT02')->where('status', '1')->where('button_type', '1')->orderBy('button_category.lang','desc')->get();
    } elseif ($type === 'rc-hi'){
        $materials = DB::connection($this->db)->table('button_category')->leftJoin('exam_categories','exam_categories.ct_code','button_category.ct_code')->leftJoin('languages','languages.ln_type','button_category.lang')->select('button_category.id','title','ct_name','show_status','button_type','languages.ln_name as language')->where('button_category.ct_code', 'RCCT01')->where('status', '1')->where('button_type', '2')->orderBy('button_category.lang','desc')->get();
    }elseif ($type === 'csi-hi'){
        $materials = DB::connection($this->db)->table('button_category')->leftJoin('exam_categories','exam_categories.ct_code','button_category.ct_code')->leftJoin('languages','languages.ln_type','button_category.lang')->select('button_category.id','title','ct_name','show_status','button_type','languages.ln_name as language')->where('button_category.ct_code', 'RCCT02')->where('status', '1')->where('button_type', '2')->orderBy('button_category.lang','desc')->get();
    }

    return response()->json($materials);
}

    
}