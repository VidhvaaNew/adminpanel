<?php

namespace App\Http\Controllers\CRM;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;

class DashboardController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('validCRM');
    }

    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
        
    	return view('crm.dashboard',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Dashboard']);
    }

    public function store(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
        
    	return view('crm.storeModules',  ['role' => $ob, 'output' => '', 'v' => '0', 'pageName' => 'Dashboard']);
    }
}