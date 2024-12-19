<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendSms;
use DB;
use Session;


class CouponController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,SUPPORT,DMARKETING');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	return view('aspirant.coupon.dashboard',  ['role' => $ob, 'v' => '14', 'pageName' => 'Coupon Details']);
    }


    public function viewOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.coupon.generate_coupon.view_one',  ['role' => $ob, 'v' => '14', 'pageName' => 'Coupon Details']);
    }
    public function generateCoupon(Request $request)
    {
            $ob = GetCommon::getUserDetails($request);
            $userMobile = $request->user_mobile;
            $passWord   = $request->user_pwd;
            $dateTime   = date("Y-m-d H:i:s");

            if($passWord != "2421"){
                return response()->json(['Status' => false, 'Message' => 'Invalid Key Value...'], 200);
            }

            $user = DB::connection($ob->db)->table('user_details')->select('user_mobile','user_code','id','user_name')->where('user_mobile', $userMobile)->first();


            if(!empty($user))
            {
                 $oldRegNo = $user->id;
                 // $userName = $user[0]->user_name;
                 // $firstTwo = substr($userName, 0, 2);
                 // $userNameUpper = strtoupper($firstTwo);
                 $lastTwoChars = substr($oldRegNo, -2);
                 $numVal = floatval($lastTwoChars) + 1;
                 $finalNo = "" . $numVal;
                     if($numVal < 10){
                   $finalNo = "0" . $numVal;
                     }
                 $rand = rand(10,99);
                 $referalCoupon = 'CU'.$oldRegNo;
                
                 $couponCount =DB::connection($ob->db)->table('coupon_details')->where('user_code',$user->user_code)->first();
                 $userCode = $user->user_code;


                if(empty($couponCount))
                {
                 DB::connection($ob->db)->table('coupon_details')->insert([
                 'coupon_code'       => $referalCoupon,
                 'user_code'         => $userCode,
                 'coupon_type'       => 'COMMON',
                 'coupon_mode'       => 'ALL',
                 'plan_code'         => 'PLA202411D107',
                 'coupon_percentage' => '20',
                 'referal_coupon_percentage' => '20',
                 'expiry_date'       => '2025-06-30 22:00:00',
                 'coupon_amount'     => '0',
                 'coupon_status'     => '1',
                 'coupon_ref_type'   => '1',
                 'created_at'        => $dateTime,
                 'updated_at'        => $dateTime
            ]);


                DB::connection($ob->db)->table('user_referal_transactions')->insert([
                'user_code'         => $userCode,
                'referal_coupon'    => $referalCoupon,
                'coupon_used_count' => '0',
                'amount_earned'     => '0',
                'status'            => '0',
                'created_at'        => $dateTime,
                'updated_at'        => $dateTime

                ]);


                }
                /*$content1 = "1500 Rupees Discount";
                $content2 = "TNPSC MISSION 2025 - Full package";
                $content3 = "500 Rupees";

                $msgContent = "Congratulations!
                Use the coupon code $referalCoupon to enjoy an exclusive $content1 on your $content2.
                Refer your friends to earn $content3 -VIDHVAA";*/
                $couponCode= 'Coupon Code';
                $msgContent = "Dear Subscriber, Your $couponCode $referalCoupon is now Available -VIDHVAA.";

                 SendSms::sendSpringEdgeSms($msgContent, $userMobile);
 
                $data = array();
                $data['Ccode']  = $referalCoupon;
                $data['name']   = $user->user_name;
                $data['mobile'] = $user->user_mobile;
            }else{
                return response()->json(['Status' => false, 'Message' => 'No User Found..'], 200);
            }
            return response()->json(['Status' => true, 'Message' => 'success','Data' => $data], 200);

     }


    public function viewCoupon(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $examCategory = DB::connection($ob->db)->table('exam_categories')->get();
        $subCategory  = DB::connection($ob->db)->table('exams')->get();

        return view('aspirant.coupon.coupon_details.view_one',  ['role' => $ob, 'v' => '14', 'pageName' => 'Coupon Details','category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function viewCouponDetails(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $couponTransactions = DB::connection($ob->db)->table('user_referal_transactions')->get();

        return view('aspirant.coupon.coupon_details.view_two',  ['role' => $ob, 'v' => '14', 'pageName' => 'Coupon Details','coupon' => $couponTransactions]);
    }

}