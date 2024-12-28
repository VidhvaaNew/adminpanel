<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;
use Session;

class DisqualifiedController extends Controller
{   
    public $version = '9';
    public $pageName = "Find User";
    public $pageType = "Find User";
   
    public function __construct(){
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $db = "prod-asp-db";
        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

        return view('aspirant.examresults.disqualified.view_one',['role' => $ob, 'v' => '11', 'pageName' => 'Exam Results', 'category' => $examCategory, 'subCategory' =>$subCategory]);

    }

    public function viewTwo(Request $request)
    {
        $db = "prod-asp-db";
        $ob = GetCommon::getUserDetails($request);
        $getExamDate = DB::connection("prod-asp-db")->table("plan_schedule_exams")->where('plan_code',$request->plan_code)->where('schedule_exam_code',$request->exam_code)->select('exam_date','plan_code')->first();

        $examDate           = $getExamDate->exam_date;
        $planCode           = $request->plan_code;
        $examCode           = $request->exam_code;

            //NOT ATTENDED EXAM
            $query = "SELECT 
                        a.user_code, 
                        b.user_name, 
                        b.user_mobile, 
                        b.user_email, 
                        b.user_district, 
                        b.user_state
                      FROM
                        admin_development.user_plan_details as a
                      left join admin_development.user_details as b on b.user_code = a.user_code
                      WHERE
                        a.plan_code = '" . $planCode . "' and a.plan_status='1'
                      and a.user_code 
                      not in (select c.user_code from admin_development.user_registration_details as c 
                      where c.plan_code = '" . $planCode . "' 
                      and c.exam_code = '" . $examCode . "')";

            $notAttend = DB::connection("prod-asp-db")->select($query);

            $cNot = (count($notAttend));

           // SKIPPED MORE THAN 3 QUESTION

                   $query1="SELECT 
                            a.user_code, 
                            b.user_name, 
                            b.user_mobile, 
                            b.user_email, 
                            b.user_district, 
                            b.user_state, 
                            a.correct_answer, 
                            a.wrong_answer, 
                            a.not_answer
                        FROM 
                            admin_development.schedule_exam_results AS a
                        LEFT JOIN 
                            admin_development.user_details AS b ON b.user_code = a.user_code
                        WHERE 
                            a.plan_code = '" . $planCode . "' 
                            AND a.sh_code = '" . $examCode . "' 
                            AND a.all_answer != '-' 
                            AND a.not_answer > 3";

            $skipped = DB::connection("prod-asp-db")->select($query1);

            $cSkip = (count($skipped));

          // Disqualified ( Entered Reg-no But Missed Exam)
                       $query2="SELECT 
                                a.user_code, 
                                b.user_name, 
                                b.user_mobile, 
                                b.user_email, 
                                b.user_district,
                                b.user_state
                            FROM
                                admin_development.user_registration_details as a
                            left join admin_development.user_details as b on b.user_code = a.user_code
                            WHERE
                                a.plan_code = '" . $planCode . "' 
                                and a.exam_code = '" . $examCode . "'
                                and a.user_code not in (select c.user_code from admin_development.schedule_exam_results as c where c.plan_code = '" . $planCode . "' and c.sh_code = '" . $examCode . "')";

            $missed = DB::connection("prod-asp-db")->select($query2);

            $cMis = (count($missed));

        return view('aspirant.examresults.disqualified.view_two',  ['role' => $ob, 'v' => '11', 'pageName' => $this->pageName, 'pageType' => $this->pageType, 'notAttend'=> $notAttend,'skipped' =>$skipped, 'missed'=>$missed, 'examDate'=>$examDate, 'planCode'=>$planCode,'cNot'=> $cNot,'cSkip' =>$cSkip,'cMis'=>$cMis]);

    }

    public function updateSuser(Request $request)
    {
        $db = "prod-asp-db";
        $ob = GetCommon::getUserDetails($request);
        $sData = $request->skipped_data;
        $userCode= array_column($sData,'user_code');
        
        //TO EXPIRY THE USER PLAN DETAILS
         DB::table('user_plan_details')->whereIn('user_code',$userCode)->where('plan_code','PLA202409D94')
            ->update(['plan_status' => 2,'updated_at' => now()]);
               
         DB::table('user_details')->whereIn('user_code',$userCode)->update(['user_type' => 'GUEST','updated_at'  => now()]);

       
        return response()->json(['status' => true, 'message' => 'User deactivated successfully.']);

    }

    public function updateMuser(Request $request)
    {
        // dd(123);
        $db = "prod-asp-db";
        $ob = GetCommon::getUserDetails($request);
        $mData = $request->missed_data;
        $userCode= array_column($mData,'user_code');
        
        //TO EXPIRY THE USER PLAN DETAILS
         DB::table('user_plan_details')->whereIn('user_code',$userCode)->where('plan_code','PLA202409D94')
            ->update(['plan_status' => 2,'updated_at' => now()]);
               
         DB::table('user_details')->whereIn('user_code',$userCode)->update(['user_type' => 'GUEST','updated_at'  => now()]);

       
        return response()->json(['status' => true, 'message' => 'User deactivated successfully.']);

    }

    public function updateNAuser(Request $request)
    {
        $db = "prod-asp-db";
        $ob = GetCommon::getUserDetails($request);
        $naData = $request->notattend_data;
        $userCode= array_column($naData,'user_code');
        
        //TO EXPIRY THE USER PLAN DETAILS
         DB::table('user_plan_details')->whereIn('user_code',$userCode)->where('plan_code','PLA202409D94')
            ->update(['plan_status' => 2,'updated_at' => now()]);
               
         DB::table('user_details')->whereIn('user_code',$userCode)->update(['user_type' => 'GUEST','updated_at'  => now()]);

        return response()->json(['status' => true, 'message' => 'User deactivated successfully.']);

    }
}