<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\SchoolV2\UserDetail;

use App\Models\SchoolV2\PushNotification;
use App\Models\SchoolV2\UserNotification;

use DB;

use Session;


class MaterialController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchoolV2');
        $this->middleware('validRole:ADMIN,TYPING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('newschool.material.dashboard',  ['role' => $ob, 'v' => '1', 'pageName' => 'Materail']);
    }
}