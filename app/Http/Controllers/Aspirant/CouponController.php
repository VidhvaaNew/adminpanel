<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendSms;
use App\Libraries\ImageUpload;
use App\Exports\CouponUsersExport;
use Maatwebsite\Excel\Facades\Excel;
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


    public function couponCredits(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        
        $amountSentUsers = DB::connection($ob->db)->table('user_referal_transactions')->leftJoin('user_details','user_details.user_code','user_referal_transactions.user_code')->where('status','1')->where('amount_earned','!=',0)->select('user_referal_transactions.id','user_name','user_mobile','user_details.user_code','referal_coupon','coupon_used_count','amount_earned','payment_image_url','description')->orderBy('user_referal_transactions.updated_at','desc')->paginate(25);

        $amountNotSentUsers = DB::connection($ob->db)->table('user_referal_transactions')->leftJoin('user_details','user_details.user_code','user_referal_transactions.user_code')->where('status','0')->where('amount_earned','!=',0)->select('user_referal_transactions.id','user_name','user_mobile','user_details.user_code','referal_coupon','coupon_used_count','amount_earned','payment_image_url','description')->orderBy('user_referal_transactions.updated_at','desc')->paginate(25);

        
        foreach($amountSentUsers as $value){

        $pendingAmount = DB::connection($ob->db)->table('user_referal_details')->where('referal_user_code',$value->user_code)->where('amount_status','0')->where('self',0)->sum('amount_earned');

            $value->pendingAmount = $pendingAmount;
          
        }

        foreach($amountNotSentUsers as $val){

            $pendingAmount = DB::connection($ob->db)->table('user_referal_details')->where('referal_user_code',$val->user_code)->where('amount_status','0')->where('self',0)->sum('amount_earned');

            $val->pendingAmount = $pendingAmount;

        }


        return view('aspirant.coupon.coupon_details.couponcredits',  ['role' => $ob, 'v' => '14', 'pageName' => 'Coupon Details','amountSentUsers' => $amountSentUsers , 'amountNotSentUsers' => $amountNotSentUsers, 'subCategories' => []]);
    }
    

    public function changeAmountStatus(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $dateTime   = date("Y-m-d H:i:s");

        $id = $request->refid;
        $referalUserCode = $request->referalUserCode;

        $details = DB::connection($ob->db)->table('user_referal_details')->select('amount_status')->where('id',$id)->where('self',0)->first();

        $paymentType = '0';

        if($details->amount_status == 0){

            $paymentType = '1';
        }
       
        $imageUrl = '';
        $imgCode  = "101".rand(10000, 99999);

        if(is_file($request->file('paymentImage')) )
        {
            $file       = $request->file('paymentImage');
            $imageUrl = ImageUpload::addS3ImgUpload($imgCode, $file, '/carrermate/userPayment/');
        }

            if($imageUrl == ''){

                DB::connection($ob->db)->table('user_referal_details')->where('id',$id)->update([

                    'amount_status'     => $paymentType,
                    'description'       => $request->description,
                    'updated_at'        => $dateTime
        
                    ]);

            }else{

                DB::connection($ob->db)->table('user_referal_details')->where('id',$id)->update([

                    'amount_status'     => $paymentType,
                    'payment_image_url' => $imageUrl,
                    'description'       => $request->description,
                    'updated_at'        => $dateTime
        
                    ]);

            }

            // Returns true if any record matches the condition
            $status = DB::connection($ob->db)
            ->table('user_referal_details')
            ->where('referal_user_code', $referalUserCode)
            ->where('amount_status', 0)
            ->exists(); 
            
        // $status will be true if any row has amount_status = 1
        if (!$status) { 
            DB::connection($ob->db)
                ->table('user_referal_transactions')
                ->where('user_code', $referalUserCode)
                ->update([
                    'status' => $paymentType,
                    'updated_at' => $dateTime,
                ]);
        }
        
           
            if($paymentType == 0){
                return response()->json(['Status' => true, 'Message' => 'Amount Revert successfully']);
            }else{
                return response()->json(['Status' => true, 'Message' => 'Amount Send successfully']);
            }

    }


    public function showUserDetails(Request $request, $user_code)
{

    $ob = GetCommon::getUserDetails($request);
    $subCategories = DB::connection($ob->db)->table('user_referal_details')->leftJoin('user_details','user_details.user_code','user_referal_details.referal_user_code')->select('user_referal_details.id','user_mobile','user_referal_details.id','referal_user_code','user_name','user_referal_details.user_code','referal_coupon','self','amount_earned','plan_code','user_referal_details.created_at','amount_status','payment_image_url','description')->orderBy('user_referal_details.created_at','desc')->where('referal_user_code', $user_code)->get();

    $couponUsedCount = count($subCategories);

    $totalSentAmount = 0;
    $totalPendingAmount = 0;
    $totalEarnedAmount = 0;
    
    foreach($subCategories as $value){
        $userDetails = DB::connection($ob->db)->table('user_details')->where('user_code',$value->user_code)->select('user_name','user_mobile')->first();

        $couponDetails = DB::connection($ob->db)->table('coupon_details')->where('user_code',$value->user_code)->select('coupon_code','created_at')->first();

        $planDetails = DB::connection($ob->db)->table('plan_details')->where('plan_code',$value->plan_code)->select('plan_name')->first();

        $value->couponUsedUser = $userDetails->user_name;
        $value->couponUsedUserNumber = $userDetails->user_mobile;
        $value->userCouponCode = $couponDetails->coupon_code;
        $value->userCouponCreatedAt = $couponDetails->created_at;
        $value->planName = $planDetails->plan_name;
        $value->image_url = "https://d3t1ql1vwawnhc.cloudfront.net/carrermate/istockphoto-1352945762-612x612.jpg";
        if($value->payment_image_url != null){

            $value->image_url = $value->payment_image_url;

        }
        
        $value->description = $value->description;

        if($value->amount_status == 1){

            $totalSentAmount += $value->amount_earned;

        }else{

            $totalPendingAmount += $value->amount_earned;

        }

        $totalEarnedAmount += $value->amount_earned;
    }

    return view('aspirant.coupon.coupon_details.coupon_used_details',  ['role' => $ob, 'v' => '14', 'pageName' => 'Coupon Details','couponUsedCount' => $couponUsedCount, 'totalEarnedAmount' => $totalEarnedAmount, 'subCategories' => $subCategories, 'totalPendingAmount' => $totalPendingAmount, 'totalSentAmount' => $totalSentAmount]);

}



