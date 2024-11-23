<?php

namespace App\Models\Aspirant\Staging;

use Illuminate\Database\Eloquent\Model;

class UserAuthentication extends Model
{
    //
    protected $connection = 'stag-asp-db';
    public $timestamps = true;

}