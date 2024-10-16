<?php
namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use App\Models\Aspirant\Staging\Subject;
use Illuminate\Support\Facades\Session;

class SubjectController extends Controller
{
    public function __construct()
    {
           $this->middleware('validAspirant');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $subjects      = new Subject($ob->db);
        $subjectDetail = $subjects->get();
        return view('aspirant.subjects.index',  ['role' => $ob, 'output' => '', 'v' => '19', 'pageName' => 'Subjects', 'categories' =>  $subjectDetail ]);
    }

    public function add(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.subjects.add',  ['role' => $ob, 'output' => '', 'v' => '19', 'pageName' => 'Subjects' ]);
    }

    public function store(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        $subjectCode        = 'SUB'. rand(15,35);
        $subjectName        = ($request->sb_name);
        $subjectnameTamil   = ($request->sb_name_tamil);
        $subjectnameG2      = ($request->sb_name_g2);
        $subjectnameG2tamil = ($request->sb_name_g2_tamil);
        $subjectnameG1      = ($request->sb_name_g1);
        $subjectnameG1tamil = ($request->sb_name_g1_tamil);
        $subjectType        = ($request->sb_type);
        $subjectOrder       = ($request->sb_order);
        $subjectStatus      = ($request->sb_status);
        $date_time          =  date("Y-m-d H:i:s");

        $subjects      = new Subject($ob->db);
        $subjectCheck  = $subjects->where('sb_order',$subjectOrder )->where('sb_name',$subjectName)->first();

        if(!empty($subjectCheck)) {
            return redirect()->back()->with('alertdanger', 'Sorry already name Exsits...!');
        }

        $insertStatus = $subjects->insert([     
                      'sb_code'          => $subjectCode,
                      "sb_name"          => $subjectName,
                      "sb_name_tamil"    => $subjectnameTamil,
                      "sb_name_g2"       => $subjectnameG2,
                      "sb_name_g2_tamil" => $subjectnameG2tamil,
                      "sb_name_g1"       => $subjectnameG1,
                      "sb_name_g1_tamil" => $subjectnameG1tamil,
                      "sb_type"          => $subjectType,
                      "sb_order"         => $subjectOrder,
                      "sb_status"        => $subjectStatus,
                      "created_at"       => $date_time,
                      "updated_at"       => $date_time
               ]);
        
        if($insertStatus){
               return redirect()->back()->with('alert', 'Entry is added successfully..!');
        }

        return redirect()->back()->with('alertdanger', 'Sorry something wrong...!');
    }
    public function edit(Request $request,$id)
    {
        $ob = GetCommon::getUserDetails($request);

        $subjects      = new Subject($ob->db);
        $subjectDetail = $subjects->where('id','=', $id)->get();

        return view('aspirant.subjects.edit',  ['role' => $ob, 'output' => '', 'v' => '19', 'pageName' => 'Subjects', 'categories' =>  $subjectDetail]);
    }

    public function update(Request $request,$id)
    {
        $ob = GetCommon::getUserDetails($request);

        $subjectName        = ($request->sb_name);
        $subjectnameTamil   = ($request->sb_name_tamil);
        $subjectnameG2      = ($request->sb_name_g2);
        $subjectnameG2tamil = ($request->sb_name_g2_tamil);
        $subjectnameG1      = ($request->sb_name_g1);
        $subjectnameG1tamil = ($request->sb_name_g1_tamil);
        $subjectType        = ($request->sb_type);
        $subjectOrder       = ($request->sb_order);
        $subjectStatus      = ($request->sb_status);
        $date_time          =  date("Y-m-d H:i:s");

        $subjects      = new Subject($ob->db);
        $subjectCheck  = $subjects->where('sb_order',$subjectOrder )->where('sb_name',$subjectName)->where('id','!=', $id)->first();

        if(!empty($subjectCheck)) {
         return redirect()->back()->with('alertdanger', 'Sorry already name Exsits...!');
        }

        $updateStatus = $subjects->where('id', $id)
                                  ->update([     
                                          "sb_name"          => $subjectName,
                                          "sb_name_tamil"    => $subjectnameTamil,
                                          "sb_name_g2"       => $subjectnameG2,
                                          "sb_name_g2_tamil" => $subjectnameG2tamil,
                                          "sb_name_g1"       => $subjectnameG1,
                                          "sb_name_g1_tamil" => $subjectnameG1tamil,
                                          "sb_type"          => $subjectType,
                                          "sb_order"         => $subjectOrder,
                                          "sb_status"        => $subjectStatus,
                                          "updated_at"       => $date_time
                                   ]);

        if($updateStatus){
               return redirect()->back()->with('alert', 'Entry is updates successfully..!');
        }

        return redirect()->back()->with('alertdanger', 'Sorry something wrong...!');
    }

}