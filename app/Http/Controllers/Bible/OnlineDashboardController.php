<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

class OnlineDashboardController extends Controller
{
	public function __construct()
    {
        $this->middleware('validBible');
        $this->middleware('validRole:ADMIN,TYPING,MATERIAL');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	return view('bible.online.dashboard',  ['role' => $ob, 'v' => '7', 'pageName' => 'Online Exam' ]);
    }
}