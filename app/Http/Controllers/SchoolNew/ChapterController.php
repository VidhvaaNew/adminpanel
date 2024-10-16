<?php
namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Models\SchoolV2\Subject;
use App\Models\SchoolV2\ExamCategory;
use App\Models\SchoolV2\ExamSubcategory;
use App\Models\SchoolV2\Exam;
use App\Models\SchoolV2\Chapter;
use Illuminate\Support\Facades\Session;

class ChapterController extends Controller
{
    public function __construct()
    {
           $this->middleware('validSchoolV2');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

      
        $chaptersDetail = Chapter::on($ob->db)
            ->join('exam_categories', 'exam_categories.ct_code', '=', 'chapters.ct_code')
            ->join('exam_subcategories', 'exam_subcategories.ex_code', '=', 'chapters.ex_code')
            ->join('subjects', 'subjects.sb_code', '=', 'chapters.sb_code')
            ->select('exam_categories.ct_code as ccode','exam_categories.ct_name as cname','exam_subcategories.ex_code as ecode','exam_subcategories.ex_name as ename','subjects.sb_code as scode','subjects.sb_name as sname','chapters.*' )
            ->get();

        return view('newschool.chapters.index',  ['role' => $ob, 'output' => '', 'v' => '20', 'pageName' => 'Chapters', 'categories' =>  $chaptersDetail ]);
    }

    public function viewchapters(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $categoryCode   = ($request->ct_code);
        $examCode       = ($request->ex_code);
        $subjectCode    = ($request->sb_code);

        
        $checkchaptersDetail = Chapter::on($ob->db)->where('ct_code','=', $categoryCode)
        ->where('ex_code','=', $examCode)
        ->where('sb_code','=',  $subjectCode)
        ->first();
        if(empty($checkchaptersDetail)){
            return redirect()->back()->with('alertdangers', 'Sorry no data...!');
           }
        $chaptersDetail = Chapter::on($ob->db)
        ->join('exam_categories', 'exam_categories.ct_code', '=', 'chapters.ct_code')
        ->join('exam_subcategories', 'exam_subcategories.ex_code', '=', 'chapters.ex_code')
        ->join('subjects', 'subjects.sb_code', '=', 'chapters.sb_code')
        ->select('exam_categories.ct_code as ccode','exam_categories.ct_name as cname','exam_subcategories.ex_code as ecode','exam_subcategories.ex_name as ename','subjects.sb_code as scode','subjects.sb_name as sname','chapters.*' )
        ->where('exam_categories.ct_code','=', $categoryCode)
        ->where('exam_subcategories.ex_code','=', $examCode)
        ->where('subjects.sb_code','=',  $subjectCode)
        ->get();

    return view('newschool.chapters.viewchapters',  ['role' => $ob, 'output' => '', 'v' => '20', 'pageName' => 'Chapters', 'categories' =>  $chaptersDetail ]);
    }
    public function edit(Request $request,$id)
    {
        $ob = GetCommon::getUserDetails($request);

        
        $chaptersDetail = Chapter::on($ob->db)
            ->join('exam_categories', 'exam_categories.ct_code', '=', 'chapters.ct_code')
            ->join('exam_subcategories', 'exam_subcategories.ex_code', '=', 'chapters.ex_code')
            ->join('subjects', 'subjects.sb_code', '=', 'chapters.sb_code')
            ->select('exam_categories.ct_code as ccode','exam_categories.ct_name as cname','exam_subcategories.ex_code as ecode','exam_subcategories.ex_name as ename','subjects.sb_code as scode','subjects.sb_name as sname','chapters.*' )
            ->where('chapters.id','=', $id)
            ->get();

        $category       = new ExamCategory($ob->db);
        $subjects       = new Subject($ob->db);

        $categoryDetail = $category->select('ct_code','ct_name')->get();
        $subjectDetail  = $subjects->select('sb_code','sb_name')->get();

        return view('newschool.chapters.edit',  ['role' => $ob, 'output' => '', 'v' => '20', 'pageName' => 'Chapters', 'categories' =>  $chaptersDetail , 'subject' => $subjectDetail, 'cat' => $categoryDetail]);
    }

