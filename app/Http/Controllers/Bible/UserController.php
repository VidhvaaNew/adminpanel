<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use Session;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TodayUserExport;

use DB;

class UserController extends Controller
{
	private $db = "prayer-db";
	public function __construct()
    {
        $this->middleware('validBible');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    	$fromDate = Date('Y-m-d')." 00:00:00";
    	$toDate   = Date('Y-m-d')." 23:59:59";
    	$satFrom = "2022-02-26 00:00:00";

    	$newUsers  = DB::connection($this->db)->table('user_details')->whereBetween('created_at', [$fromDate, $toDate])->count();
    	$exiUsers  = DB::connection($this->db)->table('user_details')->whereBetween('otp_verified_at', [$fromDate, $toDate])->count();
    	$exiUsers1 = DB::connection($this->db)->table('user_details')->whereBetween('otp_verified_at', [$satFrom, $toDate])->count();
    	$overAll   = DB::connection($this->db)->table('user_details')->count();
        $exiUsers2  = DB::connection($this->db)->table('user_details')->whereBetween('otp_verified_at', [$fromDate, $toDate])
        															->orderBy('otp_verified_at', 'DESC')->limit(5)->get();

    	return view('bible.user.dashboard',  ['role' => $ob, 'v' => '2', 'pageName' => 'User', 'newUsersCount' => $newUsers, 
    													'exiUsersCount' => $exiUsers, 'exiUsersFrom' => $exiUsers1, 
                                                        'overAll' => $overAll, 'lastUsers' => $exiUsers2]);
    }

    public function getTodayUser(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$fromDate = Date('Y-m-d')." 00:00:00";
    	$toDate   = Date('Y-m-d')." 23:59:59";
    

    	$userDetails = DB::connection($this->db)->table('user_details')->whereBetween('created_at', [$fromDate, $toDate])
    														->orderBy('created_at', 'ASC')->get();
    	$userPlans1  = DB::connection($this->db)->table('user_plan_details')->select('user_code', 'plan_code')->where('plan_status', '1')->get();
    	$planDetail1 = DB::connection($this->db)->table('plan_details')->select('plan_code', 'plan_name')->get();

    	$userPlan = array();
    	$planDetail = array();

    	foreach($userPlans1 as $up){
    		array_push($userPlan, ['ucode' => $up->user_code, 'pcode' => $up->plan_code]);
    	}

    	foreach($planDetail1 as $up){
    		array_push($planDetail, ['pcode' => $up->plan_code, 'pname' => $up->plan_name]);
    	}
    	

    	return view('bible.user.today_users',  ['role' => $ob, 'v' => '2', 'pageName' => 'User', 
    															'userDetail' => $userDetails, 'userPlan' => $userPlan, 'planDetail' => $planDetail]);
    }

    public function downloadTodayUser(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$fromDate = Date('Y-m-d')." 00:00:00";
    	$toDate   = Date('Y-m-d')." 23:59:59";
    	$users    = new UserDetail($ob->db);

    	$userDetails  = DB::connection($this->db)->table('user_details')->whereBetween('created_at', [$fromDate, $toDate])
    												->orderBy('created_at', 'ASC')->get();


    	/*$fileName = 'userDetail.xlsx';

        $headers = array(
            "Content-type"        => "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('No', 'Code', 'Name', 'Mobile', 'Email');

        $callback = function() use($userDetails, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $j = 1;
            foreach ($userDetails as $user) {
                $row['No']      = $j;
                $row['Code']    = $user->user_code;
                $row['Name']    = $user->user_name;
                $row['Mobile']  = $user->user_mobile;
                $row['Email']   = $user->user_email;

                fputcsv($file, array($row['No'], $row['Code'], $row['Name'], $row['Mobile'], $row['Email']));
                $j++;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);*/

        $filename ="AspirantUserList_".Date('Y-m-d').".xls";
		//$contents = "<tr><td>testdata1</td><td>testdata2 </td> <td>testdata2 </td> </tr> \n";
		header('Content-type: application/ms-excel; charset=UTF-8');
		header('Content-Disposition: attachment; filename='.$filename);
		
		//echo $contents;

		$contents = "No \t Code \t Name \t Mobile \t Email \t Type \t Free Reg No \t Date \t \n";
		$j = 1;
		foreach ($userDetails as $user) 
		{

			$contents .= "".$j." \t ";
			$contents .= "".$user->user_code." \t ";
			$contents .= "".$user->user_name." \t ";
			$contents .= "".$user->user_mobile." \t ";
			$contents .= "".$user->user_email." \t ";
			$contents .= "".$user->user_type." \t ";
			$contents .= "".$user->user_reg_no." \t ";
			$contents .= "".$user->created_at." \t ";

			$contents .= " \n";

            $j++;
        }

        echo $contents;
		

    	
    }

