<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\ImageUpload;

use DB;

class DashboardMaterialController extends Controller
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

        $buttonCategory = DB::connection($this->db)->table('button_category')->leftJoin('exam_categories','exam_categories.ct_code','button_category.ct_code')->leftJoin('languages','languages.ln_type','button_category.lang')->select('button_category.id','title','ct_name','show_status','button_type','languages.ln_name as language')->where('button_category.ct_code', 'RCCT01')->where('status', '1')->where('button_type', '1')->orderBy('button_category.lang','desc')->get();

        $headerImage = DB::connection($this->db)->table('button_category')->leftJoin('exam_categories','exam_categories.ct_code','button_category.ct_code')->leftJoin('languages','languages.ln_type','button_category.lang')->select('button_category.id','title','ct_name','show_status','button_type','languages.ln_name as language')->where('button_category.ct_code', 'RCCT01')->where('status', '1')->where('button_type', '2')->orderBy('button_category.lang','desc')->get();


        return view('bible.material.dashboardMaterial.index',  ['role' => $ob, 'v' => '21', 'pageName'=> 'Dashboard Material', 'buttonCategory' => $buttonCategory, 'headerImage' => $headerImage]);      
    }

    public function dashboardMaterialcreate(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);

        $churchCategory = DB::connection($this->db)->table('exam_categories')->select('id','ct_code','ct_name')->where('ct_status', '1')->get();

        return view('bible.material.dashboardMaterial.create',  ['role' => $ob, 'output' => '', 'v' => '21', 'pageName' => 'Material|Dashboard', 'category' => $churchCategory ]);
    }

    public function dashMaterialStoreUpdate(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        // $validated = $request->validate([
        //     'image' => 'image|mimes:jpeg,png,jpg,gif|max:2048', // Validate the image file
        // ]);

        $transId  = 'button'.rand(10000, 99999);

        $buttonImageUrl = '';

        if(is_file($request->file('image')) )
        {
            $file         = $request->file('image');
            $buttonImageUrl = ImageUpload::addAzureUpload($transId, $file, '/jesusthemessenger/HomePage/');

        }


   if($request->editId == null){

    DB::connection($this->db)->table('button_category')->insert([

        "title"           => $request->title,
        'image_url'       => $buttonImageUrl,
        "ct_code"         => $request->ct_code,
        "lang"            => $request->ln_code,
        "back_color"      => $request->back_color,
        "text_color"      => $request->text_color,
        "button_order"    => $request->button_order,
        "status"          => 1,
        "show_status"     => $request->status,
        "button_type"     => $request->button_type,
        "created_at"      => date('Y-m-d H:i:s'),
        "updated_at"      => date('Y-m-d H:i:s')

       ]);

   }else{

       DB::connection($this->db)->table('button_category')->where('id', $request->editId)->update([
        "title"           => $request->title,
        "ct_code"         => $request->ct_code,
        "lang"            => $request->ln_code,
        "back_color"      => $request->back_color,
        "text_color"      => $request->text_color,
        "button_order"    => $request->button_order,
        "status"          => 1,
        "show_status"     => $request->status,
        "button_type"     => $request->button_type,
        "updated_at"      => date('Y-m-d H:i:s')
                                            
    ]);

    if($buttonImageUrl != ''){

        DB::connection($this->db)->table('button_category')->where('id', $request->editId)->update([
            "image_url"           => $buttonImageUrl,
            "updated_at"        => date('Y-m-d H:i:s')
                                                
        ]);

    }

   }

       return redirect()->back()->with('Result', ['Status' => true, 'Message' =>"Dashboard Material Changed......"]); 
    }

    
    public function dashboardMaterialedit(Request $request, $id)
    {

        $ob = GetCommon::getUserDetails($request);

        $churchCategory = DB::connection($this->db)->table('exam_categories')->select('id','ct_code','ct_name')->where('ct_status', '1')->get();

        $buttonCategory = DB::connection($this->db)->table('button_category')->where('id', $id)->first();

        return view('bible.material.dashboardMaterial.create',  ['role' => $ob, 'output' => '', 'v' => '21', 'pageName' => 'Material|Dashboard', 'category' => $churchCategory, 'edit' => $buttonCategory]);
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