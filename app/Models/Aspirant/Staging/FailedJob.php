<?php

namespace App\Models\Aspirant\Staging;

use Illuminate\Database\Eloquent\Model;

class FailedJob extends Model
{
    //
    protected $connection = 'stag-asp-db';
    public $timestamps = true;

}