    public function downloadToday(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$fromDate = Date('Y-m-d', strtotime("-3 days"))." 00:00:00";
    	$toDate   = Date('Y-m-d')." 23:59:59";
    	// $users    = new UserDetail($ob->db);

    	$userDetails  = DB::connection($this->db)->table('user_details')->whereBetween('created_at', [$fromDate, $toDate])
    											->orderBy('created_at', 'ASC')->get();

    	$userData = array();
    	$k = 0;
    	foreach($userDetails as $ur)
    	{
    		$userData[$k++] = [$ur->user_code, $ur->user_name];
    	}

    	$export = new TodayUserExport($userData);

    	return Excel::download($export, 'users.xlsx');
    }


    public function viewDateOne(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	return view('bible.user.date_one',  ['role' => $ob, 'v' => '2', 'pageName' => 'User']);
    }


    public function viewDateTwo(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$from = trim($request->from_date);
    	$to   = trim($request->to_date);

		$newFrom = date('Y-m-d', strtotime($from));
		$newTo = date('Y-m-d', strtotime($to));

    	$fromDate = $newFrom." 00:00:00";
    	$toDate   = $newTo." 23:59:59";

    	Session::put('fromDate', $fromDate);
    	Session::put('toDate', $toDate);

    	$userDetails  = DB::connection($this->db)->table('user_details')->whereBetween('created_at', [$fromDate, $toDate])
    													->orderBy('created_at', 'ASC')->get();

    	return view('bible.user.date_two',  ['role' => $ob, 'v' => '2', 'pageName' => 'User', 'userDetail' => $userDetails]);
    }

    public function downloadDateUser(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$fromDate = Session::get('fromDate');
    	$toDate   = Session::get('toDate');
    	// $users    = new UserDetail($ob->db);

    	$userDetails  = DB::connection($this->db)->table('user_details')->whereBetween('created_at', [$fromDate, $toDate])
    											->orderBy('created_at', 'ASC')->get();

        $filename ="AspirantDatewiseUserList_".$fromDate.".xls";
		header('Content-type: application/ms-excel; charset=UTF-8');
		header('Content-Disposition: attachment; filename='.$filename);
		header("Content-Transfer-Encoding: binary "); 
		
		//echo $contents;

		$contents = "No \t Code \t Name \t Mobile \t Email \t Type \t Free Reg No \t Date \t \n";
		$j = 1;
		foreach ($userDetails as $user) 
		{

			$contents .= "".$j." \t ";
			$contents .= "".$user->user_code." \t ";
			$contents .= "".$user->user_name." \t ";
			$contents .= "".$user->user_mobile." \t ";
			$contents .= "".$user->user_email." \t ";
			$contents .= "".$user->user_type." \t ";
			$contents .= "".$user->user_reg_no." \t ";
			$contents .= "".$user->created_at." \t ";

			$contents .= " \n";

            $j++;
        }

        echo $contents;
		

    	
    }

    public function viewDateExistingOne(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	return view('bible.user.date_exist_one',  ['role' => $ob, 'v' => '2', 'pageName' => 'User']);
    }


