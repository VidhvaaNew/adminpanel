<?php

namespace App\Http\Controllers\Qbank\Question;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;

class DashboardController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('validQbank');
        $this->middleware('validRole:ADMIN,DMARKETING,TYPING');
    }


    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    	
    	return view('qbank.question.dashboard',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Question']);
    }
}