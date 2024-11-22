<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\SchoolV2\Exam;
use App\Models\SchoolV2\ExamCategory;
use App\Models\SchoolV2\PlanDetail;
use App\Models\SchoolV2\PaymentTransaction;

use Razorpay\Api\Api;

use DB;
use Session;

class AccountsRazorController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchoolV2');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$categories  = new ExamCategory($ob->db);
    	$exams       = new Exam($ob->db);

        $examCategory = $categories->get();
        $subCategory  = $exams->get();

    	return view('newschool.accounts.razor.view_one',  ['role' => $ob, 'v' => '4', 'pageName' => 'Razor Pay Details', 
    														'category' => $examCategory, 'subCategory' =>$subCategory]);
    }

    public function view(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $fromDate = trim($request->from_date);
        $toDate   = trim($request->to_date);
        $planCode = trim($request->plan_code);

        $fromDate = $fromDate." 00:00:00";
        $toDate   = $toDate." 23:59:59";

        $paymentTransaction = DB::connection($ob->db)
                        ->select("SELECT a.user_code, a.user_name, a.user_mobile, a.user_email, a.user_district, a.user_state, 
                                                                 b.plan_code, c.plan_name, b.order_id, b.created_at
                                                            FROM payment_transactions as b
                                                            LEFT JOIN user_details AS a ON a.user_code = b.user_code
                                                            LEFT JOIN plan_details AS c ON c.plan_code = b.plan_code
                                                            WHERE b.payment_type = 'RAZORPAY' AND b.plan_code = '".$planCode."'
                                                            		AND b.created_at BETWEEN '".$fromDate."'  AND '".$toDate."'  
                                                                    ORDER BY b.created_at DESC");

        

        $api = new Api('rzp_live_7jKaQkFtxBaDEY', 'kssZZFr4xBIhR7MCEhFdLIM4');

        $razorData = array();
        
        foreach($paymentTransaction as $transaction)
        {
            $orderId  = $transaction->order_id;

            $apiResonse = $api->order->fetch($orderId)->payments();
            $data1      = $apiResonse['items'];

            foreach($data1 as $data)
            {
            	$netAmount = $data['amount'] / 100;

            	array_push($razorData, [ 'userCode'     => $transaction->user_code,
            							 'userName'     => $transaction->user_name,
            							 'userMobile'   => $transaction->user_mobile,
            							 'userEmail'    => $transaction->user_email,
            							 'userDistrict' => $transaction->user_district,
            							 'userState'    => $transaction->user_state,
            							 'planCode'     => $transaction->plan_code,
            							 'planName'     => $transaction->plan_name,
            							 'orderId'      => $data['order_id'],
            							 'amount'       => $netAmount,
            							 'currency'     => $data['currency'],
            							 'method'       => $data['method'],
            							 'status'       => $data['status'],
            							 'captured'     => $data['captured'],
            							 'email'        => $data['email'],
            							 'contact'      => $data['contact'],
            							 'payId'        => $data['id'],
            							 'payDate'      => $transaction->created_at
            						]);
            	
            }

        }

        return view('newschool.accounts.razor.view_two',  ['role' => $ob, 'v' => '4', 'pageName' => 'Razor Pay Details', 'razorData' => $razorData]);
    }

    public function getRazorOne(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('newschool.accounts.razor.get_one',  ['role' => $ob, 'v' => '4', 'pageName' => 'Razor Pay Details']);
    }

    public function getRazorTwo(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $userDate = trim($request->from_date);

        $api = new Api('rzp_live_7jKaQkFtxBaDEY', 'kssZZFr4xBIhR7MCEhFdLIM4');

        $razorData = array();

        //1
        $fromDate = $userDate." 00:00:00";
        $toDate   = $userDate." 00:59:59";
        $from     = strtotime($fromDate);
        $to       = strtotime($toDate);
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

            if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

        //2
        $from     = strtotime($userDate." 01:00:00");
        $to       = strtotime($userDate." 01:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

            if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

        //3
        $from     = strtotime($userDate." 02:00:00");
        $to       = strtotime($userDate." 02:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

            if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }


        //4
        $from     = strtotime($userDate." 04:00:00");
        $to       = strtotime($userDate." 04:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

            if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

        //5
        $from     = strtotime($userDate." 05:00:00");
        $to       = strtotime($userDate." 05:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

            if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

        //6
        $from     = strtotime($userDate." 06:00:00");
        $to       = strtotime($userDate." 06:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

            if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

        //7
        $from     = strtotime($userDate." 07:00:00");
        $to       = strtotime($userDate." 07:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

            if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

        //8
        $from     = strtotime($userDate." 08:00:00");
        $to       = strtotime($userDate." 08:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

           if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

        //9
        $from     = strtotime($userDate." 09:00:00");
        $to       = strtotime($userDate." 09:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

            if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

        //10
        $from     = strtotime($userDate." 10:00:00");
        $to       = strtotime($userDate." 10:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

            if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

        //11
        $from     = strtotime($userDate." 11:00:00");
        $to       = strtotime($userDate." 11:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

            if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

        //12
        $from     = strtotime($userDate." 12:00:00");
        $to       = strtotime($userDate." 12:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

            if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

        //13
        $from     = strtotime($userDate." 13:00:00");
        $to       = strtotime($userDate." 13:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

            if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

        //14
        $from     = strtotime($userDate." 14:00:00");
        $to       = strtotime($userDate." 14:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

            if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

      //15
        $from     = strtotime($userDate." 15:00:00");
        $to       = strtotime($userDate." 15:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

            if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

        //16
        $from     = strtotime($userDate." 16:00:00");
        $to       = strtotime($userDate." 16:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

            if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

        //17
        $from     = strtotime($userDate." 17:00:00");
        $to       = strtotime($userDate." 17:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

            if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

        //18
        $from     = strtotime($userDate." 18:00:00");
        $to       = strtotime($userDate." 18:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

            if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

        //19
        $from     = strtotime($userDate." 19:00:00");
        $to       = strtotime($userDate." 19:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

           if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

        //20
        $from     = strtotime($userDate." 20:00:00");
        $to       = strtotime($userDate." 20:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

            if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

        //21
        $from     = strtotime($userDate." 21:00:00");
        $to       = strtotime($userDate." 21:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

           if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

        //22
        $from     = strtotime($userDate." 22:00:00");
        $to       = strtotime($userDate." 22:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

            if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }
        }

        //23
        $from     = strtotime($userDate." 23:00:00");
        $to       = strtotime($userDate." 23:59:59");
        $options  = ['from' => $from, 'to' => $to, 'count' => '100'];
        $result   = $api->payment->all($options);
        $items    = $result['items'];

        foreach($items as $item)
        {
            $netAmount = $item['amount'] / 100;

            if($item['status'] != "failed") 
            {
                 array_push($razorData, [     'userMobile'   => $item['contact'],
                                         'userEmail'    => $item['email'],
                                         'orderId'      => $item['order_id'],
                                         'amount'       => $netAmount,
                                         'currency'     => $item['currency'],
                                         'method'       => $item['method'],
                                         'status'       => $item['status'],
                                         'captured'     => $item['captured'],
                                         'payId'        => $item['id'],
                                         'payDate'      => date('Y-m-d H:i:s', $item['created_at'])
                                    ]);
            }

           
        }


       $filename ="RAZOR_RESULT_".$userDate.".xls";
        //$contents = "<tr><td>testdata1</td><td>testdata2 </td> <td>testdata2 </td> </tr> \n";
        header('Content-type: application/ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename='.$filename);
        
        //echo $contents;

        $contents = "No \t Contact \t Email \t Order Id \t Net Amount \t Currency \t Method \t Status \t Captured \t Pay Id \t PayDate \t \n";
        $j = 1;
        foreach ($razorData as $item) 
        {

            $contents .= "".$j." \t ";
            $contents .= "".$item['userMobile']." \t ";
            $contents .= "".$item['userEmail']." \t ";
            $contents .= "".$item['orderId']." \t ";
            $contents .= "".$item['amount']." \t ";
            $contents .= "".$item['currency']." \t ";
            $contents .= "".$item['method']." \t ";
            $contents .= "".$item['status']." \t ";
            $contents .= "".$item['captured']." \t ";
            $contents .= "".$item['payId']." \t ";
            $contents .= "".$item['payDate']." \t ";
           
            $contents .= " \n";

            $j++;
        }

        echo $contents;


        //return view('newschool.accounts.razor.get_two',  ['role' => $ob, 'v' => '4', 'pageName' => 'Razor Pay Details', 'razorData' => $razorData]);



       
    }

    public function storeCapture(Request $request, $payId)
    {
        $ob = GetCommon::getUserDetails($request);

        $payId   = base64_decode($payId);
        $api    = new Api('rzp_live_7jKaQkFtxBaDEY', 'kssZZFr4xBIhR7MCEhFdLIM4');
        $result = $api->payment->fetch($payId)->capture(array('amount'=> "10000",'currency' => 'INR'));

        if(!empty($result))
        {
            if($result['status'])
            {
                return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Payment is Captured.."]);
            }
        }

        return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => "Error! Payment is not Captured.."]);
    }
}