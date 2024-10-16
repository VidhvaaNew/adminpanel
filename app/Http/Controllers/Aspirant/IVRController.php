<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetMobileCommon;
use App\Libraries\GetCommon;

use Mail;
use DB;
use Log;
use Redirect;

class IVRController extends Controller
{
	public function index(Request $request)
	{
		$ob = GetCommon::getUserDetails($request);
		return view('aspirant.ivr.index',  ['role' => $ob, 'v' => '1', 'pageName' => 'IVR Call Dashboard']);
	}
}