<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class ExamUsersController extends Controller
{
	  public function __construct() {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING,SUPPORT');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $plan = DB::connection($ob->db)->table('plan_details')->where('plan_status', 2)->where('online_exam_status', 1)->get();

        foreach ($plan as $key => $value) {
            // Get the count of users associated with the current plan
            $totalCount = DB::connection($ob->db)->table('user_payment_details')
                ->where('plan_code', $value->plan_code)
                ->count();
        
            // Since $value is an object, you need to use object notation to add new properties
            $value->users_count = $totalCount;
        }

       	return view('aspirant.exam.users.details',  ['role' => $ob, 'v' => '5', 'plan' => $plan, 'pageName' => 'Exam Users']);      
    }


    public function usersLimitCount(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $planCode = $request->plan_code;
        $examId   = "98";
        $examType = "online";
        $limit = $request->limit;

        $examCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->first();

        $examCode = $examCodes->online_exam_code;

        $totalCount = DB::connection($ob->db)->table('user_payment_details')
        ->where('plan_code', $planCode)
        ->count();

        $buttonCountDecimal = ($totalCount / $limit);

        $buttonCount = round($buttonCountDecimal);

        if($buttonCountDecimal > $buttonCount){

            $buttonCount = $buttonCount + 1;

        }else{

            $buttonCount = $buttonCount;
        }

        $buttonCount = ($buttonCount == 0) ? 1 : $buttonCount;
       
        $result = [];
        $firstId = '';
        $lastId = '';
        for ($i = 1; $i <= $buttonCount; $i++) {

            if($i == 1){
            $limitedRecords = DB::connection($ob->db)->table('user_payment_details')
                ->where('plan_code', $planCode)
                ->limit($limit)
                ->get();

                if ($limitedRecords->isNotEmpty()) {
                    $firstId = $limitedRecords->first()->id; // Get the first record ID
                    $lastId = $limitedRecords->last()->id; // Get the last record ID
                } 

                $result[$i]['buttonId'] = $i;
                $result[$i]['planCode'] = $planCode;
                $result[$i]['examCode'] = $examCode;
                $result[$i]['limit'] = $limit;
                $result[$i]['firstId'] = $firstId;
                $result[$i]['lastId'] = $lastId;

            }elseif($i < $buttonCount){

                $limitedRecords = DB::connection($ob->db)->table('user_payment_details')
                ->where('plan_code', $planCode)
                ->where('id', '>', $lastId) // Corrected the method name and added column name
                ->limit($limit)
                ->get();

                if ($limitedRecords->isNotEmpty()) {
                    $firstId = $limitedRecords->first()->id; // Get the first record ID
                    $lastId = $limitedRecords->last()->id; // Get the last record ID
                } 

                $result[$i]['buttonId'] = $i;
                $result[$i]['planCode'] = $planCode;
                $result[$i]['examCode'] = $examCode;
                $result[$i]['limit'] = $limit;
                $result[$i]['firstId'] = $firstId;
                $result[$i]['lastId'] = $lastId;

            }else{
                
                $limitedRecords = DB::connection($ob->db)->table('user_payment_details')
                ->where('plan_code', $planCode)
                ->where('id', '>', $lastId) // Corrected the method name and added column name
                ->get();

                if ($limitedRecords->isNotEmpty()) {
                    $firstId = $limitedRecords->first()->id; // Get the first record ID
                    $lastId = $limitedRecords->last()->id; // Get the last record ID
                } 

                $result[$i]['buttonId'] = $i;
                $result[$i]['planCode'] = $planCode;
                $result[$i]['examCode'] = $examCode;
                $result[$i]['limit'] = $limit;
                $result[$i]['firstId'] = $firstId;
                $result[$i]['lastId'] = $lastId;

            }

            
        }

        return view('aspirant.exam.users.button_list', ['result' => $result, 'role' => $ob, 'v' => '5', 'pageName' => 'Exam Users']);
       
    }
   
    public function planUserLists(Request $request, $id)
    {

        $ob = GetCommon::getUserDetails($request);

        $planCode = $request->planCode;
        $examId   = "98";
        $examType = "online";
        $startId = $request->startId;
        $endId = $request->endId;
        $limit = $request->limit;

        $examCode     = "";
        $examName     = "";
        $examDate     = "";
        $examTime     = "";
        $examDateTime = "";
        $examResults  = array();
        $guestCount   = 0;

        $examCodes = DB::connection($ob->db)->table('plan_online_exams')->where('plan_code', $planCode)->first();

        if(!$examCodes){
            return "No Record Found..";
        }

        $examCode     = $examCodes->online_exam_code;
        $examName     = $examCodes->exam_name;
        $examDate     = $examCodes->exam_date;
        $examTime     = $examCodes->exam_time;
        $examDateTime = $examDate." ".$examTime;

        
        
            $query = "SELECT 
                            b.user_code,
                            b.user_name,
                            b.user_mobile,
                            b.user_email,
                            b.user_district, 
                            b.user_state, 
                            b.user_mpin,
                            a.register_no
                        FROM
                            admin_development.user_payment_details as a
                            left join user_details as b on b.user_code = a.user_code
                        WHERE
                            a.id between $startId and $endId and
                            a.plan_code = '".$planCode."'
                                AND a.user_code NOT IN (SELECT 
                                    c.user_code
                                FROM
                                    user_registration_details as c
                                WHERE
                                    c.plan_code = '".$planCode."' AND c.exam_code = '".$examCode."') 

                        order by a.id limit $limit";

        $paidUserList = DB::connection($ob->db)->select($query);
        $paidCount    = count($paidUserList);
        $totalCount   = floatval($paidCount);

        return view('aspirant.plan.not_reg_user.view_two',  ['role' => $ob, 'v' => '5', 'pageName' => 'Exam Registered Users List', 
                                                            'planCode' => $planCode, 'examName' => $examName, 'examCode' => $examCode,
                                                            'usersCount' => $totalCount, 'examType' => $examType,
                                                            'examDate' => $examDate, 'paidUsers' => $paidUserList, 'listNo' => $id]);
       
    }

    public function userData(Request $request)
    {
     
        $ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $planCode = base64_decode($planCode);

        $user = DB::connection($ob->db)->table('user_details')->leftJoin('user_payment_details','user_payment_details.user_code','user_details.user_code')
                                        ->select('register_no','user_details.user_mpin','user_name')
                                        ->where('plan_code',$planCode)->where('user_details.user_mobile',trim($request->search))->first();
         
        return response()->json(['user' => $user]);
     
    }

}
