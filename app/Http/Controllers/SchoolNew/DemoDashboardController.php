<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

class DemoDashboardController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchoolV2');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	return view('newschool.demo.dashboard',  ['role' => $ob, 'v' => '81', 'pageName' => 'Demo Exam' ]);
    }
}