    public function viewDateExistTwo(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$from = trim($request->from_date);
    	$to   = trim($request->to_date);

		$newFrom = date('Y-m-d', strtotime($from));
		$newTo = date('Y-m-d', strtotime($to));

    	$fromDate = $newFrom." 00:00:00";
    	$toDate   = $newTo." 23:59:59";
    	$users    = new UserDetail($ob->db);

    	Session::put('fromDate', $fromDate);
    	Session::put('toDate', $toDate);

    	$userDetails  = DB::connection($this->db)->table('user_details')->whereBetween('otp_verified_at', [$fromDate, $toDate])
    													->orderBy('created_at', 'ASC')->get();

    	return view('aspirant.user.date_exist_two',  ['role' => $ob, 'v' => '2', 'pageName' => 'User', 'userDetail' => $userDetails]);
    }

    public function downloadDateExistingUser(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$fromDate = Session::get('fromDate');
    	$toDate   = Session::get('toDate');
    	$users    = new UserDetail($ob->db);

    	$userDetails  = DB::connection($this->db)->table('user_details')->whereBetween('otp_verified_at', [$fromDate, $toDate])
    													->orderBy('created_at', 'ASC')->get();

        $filename ="AspirantDatewiseUserList_".$fromDate.".xls";
		header('Content-type: application/ms-excel; charset=UTF-8');
		header('Content-Disposition: attachment; filename='.$filename);
		header("Content-Transfer-Encoding: binary "); 
		
		//echo $contents;

		$contents = "No \t Code \t Name \t Mobile \t Email \t Type \t Free Reg No \t Date \t \n";
		$j = 1;
		foreach ($userDetails as $user) 
		{

			$contents .= "".$j." \t ";
			$contents .= "".$user->user_code." \t ";
			$contents .= "".$user->user_name." \t ";
			$contents .= "".$user->user_mobile." \t ";
			$contents .= "".$user->user_email." \t ";
			$contents .= "".$user->user_type." \t ";
			$contents .= "".$user->user_reg_no." \t ";
			$contents .= "".$user->created_at." \t ";

			$contents .= " \n";

            $j++;
        }

        echo $contents;
    	
    }



    public function getLastDaysData(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$dateLast = date('Y-m-d', strtotime('-7 days'));

    	$fromDate = $dateLast." 00:00:00";
    	$toDate   = Date('Y-m-d')." 23:59:59";

    	$newUsers  = DB::connection($this->db)->table('user_details')->whereBetween('otp_verified_at', [$fromDate, $toDate])->get();
        $newOne    = DB::connection($this->db)->table('user_details')->whereBetween('created_at', [$fromDate, $toDate])->get();
    	$result    = [];
    	$dates     = [];
    	$arr       = [];
    	$k         = 0;

    	for($i = 9;$i >= 0; $i--)
		{
			$eachDate     = date('Y-m-d', strtotime('-'.$i.' days'));
			$eachFromDate = $eachDate." 00:00:00";
			$eachToDate   = $eachDate." 23:59:59";
			$count        = 0;

			foreach($newUsers as $user)
	    	{
	    		$tempDate = $user->otp_verified_at;

	    		if (strtotime($tempDate) >= strtotime($eachFromDate)  && strtotime($tempDate) <= strtotime($eachToDate) )
	    		{
	    			$count++;
	    		}
	    	}

	    	$result[$k] = $count;
	    	$dates[$k]  = $eachDate;

	    	$k++;
		}

        $k = 0;
        for($i = 9;$i >= 0; $i--)
        {
            $eachDate     = date('Y-m-d', strtotime('-'.$i.' days'));
            $eachFromDate = $eachDate." 00:00:00";
            $eachToDate   = $eachDate." 23:59:59";
            $count        = 0;

            foreach($newOne as $user)
            {
                $tempDate = $user->created_at;

                if (strtotime($tempDate) >= strtotime($eachFromDate)  && strtotime($tempDate) <= strtotime($eachToDate) )
                {
                    $count++;
                }
            }

            $result1[$k] = $count;
           
            $k++;
        }

		$arr[0] = $result;
	    $arr[1] = $dates;
        $arr[2] = $result1;

		return response()->json($arr, 200);
    }

}