    public function add(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $category       = new ExamCategory($ob->db);
        $subjects       = new Subject($ob->db);
        $categoryDetail = $category->select('ct_code','ct_name')->get();
        $subjectDetail  = $subjects->select('sb_code','sb_name')->get();

        return view('newschool.chapters.add',  ['role' => $ob, 'output' => '', 'v' => '20', 'pageName' => 'Chapters', 'categories' => $categoryDetail , 'subject' => $subjectDetail ]);
    }
    public function search(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $category       = new ExamCategory($ob->db);
        $subjects       = new Subject($ob->db);
        $categoryDetail = $category->select('ct_code','ct_name')->get();
        $subjectDetail  = $subjects->select('sb_code','sb_name')->get();

        return view('newschool.chapters.search',  ['role' => $ob, 'output' => '', 'v' => '20', 'pageName' => 'Chapters', 'categories' => $categoryDetail , 'subject' => $subjectDetail ]);
    }
    public function checkexamcode(Request $request)
    {
         $ob = GetCommon::getUserDetails($request);
         $catCode = ($request->cat_code);

         $subcategory = new Exam($ob->db);

         $data['examcodes']  = $subcategory->select('ex_code','ex_name') ->where('ct_code', $catCode)->get();
         return response()->json($data);
   }
   public function store(Request $request)
   {
        $ob = GetCommon::getUserDetails($request);

        $chapterCode    = 'CH'. rand(15,35);
        $categoryCode   = ($request->ct_code);
        $examCode       = ($request->ex_code);
        $subjectCode    = ($request->sb_code);
        $chapterOrder   = ($request->ch_order);
        $chapterEnglish = ($request->ch_name_english);
        $chapterTamil   = ($request->ch_name_tamil);
        $ChapterStatus  = ($request->ch_status);
        $ChapterPart    = ($request->chapter_part);
        $date_time      =  date("Y-m-d H:i:s");

        
        $chapterCheck   = Chapter::on($ob->db)->where('ch_order',$chapterOrder )->where('ct_code',$categoryCode)->where('ex_code',$examCode)->first();

        if(!empty($chapterCheck))
        {
           return redirect()->back()->with('alertdanger', 'Sorry already name Exsits...!');
        }
  
          $insertStatus = Chapter::on($ob->db)->insert([     
                        'ch_code'         => $chapterCode,
                        "ct_code"         => $categoryCode,
                        "ex_code"         => $examCode,
                        "sb_code"         => $subjectCode,
                        "ch_order"        => $chapterOrder,
                        "ch_name_english" => $chapterEnglish,
                        "ch_name_tamil"   => $chapterTamil ,
                        "ch_status"       => $ChapterStatus,
                        "chapter_part"    => $ChapterPart ,
                        "created_at"      => $date_time
                 ]);
        if($insertStatus){
  
                 return redirect()->back()->with('alert', 'Entry is added successfully..!');
             }
  
                 return redirect()->back()->with('alertdanger', 'Sorry something wrong...!');
    }
    public function update(Request $request,$id)
    {
         $ob = GetCommon::getUserDetails($request);
 
         $categoryCode   = ($request->ct_code);
         $examCode       = ($request->ex_code);
         $subjectCode    = ($request->sb_code);
         $chapterOrder   = ($request->ch_order);
         $chapterEnglish = ($request->ch_name_english);
         $chapterTamil   = ($request->ch_name_tamil);
         $ChapterStatus  = ($request->ch_status);
         $ChapterPart    = ($request->chapter_part);
         $date_time      =  date("Y-m-d H:i:s");
 
         
         $chapterCheck   = Chapter::on($ob->db)->where('ch_order',$chapterOrder )
                                ->where('ct_code',$categoryCode)->where('ex_code',$examCode)->where('id','!=', $id)->first();
 
         if(!empty($chapterCheck))
         {
            return redirect()->back()->with('alertdanger', 'Sorry already name Exsits...!');
         }
   
           $updateStatus = Chapter::on($ob->db)->where('id', $id)
                 ->update([     
                        
                         "ct_code"         => $categoryCode,
                         "ex_code"         => $examCode,
                         "sb_code"         => $subjectCode,
                         "ch_order"        => $chapterOrder,
                         "ch_name_english" => $chapterEnglish,
                         "ch_name_tamil"   => $chapterTamil ,
                         "ch_status"       => $ChapterStatus,
                         "chapter_part"    => $ChapterPart ,
                         "updated_at"      => $date_time
                  ]);
         if($updateStatus){
   
                  return redirect()->back()->with('alert', 'Entry is updated successfully..!');
              }
   
                  return redirect()->back()->with('alertdanger', 'Sorry something wrong...!');
 
    }
    
}