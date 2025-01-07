<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class WhatsappEnquiryController extends Controller
{
	public $version = '9';
    public $pageName = "Whatsapp Send";
    private $mdb = "careermatedb";
    private $mdb1 = "mongodb";
    private $chtdb = "chat-db";
    public function __construct()
    {
        $this->middleware('validAspirant');
        $this->middleware('validRole:ADMIN,DMARKETING');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $msgDetail = DB::connection($this->chtdb)->table('message_details')->where('msg_type', 'interactive')->where('to_user_mobile','9384093936')->get();

       /* foreach($msgDetail as $msg)
        {
            $fromName   = $msg->from_user_name;
            $fromMobile = $msg->from_user_mobile;
            if($msg->msg_img_id != ""){
                $msgData    = json_decode($msg->msg_img_id);

                if($msgData != ""){
                    if(!empty($msgData)){
                        echo $fromName."-".$fromMobile."-".$msgData->screen_0__0."<br>" ;
                    }
                }
                
            }
            
        }*/
       	return view('aspirant.dmarketing.whatsapp.enquiry_detail',  ['role' => $ob, 'v' => $this->version, 'pageName' => $this->pageName, 'msgDetail' => $msgDetail]);  
    }
}

?>