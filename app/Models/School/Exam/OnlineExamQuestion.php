<?php

namespace App\Models\School\Exam;

use Illuminate\Database\Eloquent\Model;

class OnlineExamQuestion extends Model
{
    //
     protected $connection = '';
    public $timestamps = true;

    public function __construct($connectionName)
    {
        $this->connection = $connectionName;
    }

}