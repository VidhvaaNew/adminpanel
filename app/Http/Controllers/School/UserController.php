<?php

namespace App\Http\Controllers\School;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\School\UserDetail;

use Session;


class UserController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchool');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
		
    	$fromDate = Date('Y-m-d')." 00:00:00";
    	$toDate   = Date('Y-m-d')." 23:59:59";

    	$satFrom = "2022-02-26 00:00:00";

    	$users  = new UserDetail($ob->db);

    	$newUsers  = $users->whereBetween('created_at', [$fromDate, $toDate])->count();
    	$exiUsers  = $users->whereBetween('otp_verified_at', [$fromDate, $toDate])->count();
    	$exiUsers1 = $users->whereBetween('otp_verified_at', [$satFrom, $toDate])->count();
    	$overAll   = $users->count();
        $exiUsers2  = $users->whereBetween('otp_verified_at', [$fromDate, $toDate])->orderBy('otp_verified_at', 'DESC')->limit(5)->get();
    	

    	return view('school.user.dashboard',  ['role' => $ob, 'v' => '2', 'pageName' => 'User',
    													'newUsersCount' => $newUsers, 
    													'exiUsersCount' => $exiUsers, 'exiUsersFrom' => $exiUsers1, 
                                                        'overAll' => $overAll, 'lastUsers' => $exiUsers2]);
    }

    public function getTodayUser(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

		
    	$fromDate = Date('Y-m-d')." 00:00:00";
    	$toDate   = Date('Y-m-d')." 23:59:59";
    	$users    = new UserDetail($ob->db);

    	$userDetails  = $users->whereBetween('created_at', [$fromDate, $toDate])->orderBy('created_at', 'ASC')->get();

    	return view('school.user.today_users',  ['role' => $ob, 'v' => '2', 'pageName' => 'User', 'userDetail' => $userDetails]);
    }

    public function downloadTodayUser(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$fromDate = Date('Y-m-d')." 00:00:00";
    	$toDate   = Date('Y-m-d')." 23:59:59";
    	$users    = new UserDetail($ob->db);

    	$userDetails  = $users->whereBetween('created_at', [$fromDate, $toDate])->orderBy('created_at', 'ASC')->get();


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


    public function viewDateOne(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	return view('school.user.date_one',  ['role' => $ob, 'v' => '2', 'pageName' => 'User']);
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
    	$users    = new UserDetail($ob->db);

    	Session::put('fromDate', $fromDate);
    	Session::put('toDate', $toDate);

    	$userDetails  = $users->whereBetween('created_at', [$fromDate, $toDate])->orderBy('created_at', 'ASC')->get();

    	return view('school.user.date_two',  ['role' => $ob, 'v' => '2', 'pageName' => 'User', 'userDetail' => $userDetails]);
    }

    public function downloadDateUser(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$fromDate = Session::get('fromDate');
    	$toDate   = Session::get('toDate');
    	$users    = new UserDetail($ob->db);

    	$userDetails  = $users->whereBetween('created_at', [$fromDate, $toDate])->orderBy('created_at', 'ASC')->get();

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

    	return view('school.user.date_exist_one',  ['role' => $ob, 'v' => '2', 'pageName' => 'User']);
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

    	$userDetails  = $users->whereBetween('otp_verified_at', [$fromDate, $toDate])->orderBy('created_at', 'ASC')->get();

    	return view('school.user.date_exist_two',  ['role' => $ob, 'v' => '2', 'pageName' => 'User', 'userDetail' => $userDetails]);
    }

    public function downloadDateExistingUser(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$fromDate = Session::get('fromDate');
    	$toDate   = Session::get('toDate');
    	$users    = new UserDetail($ob->db);

    	$userDetails  = $users->whereBetween('otp_verified_at', [$fromDate, $toDate])->orderBy('created_at', 'ASC')->get();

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

    	$users  = new UserDetail($ob->db);

    	$newUsers  = $users->whereBetween('otp_verified_at', [$fromDate, $toDate])->get();
        $newOne    = $users->whereBetween('created_at', [$fromDate, $toDate])->get();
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