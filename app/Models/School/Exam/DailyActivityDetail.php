<?php

namespace App\Models\School\Exam;

use Illuminate\Database\Eloquent\Model;

class DailyActivityDetail extends Model
{
    //
    protected $connection = '';
    public $timestamps = true;

    public function __construct($connectionName)
    {
        $this->connection = $connectionName;
    }

}