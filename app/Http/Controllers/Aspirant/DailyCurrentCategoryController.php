<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\ImageUpload;
use DB;

class DailyCurrentCategoryController extends Controller
{
    public $version = '1';
    public $title   = 'Daily Current Affairs Category';
    public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,TYPING');
    }

    public function entry(Request $request)
	{
	    $ob = GetCommon::getUserDetails($request);
        return view('aspirant.daily_current.category_entry',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->title]);
    }

    public function store(Request $request)
	{
	    $ob = GetCommon::getUserDetails($request);
	    $request->validate([ 'image_url' => 'required|mimes:jpg,jpeg,png,bmp,JPEG,JPG|max:2048' ]);
	    
       	$catName      = trim($request->cat_name);
       	$catNameTamil = trim($request->cat_name_tamil);

        $getId   = DB::connection($ob->db)->table('daily_current_affair_categories')->orderBy('id', 'DESC')->limit(1)->get();
        $catCode = "DT00001";

        if(!empty($getId))
        {
            $examId   = $getId[0]->id;
            $id       = floatval($examId) +1;
            $catCode = "DT".$id;
        }

        if(is_file($request->file('image_url')) ) {
            $file         = $request->file('image_url');
            $uniqueCode   = $catCode.rand(10000,99999);
            $imageURL     = ImageUpload::addS3QuestionUpload($uniqueCode, $file, '/currentaffairs/categories/');
            $insertStatus = DB::connection($ob->db)->table('daily_current_affair_categories')->insert(['cat_code'       => $catCode,
													'cat_name'       => $catName,
													'cat_name_tamil' => $catNameTamil,
													'cat_image_url'  => $imageURL,
													'cat_status'     => '1',
													'created_at'     => date('Y-m-d H:i:s'),
													'updated_at'     => date('Y-m-d H:i:s')]);

            if($insertStatus > 0) {
            	return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Daily current Affairs Category is added..."]);
            }
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Daily current Affairs Category is not added..."]);

        }
        else {
        	return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Category Image is not uploaded..."]);
        }
        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! No Action has done..."]);
    }

    public function view(Request $request)
	{
	    $ob = GetCommon::getUserDetails($request);
	    $category = DB::connection($ob->db)->table('daily_current_affair_categories')->get();
        return view('aspirant.daily_current.category_view',  ['role' => $ob, 'category' => $category, 'v' => $this->version, 'pageName' => $this->title]);
    }

    public function edit(Request $request, $catCode)
	{
	    $ob = GetCommon::getUserDetails($request);
	    $category = DB::connection($ob->db)->table('daily_current_affair_categories')->where('cat_code', $catCode)->first();
        return view('aspirant.daily_current.category_edit',  ['role' => $ob,  'category' => $category, 'catCode' => $catCode, 
                                                                            'v' => $this->version, 'pageName' => $this->title]);
    }

    public function update(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $catCode      = trim($request->cat_code);
        $catName      = trim($request->cat_name);
        $catNameTamil = trim($request->cat_name_tamil);
        $uniqueCode   = $catCode.rand(10000,99999);
        $fileId = "-";
        
        if(is_file($request->file('image_url')) )
        {
            $file      = $request->file('image_url');
            $imageURL  = ImageUpload::addS3QuestionUpload($uniqueCode, $file, '/currentaffairs/categories/');
            $rowStatus = DB::connection($ob->db)->table('daily_current_affair_categories')->where('cat_code', $catCode)->first();

            if(empty($rowStatus)){
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Daily current Affairs Category is not found..."]);
            }

            $updateStatus = DB::connection($ob->db)->table('daily_current_affair_categories')->where('cat_code', $catCode)
                                                    ->update([ 'cat_name'=> $catName, 'cat_name_tamil' => $catNameTamil,
                                                                'cat_image_url' => $imageURL, 'updated_at' => date('Y-m-d H:i:s')]);

            if($updateStatus > 0){
                    return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Daily current Affairs Category is updated..."]);
            }

            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Daily current Affairs Category is not updated..."]);
        }
        else
        {
            $rowStatus = DB::connection($ob->db)->table('daily_current_affair_categories')->where('cat_code', $catCode)->first();

            if(empty($rowStatus)){
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Daily current Affairs Category is not found..."]);
            }

            $updateStatus = DB::connection($ob->db)->table('daily_current_affair_categories')->where('cat_code', $catCode)
                                            ->update([ 'cat_name' => $catName, 'cat_name_tamil'=> $catNameTamil, 'updated_at'=> date('Y-m-d H:i:s')]);

            if($updateStatus > 0) {
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Daily current Affairs Category is updated..."]);
            }
            
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Daily current Affairs Category is not updated..."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "No Action has done..."]);
    }

    public function changeStatus(Request $request, $catCode)
    {
        $ob = GetCommon::getUserDetails($request);
        $currentCat = DB::connection($ob->db)->table('daily_current_affair_categories')->where('cat_code', $catCode)->first();

        if(empty($currentCat)){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Category status is not found..."]);
        }
       
        $status = $currentCat->cat_status;
        if($status == "1") {
            $status = "2";
        }
        else if($status == "2") {
            $status = "1";
        }

        $insertStatus = DB::connection($ob->db)->table('daily_current_affair_categories')->where('cat_code', $catCode)
                                                            ->update(['cat_status' => $status,  'updated_at' => date("Y-m-d H:i:s") ]);
        if($insertStatus > 0) {
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Category Status is changed successfully..."]);
        }
        
        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Category status is not changed..."]);
    }
}