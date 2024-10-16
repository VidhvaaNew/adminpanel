<?php

namespace App\Models\School\Plan;

use Illuminate\Database\Eloquent\Model;

class PlanAdDetail extends Model
{
    //
    protected $connection = '';
    public $timestamps = true;

    public function __construct($connectionName)
    {
        $this->connection = $connectionName;
    }

    /*public  function plandetail()
    {
        return $this->belongsTo('App\Models\School\Plan\PlanDetail', 'plan_code', 'plan_code');
    }

    public  function language()
    {
    	return $this->belongsTo('App\Models\School\LanguageDetail', 'langugage_code', 'langugage_code');
    }*/

}