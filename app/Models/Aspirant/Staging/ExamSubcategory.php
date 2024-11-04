<?php

namespace App\Models\Aspirant\Staging;

use Illuminate\Database\Eloquent\Model;

class ExamSubcategory extends Model
{
    //
    protected $connection = '';
    public $timestamps = true;

    public function __construct($connectionName)
    {
        $this->connection = $connectionName;
    }

}