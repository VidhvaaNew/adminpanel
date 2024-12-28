<?php

namespace App\Http\Controllers\School;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;

class DashboardController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('validSchool');
    }


    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    	
    	return view('school.dashboard',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Dashboard']);
    }
}