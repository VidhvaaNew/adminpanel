<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\Language;
use App\Models\Aspirant\Staging\Subject;
use App\Models\Aspirant\Staging\BookBackQuestion;

class BookBackController extends Controller
{
	public function __construct()
    {
        $this->middleware('validAspirant');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

    	$exam     = new Exam($ob->db);
    	$category = new ExamCategory($ob->db);
    	$language = new Language($ob->db);
    	$subject  = new Subject($ob->db);

    	return view('aspirant.bookback.view',  ['role' => $ob, 'exam' => $exam, 'category' => $category, 
                                                    'language' => $language, 'subject' => $subject, 'v' => '1', 'pageName' => 'BookBackQuestion']);
    }
}