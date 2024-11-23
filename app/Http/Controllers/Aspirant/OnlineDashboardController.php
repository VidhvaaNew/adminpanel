<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

class OnlineDashboardController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING,TYPING,MATERIAL');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	return view('aspirant.online.dashboard',  ['role' => $ob, 'v' => '7', 'pageName' => 'Online Exam' ]);
    }
}