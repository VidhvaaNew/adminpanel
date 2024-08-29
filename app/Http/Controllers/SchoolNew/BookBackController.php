<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\SchoolV2\Exam;
use App\Models\SchoolV2\ExamCategory;
use App\Models\SchoolV2\Language;
use App\Models\SchoolV2\Subject;
use App\Models\SchoolV2\BookBackQuestion;

class BookBackController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchoolV2');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$exam     = new Exam($ob->db);
    	$category = new ExamCategory($ob->db);
    	$language = new Language($ob->db);
    	$subject  = new Subject($ob->db);

    	return view('newschool.bookback.view',  ['role' => $ob, 'exam' => $exam, 'category' => $category, 
                                                    'language' => $language, 'subject' => $subject, 'v' => '1', 'pageName' => 'BookBackQuestion']);
    }
}