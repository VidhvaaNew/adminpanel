<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;
use Session;


class UserTicketController extends Controller
{
    private $db = "mysql_school_v2";
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,SUPPORT,TELECALLING');
    }

	public function viewOne(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);


    	return view('aspirant.support.user_tickets.view_one',  ['role' => $ob, 'v' => '12', 'pageName' => 'Support Details']);
    }
    
    public function viewTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
         $db = "prod-asp-db";
        $date = $request->fromdate;
// dd($ob->db);
        $results = DB::table('admin_development.user_tickets AS a')
            ->leftJoin('admin_development.user_details AS b', 'b.user_code', '=', 'a.user_code')
            ->select(
                'b.user_name',
                'b.user_mobile',
                'a.ticket_category',
                'a.ticket_reason',
                'a.ticket_image_url',
                'a.ticket_status',
                'a.created_at'
            )
            ->whereDate('a.created_at', '=', $date)  // Assuming $date is a valid date string
            ->get();

// dd($results);
        return view('aspirant.support.user_tickets.view_two',  ['role' => $ob, 'v' => '12', 'pageName' => 'Support Details','results'=>$results]);
    }
}