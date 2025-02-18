<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\SendSms;

use DB;


class UpiController extends Controller
{
    public function createOrder(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $mobile = trim($request->mobile);

        $url = 'https://api.ekqr.in/api/create_order';
        $data = array("key" => "5986c48b-8ffa-4581-b993-ea99ebe2992a",
                        "client_txn_id" => "VID".rand(10000, 99999),
                        "amount"=> "1",
                        "p_info" => "Vidhvaa" ,
                        "customer_name" => "VidhvaaUser",
                        "customer_email" => "Vidhvaainfo@vidhvaaa.com", 
                        "customer_mobile" =>  $mobile,
                        "redirect_url" =>  "https://vidhvaa.com/payment/test.php" );

        $postdata = json_encode($data);

        $ch = curl_init($url); 
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postdata);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        $result = curl_exec($ch);
        curl_close($ch);
        print_r ($result);
    }
}