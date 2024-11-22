<?php

namespace App\Http\Controllers\tcall;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;

class DashboardController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('validTcall');
        $this->middleware('validRole:ADMIN,DMARKETING,TELECALLING');
    }


    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    	
    	return view('tcall.dashboard',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Dashboard']);
    }
}