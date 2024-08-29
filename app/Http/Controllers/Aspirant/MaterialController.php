<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\UserDetail;

use App\Models\Aspirant\Staging\PushNotification;
use App\Models\Aspirant\Staging\UserNotification;

use DB;

use Session;


class MaterialController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,TYPING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.material.dashboard',  ['role' => $ob, 'v' => '1', 'pageName' => 'Materail']);
    }
}