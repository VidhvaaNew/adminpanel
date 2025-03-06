<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class WhatsappReplyController extends Controller
{
	public $version = '9';
    public $pageName = "Whatsapp View";
    private $mdb = "careermatedb";
    private $mdb1 = "mongodb";
    private $chtdb = "chat-db";
     private $templateName = "womens_day_2025";
    public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING,SUPPORT,TELECALLING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        return view('aspirant.dmarketing.whatsapp.view_data_reply',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName]);    
    }
}
