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
}