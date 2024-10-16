<?php

namespace App\Models\School\Plan;

use Illuminate\Database\Eloquent\Model;

class CompetitiveExam extends Model
{
    //
    protected $connection = '';
    public $timestamps = true;

    public function __construct($connectionName)
    {
        $this->connection = $connectionName;
    }
}