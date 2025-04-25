<?php

namespace App\Http\Controllers\SchoolNew;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\GetCommon;
use DB;

class MoveController extends Controller
{
	public function __construct()
    {
        $this->middleware('validSchoolV2');
    }

	public function index(Request $request)
    {
    	$ob = GetCommon::getUserDetails($request);

        $planCode = trim($request->plan_code);
        $db = "neet-sch-db";

    	$scheduleCodes = DB::connection($db)->table('plan_schedule_exams')->where('plan_code', $planCode)->orderby('exam_date', 'ASC')->get();
        $str = "<table border ='1' cellspacing ='0' cellpadding = '4'>";

        $i = 1;
        foreach($scheduleCodes as $code) {

            $str .= "<tr><td>" .($i++). "</td><td>" . $code->exam_name ."</td><td>" . $code->exam_date . "</td>";
            $str .= "<td>" . $code->sub_title . "</td></tr>";
        }

        echo $str;
    }

    public function getData(Request $request){

        $db = "neet-sch-db";

        $phpArray =  array(
    array("val0"=>"2025-06-30", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"யுகத்தின் இன்பம் 
பேச்சுமொழியும் 
கவிதைமொழியும் 
மொழி முதல் இறுதி எழுத்துகள் "),
    array("val0"=>"2025-07-01", "val1"=>"English", "val2"=>"", "val3"=>"Prose : 1. The Portrait of a Lady 
Vocabulary Items and Grammer 
1. Compound Words 
2. Prepering a Notice "),
    array("val0"=>"2025-07-02", "val1"=>"Economics", "val2"=>"", "val3"=>"1.Introduction to micro Economics "),
    array("val0"=>"2025-07-03", "val1"=>"Commerce", "val2"=>"", "val3"=>"1. Historical Background of commerce in the sub-continent (1.1 - 1.4) 2. Objectives of Business (2.1 - 2.4)"),
    array("val0"=>"2025-07-04", "val1"=>"Accountancy", "val2"=>"", "val3"=>"1. Introduction of Accounting "),
    array("val0"=>"2025-07-05", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Unit I - 1.Introduction to Computers "),
    array("val0"=>"2025-07-06", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-07-07", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"நன்னூல் பாயிரம்
ஏதிலிக் குருவிகள் 
இயற்கை வேளாண்மை 
ஆறாம் திணை 
"),
    array("val0"=>"2025-07-08", "val1"=>"English", "val2"=>"", "val3"=>"Poem: 1. Once Upon a Time 
Vocabulary Items and Grammer 
3. Prefixes and Suffixes 
4. Drafting a Speech 
5. Homophones and Confusables 
6. Writing a Message "),
    array("val0"=>"2025-07-09", "val1"=>"Economics", "val2"=>"", "val3"=>"2. Consumption Analysis"),
    array("val0"=>"2025-07-10", "val1"=>"Commerce", "val2"=>"", "val3"=>"3. Classification of Business Activities (3.1 - 3.3)       4. Sole Proprietorship (4.1 - 4.4)"),
    array("val0"=>"2025-07-11", "val1"=>"Accountancy", "val2"=>"", "val3"=>"2. Conceptual Framework of Accounting "),
    array("val0"=>"2025-07-12", "val1"=>"Computer Application", "val2"=>"", "val3"=>"2.Number systems"),
    array("val0"=>"2025-07-13", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-07-14", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"காவடிச் சிந்து
காவியம் 
மலைஇடப் பெயர்கள் 
புணர்ச்சி விதிகள் "),
    array("val0"=>"2025-07-15", "val1"=>"English", "val2"=>"", "val3"=>"Supplementary : 1. After Twenty years 
Vocabulary Items and Grammer 
7. Articles and Determiners 
8. Tenses "),
    array("val0"=>"2025-07-16", "val1"=>"Commerce", "val2"=>"", "val3"=>"5. Hindu Undivided Family and Partnership (5.1 - 5.8)"),
    array("val0"=>"2025-07-17", "val1"=>"Accountancy", "val2"=>"", "val3"=>"3. Books of Prime entry"),
    array("val0"=>"2025-07-18", "val1"=>"Computer Application", "val2"=>"", "val3"=>"3. Computer Organization"),
    array("val0"=>"2025-07-19", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-07-20", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"திருமலைமுருகன் பள்ளு 
குறுந்தொகை 
ஐங்குறுநூறு 
திருக்குறள் 
யானை டாக்டர்"),
    array("val0"=>"2025-07-21", "val1"=>"English", "val2"=>"", "val3"=>"Prose : 2. The Queen of Boxing 
Vocabulary Items and Grammer 
1. Abbrevations 
2. Note - Making "),
    array("val0"=>"2025-07-22", "val1"=>"Economics", "val2"=>"", "val3"=>"3. Production Analysis"),
    array("val0"=>"2025-07-23", "val1"=>"Commerce", "val2"=>"", "val3"=>"6. Joint stock company (6.1 - 6.5)                                 7. Cooperative organisation (7.1 - 7.5)"),
    array("val0"=>"2025-07-24", "val1"=>"Accountancy", "val2"=>"", "val3"=>"4.Ledger"),
    array("val0"=>"2025-07-25", "val1"=>"Computer Application", "val2"=>"", "val3"=>"4. Theoretical concepts of operating system "),
    array("val0"=>"2025-07-26", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-07-27", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"புறநானூறு 
பகுபத உறுப்புகள் 
வாடிவாசல்"),
    array("val0"=>"2025-07-28", "val1"=>"English", "val2"=>"", "val3"=>"Poem : 2 - Confessions of a Born Spectator
Vocabulary Items and Grammer
3. Forming Antonyms by adding 
4. Summarising Our Casurina Tree
5. Idioms Related by adding
6. Model Auxiliaries "),
    array("val0"=>"2025-07-29", "val1"=>"Economics", "val2"=>"", "val3"=>"4. Cost and Revenue Analysis "),
    array("val0"=>"2025-07-30", "val1"=>"Commerce", "val2"=>"", "val3"=>"8. Multi National Corporation (MNCS) (8.1 - 8.3)                   9. Government organization (9.1 - 9.6)"),
    array("val0"=>"2025-07-31", "val1"=>"Accountancy", "val2"=>"", "val3"=>"5.Trial Balance"),
    array("val0"=>"2025-08-01", "val1"=>"Computer Application", "val2"=>"", "val3"=>"5. Working with windows operating system "),
    array("val0"=>"2025-08-02", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-08-03", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"பிள்ளைக்கூடம் 
தமிழகக் கல்வி வரலாறு "),
    array("val0"=>"2025-08-04", "val1"=>"English", "val2"=>"", "val3"=>"Supplementary : 2. The Shot in Dark 
"),
    array("val0"=>"2025-08-05", "val1"=>"Economics", "val2"=>"", "val3"=>"5. Market structure and pricing"),
    array("val0"=>"2025-08-06", "val1"=>"Commerce", "val2"=>"", "val3"=>"10. Reserve Bank of India (10.1-10.8)"),
    array("val0"=>"2025-08-07", "val1"=>"Accountancy", "val2"=>"", "val3"=>"6. Subsidiary Books - I"),
    array("val0"=>"2025-08-08", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Unit II - 6. Part I - Introduction to word processor "),
    array("val0"=>"2025-08-09", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-08-10", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"நற்றிணை 
படைப்பாக்க உத்திகள்"),
    array("val0"=>"2025-08-11", "val1"=>"English", "val2"=>"", "val3"=>"Vocabulary Items and Grammer 
7. Prepositions and Prepositional Phases "),
    array("val0"=>"2025-08-12", "val1"=>"Economics", "val2"=>"", "val3"=>"6. Distribution Analysis"),
    array("val0"=>"2025-08-13", "val1"=>"Accountancy", "val2"=>"", "val3"=>"6. Subsidiary Books - II"),
    array("val0"=>"2025-08-14", "val1"=>"Computer Application", "val2"=>"", "val3"=>"6. Part II - Text and paragraph formatting ,                        Part III - Spell checking ,                                                      Part IV - Working with Tables ,                                           Part V - Printing"),
    array("val0"=>"2025-08-15", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-08-16", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"தொல்காப்பியம் 
இதழாளர் பாரதி "),
    array("val0"=>"2025-08-17", "val1"=>"English", "val2"=>"", "val3"=>"Prose: 3- Forgetting 
Vocabulary Items and Grammer 
1. Homonyms and Heteronyms"),
    array("val0"=>"2025-08-18", "val1"=>"Economics", "val2"=>"", "val3"=>"7. Indian Economy"),
    array("val0"=>"2025-08-19", "val1"=>"Commerce", "val2"=>"", "val3"=>"11. Types of Banks (11.1 - 11.2)                                    12. Functions & commercial Banks (12.1 - 12.5)       13. Warehousing (13.1 - 13.7)"),
    array("val0"=>"2025-08-20", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test "),
    array("val0"=>"2025-08-21", "val1"=>"Computer Application", "val2"=>"", "val3"=>"7.Working with open office calc "),
    array("val0"=>"2025-08-22", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-08-23", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2025-08-24", "val1"=>"English", "val2"=>"", "val3"=>"Poem : 3 - Lines Written In the Early Spring 
Vocabulary Items and Grammer
2. Report Writing 
3. Clipped Words 
4. Writing the Biography
5. Words ending with the Suffix 'ist'"),
    array("val0"=>"2025-08-25", "val1"=>"Economics", "val2"=>"", "val3"=>"Revision test "),
    array("val0"=>"2025-08-26", "val1"=>"Commerce", "val2"=>"", "val3"=>"14. Transportation (14.1 - 14.5)                    15.Insurance (15.1 - 15.4)"),
    array("val0"=>"2025-08-27", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test "),
    array("val0"=>"2025-08-28", "val1"=>"Computer Application", "val2"=>"", "val3"=>"8.Presentation Basics (Open office Impress)"),
    array("val0"=>"2025-08-29", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-08-30", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2025-08-31", "val1"=>"English", "val2"=>"", "val3"=>"Supplementary: 3 - The First Patient (Play) 
6. Note - Making "),
    array("val0"=>"2025-09-01", "val1"=>"Economics", "val2"=>"", "val3"=>"8. Indian Economy Before and After Independence"),
    array("val0"=>"2025-09-02", "val1"=>"Commerce", "val2"=>"", "val3"=>"16.Emerging service Business in India (16.1 - 16.5)"),
    array("val0"=>"2025-09-03", "val1"=>"Accountancy", "val2"=>"", "val3"=>"8.Bank Reconciliation Statement "),
    array("val0"=>"2025-09-04", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-09-05", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2025-09-06", "val1"=>"English", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-09-07", "val1"=>"Economics", "val2"=>"", "val3"=>"Revision test "),
    array("val0"=>"2025-09-08", "val1"=>"Commerce", "val2"=>"", "val3"=>"17. Social responsibility of business (17.1 - 17.4)               18. Business Ethics and Corporate Goverance (18.1 - 18.5)   19. Sources of Business Finance "),
    array("val0"=>"2025-09-09", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test "),
    array("val0"=>"2025-09-10", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Unit III - 9. Introduction to internet and E-mail                    10.HTML - Structural tags "),
    array("val0"=>"2025-09-11", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-09-12", "val1"=>"English", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-09-13", "val1"=>"Economics", "val2"=>"", "val3"=>"Revision test "),
    array("val0"=>"2025-09-14", "val1"=>"Commerce", "val2"=>"", "val3"=>"20.International Finance (20.1 - 20.6)"),
    array("val0"=>"2025-09-15", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test "),
    array("val0"=>"2025-09-16", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-09-17", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-09-18", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2025-09-19", "val1"=>"English", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-09-20", "val1"=>"Economics", "val2"=>"", "val3"=>"Revision test "),
    array("val0"=>"2025-09-21", "val1"=>"Commerce", "val2"=>"", "val3"=>"Revision test "),
    array("val0"=>"2025-09-22", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test "),
    array("val0"=>"2025-09-23", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-09-24", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-09-25", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2025-09-26", "val1"=>"English", "val2"=>"", "val3"=>"Prose 4 : Tight Corners 
Vocabulary Items and Grammer 
7. Idioms 
8. Phrasal Verbs "),
    array("val0"=>"2025-09-27", "val1"=>"Commerce", "val2"=>"", "val3"=>"21.Micro, Small and Medium Enterprises (MSMES) and Self Help Groups (SHGS) (21.1 - 21.5)                      22.Types of Trade (22.1 - 22.10)"),
    array("val0"=>"2025-09-28", "val1"=>"Accountancy", "val2"=>"", "val3"=>"9. Rectification of Errors "),
    array("val0"=>"2025-09-29", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Unit IV - 11.HTML - Formatting text, Creating tables, List and links "),
    array("val0"=>"2025-09-30", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-10-01", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"சீறாப்புராணம் 
ஆனந்தரங்கர் நாட்குறிப்பு "),
    array("val0"=>"2025-10-02", "val1"=>"English", "val2"=>"", "val3"=>"Poem : 4- Macavity - The Mystery Cat "),
    array("val0"=>"2025-10-03", "val1"=>"Economics", "val2"=>"", "val3"=>"9.Development Experiences in India"),
    array("val0"=>"2025-10-04", "val1"=>"Commerce", "val2"=>"", "val3"=>"23.Channels of Distribution (23.1 - 23.10)"),
    array("val0"=>"2025-10-05", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-10-06", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"அகநானூறு 
பா இயற்றப் பழகலாம் 
திருக்குறள் "),
    array("val0"=>"2025-10-07", "val1"=>"English", "val2"=>"", "val3"=>"Vocabulary Items and Grammer 
9. Pie Chart / Bar Chart 
10. Passivisation
11. Concord "),
    array("val0"=>"2025-10-08", "val1"=>"Economics", "val2"=>"", "val3"=>"10.Rural Economy"),
    array("val0"=>"2025-10-09", "val1"=>"Commerce", "val2"=>"", "val3"=>"24.Retailing (24.1 - 24.3) 25.International Business (25.1 - 25.8)"),
    array("val0"=>"2025-10-10", "val1"=>"Accountancy", "val2"=>"", "val3"=>"10.Depreciation Accounting "),
    array("val0"=>"2025-10-11", "val1"=>"Computer Application", "val2"=>"", "val3"=>"12.HTML - Adding Multimedia Elements and Forms"),
    array("val0"=>"2025-10-12", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-10-13", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"ஆத்மநாம் கவிதைகள் 
கலைச்சொல்லாக்கம் 
பிம்பம் "),
    array("val0"=>"2025-10-14", "val1"=>"English", "val2"=>"", "val3"=>"Supplementary: 4 - With The Photographer 
Vocabulary Items and Grammer
12. Dialogue Writing 
13. Conditional Clauses"),
    array("val0"=>"2025-10-15", "val1"=>"Economics", "val2"=>"", "val3"=>"Revision test "),
    array("val0"=>"2025-10-16", "val1"=>"Commerce", "val2"=>"", "val3"=>"Revision test "),
    array("val0"=>"2025-10-17", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test "),
    array("val0"=>"2025-10-18", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Revision test "),
    array("val0"=>"2025-10-19", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-10-20", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு "),
    array("val0"=>"2025-10-21", "val1"=>"English", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-10-22", "val1"=>"Economics", "val2"=>"", "val3"=>"Revision test "),
    array("val0"=>"2025-10-23", "val1"=>"Accountancy", "val2"=>"", "val3"=>"11.Capital and Revenue Transactions "),
    array("val0"=>"2025-10-24", "val1"=>"Computer Application", "val2"=>"", "val3"=>"13.CSS - Cascading style sheets (14.1 - 14.8)"),
    array("val0"=>"2025-10-25", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-10-26", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"காலத்தை வென்ற கலை 
இசைத்தமிழர் இருவர் "),
    array("val0"=>"2025-10-27", "val1"=>"English", "val2"=>"", "val3"=>"Prose: 5 - The Convocation Address 
Vocabulary Items and Grammer 
1. Completing the Mind Map
2. Writing an E.Mail "),
    array("val0"=>"2025-10-28", "val1"=>"Economics", "val2"=>"", "val3"=>"11.தமிழ் Nadu Economy"),
    array("val0"=>"2025-10-29", "val1"=>"Commerce", "val2"=>"", "val3"=>"26.Export and Import procedures (26.1 - 26.2)                                                            27.Facilitators of International Business "),
    array("val0"=>"2025-10-30", "val1"=>"Accountancy", "val2"=>"", "val3"=>"12. Final Accounts of Sole pro prietors - I"),
    array("val0"=>"2025-10-31", "val1"=>"Computer Application", "val2"=>"", "val3"=>"14. Introduction to Java Script (14.4 to 14.8)"),
    array("val0"=>"2025-11-01", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-11-02", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"குற்றாலக் குறவஞ்சி 
ஆக்கப்பெயர்கள் 
சிந்தனைப் பட்டிமன்றம் "),
    array("val0"=>"2025-11-03", "val1"=>"English", "val2"=>"", "val3"=>"Poem : 5 - Eerest is not the Only Peak 
Vocabulary Items and Grammer 
3. Words belonging to different semantic fields 
4. Letter Writing 
5. Words with Different Functions "),
    array("val0"=>"2025-11-04", "val1"=>"Economics", "val2"=>"", "val3"=>"12.Mathematical methods for Economics"),
    array("val0"=>"2025-11-05", "val1"=>"Commerce", "val2"=>"", "val3"=>"28. Balance of Trade and Balance of payments                                                  29.Elements of contract (29.1 - 29.3)"),
    array("val0"=>"2025-11-06", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-11-07", "val1"=>"Computer Application", "val2"=>"", "val3"=>"15. Control Structure in Java Script "),
    array("val0"=>"2025-11-08", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-11-09", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"திருச்சாழல் 
புரட்சிக்கவி 
காற்றில் கலந்த பேரோசை "),
    array("val0"=>"2025-11-10", "val1"=>"English", "val2"=>"", "val3"=>"Supplementary: 5 - The Singing Lesson Vocabulary Items and Grammer 
6. Direct and Indirect Speech "),
    array("val0"=>"2025-11-11", "val1"=>"Economics", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-11-12", "val1"=>"Commerce", "val2"=>"", "val3"=>"30.Performance of contract (30.1 - 30.3)"),
    array("val0"=>"2025-11-13", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-11-14", "val1"=>"Computer Application", "val2"=>"", "val3"=>"16. Java Script Functions                               17. Computer Ethics  ( 17.1 to 17.2)"),
    array("val0"=>"2025-11-15", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-11-16", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு "),
    array("val0"=>"2025-11-17", "val1"=>"English", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-11-18", "val1"=>"Economics", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-11-19", "val1"=>"Commerce", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-11-20", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-11-21", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-11-22", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-11-23", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"பதிற்றுப்பத்து 
தாகூரின் கடிதங்கள் "),
    array("val0"=>"2025-11-24", "val1"=>"English", "val2"=>"", "val3"=>"Prose : 6 The Accidental Tourist 
Vocabulary Items and Grammer 
1. Foreign Words and Pharases
2. Expanding the Proverb"),
    array("val0"=>"2025-11-25", "val1"=>"Economics", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-11-26", "val1"=>"Commerce", "val2"=>"", "val3"=>"31. Discharge and Breach of contract (31.1 - 31.2)"),
    array("val0"=>"2025-11-27", "val1"=>"Accountancy", "val2"=>"", "val3"=>"13.Final Accounts of sole puoprietors - II"),
    array("val0"=>"2025-11-28", "val1"=>"Computer Application", "val2"=>"", "val3"=>"17. Computer Ethics and Cyber security (17.3 to 17.4)"),
    array("val0"=>"2025-11-29", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-11-30", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"ஒவ்வொரு புல்லையும் 
தொலைந்து போனவர்கள் 
மெய்ப்புத் திருத்தக் குறியீடுகள் 
திருக்குறள் "),
    array("val0"=>"2025-12-01", "val1"=>"English", "val2"=>"", "val3"=>" Poem: 6 - The Hollow Crown
Vocabulary Items and Grammer 
3. Idioms
4. Writing a Curriculum Vitae  "),
    array("val0"=>"2025-12-02", "val1"=>"Economics", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-12-03", "val1"=>"Commerce", "val2"=>"", "val3"=>"32.Direct taxes ( 32.1 - 32.2)"),
    array("val0"=>"2025-12-04", "val1"=>"Accountancy", "val2"=>"", "val3"=>"14.Computerised Accounting"),
    array("val0"=>"2025-12-05", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-12-06", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-12-07", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு "),
    array("val0"=>"2025-12-08", "val1"=>"English", "val2"=>"", "val3"=>"Supplementary : 6- The Never Never Nest (Play)
Vocabulary Items and Grammer 
5. Transformation of Sentence 
6. Filling Forms "),
    array("val0"=>"2025-12-09", "val1"=>"Economics", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-12-10", "val1"=>"Commerce", "val2"=>"", "val3"=>"33. Indirect taxation (33.1 - 33.3)"),
    array("val0"=>"2025-12-11", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-12-12", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-12-13", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-12-14", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"மனோன்மணீயம் 
செவ்வி "),
    array("val0"=>"2025-12-15", "val1"=>"English", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-12-16", "val1"=>"Economics", "val2"=>"", "val3"=>"Christmas - Holiday"),
    array("val0"=>"2025-12-17", "val1"=>"Commerce", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-12-18", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-12-19", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-12-20", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-12-21", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு "),
    array("val0"=>"2025-12-22", "val1"=>"English", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-12-23", "val1"=>"Commerce", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-12-24", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-12-25", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-12-26", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2025-12-27", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு "),
    array("val0"=>"2025-12-28", "val1"=>"English", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-12-29", "val1"=>"Economics", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-12-30", "val1"=>"Commerce", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2025-12-31", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-01-01", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-01-02", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2026-01-03", "val1"=>"தமிழ் ", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு "),
    array("val0"=>"2026-01-04", "val1"=>"English", "val2"=>"", "val3"=>""),
    array("val0"=>"2026-01-05", "val1"=>"Economics", "val2"=>"", "val3"=>"Pongal Holiday"),
    array("val0"=>"2026-01-06", "val1"=>"Commerce", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-01-07", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-01-08", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-01-09", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2026-01-10", "val1"=>"தமிழ்", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு "),
    array("val0"=>"2026-01-11", "val1"=>"English", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-01-12", "val1"=>"Economics", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-01-13", "val1"=>"Commerce", "val2"=>"", "val3"=>""),
    array("val0"=>"2026-01-14", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-01-15", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-01-16", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2026-01-17", "val1"=>"தமிழ் ", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு "),
    array("val0"=>"2026-01-18", "val1"=>"English", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-01-19", "val1"=>"Economics", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-01-20", "val1"=>"Commerce", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-01-21", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-01-22", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-01-23", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2026-01-24", "val1"=>"தமிழ் ", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு "),
    array("val0"=>"2026-01-25", "val1"=>"English", "val2"=>"", "val3"=>"Revision test "),
    array("val0"=>"2026-01-26", "val1"=>"Economics", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-01-27", "val1"=>"Commerce", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-01-28", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-01-29", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-01-30", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2026-01-31", "val1"=>"தமிழ் ", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு "),
    array("val0"=>"2026-02-01", "val1"=>"English", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-02-02", "val1"=>"Economics", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-02-03", "val1"=>"Commerce", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-02-04", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-02-05", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-02-06", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2026-02-07", "val1"=>"தமிழ் ", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு "),
    array("val0"=>"2026-02-08", "val1"=>"English", "val2"=>"", "val3"=>"Revision test "),
    array("val0"=>"2026-02-09", "val1"=>"Economics", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-02-10", "val1"=>"Commerce", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-02-11", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-02-12", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-02-13", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2026-02-14", "val1"=>"தமிழ் ", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு "),
    array("val0"=>"2026-02-15", "val1"=>"English", "val2"=>"", "val3"=>"Revision test "),
    array("val0"=>"2026-02-16", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2026-02-17", "val1"=>"தமிழ் ", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு "),
    array("val0"=>"2026-02-18", "val1"=>"English", "val2"=>"", "val3"=>"Revision test "),
    array("val0"=>"2026-02-19", "val1"=>"Economics", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-02-20", "val1"=>"Commerce", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-02-21", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-02-22", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-02-23", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam "),
    array("val0"=>"2026-02-24", "val1"=>"தமிழ் ", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு "),
    array("val0"=>"2026-02-25", "val1"=>"English", "val2"=>"", "val3"=>"Revision test "),
    array("val0"=>"2026-02-26", "val1"=>"Economics", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-02-27", "val1"=>"Commerce", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-02-28", "val1"=>"Accountancy", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-03-01", "val1"=>"Computer Application", "val2"=>"", "val3"=>"Revision test"),
    array("val0"=>"2026-03-02", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam")
);

        $planCode = "PLSBE2501104";
        $ctCode   = "EXCT02E";
        $exCode   = "SBE11";
        $examTime = "21:00:00";
        $exEndTime = "15";
        $pubTime = "22:00:00";
        $allStatus = "1";
        $alertMes  = "You have missed or completed exam. Please wait for Revision";
        $shufQues  = "1";
        $leadName  = "VIEW RESULT - VIEW RANK";
        $startCnt  = "5";
        $quesCnt   = "50";
        $exLang    = "LN01-LN02";
        $dateTime  = date('Y-m-d H:i:s');

        $str = "<table border ='1' cellspacing ='0' cellpadding = '4'>";

        $i = 1;
        $irData = array();
        foreach($phpArray as $code) {

            $title  = trim($code['val1']);

            $exLang = "LN01-LN02";
            if($title == "தமிழ்"){
                $exLang = "LN01-LN01";
            }
            else if($title == "English"){
                $exLang = "LN02-LN02";
            }

            $quesCnt   = "50";
            $exEndTime = "15";
            $subTitle = "<b>" .$title ."</b><br>" .$code['val3'];
            $examTime = "21:00:00";
            if(trim($code['val3']) == "Live Online Exam"){
                $title = "Live Online Exam";
                $quesCnt = "100";
                $exEndTime = "35";
                $subTitle = "<b>" .$title ."</b>";
                $examTime = "12:00:00";
            }

            $examName = "TEST ".$i;
            $examDate = date('Y-m-d', strtotime(trim($code['val0'])));

            

           $str .= "<tr>";
            $str .= "<td>" . $planCode ."</td>";
            $str .= "<td>" . $examName ."</td>";
            $str .= "<td>" . $ctCode ."</td>";
            $str .= "<td>" . $exCode ."</td>";
            $str .= "<td>" . $examDate ."</td>";
            $str .= "<td>" . $examTime ."</td>";
            $str .= "<td>" . $examDate ."</td>";
            $str .= "<td>" . $pubTime ."</td>";
            $str .= "<td>" . $allStatus ."</td>";
            $str .= "<td>" . $allStatus ."</td>";
            $str .= "<td>" . $allStatus ."</td>";
            $str .= "<td>" . $alertMes ."</td>";
            $str .= "<td>" . $subTitle ."</td>";
            $str .= "<td>" . $subTitle ."</td>";
            $str .= "<td>" . $shufQues ."</td>";
            $str .= "<td>" . $leadName ."</td>";
            $str .= "<td>" . $startCnt ."</td>";
            $str .= "<td>" . $quesCnt ."</td>";
            $str .= "<td>" . $exLang ."</td>";
            $str .= "<td>" . $dateTime ."</td>";
            $str .= "<td>" . $dateTime ."</td>";
            $str .= "</tr>";


                array_push($irData, ['plan_code' => $planCode,      'exam_name' => $examName,   'schedule_exam_code' => '',     'ct_code' => $ctCode,    'ex_code' => $exCode,
                                    'exam_date' => $examDate,       'exam_time' => $examTime,   'exam_end_time' => $exEndTime,  'publish_date' => $examDate, 'publish_time' => $pubTime,
                                    'delay_exam_store_result' => $allStatus,    'retest_allow_status'=> $allStatus,     'missed_message_alert_status' => $allStatus,
                                    'missed_message_alert_message' => $alertMes, 'sub_title' => $subTitle, 'sub_title_tamil' => $subTitle, 'shuffle_question' => $shufQues,
                                    'leader_board_action_name' => $leadName, 'star_count' => $startCnt, 'question_count' => $quesCnt, 'exam_language' => $exLang,
                                    'created_at' => $dateTime, 'updated_at' => $dateTime
                 ]);

            $i++;
        }

        //echo $str;

        $irStatus = DB::connection($db)->table('plan_schedule_exams')->insert($irData);

        echo "Insert Status :".$irStatus;

    }

}