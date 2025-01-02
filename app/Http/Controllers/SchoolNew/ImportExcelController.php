<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;

use App\Models\School\Exam\DemoDetail;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DataImport;
use App\Models\SchoolV2\PlanScheduleExam;
use Maatwebsite\Excel\Excel as ExcelType;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;

use DB;

class ImportExcelController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('validSchoolV2');
    }

    public function index(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
    	return view('newschool.details_view', ['role' => $ob, 'v' => '5', 'pageName' => 'Exam Details']);
    }

    public function uploadExcel(Request $request)
    {
        $ob = GetCommon::getUserDetails($request);
       
        $excelData = Excel::toArray(new DataImport, $request->file('file'));
        
        foreach($excelData as $data){
        foreach($data as $key => $value){
            if($value['date'] != null){
            
            $date = trim($value['date']);
            $formattedDate = $this->formatDate($date);
            // Example usage
            $time = trim($value['time']);
            $fromTime = $this->convertDecimalTimeToFormat($time);

            $toTime = Date("H:i:s", strtotime("2 hours", strtotime($fromTime))); // Add 30 minutes
           
            $subject = trim($value['english_subject']);
            $title = trim($value['english_title']);
            $subject1 = trim($value['tamil_subject']);
            $title1 = trim($value['tamil_title']);
            if($key != 0){
                 $count = $key + 1;
                 $examName = "TEST " .$key;
            }else{
                 $examName = "";
            }
            $insertData[] = [
                             'plan_code'  => trim($value['plancode']),
                             'exam_name'  => $examName,
                             'schedule_exam_code'    => "",
                             'ct_code' => trim($value['ctcode']),
                             'ex_code'    => trim($value['excode']),
                             'exam_date'  => $formattedDate,
                             'exam_time' => $fromTime,
                             'exam_end_time'  => '30',
                             'publish_date'     => $formattedDate,
                             'publish_time'      => $toTime,
                             'delay_exam_store_result'   => '1',
                             'retest_allow_status'   => '1',
                             'missed_message_alert_status'   => '1',
                             'missed_message_alert_message'   => 'You have missed or completed exam. Please wait for Revision',
                             'sub_title'   => '<p><strong><span style="font-size:13px"><span style="color:black"><span style="font-family:Calibri">'.$subject.'
                             </span>&nbsp;</span></span></strong></p><p><span style="font-size:13px"><span style="color:black"><span style="font-family:Calibri">'.$title = null ? $subject : $title.'</span>&nbsp;</span></span></p>',
                             'sub_title_tamil'   => '<p><strong><span style="font-size:13px"><span style="color:black"><span style="font-family:Calibri">'.$subject1.'
                             </span>&nbsp;</span></span></strong></p><p><span style="font-size:13px"><span style="color:black"><span style="font-family:Calibri">'.$title1 = null ? $subject1 : $title1.'</span>&nbsp;</span></span></p>',
                             'shuffle_question'   => '1',
                             'leader_board_action_name'   => 'VIEW RESULT - VIEW RANK',
                             'star_count'   => '5',
                             'question_count'   => trim($value['question_count']),
                             'exam_language'   => trim($value['language']),
                             'created_at'    => now(),
                             'updated_at'    => now()
                         
                         ];

        }

        }

        }

            // Insert in batches
            $batchSize = 100; // Adjust the batch size as needed
            for ($i = 0; $i < count($insertData); $i += $batchSize) {
            DB::connection('prod-asp-db')->table('plan_schedule_exams')->insert(array_slice($insertData, $i, $batchSize));
            // Optional: Add a small delay to reduce load
            usleep(500000); // 500ms delay
    }

    return redirect()->back()->with('Result', [ 'Status' => true, 'Message' => "Data Stored successfully.."]);
    }

    private function formatDate($date)
    {
        // Check if the date is in Excel date format
        if (is_numeric($date)) {
            return Date::excelToDateTimeObject($date)->format('Y-m-d'); // Format as needed
        }

        // Fallback to normal parsing if necessary
        return \Carbon\Carbon::parse($date)->format('Y-m-d'); // Adjust the format as needed
    }

    private function convertDecimalTimeToFormat($time)
{
    // Check if the date is in Excel date format
    if (is_numeric($time)) {
        return Date::excelToDateTimeObject($time)->format('H:i:s'); // Format as needed
    }

    // Fallback to normal parsing if necessary
    return \Carbon\Carbon::parse($time)->format('H:i:s'); // Adjust the format as needed
}


}