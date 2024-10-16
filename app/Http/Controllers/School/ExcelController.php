<?php

namespace App\Http\Controllers\School;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Libraries\GetCommon;

use App\Models\School\Exam\DemoDetail;
use App\Models\School\BoardDetail;
use App\Models\School\StandardDetail;
use App\Models\School\GroupDetail;
use App\Models\School\SubjectDetail;
use App\Models\School\LanguageDetail;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DataImport;
use Maatwebsite\Excel\Excel as ExcelType;

use DB;

class ExcelController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('validSchool');
    }

    public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);
    	
    	return view('school.excel.view_one',  ['role' => $ob, 'output' => '', 'v' => '10', 'pageName' => 'Excel File Upload']);
    }

    public function getData(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);

        // check there are no errors
        if($_FILES['excel_csv']['error'] != 0){
            return "Excel Error...";
        }

        $name = $_FILES['excel_csv']['name'];
        $ext  = $_FILES["excel_csv"]["type"];

        if($ext != 'text/csv'){
            return "File is not in CSV Format...";
        }

        echo "Extension =".$ext;

        $csv  = array();
        $type = $_FILES['excel_csv']['type'];
        $tmpName = $_FILES['excel_csv']['tmp_name'];

        if(($handle = fopen($tmpName, 'r')) !== FALSE) 
        {
            // necessary if a large csv file
            set_time_limit(0);

            $row = 0;

            while(($data = fgetcsv($handle, 1000, ',')) !== FALSE) 
            {
                // number of fields in the csv
                $col_count = count($data);

                // get the values from the csv

                array_push($csv, ['date' => date("Y-m-d", strtotime($data[0])), 'title' => $data[1], 'week' => $data[2], 'subTitle' => $data[3]]);

                // inc the row
                $row++;
            }

            fclose($handle);
        }
        
        return view('school.excel.view_two',  ['role' => $ob, 'output' => '', 'v' => '10', 'pageName' => 'Excel File Upload', 'data' => $csv]);
    }


    public function importExcel(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
    	return view('aspirant.schedule.details_view', ['role' => $ob, 'v' => '5', 'pageName' => 'Exam Details']);
    }

    public function uploadExcel(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
        $data = Excel::toArray(new DataImport, $request->file('file'));

        foreach($data[0] as $value){
            
        $daily = new DemoDetail($ob->db);
        $data = DB::connection($ob->db)->table('plan_schedule_exams')->first();
        dd($data);
        $insertStatus = $daily->insert(['demo_code'     => $dailyCode,
                                        'demo_date'     => $demoDate,
                                        'board_code'    => $boardCode,
                                        'standard_code' => $standardCode,
                                        'group_code'    => $groupCode,
                                        'subject_code'  => $subjectCode,
                                        'language_code' => $languageCode,
                                        'exam_pattern'  => $examPattern,
                                        'exam_name'     => $examName,
                                        'set_name'      => $setName,
                                        'demo_status'   => '1',
                                        'created_at'    => now(),
                                        'updated_at'    => now()]);

        }

    	return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Data Stored successfully.."]);
    }
}