<?php

namespace App\Libraries;
use Illuminate\Http\Request;
use stdClass;
use DB;

class Util
{
    public $db = "staff-db";
    public static function addLog($data) {
        
        $insertStatus  = DB::connection('staff-db')->table('staff_log_details')->insert($data);
        return $insertStatus;
    }
}
