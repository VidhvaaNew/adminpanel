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
use DB;

class DailyCurrentController extends Controller
{
    public $version = '1';
    public $title   = 'Daily Current Affairs';
    public function __construct()
    {
        $this->middleware('validSchoolV2');
        $this->middleware('validRole:ADMIN,TYPING');
    }

    public function entry(Request $request)
	{
	    $ob = GetCommon::getUserDetails($request);

        $dailycategory = new DailyCurrentAffairCategory($ob->db);

	    $category = $dailycategory->get();
	    
        return view('newschool.daily_current.current_entry',  ['role' => $ob, 'category' => $category,'v' => $this->version, 'pageName' => $this->title]);
		
    }

    public function store(Request $request)
	{
	    $ob = GetCommon::getUserDetails($request);

	    $request->validate([
        	'image_url' => 'required|mimes:jpg,jpeg,png,bmp,JPEG,JPG|max:2048'
        ]);

        $currentaffairs = new DailyCurrentAffairDetail($ob->db);
        $currentmore    = new DailyCurrentAffairMoreDetail($ob->db);
	    
       	$catCode      = trim($request->cat_code);
       	$curDate      = trim($request->cur_date);
       	$lngCode      = trim($request->ln_code);
       	$curContent   = trim($request->cur_content);
       	$moreContent  = trim($request->more_content);

        $getId   = $currentaffairs->orderBy('id', 'DESC')->limit(1)->get();
        $curCode = "CRA00001";

        if(!empty($getId))
        {
            $examId   = $getId[0]->id;
            $id       = floatval($examId) +1;
            $curCode = "CRA".$id;
        }

        $getId1   = $currentmore->orderBy('id', 'DESC')->limit(1)->get();
        $moreCode = "MRA00001";

        if(!empty($getId1))
        {
            $examId   = $getId1[0]->id;
            $id       = floatval($examId) +1;
            $moreCode = "MRA".$id;
        }
       	
       	
       	$image        = $request->file('image_url');
       	$uniqueCode   = $curCode.rand(10000,99999);

       	$imageKit = new ImageKit("public_+lpJw6ljVieHpTyrK+uuRHhbOF4=", "private_dY52zX3v+iotIuL0Rt+eXAYVafY=", "https://ik.imagekit.io/r9jmzjrcaew");

       	$fileId = "-";
        
        
        if(is_file($request->file('image_url')) )
        {
            $file      = $request->file('image_url');

            //$imageURL = ImageUpload::addS3QuestionUpload($uniqueCode, $file, '/currentaffairs/details/');

            $imageName = date('d-m-Y')."-".rand(1000, 9999).'.'.$file->extension();
            $file->move(public_path('uploadkyc'), $imageName);
            $filePath = url('/')."/uploadkyc/".$imageName;

            $image_source = file_get_contents($filePath); 
            /*$postFields = array('upimage' => "@$file;filename=file;type=text/plain"); 
            $postFields['title'] = date('d-m-Y')."-".rand(1000, 9999); 
            $postFields['code']  = "qwertyuiopghcvbmm67868ghgh"; 
            $headers = array("Content-Type:multipart/form-data");*/

            //$cFile = curl_file_create($image_source);

            $client = new \GuzzleHttp\Client();
            $response = $client->request('POST', 'https://vidhvaa.in/UP/index.php', [
                    'multipart' => [
                                    [
                                      'name' => 'title',
                                      'contents' => date('d-m-Y')."-".rand(1000, 9999)
                                    ],
                                    [
                                      'name' => 'upimage',
                                      'contents' => fopen( $filePath, 'r' ),
                                      'filename' => $imageName
                                    ],
                                    [
                                      'name' => 'code',
                                      'contents' => 'qwertyuiopghcvbmm67868ghgh'
                                    ]
                                ]
                ]);

            $responseData = $response->getBody()->getContents();
            $responseArr  = json_decode($responseData, true);

            if (file_exists($filePath)) {
               unlink($filePath);
            };


            //return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => $response->getBody()->getContents()]);
            //return response()->json(json_decode(($response->getBody()->getContents())));

             // Post image to Imgur via API 
            /*$ch = curl_init(); 
            curl_setopt($ch, CURLOPT_URL, 'https://vidhvaa.in/UP/index.php'); 
            curl_setopt($ch, CURLOPT_POST, TRUE); 
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE); 
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); 
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields); 
            $response = curl_exec($ch); 
            curl_close($ch); 
             
            // Decode API response to array 
            $responseArr = json_decode($response, true); 
             //return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => $response]);


            //ImageKit Coding
            $imageResult = $imageKit->upload(
			    [
			        'file'              => fopen($filePath, "r"), // required 
			        'fileName'          => $imageName, // required 
			        'useUniqueFileName' => false, // optional 
			        'folder'            => 'daily_current_affair/',
			        "customCoordinates" => null,
    				"fileType"          => "image"
			    ]
			);
           

            $imageURL = $imageKit->url([
                  'urlEndpoint' => 'https://ik.imagekit.io/r9jmzjrcaew',
                  'path'        => "daily_current_affair/".$imageName
            ]);

            $newFilePath = public_path('uploadkyc')."/".$imageName;
            if (file_exists($newFilePath)) {
               unlink($newFilePath);
            };*/

            if($responseArr['status'])
            {
                $insertStatus = $currentaffairs->insert([  'cur_code'       => $curCode,
                                                                'cat_code'       => $catCode,
                                                                'cur_date'       => $curDate,
                                                                'ln_code'        => $lngCode,
                                                                'cur_title'      => "-",
                                                                'cur_image_url'  => "https://vidhvaa.in/CA/".$responseArr['result'],
                                                                'cur_content'    => $curContent,
                                                                'cur_status'     => '2',
                                                                'created_at'     => date('Y-m-d H:i:s'),
                                                                'updated_at'     => date('Y-m-d H:i:s')]);

                if($insertStatus > 0)
                {

                    $moreStatus = $currentmore->insert([  'more_code'       => $moreCode,
                                                                    'cur_code'       => $curCode,
                                                                    'cat_code'       => $catCode,
                                                                    'content_header' => $this->getContentHeader(),
                                                                    'more_content'   => $moreContent,
                                                                    'content_footer' => $this->getContentFooter(),
                                                                    'more_status'     => '1',
                                                                    'created_at'     => date('Y-m-d H:i:s'),
                                                                    'updated_at'     => date('Y-m-d H:i:s')]);

                    return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Current Affair is added successfully..."]);
                }
                else
                {
                    return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Current Affair Task is not added..."]);
                }  
            }
            else {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => $responseArr['result']]);
            }

            

        }
        else
        {
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Current Affair Image is not uploaded..."]);
        }
		
		return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "No Action has done.."]);
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $dailycategory = new DailyCurrentAffairCategory($ob->db);

        $category = $dailycategory->get();
        
        return view('newschool.daily_current.current_view_one',  ['role' => $ob, 'category' => $category, 'v' => $this->version, 'pageName' => $this->title]);
        
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        //$catCode      = trim($request->cat_code);
        $curDate      = trim($request->cur_date);
        $lngCode      = trim($request->ln_code);
        $catName      = "-";

        $currentaffairs = new DailyCurrentAffairDetail($ob->db);
        $dailycategory = new DailyCurrentAffairCategory($ob->db);

        $currentDetails = DB::connection($ob->db)
                        ->select("SELECT 
                                    a.cur_code,
                                    a.cat_code,
                                    a.ln_code,
                                    a.cur_title,
                                    a.cur_image_url, 
                                    a.cur_content,
                                    b.more_content,
                                    a.cur_status
                                FROM
                                    admin_development.daily_current_affair_details as a
                                LEFT JOIN daily_current_affair_more_details as b ON b.cur_code = a.cur_code AND b.cat_code = a.cat_code
                                WHERE a.cur_date = '".$curDate."' AND a.ln_code ='".$lngCode."'");

        $category = $dailycategory->get();
        
        return view('newschool.daily_current.current_view_two',  ['role' => $ob, 'current' => $currentDetails, 'curDate' => $curDate,
                                                                    'category' => $category, 'v' => $this->version, 'pageName' => $this->title]);
        
    }

    public function changeStatus(Request $request, $curCode)
    {
        $ob = GetCommon::getUserDetails($request);
        
        return view('newschool.daily_current.current_change',  ['role' => $ob, 'curCode' => $curCode, 'v' => $this->version, 'pageName' => $this->title]);
        
    }

    public function statusUpdate(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        
        $curCode  = trim($request->cur_code);
        $passWord = trim($request->pass_word);

        if($passWord != "CAaffairs@2022"){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Invalid Password..."]);
        }

        $currentaffairs = new DailyCurrentAffairDetail($ob->db);

        $currentDetails = $currentaffairs->where('cur_code', $curCode)->first();

        if(!empty($currentDetails))
        {
            $stStatus  = $currentDetails->cur_status;
            $newStatus = "2";

            if($stStatus == "1") {
                $newStatus = "2";
            }
            else if($stStatus == "2") {
                $newStatus = "1";
            }

            $updateStatus =  $currentaffairs->where('cur_code', $curCode)->update(['cur_status' => $newStatus, 'updated_at' => date('Y-m-d H:i:s')]);

            if($updateStatus) {
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Current Affair Status is updated successfully..."]);
            }
            else {
                return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Not updated..."]);
            }
        }
        else
        {
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Not updated..."]);
        }
    }

    public function edit(Request $request, $curCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $currentaffairs = new DailyCurrentAffairDetail($ob->db);
        $dailycategory  = new DailyCurrentAffairCategory($ob->db);
        $currentmore    = new DailyCurrentAffairMoreDetail($ob->db);

        $currentDetails = $currentaffairs->where('cur_code', $curCode)->first();
        $moreDetails    = $currentmore->where('cur_code', $curCode)->first();
        $category       = $dailycategory->get();
        
        return view('newschool.daily_current.current_edit',  ['role' => $ob, 'category' => $category, 'current' => $currentDetails, 'currentMore' => $moreDetails,
                                                             'curCode' => $curCode, 'v' => $this->version, 'pageName' => $this->title]);
        
    }

    public function update(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        
        $curCode      = trim($request->cur_code);
        $catCode      = trim($request->cat_code);
        $curDate      = trim($request->cur_date);
        $lngCode      = trim($request->ln_code);
        $oldImgUrl    = trim($request->old_img_url);
        $curContent   = trim($request->cur_content);
        $moreCode     = trim($request->more_code);
        $moreContent  = trim($request->more_content);

        $currentaffairs = new DailyCurrentAffairDetail($ob->db);
        $currentmore    = new DailyCurrentAffairMoreDetail($ob->db);
        
        $image        = $request->file('image_url');
        $uniqueCode   = $curCode.rand(10000,99999);

        $imageKit = new ImageKit("public_+lpJw6ljVieHpTyrK+uuRHhbOF4=", "private_dY52zX3v+iotIuL0Rt+eXAYVafY=", "https://ik.imagekit.io/r9jmzjrcaew");

        $fileId   = "-";
        $imageURL = $oldImgUrl;
        
        $imageStatus = false;
        if(is_file($request->file('image_url')) )
        {
            $file      = $request->file('image_url');


            //$imageURL = ImageUpload::addS3QuestionUpload($uniqueCode, $file, '/currentaffairs/details/');

            //Add Image to Vidhvaa.in Server
            $imageName = date('d-m-Y')."-".rand(1000, 9999).'.'.$file->extension();
            $file->move(public_path('uploadkyc'), $imageName);
            $filePath     = url('/')."/uploadkyc/".$imageName;
            $image_source = file_get_contents($filePath); 
          

            $client = new \GuzzleHttp\Client();
            $response = $client->request('POST', 'https://vidhvaa.in/UP/index.php', [
                    'multipart' => [
                                    [
                                      'name' => 'title',
                                      'contents' => date('d-m-Y')."-".rand(1000, 9999)
                                    ],
                                    [
                                      'name' => 'upimage',
                                      'contents' => fopen( $filePath, 'r' ),
                                      'filename' => $imageName
                                    ],
                                    [
                                      'name' => 'code',
                                      'contents' => 'qwertyuiopghcvbmm67868ghgh'
                                    ]
                                ]
                ]);

            $responseData = $response->getBody()->getContents();
            $responseArr  = json_decode($responseData, true);

            if (file_exists($filePath)) {
               unlink($filePath);
            };

            if($responseArr['status']) {
                $imageURL = "https://vidhvaa.in/CA/".$responseArr['result'];
            }

           
            $imageStatus = true;
        }

        if($imageStatus)
        {
            $updateArray = ['cat_code'       => $catCode, 'cur_date'       => $curDate, 'ln_code'        => $lngCode,
                            'cur_title'      => "-",      'cur_image_url'  => $imageURL,'cur_content'    => $curContent,
                            'updated_at'     => date('Y-m-d H:i:s')];
        }
        else {
            $updateArray = ['cat_code'       => $catCode, 'cur_date'       => $curDate, 'ln_code'        => $lngCode,
                            'cur_title'      => "-",      'cur_content'    => $curContent, 'updated_at'     => date('Y-m-d H:i:s')];
        }

        $insertStatus = $currentaffairs->where('cur_code', $curCode)->update($updateArray);

        if($insertStatus > 0)
        {

            $moreStatus = $currentmore->where('more_code', $moreCode)->update([
                                                            'cat_code'       => $catCode,
                                                            'more_content'   => $moreContent,
                                                            'updated_at'     => date('Y-m-d H:i:s')]);

            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Current Affair is updated successfully..."]);
        }
        else
        {
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Current Affairs Detail is not updated..."]);
        }  

        
        return redirect()->back()->with('result', [ 'output' => $op, 'msg' => $z]);
    }

    public function viewMore(Request $request, $curCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $currentmore = new DailyCurrentAffairMoreDetail($ob->db);

        $moreDetails = $currentmore->where('cur_code', $curCode)->first();
    
        return view('newschool.daily_current.current_view_more',  ['role' => $ob, 'current' => $moreDetails,
                                                                    'v' => $this->version, 'pageName' => $this->title]);
        
    }


    public function getContentHeader()
    {
    	$header = "<!DOCTYPE html><html lang='en'><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><link href='https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css' rel='stylesheet' id='bootstrap-css'><script src='https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js'></script><script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js'></script><style>@import url(https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css);@import url(https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700);@import url(https://fonts.googleapis.com/css?family=Libre+Baskerville:400,700);<style>body{font-family:'Open Sans',sans-serif}:hover{-webkit-transition:all 1s ease;transition:all 1s ease}section{float:left;width:100%;background:#fff;padding:30px 0}h1{float:left;width:100%;color:#232323;margin-bottom:30px;font-size:14px}h1 span{font-family:'Libre Baskerville',serif;display:block;font-size:45px;text-transform:none;margin-bottom:20px;margin-top:30px;font-weight:700}h1 a{color:#131313;font-weight:700}.profile-card-5{margin-top:20px}.profile-card-5 .btn{border-radius:2px;text-transform:uppercase;font-size:12px;padding:7px 20px}.profile-card-5 .card-img-block{width:91%;margin:0 auto;position:relative;top:-20px}.profile-card-5 .card-img-block img{border-radius:5px;box-shadow:0 0 10px rgba(0,0,0,.63)}.profile-card-5 h5{color:#4e5e30;font-weight:600}.profile-card-5 p{font-size:14px;font-weight:300}.profile-card-5 .btn-primary{background-color:#4e5e30;border-color:#4e5e30}div.image {background:url('https://d3t1ql1vwawnhc.cloudfront.net/Gallery/logo55.png') no-repeat center center;border-radius:10px;} div.transparentbox{ background-color:#ffffff;opacity:0.9;filter:alpha(opacity=60); }.noselect {-webkit-touch-callout: none; -webkit-user-select: none; -khtml-user-select: none; -moz-user-select: none; -ms-user-select: none; user-select: none;}</style><title>vidhvaa</title></head><body class='noselect'><div class='container'><div class='row'><div class='col-md-12 mt-4'><div class='card profile-card-5'><div class='card-img-block'><img class='card-img-top' src='<image>' alt='Card image cap'></div><div class='card-body pt-0'><h5 class='card-title'></h5><div class='image'><div class='transparentbox'>";

    	return $header;
    }

    public function getContentFooter()
    {
    	$footer = "</div></div></div></div></div></div></div></body></html>";

    	return $footer;
    }
}