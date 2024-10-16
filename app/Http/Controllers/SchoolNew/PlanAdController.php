<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\ImageUpload;
use DB;
use Session;
use Log;
class PlanAdController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchoolV2');
    }

    public function index(Request $request, $id)
    {
        $ob = GetCommon::getUserDetails($request);

        $id1 = $id;
        $id  = base64_decode($id);
        $planDetails  = DB::connection($ob->db)->table('plan_details')->where('id', $id)->first();
        $planDetails1 = DB::connection($ob->db)->table('plan_details')->get();
        $langDetail   = DB::connection($ob->db)->table('languages')->where('ln_status', '1')->get();

        if(empty($planDetails)) {
            return "No Plan Details Available...";
        }

        $planCode     = $planDetails->plan_code;

        return view('newschool.plan.adv.entry_one',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Ad Detail', 'planCode' => $planCode,
                                                        'planDetails' => $planDetails1, 'languages' => $langDetail, 'code' => $id1]);      
    }

    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode   = trim($request->plan_code);
        $lnCode     = trim($request->ln_code);
        $code       = trim($request->code); //ecrypted id in plan_details
        $planName   = "";
        $planAmount = "";
        $planAd1    = "";
        $planAd2    = "";
        $planAdStatus = false;
        $planDetails  = DB::connection($ob->db)->table('plan_details')->where('plan_code', $planCode)->first();
        $planAdDetail = DB::connection($ob->db)->table('plan_ad_details')->where('plan_code', $planCode)->where('ln_code', $lnCode)->first();

        if(!empty($planDetails))
        {
            $planName   = $planDetails->plan_name;
            $planAmount = $planDetails->plan_amount;
        }

        if(!empty($planAdDetail))
        {
            $planAd1 = $planAdDetail->plan_detail;
            $planAd2 = $planAdDetail->plan_image;
            $planAdStatus = true;
        }

        return view('newschool.plan.adv.entry_two',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Ad Detail', 'planCode' => $planCode,
                                                        'planName' => $planName, 'planAmount' => $planAmount, 'lnCode' => $lnCode,
                                                        'planAd1'  => $planAd1, 'planAd2' => $planAd2,
                                                        'planAdStatus' => $planAdStatus, 'code' => $code]);   


    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode   = trim($request->plan_code);
        $lnCode     = trim($request->ln_code);
        $planAdDetail = DB::connection($ob->db)->table('plan_ad_details')->where('plan_code', $planCode)->where('ln_code', $lnCode)->first();

        $qsImageUrl      = "-";
        $imgCode         = "500".rand(10000, 99999);

        if(is_file($request->file('image_url')) )
        {

            $planDetail  = DB::connection($ob->db)->table('plan_details')->where('plan_code', $planCode)->first();
            $ctCode = "-";
            if(empty($planDetail)){
                $ctCode = $planDetail->ct_code;
            }

            $s3Path = "/plan_images/classmate";
            switch ($ctCode) {
                case 'EXCT03':
                    $s3Path = $s3Path . "/cbse/";
                    break;
                case 'EXCT02T':
                    $s3Path = $s3Path . "/stateboard/";
                    break;
                case 'EXCT02E':
                    $s3Path = $s3Path . "/stateboard/";
                    break;
                default:
                    # code...
                    break;
            }

            $file         = $request->file('image_url');
            $qsImageUrl   = ImageUpload::addAzureUpload($imgCode, $file, $s3Path);

            $payDetail  = $this->fileAddOne($qsImageUrl);
            $viewDetail = $this->fileAddTwo($qsImageUrl);


            if(!empty($planAdDetail))
            {
                $insertStatus = DB::connection($ob->db)->table('plan_ad_details')->where('plan_code', $planCode)->where('ln_code', $lnCode)
                                        ->update(['plan_detail' => $payDetail, 'plan_image' => $viewDetail, 'updated_at' => date('Y-m-d H:i:s') ]);

                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan Advertisement is updated Successfully......"]);
            }
            else
            {
                $insertStatus = DB::connection($ob->db)->table('plan_ad_details')->insert([   'plan_code'   => $planCode,
                                                    'ln_code'     => $lnCode,
                                                    'plan_detail' => $payDetail,
                                                    'plan_image'  => $viewDetail,
                                                    'created_at'  => date('Y-m-d H:i:s'),
                                                    'updated_at'  => date('Y-m-d H:i:s')
                                                ]);

                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Plan Advertisement is created Successfully......"]);
            }
        }

        

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Plan Advertisement is not created......"]);
    }


    public function viewIndividual(Request $request, $id)
    {
        $ob = GetCommon::getUserDetails($request);
        $id  = base64_decode($id);
        $planDetails  = DB::connection($ob->db)->table('plan_details')->where('id', $id)->first();
        
        if(empty($planDetails)) {
            return "No Plan Details Available...";
        }

        $planCode       = $planDetails->plan_code;
        $planAdDetail   = DB::connection($ob->db)->table('plan_ad_details')->where('plan_code', $planCode)->get();
        $planExamDetail = DB::connection($ob->db)->table('plan_exam_details')->where('plan_code', $planCode)->first();
        $langDetail     = DB::connection($ob->db)->table('languages')->where('ln_status', '1')->get();

        return view('newschool.plan.detail.view_indiv',  ['role' => $ob, 'v' => '5', 'pageName' => 'Plan Detail', 'planCode' => $planCode,
                                                        'planDetail' => $planDetails, 'languages' => $langDetail,
                                                        'planAdDetail' => $planAdDetail, 'planExamDetail' => $planExamDetail
                                                         ]);      
    }

    public function fileAddOne($imagePath)
    {
        $planDetail = '<!DOCTYPE html><html lang="en"> <head> <meta charset="utf-8"/> <meta name="viewport" content="width=device-width,initial-scale=1"/> <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"/> <link rel="preconnect" href="https://fonts.googleapis.com"/> <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/> <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet"/> <link rel="preconnect" href="https://fonts.googleapis.com"/> <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/> <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet"/> <title>Vidhvaa</title> <style type="text/css"> .row{padding: 0;}</style> </head> <body style="overflow-x: hidden;"> <section> <div class="row"> <div class="col-12 col-md-12"><img src="'.$imagePath.'" alt="no image" class="img-fluid" style=""/></div></div></section> <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script> </body></html>';

        return $planDetail;
    }

    public function fileAddTwo($imagePath)
    {
        $planDetail = '<!DOCTYPE html><html lang="en"> <head> <meta charset="utf-8"/> <meta name="viewport" content="width=device-width,initial-scale=1"/> <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"/> <link rel="preconnect" href="https://fonts.googleapis.com"/> <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/> <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet"/> <link rel="preconnect" href="https://fonts.googleapis.com"/> <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/> <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet"/> <title>Vidhvaa</title> <style type="text/css"> .row{padding: 0;}</style> </head> <body style="overflow-x: hidden;"> <section> <div class="row"> <div class="col-12 col-md-12"><img src="'.$imagePath.'" alt="no image" class="img-fluid" style=""/></div></div></section> <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script> </body></html>';

        return $planDetail;
    }


}