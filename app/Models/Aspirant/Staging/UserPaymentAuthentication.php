<?php

namespace App\Models\Aspirant\Staging;

use Illuminate\Database\Eloquent\Model;

class UserPaymentAuthentication extends Model
{
    //
    protected $connection = 'stag-asp-db';
    public $timestamps = true;

}