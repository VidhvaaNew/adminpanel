<?php

namespace App\Http\Controllers\Bible;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Libraries\ImageUpload;
use DB;

class MaterialController extends Controller
{
    private $db = "prayer-db";
    public function __construct() {
        $this->middleware('validBible');
        $this->middleware('validRole:ADMIN,DMARKETING,TYPING');
    }


    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        return view('bible.material.dashboard',  ['role' => $ob, 'output' => '', 'v' => '21', 'pageName' => 'Material|Dashboard']);
    }

    //dailygood news
    public function dailygoodindex(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $dailySermonsresult = DB::connection($this->db)->table('daily_good_news_details')->orderBy('img_date', 'Asc')->get();
        
        return view('bible.material.dailygood.index',  ['role' => $ob, 'output' => '', 'v' => '21', 'pageName' => 'Material|Dashboard', 'categories' =>$dailySermonsresult]);
    }
    public function dailygoodcreate(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);
        return view('bible.material.dailygood.create',  ['role' => $ob, 'output' => '', 'v' => '21', 'pageName' => 'Material|Dashboard']);
    }
    public function dailygoodstore(Request $request)
    {

        $user_date       = $request->user_date;
        $ln_code         = $request->ln_code;
        $news_title      = $request->news_title;
        $news_content    = $request->news_content;
        $status          = $request->status;
        $passWord        = $request->password;
        $dateTime        = date('Y-m-d H:i:s');

           if($passWord != "2421"){
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => 'Invalid Password']);
           }

           $dailyQuotesCheck = DB::connection($this->db)->table('daily_good_news_details')->where('img_date',$user_date)->where('ln_type',$ln_code)->where('news_status',1)->first();

           if(empty($dailyQuotesCheck )){

               $dailyQuotestatus = DB::connection($this->db)->table('daily_good_news_details')
                                        ->insert([
                                                'img_code'       => '102',
                                                'img_date'       => $user_date, 
                                                'ln_type'        => $ln_code,
                                                'news_title'     => $news_title,
                                                'news_content'   => $news_content,
                                                'news_status'    => '1',
                                                'created_at'     => $dateTime, 
                                                'updated_at'     => $dateTime]);
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => 'Data saved...']);

           }
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => 'Already data saved...']);

    }
    public function dailygoodedit(Request $request,$id)
    {
        $ob = GetCommon::getUserDetails($request);
        
          $dailyQuotesresult = DB::connection($this->db)->table('daily_good_news_details')->where('id',$id)->get();
        
        return view('bible.material.dailygood.edit',  ['role' => $ob, 'output' => '', 'v' => '21', 'pageName' => 'Material|Dashboard', 'categories' => $dailyQuotesresult]);
    }
    public function dailygoodupdate(Request $request,$id)
    {

        $user_date       = $request->user_date;
        $ln_code         = $request->ln_code;
        $news_title      = $request->news_title;
        $news_content    = $request->news_content;
        $status          = $request->status;
        $passWord        = $request->password;
        $dateTime        = date('Y-m-d H:i:s');

         if($passWord != "2421"){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => 'Invalid Password']);
           }

          $dailySermonCheck = DB::connection($this->db)->table('daily_good_news_details')->where('img_date',$user_date)->where('ln_type',$ln_code)->where('news_status',1)->where('id','!=', $id)->first();

           if(empty($dailySermonCheck )){

               $dailySermonstatus = DB::connection($this->db)->table('daily_good_news_details')->where('id', $id)
                                         ->update([
                                                'img_date'       => $user_date, 
                                                'ln_type'        => $ln_code,
                                                'news_title'     => $news_title,
                                                'news_content'   => $news_content,
                                                'news_status'    => $status,
                                                //'created_at'     => $dateTime, 
                                                'updated_at'     => $dateTime]);

            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => 'Data updated...']);

           }
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => 'Already data saved...']);

    }

     //dailysaint
    public function dailysaintindex(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

          $dailySermonsresult = DB::connection($this->db)->table('daily_saint_details')->orderBy('img_date', 'Asc')->get();
        
        return view('bible.material.dailysaint.index',  ['role' => $ob, 'output' => '', 'v' => '21', 'pageName' => 'Material|Dashboard', 'categories' =>$dailySermonsresult]);
    }
    public function dailysaintcreate(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);

       return view('bible.material.dailysaint.create',  ['role' => $ob, 'output' => '', 'v' => '21', 'pageName' => 'Material|Dashboard']);
    }
    public function dailysaintstore(Request $request)
   {

        $user_date       = $request->user_date;
        $ln_code         = $request->ln_code;
        $saint_name      = $request->saint_name;
        $saint_content   = $request->saint_content;
        $status          = $request->status;
        $passWord        = $request->password;
        $dateTime        = date('Y-m-d H:i:s');

           if($passWord != "2421"){
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => 'Invalid Password']);
           }

           $dailyQuotesCheck = DB::connection($this->db)->table('daily_saint_details')->where('img_date',$user_date)->where('ln_type',$ln_code)->where('saint_status',1)->first();

           if(empty($dailyQuotesCheck )){

               $dailyQuotestatus = DB::connection($this->db)->table('daily_saint_details')
                                        ->insert([
                                                'img_code'       => '103',
                                                'img_date'       => $user_date, 
                                                'ln_type'        => $ln_code,
                                                'saint_name'     => $saint_name,
                                                'saint_content'  => $saint_content,
                                                'saint_status'   => '1',
                                                'created_at'     => $dateTime, 
                                                'updated_at'     => $dateTime]);
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => 'Data saved...']);

           }
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => 'Already data saved...']);

    }
    public function dailysaintedit(Request $request,$id)
    {
        $ob = GetCommon::getUserDetails($request);
        
          $dailyQuotesresult = DB::connection($this->db)->table('daily_saint_details')->where('id',$id)->get();
        
        return view('bible.material.dailysaint.edit',  ['role' => $ob, 'output' => '', 'v' => '21', 'pageName' => 'Material|Dashboard', 'categories' => $dailyQuotesresult]);
    }
    public function dailysaintupdate(Request $request,$id)
    {

        $user_date       = $request->user_date;
        $ln_code         = $request->ln_code;
        $saint_name      = $request->saint_name;
        $saint_content   = $request->saint_content;
        $status          = $request->status;
        $passWord        = $request->password;
        $dateTime        = date('Y-m-d H:i:s');

         if($passWord != "2421"){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => 'Invalid Password']);
           }

          $dailySermonCheck = DB::connection($this->db)->table('daily_saint_details')->where('img_date',$user_date)->where('ln_type',$ln_code)->where('saint_status',1)->where('id','!=', $id)->first();

           if(empty($dailySermonCheck )){

               $dailySermonstatus = DB::connection($this->db)->table('daily_saint_details')->where('id', $id)
                                         ->update([
                                                'img_date'       => $user_date, 
                                                'ln_type'        => $ln_code,
                                                'saint_name'     => $saint_name,
                                                'saint_content'  => $saint_content,
                                                'saint_status'   => $status,
                                                //'created_at'   => $dateTime, 
                                                'updated_at'     => $dateTime]);

            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => 'Data updated...']);

           }
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => 'Already data saved...']);

    }

   //dailysermon
     public function dailysermonindex(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

          $dailySermonsresult = DB::connection($this->db)->table('daily_sermon_details')->get();
        
        return view('bible.material.dailysermon.index',  ['role' => $ob, 'output' => '', 'v' => '21', 'pageName' => 'Material|Dashboard', 'categories' =>$dailySermonsresult]);
    }
    public function dailysermoncreate(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);

       return view('bible.material.dailysermon.create',  ['role' => $ob, 'output' => '', 'v' => '21', 'pageName' => 'Material|Dashboard']);
    }

   public function dailysermonstore(Request $request)
   {

        $user_date       = $request->user_date;
        $ln_code         = $request->ln_code;
        $sermon_title    = $request->sermon_title;
        $sermon_content  = $request->sermon_content;
        $status          = $request->status;
        $passWord        = $request->password;
        $dateTime        = date('Y-m-d H:i:s');

           if($passWord != "2421"){
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => 'Invalid Password']);
           }

           $dailyQuotesCheck = DB::connection($this->db)->table('daily_sermon_details')->where('img_date',$user_date)->where('ln_type',$ln_code)->where('sermon_status',1)->first();

           if(empty($dailyQuotesCheck )){

               $dailyQuotestatus = DB::connection($this->db)->table('daily_sermon_details')
                                        ->insert([
                                                'img_code'       => '107',
                                                'img_date'       => $user_date, 
                                                'ln_type'        => $ln_code,
                                                'sermon_title'   => $sermon_title,
                                                'sermon_content' => $sermon_content,
                                                'sermon_status'  => '1',
                                                'created_at'     => $dateTime, 
                                                'updated_at'     => $dateTime]);
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => 'Data saved...']);

           }
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => 'Already data saved...']);

    }
    public function dailysermonedit(Request $request,$id)
    {
        $ob = GetCommon::getUserDetails($request);
        
          $dailyQuotesresult = DB::connection($this->db)->table('daily_sermon_details')->where('id',$id)->get();
        
        return view('bible.material.dailysermon.edit',  ['role' => $ob, 'output' => '', 'v' => '21', 'pageName' => 'Material|Dashboard', 'categories' => $dailyQuotesresult]);
    }
     public function dailysermonupdate(Request $request,$id)
    {

        $user_date       = $request->user_date;
        $ln_code         = $request->ln_code;
        $sermon_title    = $request->sermon_title;
        $sermon_content  = $request->sermon_content;
        $status          = $request->status;
        $passWord        = $request->password;
        $dateTime        = date('Y-m-d H:i:s');

         if($passWord != "2421"){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => 'Invalid Password']);
           }

          $dailySermonCheck = DB::connection($this->db)->table('daily_sermon_details')->where('img_date',$user_date)->where('ln_type',$ln_code)->where('sermon_status',1)->where('id','!=', $id)->first();

           if(empty($dailySermonCheck )){

               $dailySermonstatus = DB::connection($this->db)->table('daily_sermon_details')->where('id', $id)
                                         ->update([
                                                //'img_code'       => '107',
                                                'img_date'       => $user_date, 
                                                'ln_type'        => $ln_code,
                                                'sermon_title'   => $sermon_title,
                                                'sermon_content' => $sermon_content,
                                                'sermon_status'  => $status,
                                                //'created_at'     => $dateTime, 
                                                'updated_at'     => $dateTime]);

            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => 'Data updated...']);

           }
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => 'Already data saved...']);

    }

    //dailyquote
    public function dailyquoteindex(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

          $dailyQuotesresult = DB::connection($this->db)->table('daily_quote_details')->get();
        
        return view('bible.material.dailyquote.index',  ['role' => $ob, 'output' => '', 'v' => '21', 'pageName' => 'Material|Dashboard', 'categories' => $dailyQuotesresult]);
    }
    public function dailyquotecreate(Request $request)
    {

        $ob = GetCommon::getUserDetails($request);

       return view('bible.material.dailyquote.create',  ['role' => $ob, 'output' => '', 'v' => '21', 'pageName' => 'Material|Dashboard']);
    }
     public function dailyquoteedit(Request $request,$id)
    {
        $ob = GetCommon::getUserDetails($request);
        
          $dailyQuotesresult = DB::connection($this->db)->table('daily_quote_details')->where('id',$id)->get();
        
        return view('bible.material.dailyquote.edit',  ['role' => $ob, 'output' => '', 'v' => '21', 'pageName' => 'Material|Dashboard', 'categories' => $dailyQuotesresult]);
    }
    public function dailyquotestore(Request $request)
    {

        $user_date       = $request->user_date;
        $ln_code         = $request->ln_code;
        $ios_content     = $request->ios_content;
        $android_content = $request->android_content;
        $status          = $request->status;
        $passWord        = $request->password;
        $dateTime        = date('Y-m-d H:i:s');
        $qsImageUrl      = "-";
        $imgCode         = "101".rand(10000, 99999);

        if($passWord != "2421"){
          return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => 'Invalid Password']);
        }

        if(is_file($request->file('image_url')) )
        {
            $file       = $request->file('image_url');
            $qsImageUrl = ImageUpload::addS3ImgUpload($imgCode, $file, '/BIBLE/daily-quote/');
        }

        $dailyQuotesCheck = DB::connection($this->db)->table('daily_quote_details')->where('img_date',$user_date)->where('ln_type', $ln_code)->first();

        if(!empty($dailyQuotesCheck)){
            return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => 'Already Quote is ADDED...']);
        }

        $dailyQuotestatus = DB::connection($this->db)->table('daily_quote_details')
                                        ->insert([ 'img_code' => '101', 'img_date' => $user_date,  'ln_type'  => $ln_code,
                                                'img_url'        => $qsImageUrl,
                                                'android_content'=> $android_content,
                                                'ios_content'    => $ios_content, 
                                                'img_status'     => '1',
                                                'created_at'     => $dateTime, 
                                                'updated_at'     => $dateTime]);
        
        return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => 'Data saved...']);

    }
     public function dailyquoteupdate(Request $request,$id)
    {

        $user_date       = $request->user_date;
        $ln_code         = $request->ln_code;
        $image_url       = $request->image_url;
        $ios_content     = $request->ios_content;
        $android_content = $request->android_content;
        $status          = $request->status;
        $passWord        = $request->password;
        $dateTime        = date('Y-m-d H:i:s');
        $qsImageUrl      = "-";
        $imgCode         = "101".rand(10000, 99999);

           if($passWord != "2421"){
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => 'Invalid Password']);
           }

           $dailyQuotesCheck = DB::connection($this->db)->table('daily_quote_details')->where('img_date',$user_date)->where('ln_type',$ln_code)->where('img_status',1)->where('id','!=', $id)->first();

           if(is_file($request->file('image_url')) )
           {
               $file       = $request->file('image_url');
               $qsImageUrl = ImageUpload::addS3ImgUpload($imgCode, $file, '/BIBLE/daily-quote/');
           }

           if(empty($dailyQuotesCheck )){

                 $dailyQuotestatus = DB::connection($this->db)->table('daily_quote_details')->where('id', $id)
                                         ->update([
                                                'img_date'       => $user_date, 
                                                'ln_type'        => $ln_code,
                                                'android_content'=> $android_content,
                                                'ios_content'    => $ios_content, 
                                                'img_status'     => $status,
                                                'updated_at'     => $dateTime]);

                 $dailyQuotestatus = DB::connection($this->db)->table('daily_quote_details')->where('id', $id)
                    ->update([
                       'img_url'        => $qsImageUrl,
                       'updated_at'     => $dateTime]);
            return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => 'Data updated...']);

           }
           return redirect()->back()->with('Result', [ 'Status' => false, 'Message' => 'Already data saved...']);

    }

}