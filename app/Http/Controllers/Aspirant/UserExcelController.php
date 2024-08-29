<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendSms;

use App\Models\Aspirant\Staging\UserEnquiryDetail;
use App\Models\Aspirant\Staging\UserCompaignDetail;
use DB;


class UserExcelController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$filePath = url('/')."/doc/Cls.csv";

        $fileNew = fopen($filePath, "r");

        $importData = array();
        $i = 0;

        while (($filedata = fgetcsv($fileNew, 1500, ",")) !== FALSE) 
        {
            $num = count($filedata);

            for ($c = 0; $c < $num; $c++) 
            {
                $importData[$i][] = $filedata[$c];
            }

            $i++;
        }

        $enquires = new UserCompaignDetail($ob->db);

        $k = 0;
        foreach($importData as $arr)
        {
            $name   = $arr[0];
            $mobile = $arr[1];
            $email  = $arr[2];

            $enquiryDetail = $enquires->where('user_mobile', $mobile)->where('page_type', 'MGC_SECOND')->first();

            if(empty($enquiryDetail)){
                $insertStatus = $enquires->insert(['trans_id'      => "K".rand(100000, 999999),
                                                        'user_name'    => $name,
                                                        'user_mobile'  => $mobile,
                                                        'user_email'   => $email,
                                                        'user_grade'    => '-',
                                                        'user_board'    => '-',
                                                        'user_interest'  => '-',
                                                        'user_college'  => '-',
                                                        'user_dept'     => '-',
                                                        'page_type'     => 'MGC_SECOND',
                                                        'order_id'      => '-',
                                                        'coupon_code'   => '-',
                                                        'plan_amount'   => '-',
                                                        'pay_type'     => '-',
                                                        'reply_id'     => '-',
                                                        'pay_status'   => '-',
                                                        'user_status'  => '1',
                                                        'created_at'   => date('Y-m-d H:i:s'),
                                                        'updated_at'   => date('Y-m-d H:i:s')
                                                     ]);

                if($insertStatus)
                    $k++;
            }

            
        }

        echo $k."--Entries are added successfully...";

    }

    public function sendSms(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $enquires = new UserEnquiryDetail('stag-asp-db');

        $from = trim($request->from);
        $to   = trim($request->to);
        

        $enquiryDetail = $enquires->whereBetween('id', [$from, $to])->get();

        echo "<table border = '1' cellspacing = '0' cellpadding = '2'>";

        foreach($enquiryDetail as $det)
        {
            $userName   = $det->user_name;
            $userMobile = $det->user_mobile;
            $link       = "%0aDate:18-09-2022";
            $contact    = "%0aTime:5PM";

             //Sending SMS Process
            /*$msgContent = "Hello $userName, Thanks for registration. Welcome to Live Online Exam%0a URL:https://vidhvaa.com/gkexam%0a";
            $msgContent .= "https://vidhvaa.com/gkexam%0a -VIDHVAA";
            $smsResult = SendSms::sendSpringEdgeSms($msgContent, $userMobile); */

          
            $smsResult = SendSms::sendFastToSms($userName, $link, $contact, $userMobile);

            echo "<tr><td>".$userName."</td><td>".$userMobile."</td><td>".$smsResult."</td><tr>";
        }

        

    }

    public function sendNote(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $enquires = new UserEnquiryDetail($ob->db);

        $fromId = trim($request->from);
        $toId   = trim($request->to);

        $userDetail = DB::connection($ob->db)->select("SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, a.user_mpin,
                                                            a.firebase_token
                                                            FROM admin_development.user_compaign_details as b
                                                            left join user_details as a on a.user_mobile = b.user_mobile
                                                            left join user_payment_details as c on c.user_code = a.user_code and c.plan_code != 'PLA202209D54'
                                                            where b.page_type = 'MGC_SECOND' and (a.id between '".$fromId."' AND '".$toId."') 
                                                            order by a.user_code ASC;");
        

        $enquiryDetail = $enquires->whereBetween('id', [$from, $to])->get();

        echo "<table border = '1' cellspacing = '0' cellpadding = '2'>";

        foreach($userDetail as $detail)
        {
            $userCode  = $detail->user_code;
            $userName  = $detail->user_name;
            $userMobile  = $detail->user_mobile;
            $fireBase  = $detail->firebase_token;
            

           

            echo "<tr><td>".$userCode."</td><td>".$userName."</td><td>".$userMobile."</td><td>".$fireBase."</td><tr>";
        }


    }

}