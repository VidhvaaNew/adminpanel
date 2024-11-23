<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\IdDevGeneration;
use App\Libraries\ImageUpload;

use App\Models\SchoolV2\DailyCurrentAffairDetail;
use App\Models\SchoolV2\DailyCurrentAffairCategory;
use App\Models\SchoolV2\DailyCurrentAffairMoreDetail;

use ImageKit\ImageKit;

class DailyCurrentCategoryController extends Controller
{
    public $version = '1';
    public $title   = 'Daily Current Affairs Category';
    public function __construct()
    {
        $this->middleware('validSchoolV2');
        $this->middleware('validRole:ADMIN,TYPING');
    }

    public function entry(Request $request)
	{
	    $ob = GetCommon::getUserDetails($request);
	    
        return view('newschool.daily_current.category_entry',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->title]);
		
    }

    public function store(Request $request)
	{
	    $ob = GetCommon::getUserDetails($request);

	    $request->validate([
        	'image_url' => 'required|mimes:jpg,jpeg,png,bmp,JPEG,JPG|max:2048'
        ]);
	    
       	$catName      = trim($request->cat_name);
       	$catNameTamil = trim($request->cat_name_tamil);

        $dailycategory = new DailyCurrentAffairCategory($ob->db);

        $getId   = $dailycategory->orderBy('id', 'DESC')->limit(1)->get();
        $catCode = "DT00001";

        if(!empty($getId))
        {
            $examId   = $getId[0]->id;
            $id       = floatval($examId) +1;
            $catCode = "DT".$id;
        }

       	$image        = $request->file('image_url');
       	$uniqueCode   = $catCode.rand(10000,99999);

       	$imageKit = new ImageKit("public_+lpJw6ljVieHpTyrK+uuRHhbOF4=", "private_dY52zX3v+iotIuL0Rt+eXAYVafY=", "https://ik.imagekit.io/r9jmzjrcaew");

       	$fileId = "-";
        
        
        if(is_file($request->file('image_url')) )
        {
            $file      = $request->file('image_url');

            $imageURL = ImageUpload::addS3QuestionUpload($uniqueCode, $file, '/currentaffairs/categories/');

            /*$imageName = $uniqueCode.'_KYC.'.$file->extension();
            $file->move(public_path('uploadkyc'), $imageName);
            $filePath =url('/')."/uploadkyc/".$imageName;


            //ImageKit Coding
            $imageResult = $imageKit->upload(
			    [
			        'file'              => fopen($filePath, "r"), // required 
			        'fileName'          => $imageName, // required 
			        'useUniqueFileName' => false, // optional 
			        'folder'            => 'daily_current_affair/category/',
			        "customCoordinates" => null,
    				"fileType"          => "image"
			    ]
			);
           

            $imageURL = $imageKit->url([
                  'urlEndpoint' => 'https://ik.imagekit.io/r9jmzjrcaew',
                  'path'        => "daily_current_affair/category/".$imageName
            ]);

            $newFilePath = public_path('uploadkyc')."/".$imageName;
            if (file_exists($newFilePath)) {
               unlink($newFilePath);
            };*/

            $insertStatus = $dailycategory->insert(['cat_code'       => $catCode,
													'cat_name'       => $catName,
													'cat_name_tamil' => $catNameTamil,
													'cat_image_url'  => $imageURL,
													'cat_status'     => '1',
													'created_at'     => date('Y-m-d H:i:s'),
													'updated_at'     => date('Y-m-d H:i:s')]);

            if($insertStatus > 0)
            {
            	return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Daily current Affairs Category is added..."]);
            }
            else
            {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Daily current Affairs Category is not added..."]);
            }  

        }
        else
        {
        	return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Category Image is not uploaded..."]);
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! No Action has done..."]);
		
    }

    public function view(Request $request)
	{
	    $ob = GetCommon::getUserDetails($request);

        $dailycategory = new DailyCurrentAffairCategory($ob->db);

	    $category = $dailycategory->get();
	    
        return view('newschool.daily_current.category_view',  ['role' => $ob, 'category' => $category, 'v' => $this->version, 'pageName' => $this->title]);
		
    }

    public function edit(Request $request, $catCode)
	{
	    $ob = GetCommon::getUserDetails($request);

        $dailycategory = new DailyCurrentAffairCategory($ob->db);

	    $category = $dailycategory->where('cat_code', $catCode)->first();
	    
        return view('newschool.daily_current.category_edit',  ['role' => $ob, 
                                                'category' => $category, 'catCode' => $catCode, 'v' => $this->version, 'pageName' => $this->title]);
		
    }

    public function update(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $dailycategory = new DailyCurrentAffairCategory($ob->db);

        $catCode      = trim($request->cat_code);
        $catName      = trim($request->cat_name);
        $catNameTamil = trim($request->cat_name_tamil);
        $image        = $request->file('image_url');
        $uniqueCode   = $catCode.rand(10000,99999);

        $imageKit = new ImageKit("public_+lpJw6ljVieHpTyrK+uuRHhbOF4=", "private_dY52zX3v+iotIuL0Rt+eXAYVafY=", "https://ik.imagekit.io/r9jmzjrcaew");

        $fileId = "-";
        
        
        if(is_file($request->file('image_url')) )
        {
            $file      = $request->file('image_url');

            $imageURL = ImageUpload::addS3QuestionUpload($uniqueCode, $file, '/currentaffairs/categories/');

            /*$imageName = $uniqueCode.'_KYC.'.$file->extension();
            $file->move(public_path('uploadkyc'), $imageName);
            $filePath =url('/')."/uploadkyc/".$imageName;


            //ImageKit Coding
            $imageResult = $imageKit->upload(
                [
                    'file'              => fopen($filePath, "r"), // required 
                    'fileName'          => $imageName, // required 
                    'useUniqueFileName' => false, // optional 
                    'folder'            => 'daily_current_affair/category/',
                    "customCoordinates" => null,
                    "fileType"          => "image"
                ]
            );
           

            $imageURL = $imageKit->url([
                  'urlEndpoint' => 'https://ik.imagekit.io/r9jmzjrcaew',
                  'path'        => "daily_current_affair/category/".$imageName
            ]);

            $newFilePath = public_path('uploadkyc')."/".$imageName;
            if (file_exists($newFilePath)) {
               unlink($newFilePath);
            };*/

            $rowStatus   = $dailycategory->where('cat_code', $catCode)->first();

            if($rowStatus)
            {
                $updateStatus = $dailycategory->where('cat_code', $catCode)->update([ 'cat_name'    => $catName,
                                                                                        'cat_name_tamil' => $catNameTamil,
                                                                                        'cat_image_url'  => $imageURL,
                                                                                        'updated_at'     => date('Y-m-d H:i:s')]);

                if($updateStatus > 0)
                {
                    return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Daily current Affairs Category is updated..."]);
                }
                else
                {
                    return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Daily current Affairs Category is not updated..."]);
                }
            }  

        }
        else
        {
            $rowStatus   = $dailycategory->where('cat_code', $catCode)->first();

            if($rowStatus)
            {
                $updateStatus = $dailycategory->where('cat_code', $catCode)->update([ 'cat_name'    => $catName,
                                                                                                'cat_name_tamil' => $catNameTamil,
                                                                                                'updated_at'     => date('Y-m-d H:i:s')]);

                if($updateStatus > 0)
                 {
                    return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Daily current Affairs Category is updated..."]);
                }
                else
                {
                    return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Daily current Affairs Category is not updated..."]);
                }
            }
        }

        
        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "No Action has done..."]);
    }

    public function changeStatus(Request $request, $catCode)
    {
        $ob = GetCommon::getUserDetails($request);
        $date_time = date("Y-m-d H:i:s");
        
        $dailycategory = new DailyCurrentAffairCategory($ob->db);
        
        $d1 = $dailycategory->where('cat_code', $catCode)->first();
       
        $stat = "-";
        
        if(!empty($d1)) {
            $stat = $d1->cat_status;
            
            if($stat == "1") {
                $stat = "2";
            }
            else if($stat == "2") {
                $stat = "1";
            }
            
            $c = $dailycategory->where('cat_code', $catCode)->update(['cat_status' => $stat,  'updated_at' => $date_time]);
             
            if($c > 0)
            {
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Category Status is changed successfully..."]);
            }
            else
            {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Category status is not changed..."]);
            }
        }
        
        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Category status is not changed..."]);
    }
}