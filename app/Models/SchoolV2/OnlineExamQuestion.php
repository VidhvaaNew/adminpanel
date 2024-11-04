<?php

namespace App\Models\SchoolV2;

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