public function excelExport(Request $request, $type)
{
    $ob = GetCommon::getUserDetails($request);

    $amountSentUsers = DB::connection($ob->db)
        ->table('user_referal_transactions')
        ->leftJoin('user_details', 'user_details.user_code', 'user_referal_transactions.user_code')
        ->where('status', '1')
        ->where('amount_earned', '!=', 0)
        ->select('user_name', 'user_mobile', 'user_details.user_code', 'referal_coupon', 'coupon_used_count', 'amount_earned')
        ->orderBy('amount_earned', 'desc')
        ->get();

    $amountNotSentUsers = DB::connection($ob->db)
        ->table('user_referal_transactions')
        ->leftJoin('user_details', 'user_details.user_code', 'user_referal_transactions.user_code')
        ->where('status', '0')
        ->where('amount_earned', '!=', 0)
        ->select('user_name', 'user_mobile', 'user_details.user_code', 'referal_coupon', 'coupon_used_count', 'amount_earned')
        ->orderBy('amount_earned', 'desc')
        ->get();

    foreach ($amountSentUsers as $value) {
        $pendingAmount = DB::connection($ob->db)
            ->table('user_referal_details')
            ->where('referal_user_code', $value->user_code)
            ->where('amount_status', '0')
            ->where('self', 0)
            ->sum('amount_earned');

        $value->pendingAmount = $pendingAmount;
    }

    foreach ($amountNotSentUsers as $val) {
        $pendingAmount = DB::connection($ob->db)
            ->table('user_referal_details')
            ->where('referal_user_code', $val->user_code)
            ->where('amount_status', '0')
            ->where('self', 0)
            ->sum('amount_earned');

        $val->pendingAmount = $pendingAmount;
    }

    // Fetch users based on the type ('not-sent' or 'sent')
    if ($type === 'not-sent') {
        $couponData = $amountNotSentUsers;
    } else {
        $couponData = $amountSentUsers;
    }

    // Convert to array
    $couponDataArray = $couponData->toArray();

    $todayDate   = date("Y-m-d");

    // Generate Excel download
    return Excel::download(new CouponUsersExport($couponDataArray), "coupon-{$type}({$todayDate}).xlsx");
}


}