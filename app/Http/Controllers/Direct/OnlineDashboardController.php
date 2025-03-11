<?php

namespace App\Http\Controllers\Direct;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

class OnlineDashboardController extends Controller
{
	public function __construct()
    {
        $this->middleware('validDirect');
        $this->middleware('validRole:ADMIN,DMARKETING,TYPING,MATERIAL');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	return view('direct.online.dashboard',  ['role' => $ob, 'v' => '7', 'pageName' => 'Online Exam' ]);
    }
}