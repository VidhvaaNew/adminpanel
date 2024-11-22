<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\PaytmChecksum;
use DB;

use Session;
use Razorpay\Api\Api;


class CheckresultController extends Controller
{
	public $version = '9';
	public $pageName = "Find User";
	public $pageType = "Find User";
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING,SUPPORT');
    }

    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    	$db = "prod-asp-db";
    	$plans = DB::connection($db)->table('plan_details')->where("plan_status",2)->get();

    	return view('aspirant.dmarketing.checkresult.checkresult',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => $this->pageType,'plans'=> $plans]);
    }

    public function getUserResult(Request $request)
    {
    	
    	$ob = GetCommon::getUserDetails($request);
    	$db = "prod-asp-db";
    	$currentDate = date('Y-m-d');

    	$getShCode =  DB::connection($db)->table('plan_schedule_exams')->where('publish_date',$currentDate)->select('schedule_exam_code')->first();

    	$plan = trim($request->plan_code);
    	$userPwd    = trim($request->user_pwd);

    	if($userPwd != "2421"){
    		return response()->json(['Status' => false, 'Message' => 'Invalid Password!'], 200);
    	}

    	$results =  DB::connection($db)->table('admin_development.schedule_exam_results as a')
    				->select(
    				    'a.user_code',
    				    'a.correct_answer',
    				    'b.correct_answer as new_answer',
    				    DB::raw('IF(a.correct_answer != b.correct_answer, "different", "same") as result'),
    				    'a.wrong_answer',
    				    'b.wrong_answer as new_wrong_ans',
    				    DB::raw('IF(a.wrong_answer != b.wrong_answer, "different", "same") as correct_result'),
    				    'a.not_answer',
    				    'b.not_answer as res_notans',
    				    DB::raw('IF(a.not_answer != b.not_answer, "different", "same") as not_ans_result'),
    				    'a.time_taken',
    				    'b.time_taken as orginal_time_taken',
    				    DB::raw('IF(a.not_answer != b.not_answer, "different", "same") as exact_time_taken')
    				)
    				->leftJoin('admin_development.firebase_exam_results as b', function($join) {
       				$join->on('b.user_code', '=', 'a.user_code')
       				     ->on('b.exam_code', '=', 'a.sh_code');
   					})
   					->where('a.plan_code', $plan)
   					->where('a.sh_code', $getShCode->schedule_exam_code)
   					->whereNotNull('b.correct_answer')
   					->having('result', 'different')
   					->orHaving('correct_result', 'different')
   					->orHaving('not_ans_result', 'different')
   					->orHaving('exact_time_taken', 'different')
   					->orderBy('result')
   					->orderBy('correct_result')
   					->orderBy('not_ans_result')
   					->get();
   					// dd($results);

   				/*foreach ($results as $result) {
   						 DB::connection($db)->table('admin_development.schedule_exam_results')
   						     ->where('user_code', $result->user_code)
   						     ->where('sh_code',  $getShCode->schedule_exam_code)  // You can modify this if needed
   						     ->update([
   						         'correct_answer' => $result->new_answer,
   						         'wrong_answer'   => $result->new_wrong_ans,
   						         'not_answer'     => $result->res_notans,
   						         'time_taken'	  => $result->orginal_time_taken
       				 ]);
					}*/

   		return view('aspirant.dmarketing.checkresult.checkresultdetails',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'pageType' => $this->pageType,'results'=> $results]);

    }
}