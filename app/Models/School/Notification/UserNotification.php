<?php

namespace App\Models\School\Notification;

use Illuminate\Database\Eloquent\Model;

class UserNotification extends Model
{
    //
    protected $connection = '';
    public $timestamps = true;

    public function __construct($connectionName)
    {
        $this->connection = $connectionName;
    }

    
}