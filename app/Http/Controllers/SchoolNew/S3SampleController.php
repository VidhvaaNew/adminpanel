<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendPushNotification;

use DB;
use Session;
use Illuminate\Support\Facades\Storage;

class S3SampleController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchoolV2');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $s3 = Storage::disk('s3')->allFiles('');

        print "<pre>";
        print_r($s3);

       	//return view('newschool.image.upload',  ['role' => $ob, 'v' => '8', 'pageName'    => 'S3 Image Upload']);    
    }

    public function imageUploadPost(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $file = $request->file('image');
    
        $imageName = time().'.'.$request->image->extension();  

        $name = time() . $file->getClientOriginalName();
        $filePath = '/dashboard_slider/careermate/' . $imageName;
     
        $path = Storage::disk('s3')->put($filePath, file_get_contents($file));

        if($path)
        {
            $cdnUrl = "https://d3t1ql1vwawnhc.cloudfront.net".$filePath;

            return back()
                    ->with('success','You have successfully upload image.')
                    ->with('image', $cdnUrl); 
        }
        else
        {
            return back()
                    ->with('Error!','Sorry.')
                    ->with('image', "-"); 
        }
  
        /* Store $imageName name in DATABASE from HERE */
    
        
    }
}

