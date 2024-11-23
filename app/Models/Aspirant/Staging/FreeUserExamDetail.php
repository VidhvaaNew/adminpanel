<?php

namespace App\Models\Aspirant\Staging;

use Illuminate\Database\Eloquent\Model;

class FreeUserExamDetail extends Model
{
    //
    //protected $connection = 'stag-asp-db';
    protected $connection = '';
    public $timestamps = true;

    public function __construct($connectionName)
    {
        $this->connection = $connectionName;
    }

}