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

        $phpArray = array(
    array("val0"=>"2025-06-30", "val1"=>"Tamil", "val2"=>"", "val3"=>"இளந்தமிழே 
தமிழ்மொழியின் நடை அழகியல் 
தமிழாய் எழுதுவோம் 
"),
    array("val0"=>"2025-07-01", "val1"=>"English", "val2"=>"", "val3"=>"Unit 1: Prose: Two Gentlemen of Verona "),
    array("val0"=>"2025-07-02", "val1"=>"Physics", "val2"=>"", "val3"=>"Unit 1: Electrostatics - 1.6  Gauss Law and It's Applications."),
    array("val0"=>"2025-07-03", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Unit 1: Metallurgy"),
    array("val0"=>"2025-07-04", "val1"=>"Mathematics ", "val2"=>"", "val3"=>"Chapter - I 
Applications of Matrices and Determinants (1.1 to 1.2)"),
    array("val0"=>"2025-07-05", "val1"=>"Biology", "val2"=>"", "val3"=>"Bio - Botany: Chapter:1 - Sexual and Asexual Reproduction in plants [1.1 - 1.3]
Bio - Zoology: Chapter:1 - Reproduction in organisms"),
    array("val0"=>"2025-07-06", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-07-07", "val1"=>"Tamil", "val2"=>"", "val3"=>" தன்னேர் இல்லாத தமிழ் 
பிறகொரு நாள் கோடை 
பெருமழைக்காலம் 
தம்பி நெல்லையப்பருக்கு  
"),
    array("val0"=>"2025-07-08", "val1"=>"English", "val2"=>"", "val3"=>"Poem: The Castle "),
    array("val0"=>"2025-07-09", "val1"=>"Physics", "val2"=>"", "val3"=>"Unit 1: Electrostatics - 1.7 Electrostatics of Conductors and Dielectrics - 1.9 Distribution of charges in a conductor and Action at point. 
Unit 2: Current Electricity - 2.3 Energy and Power in Electrical Circuits "),
    array("val0"=>"2025-07-10", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Unit 2: P-Block Elements - I "),
    array("val0"=>"2025-07-11", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Chapter - 1 
Applications of Matrices and Determinants (1.3 - 1.4)"),
    array("val0"=>"2025-07-12", "val1"=>"Biology", "val2"=>"", "val3"=>"Bio - Botany: Chapter: 1 - Sexual and Asexual Reproduction in plants [1.4 - 1.6]
Bio - Zoology: Chapter: 2 - Human Reproduction "),
    array("val0"=>"2025-07-13", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-07-14", "val1"=>"English", "val2"=>"", "val3"=>"Supplementary : God Sees the Truth But Waits"),
    array("val0"=>"2025-07-15", "val1"=>"Physics", "val2"=>"", "val3"=>"2.4 Electric Cells and Batteries - 2.7 Thermoelectric Effect "),
    array("val0"=>"2025-07-16", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Unit 6: Solid State"),
    array("val0"=>"2025-07-17", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Chapter - 1 
Applications of Matrices and Determinants (1.5)"),
    array("val0"=>"2025-07-18", "val1"=>"Biology", "val2"=>"", "val3"=>"Bio - Botany: Chapter: 1 - Sexual and Asexual Reproduction in plants [1.7 - 1.9]
Bio - Zoology: Chapter: 3 -  Reproduction Health"),
    array("val0"=>"2025-07-19", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-07-20", "val1"=>"Tamil", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2025-07-21", "val1"=>"English", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-07-22", "val1"=>"Physics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-07-23", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-07-24", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-07-25", "val1"=>"Biology", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-07-26", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-07-27", "val1"=>"Tamil", "val2"=>"", "val3"=>"விருந்தினர் இல்லம் 
நால்வகைப் பொருத்தங்கள் 
திருக்குறள் 
முதல்கல்"),
    array("val0"=>"2025-07-28", "val1"=>"English", "val2"=>"", "val3"=>"Unit 2: Prose : A Nice Cup of Tea "),
    array("val0"=>"2025-07-29", "val1"=>"Physics", "val2"=>"", "val3"=>"Unit 3: Magnetism and Magnetic Effects of Electric Current - 3.8 Biot - Savart Law"),
    array("val0"=>"2025-07-30", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Unit 3: p Block Elements -II"),
    array("val0"=>"2025-07-31", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Chapter -2 
Complex Numbers "),
    array("val0"=>"2025-08-01", "val1"=>"Biology", "val2"=>"", "val3"=>"Bio - Botany: Chapter 2 - Classical Genetics [2.1 - 2.3]
Bios - Zoology: Chapter: 4 - Principles of Inheritance and Variation [4.1 - 4.5]"),
    array("val0"=>"2025-08-02", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-08-03", "val1"=>"Tamil", "val2"=>"", "val3"=>"கம்பராமாயணம்   
பாதுகாப்பாய் ஒரு பயணம்  
"),
    array("val0"=>"2025-08-04", "val1"=>"English", "val2"=>"", "val3"=>"Poem : Our Casurina Tree"),
    array("val0"=>"2025-08-05", "val1"=>"Physics", "val2"=>"", "val3"=>"3.9 Ampere's Circuital Law - 3.11 Torque on a Current Loop 
Unit 4 : Electro Magnetic Induction and Alternating Current - 4.3 Self Induction"),
    array("val0"=>"2025-08-06", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Unit 7: Chemical Kinetics"),
    array("val0"=>"2025-08-07", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Chpater 3: Theory of Equations "),
    array("val0"=>"2025-08-08", "val1"=>"Biology", "val2"=>"", "val3"=>"Bio - Botany: Chapter 2 - Classical Genetics [2.4 - 2.5]
Bios - Zoology: Chapter: 4 - Principles of Inheritance and Variation [4.6 - 4.11]"),
    array("val0"=>"2025-08-09", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-08-10", "val1"=>"Tamil", "val2"=>"", "val3"=>"தமிழர் குடும்ப முறை 
உரிமைத்தாகம்  "),
    array("val0"=>"2025-08-11", "val1"=>"English", "val2"=>"", "val3"=>"Supplementary : Life of Pi"),
    array("val0"=>"2025-08-12", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Unit 11: Hydroxy Compounds and Ethers "),
    array("val0"=>"2025-08-13", "val1"=>"Mathematics ", "val2"=>"", "val3"=>"Chapter - 4 
Inverse Trigonometric Functions (4.1 to 4.5)"),
    array("val0"=>"2025-08-14", "val1"=>"Biology", "val2"=>"", "val3"=>"Bio - Botany: Chapter 2 - Classical Genetics [2.6 - 2.7]
Bio - Zoology: Chapter: 5 - Molecular Genetics"),
    array("val0"=>"2025-08-15", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-08-16", "val1"=>"Tamil", "val2"=>"", "val3"=>"இதில் வெற்றி பெற 
பொருள் மயக்கம் "),
    array("val0"=>"2025-08-17", "val1"=>"English", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-08-18", "val1"=>"Physics", "val2"=>"", "val3"=>"4.4 Methods of producing Induced EMF - 4.9 Osicillation in LC Circuit "),
    array("val0"=>"2025-08-19", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-08-20", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-08-21", "val1"=>"Biology", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-08-22", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-08-23", "val1"=>"Tamil", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2025-08-24", "val1"=>"English", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-08-25", "val1"=>"Physics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-08-26", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Unit 4: Transition and Inner Transition Elements "),
    array("val0"=>"2025-08-27", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Chapter - 4 
Inverse Trigonometric Functions (4.5 to 4.10)"),
    array("val0"=>"2025-08-28", "val1"=>"Biology", "val2"=>"", "val3"=>"Bio - Botany: Chapter 3 - Chromosomal Basis of Inheritance [3.1 - 3.5]
Bio-Zoology: Chapter: 4 - Evolution [6.1 - 6.5]"),
    array("val0"=>"2025-08-29", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-08-30", "val1"=>"Tamil", "val2"=>"", "val3"=>"இடையீடு  
பண்டைய காலத்துப் பள்ளிக்கூடங்கள்  
பா இயற்றப் பழகலாம் "),
    array("val0"=>"2025-08-31", "val1"=>"English", "val2"=>"", "val3"=>"Prose: In Celebration of Being Alive "),
    array("val0"=>"2025-09-01", "val1"=>"Physics", "val2"=>"", "val3"=>"5. Electromagnetic Waves "),
    array("val0"=>"2025-09-02", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Unit 8 : Ionic Equilibrium "),
    array("val0"=>"2025-09-03", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Chapter - 5
Two Dimentional Analytical Geometry - II (5.1 - 5.4)"),
    array("val0"=>"2025-09-04", "val1"=>"Biology", "val2"=>"", "val3"=>"Bio - Botany: Chapter 3 - Chromosomal Basis of Inheritance [3.6 - 3.7]
Bio - Zoology: Chapter: 6 - Evolution [6.6 - 6.11]"),
    array("val0"=>"2025-09-05", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-09-06", "val1"=>"Tamil", "val2"=>"", "val3"=>"புறநானூறு 
தெய்வமணிமாலை 
மதராசப்பட்டினம்  "),
    array("val0"=>"2025-09-07", "val1"=>"English", "val2"=>"", "val3"=>"Poem : All the world's a stage"),
    array("val0"=>"2025-09-08", "val1"=>"Physics", "val2"=>"", "val3"=>"Unit 6: Ray Optics - 6.3 Speed of light "),
    array("val0"=>"2025-09-09", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Chapter - 5
Two Dimentional Analytical Geometry - II (5.5 - 5.7)"),
    array("val0"=>"2025-09-10", "val1"=>"Biology", "val2"=>"", "val3"=>"Bio - Botany: Chapter 4 - Principes and processes of Biotechnology [4.1 - 4.4]
Bio - Zoology: Chapter: 7 - Human Health and Diseases"),
    array("val0"=>"2025-09-11", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-09-12", "val1"=>"Tamil", "val2"=>"", "val3"=>"தேவாரம் 
அகநானூறு 
படிமம் 
தலைக்குளம் "),
    array("val0"=>"2025-09-13", "val1"=>"English", "val2"=>"", "val3"=>"Supplementary: The Hour of Truth (Play)"),
    array("val0"=>"2025-09-14", "val1"=>"Physics", "val2"=>"", "val3"=>"6.4 Refraction - 6.7 Prism"),
    array("val0"=>"2025-09-15", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Unit 12 : Carbonyl Compounds and Carboxylic Acids "),
    array("val0"=>"2025-09-16", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Chapter - 6 
Applications of Vector Algebra (6.1 - 6.3)"),
    array("val0"=>"2025-09-17", "val1"=>"Biology", "val2"=>"", "val3"=>"Bio - Botany: Chapter 4 - Principes and processes of Biotechnology [4.5 - 4.8]
Bio - Zoology: Chapter: 8 - Microbes"),
    array("val0"=>"2025-09-18", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-09-19", "val1"=>"English", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-09-20", "val1"=>"Physics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-09-21", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-09-22", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-09-23", "val1"=>"Biology", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-09-24", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-09-25", "val1"=>"Tamil", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2025-09-26", "val1"=>"English", "val2"=>"", "val3"=>"Prose: The Summit"),
    array("val0"=>"2025-09-27", "val1"=>"Physics", "val2"=>"", "val3"=>"7. Wave Optics - 7.4 Diffraction"),
    array("val0"=>"2025-09-28", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-09-29", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Chapter - 6 
Applications of Vector Algebra (6.4 - 6.6)"),
    array("val0"=>"2025-09-30", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-10-01", "val1"=>"Tamil", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2025-10-02", "val1"=>"English", "val2"=>"", "val3"=>"Poem: Ulysses"),
    array("val0"=>"2025-10-03", "val1"=>"Physics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-10-04", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-10-05", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Chapter - 6 
Applications of Vector Algebra (6.7 - 6.10)"),
    array("val0"=>"2025-10-06", "val1"=>"Biology", "val2"=>"", "val3"=>"Bio - Botany: Chapter 5 - Plant Tissue Culture"),
    array("val0"=>"2025-10-07", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-10-08", "val1"=>"English", "val2"=>"", "val3"=>"Supplementary : The Midnight Visitor"),
    array("val0"=>"2025-10-09", "val1"=>"Physics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-10-10", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-10-11", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-10-12", "val1"=>"Biology", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-10-13", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-10-14", "val1"=>"Tamil", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2025-10-15", "val1"=>"English", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-10-16", "val1"=>"Physics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-10-17", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-10-18", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-10-19", "val1"=>"Biology", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-10-20", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-10-21", "val1"=>"Tamil", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2025-10-22", "val1"=>"English", "val2"=>"", "val3"=>"Prose: The Chair "),
    array("val0"=>"2025-10-23", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Unit 5 : Coordination Chemistry "),
    array("val0"=>"2025-10-24", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Chapter - 7 
Applications of Differential Calculus (7.1 to 7.5)"),
    array("val0"=>"2025-10-25", "val1"=>"Biology", "val2"=>"", "val3"=>"Bio - Botany: Chapter 6 - Principes of Ecology 
Bios - Zoology: Chapter: 9 - Application of Biotechnology"),
    array("val0"=>"2025-10-26", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-10-27", "val1"=>"Tamil", "val2"=>"", "val3"=>"கவிதைகள் 
திரைமொழி  "),
    array("val0"=>"2025-10-28", "val1"=>"English", "val2"=>"", "val3"=>"Poem : A Father to his Son "),
    array("val0"=>"2025-10-29", "val1"=>"Physics", "val2"=>"", "val3"=>"7.5 Polarisation - 7.6 Optical instrument 
Unit 8 - Dual Nature of Radiation and Matter"),
    array("val0"=>"2025-10-30", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Unit 9 : Electro Chemistry  "),
    array("val0"=>"2025-10-31", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-11-01", "val1"=>"Tamil", "val2"=>"", "val3"=>"சிலப்பதிகாரம் 
நடிகர்திலகம் "),
    array("val0"=>"2025-11-02", "val1"=>"English", "val2"=>"", "val3"=>"Supplementary : All Summer in a Day "),
    array("val0"=>"2025-11-03", "val1"=>"Physics", "val2"=>"", "val3"=>"9. Atomic and Nuclear Physics - 9.4 Nuclei"),
    array("val0"=>"2025-11-04", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Unit 13 : Organic Nitrogen Compounds "),
    array("val0"=>"2025-11-05", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Chapter - 7 
Applications of Differential Calculus (7.6 to 7.10)
Chapter - 8 
Differentials and Partial Dereivatives (8.1 to 8.2)"),
    array("val0"=>"2025-11-06", "val1"=>"Biology", "val2"=>"", "val3"=>"Bio - Botany: Chapter 7 - Ecosystem
Bio - Zoology: Chapter: 10 - Organisms and Populations"),
    array("val0"=>"2025-11-07", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-11-08", "val1"=>"Tamil", "val2"=>"", "val3"=>"மெய்ப்பாட்டியல் 
காப்பிய இலக்கணம்  
திருக்குறள் "),
    array("val0"=>"2025-11-09", "val1"=>"English", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-11-10", "val1"=>"Physics", "val2"=>"", "val3"=>"9.5 Nucler Force - 9.8 Nuclear fusion "),
    array("val0"=>"2025-11-11", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-11-12", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-11-13", "val1"=>"Biology", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-11-14", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-11-15", "val1"=>"Tamil", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2025-11-16", "val1"=>"English", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-11-17", "val1"=>"Physics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-11-18", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Chapter - 8
Differentials and Partial Dereivatives (8.3 to 8.6)
Chapter - 9 
Applications of Integration (9.1 to 9.4)"),
    array("val0"=>"2025-11-19", "val1"=>"Biology", "val2"=>"", "val3"=>"Bio - Botany: Chapter 8 - Environmetal Issues
Bio - Zoology: Chapter: 12 - Environmetal Issues"),
    array("val0"=>"2025-11-20", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-11-21", "val1"=>"Tamil", "val2"=>"", "val3"=>"அதிசயமலர் 
இலக்கியத்தில் மேலாண்மை "),
    array("val0"=>"2025-11-22", "val1"=>"English", "val2"=>"", "val3"=>"Prose: On the Rule of the Road"),
    array("val0"=>"2025-11-23", "val1"=>"Physics", "val2"=>"", "val3"=>"Unit 10 : Electronics and Communication - 10.3 Diodes "),
    array("val0"=>"2025-11-24", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Unit 10 : Surface Chemistry "),
    array("val0"=>"2025-11-25", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Chapter - 9 
Applications of Integration (9.5 to 9.9)"),
    array("val0"=>"2025-11-26", "val1"=>"Biology", "val2"=>"", "val3"=>"Bio - Botany: Chapter 9 - Plant Breeding [9.1 - 9.3]
Bio - Zoology: Chapter: 11 - Biodiversity and conservation [11.1 - 11.3]"),
    array("val0"=>"2025-11-27", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-11-28", "val1"=>"Tamil", "val2"=>"", "val3"=>"தேயிலைத் தோட்டப் பாட்டு 
தொன்மம் 
சங்ககாலக் கல்வெட்டுகளும் என் நினைவுகளும் "),
    array("val0"=>"2025-11-29", "val1"=>"English", "val2"=>"", "val3"=>"Poem : Incident of the French Camp "),
    array("val0"=>"2025-11-30", "val1"=>"Physics", "val2"=>"", "val3"=>"10.4   BJT  - 10.7 De Morgan's Theorem "),
    array("val0"=>"2025-12-01", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Unit 14 : Biomolecules "),
    array("val0"=>"2025-12-02", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Chapter - 10 
Ordinary Differential Equations (10.1 to 10.4)"),
    array("val0"=>"2025-12-03", "val1"=>"Biology", "val2"=>"", "val3"=>"Bio - Botany: Chapter 9 - Plant Breeding [9.4 - 9.5]
Bios - Zoology: Chapter: 11 - Biodiversity and conservation [11.4 - 11.5]"),
    array("val0"=>"2025-12-04", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-12-05", "val1"=>"Tamil", "val2"=>"", "val3"=>"புறநானூறு 
முகம் 
நமது அடையாளங்களை மீட்டவர்"),
    array("val0"=>"2025-12-06", "val1"=>"English", "val2"=>"", "val3"=>"Supplementary: Remember Caesar (Play)"),
    array("val0"=>"2025-12-07", "val1"=>"Physics", "val2"=>"", "val3"=>"10.8 Communication System - 10.12 Some Important Communication System"),
    array("val0"=>"2025-12-08", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Unit 15 : Chemistry in Everyday Life "),
    array("val0"=>"2025-12-09", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Chapter - 10 
Ordinary Differential Equations (10.5 to 10.8)"),
    array("val0"=>"2025-12-10", "val1"=>"Biology", "val2"=>"", "val3"=>"Bio - Botany: Chapter 9 - Plant Breeding [9.6 - 9.7]
Bio - Zoology: Chapter: 11 - Biodiversity and conservation [11.6 - 11.7]"),
    array("val0"=>"2025-12-11", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-12-12", "val1"=>"Tamil", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2025-12-13", "val1"=>"English", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-12-14", "val1"=>"Physics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-12-15", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-12-16", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Monthly Revision Test"),
    array("val0"=>"2025-12-17", "val1"=>"Biology", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-12-18", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-12-19", "val1"=>"Tamil", "val2"=>"", "val3"=>"சிறுபாணாற்றுப்படை 
குறியீடு 
கோடைமழை "),
    array("val0"=>"2025-12-20", "val1"=>"English", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-12-21", "val1"=>"Physics", "val2"=>"", "val3"=>"Unit 11 : Recent Developments in Physiscs "),
    array("val0"=>"2025-12-22", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-12-23", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Chapter - 11
Probability Distributions (11.1 to 11.4)"),
    array("val0"=>"2025-12-24", "val1"=>"Biology", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-12-25", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2025-12-26", "val1"=>"Tamil", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2025-12-27", "val1"=>"English", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-12-28", "val1"=>"Physics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-12-29", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2025-12-30", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Chapter - 11
Probability Distributions (11.5 to 11.6)
Chapter - 12 
Discrete Mathematics "),
    array("val0"=>"2025-12-31", "val1"=>"Biology", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-01", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2026-01-02", "val1"=>"Tamil", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2026-01-03", "val1"=>"English", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-04", "val1"=>"Physics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-05", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-06", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-07", "val1"=>"Biology", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-08", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2026-01-09", "val1"=>"Tamil", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2026-01-10", "val1"=>"English", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-11", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-12", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-13", "val1"=>"Biology", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-14", "val1"=>"", "val2"=>"", "val3"=>"live Online Exam"),
    array("val0"=>"2026-01-15", "val1"=>"Tamil", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2026-01-16", "val1"=>"English", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-17", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-18", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-19", "val1"=>"Biology", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-20", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2026-01-21", "val1"=>"Tamil", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2026-01-22", "val1"=>"English", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-23", "val1"=>"Physics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-24", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-25", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-26", "val1"=>"Biology", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-27", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2026-01-28", "val1"=>"Tamil ", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2026-01-29", "val1"=>"English", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-30", "val1"=>"Biology", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-01-31", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2026-02-01", "val1"=>"Tamil", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2026-02-02", "val1"=>"English", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-02-03", "val1"=>"Physics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-02-04", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-02-05", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-02-06", "val1"=>"Biology", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-02-07", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2026-02-08", "val1"=>"Tamil ", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2026-02-09", "val1"=>"English", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-02-10", "val1"=>"Physics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-02-11", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-02-12", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-02-13", "val1"=>"Biology", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-02-14", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2026-02-15", "val1"=>"Tamil ", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2026-02-16", "val1"=>"English", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-02-17", "val1"=>"Physics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-02-18", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-02-19", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-02-20", "val1"=>"Biology", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-02-21", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam"),
    array("val0"=>"2026-02-22", "val1"=>"Tamil ", "val2"=>"", "val3"=>"திருப்புதல் - தேர்வு"),
    array("val0"=>"2026-02-23", "val1"=>"English", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-02-24", "val1"=>"Physics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-02-25", "val1"=>"Chemistry", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-02-26", "val1"=>"Mathematics", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-02-27", "val1"=>"Biology", "val2"=>"", "val3"=>"Revision Test"),
    array("val0"=>"2026-02-28", "val1"=>"", "val2"=>"", "val3"=>"Live Online Exam")
);

        $planCode = "PLSBE2501204";
        $ctCode   = "EXCT02E";
        $exCode   = "SBE12";
        $examTime = "21:00:00";
        $exEndTime = "15";
        $pubTime = "22:00:00";
        $allStatus = "1";
        $alertMes  = "You have missed or completed exam. Please wait for Revision";
        $shufQues  = "1";
        $leadName  = "VIEW RESULT - VIEW RANK";
        $startCnt  = "5";
        $quesCnt   = "25";
        $exLang    = "LN01-LN02";
        $dateTime  = date('Y-m-d H:i:s');

        $str = "<table border ='1' cellspacing ='0' cellpadding = '4'>";

        $i = 1;
        $irData = array();
        foreach($phpArray as $code) {

            $title  = trim($code['val1']);

            $exLang = "LN01-LN02";
            if($title == "Tamil"){
                $exLang = "LN01-LN01";
            }
            else if($title == "English"){
                $exLang = "LN02-LN02";
            }

            $quesCnt   = "25";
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

        echo $str;

        $irStatus = DB::connection($db)->table('plan_schedule_exams')->insert($irData);

        echo "Insert Status :".$irStatus;

    }

}