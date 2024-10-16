<?php

namespace App\Http\Controllers\Aspirant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\Aspirant\Staging\Exam;
use App\Models\Aspirant\Staging\Language;
use App\Models\Aspirant\Staging\ExamCategory;
use App\Models\Aspirant\Staging\PlanDetail;
use App\Models\Aspirant\Staging\PlanExamDetail;
use App\Models\Aspirant\Staging\PlanAdDetail;

use DB;
use Session;
use Log;
class PdfViewController extends Controller
{
	public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        return view('aspirant.pdf.view',  ['role' => $ob, 'v' => '5', 'pageName' => 'Pdf View']);      
    }
}
