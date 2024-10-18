<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\ScheduleExam;
use App\Models\Aspirant\Staging\ScheduleExamQuestion;
use App\Models\Aspirant\Staging\ScheduleExamResult;

use App\Models\Aspirant\Staging\UserDetail;
use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;
use App\Models\Aspirant\Staging\PlanScheduleExam;
use App\Models\Aspirant\Staging\FreeUserExamDetail;

use DB;
use Session;


class ScheduleCumulativeController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$categories  = new ExamCategory($ob->db);
    	$exams       = new Exam($ob->db);
        

        $examCategory = $categories->get();
        $subCategory  = $exams->get();

    	return view('aspirant.schedule.cumulative.view_one',  ['role' => $ob, 'v' => '3', 
                                                                    'pageName' => 'Schedule Exams Results', 'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function viewResult(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);

        $plans     = new PlanDetail($ob->db);
        $users     = new UserDetail($ob->db);
        $results   = new ScheduleExamResult($ob->db);
        $schedules = new PlanScheduleExam($ob->db);
        $free      = new FreeUserExamDetail($ob->db);

        $userDetail     = DB::connection($ob->db)->select("SELECT user_code, user_name, user_mobile, user_email, user_district, user_state, otp_verified_at 
                                                            FROM user_details WHERE user_code IN (SELECT user_code FROM schedule_exam_results 
                                                            WHERE plan_code = '".$planCode."' GROUP BY user_code)");

        $scheduleResult = $results->where('plan_code', $planCode)->where('all_answer','!=', '-')->get();
        $planDetail     = $plans->where('plan_code', $planCode)->first();
        $scheduleExams  = $schedules->where('plan_code', $planCode)->whereDate('exam_date', '<=', date('Y-m-d'))->get();

        if(empty($planDetail)) {
            return "No Plans Available";
        }

        if(empty($scheduleExams)) {
            return "No Exams Available";
        }

        $exams = array();

        $k = 0;
        foreach($scheduleExams as $exam)
        {
            $exams[$k]['code'] = $exam->schedule_exam_code;
            $exams[$k]['date'] = $exam->exam_date;
            $exams[$k]['mark'] = '-';
            $k++;
        }


        $j   = 1;
        $str = "";

         

        $resultsArray = array();

        foreach($userDetail as $user)
        {
            $userCode   = $user->user_code;
            $userName   = $user->user_name;
            $userMobile = $user->user_mobile;
            $userEmail  = $user->user_email;
            $total = 0;
            $flag  = 0;
            $exCnt = 0;

            for($z = 0; $z < sizeof($exams); $z++)
            {
                 $exams[$z]['mark'] = '-';
            }

            foreach($scheduleResult as $result)
            {
                if($result->user_code == $userCode)
                {
                    if($result->all_answer != "-")
                    {
                        $total = floatval($total) + floatval($result->correct_answer);
                        $flag  = 1;
                        $exCnt++;

                        for($z = 0; $z < sizeof($exams); $z++)
                        {
                            if($result->sh_code == $exams[$z]['code']){
                                $exams[$z]['mark'] = $result->correct_answer;
                                break;
                            }
                        }
                    }
                }
            }

            $total = round($total, 2);

            $netTotal = 0;
            if($total > 0){
                $percentage = 100;
                if(floatval($exCnt) > 0){
                    $percentage = floatval($exCnt) * 100;
                }
                
                $netTotal = floatval($total) / $percentage;
                $netTotal = $netTotal * 100;
            }

            $netTotal = round($netTotal, 2);




            
            if($flag == 1)
            {
                array_push($resultsArray, ['no' => $j, 'code' => $userCode, 'name' => $userName, 
                                                    'mobile' => $userMobile, 'email' => $userEmail, 'district' =>$user->user_district,
                                                    'state' => $user->user_state, 'verfied' => $user->otp_verified_at,
                                                    'count' => $exCnt, 'marks' => $exams, 'total' => $total, 'netTotal' => $netTotal
                                                     ]);

                //$updateStatus = $free->where('user_code', $userCode)->update(['registered_date' => '2022-03-23 20:01:00', 'updated_at' => date('Y-m-d H:i:s')]);

            }
            
            
            
            

            
        }

        usort($resultsArray, function ($item1, $item2) {
            return $item1['count'] < $item2['count'];
        });

       

        return view('aspirant.schedule.cumulative.view_two',  ['role' => $ob, 'v' => '3', 
                                                                                'pageName'    => 'Schedule Exams Results', 
                                                                                'planCode'    => $planCode,
                                                                                'planDetail'  => $planDetail,
                                                                                'userResults' => $resultsArray]);
    }

    public function downloadResult(Request $request, $planCode)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = base64_decode($planCode);

        $plans     = new PlanDetail($ob->db);
        $users     = new UserDetail($ob->db);
        $results   = new ScheduleExamResult($ob->db);
        $schedules = new PlanScheduleExam($ob->db);

        $userDetail     = DB::connection($ob->db)->select("SELECT user_code, user_name, user_mobile, user_email, user_district, user_state, otp_verified_at 
                                                            FROM user_details WHERE user_code IN (SELECT user_code FROM schedule_exam_results 
                                                            WHERE plan_code = '".$planCode."' GROUP BY user_code)");

        $scheduleResult = $results->where('plan_code', $planCode)->where('all_answer','!=', '-')->get();
        $planDetail     = $plans->where('plan_code', $planCode)->first();
        $scheduleExams  = $schedules->where('plan_code', $planCode)->whereDate('exam_date', '<=', date('Y-m-d'))->get();

        if(empty($planDetail)) {
            return "No Plans Available";
        }

        if(empty($scheduleExams)) {
            return "No Exams Available";
        }

        $exams = array();

        $k = 0;
        foreach($scheduleExams as $exam)
        {
            $exams[$k]['code'] = $exam->schedule_exam_code;
            $exams[$k]['date'] = $exam->exam_date;
            $exams[$k]['mark'] = '-';
            $k++;
        }


        $j   = 1;
        $str = "";

         

        $resultsArray = array();

        foreach($userDetail as $user)
        {
            $userCode   = $user->user_code;
            $userName   = $user->user_name;
            $userMobile = $user->user_mobile;
            $userEmail  = $user->user_email;
            $total = 0;
            $flag  = 0;
            $exCnt = 0;

            for($z = 0; $z < sizeof($exams); $z++)
            {
                 $exams[$z]['mark'] = '-';
            }

            foreach($scheduleResult as $result)
            {
                if($result->user_code == $userCode)
                {
                    if($result->all_answer != "-")
                    {
                        $total = floatval($total) + floatval($result->correct_answer);
                        $flag  = 1;
                        $exCnt++;

                        for($z = 0; $z < sizeof($exams); $z++)
                        {
                            if($result->sh_code == $exams[$z]['code']){
                                $exams[$z]['mark'] = $result->correct_answer;
                                break;
                            }
                        }
                    }
                }
            }

            $total = round($total, 2);

            $netTotal = 0;
            if($total > 0){
                $percentage = 100;
                if(floatval($exCnt) > 0){
                    $percentage = floatval($exCnt) * 100;
                }
                
                $netTotal = floatval($total) / $percentage;
                $netTotal = $netTotal * 100;
            }

            $netTotal = round($netTotal, 2);




            
            if($flag == 1)
            {
                array_push($resultsArray, ['no' => $j, 'code' => $userCode, 'name' => $userName, 
                                                    'mobile' => $userMobile, 'email' => $userEmail, 'district' =>$user->user_district,
                                                    'state' => $user->user_state, 'verfied' => $user->otp_verified_at,
                                                    'count' => $exCnt, 'marks' => $exams, 'total' => $total, 'netTotal' => $netTotal
                                                     ]);

            }
            
            
            

            
        }

        usort($resultsArray, function ($item1, $item2) {
            return $item1['count'] < $item2['count'];
        });

       

        $filename ="CumulativeResult_".Date('Y-m-d').".xls";
        header('Content-type: application/ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename='.$filename);
        
        $contents = "No \t Code \t Name \t Mobile \t Email \t District \t State \t Date \t Count \t ";

        for($z = 0; $z < sizeof($exams); $z++)
        {
            $contents .= " ".$exams[$z]['code']." \t";
        }

        $contents .= "  Total \t Percentage \t \n ";

        $j = 1;
        foreach ($resultsArray as $result) 
        {

            $contents .= "".$j." \t ";
            $contents .= "".$result['code']." \t ";
            $contents .= "".$result['name']." \t ";
            $contents .= "".$result['mobile']." \t ";
            $contents .= "".$result['email']." \t ";
            $contents .= "".$result['district']." \t ";
            $contents .= "".$result['state']." \t ";
            $contents .= "".$result['verfied']." \t ";
            $contents .= "".$result['count']." \t ";

            for($z = 0; $z < sizeof($result['marks']); $z++)
            {
                $ex = $result['marks'][$z];
                $contents .= " ".$ex['mark']." \t";
            }

            $contents .= "".$result['total']." \t ";
            $contents .= "".$result['netTotal']." \t ";

            $contents .= " \n";

            $j++;
        }

        echo $contents;
    }
}