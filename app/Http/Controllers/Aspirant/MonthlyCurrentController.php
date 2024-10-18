<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\MonthlyCurrentAffair;

use DB;
use Session;


class MonthlyCurrentController extends Controller
{
    public $version = '9';
    public $pageName = "Monthly Current Affairs";
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,TYPING,DMARKETING');
    }

    public function entry(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.daily_current.mc_entry',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName]);
    }
}