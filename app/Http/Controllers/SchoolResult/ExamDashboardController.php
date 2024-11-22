<?php

namespace App\Http\Controllers\SchoolResult;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;

class ExamDashboardController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('validSchoolResult');
    }


    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
        
    	return view('schoolresult.exams.dashboard',  ['role' => $ob, 'output' => '', 'v' => '1', 'pageName' => 'Dashboard']);
    }
}