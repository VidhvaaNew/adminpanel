<?php

namespace App\Models\School;

use Illuminate\Database\Eloquent\Model;

class GroupDetail extends Model
{
    //
    protected $connection = '';
    public $timestamps = true;

    public function __construct($connectionName)
    {
        $this->connection = $connectionName;
    }

}