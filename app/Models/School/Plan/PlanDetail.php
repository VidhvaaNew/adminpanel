<?php

namespace App\Models\School\Plan;

use Illuminate\Database\Eloquent\Model;

class PlanDetail extends Model
{
    //
    protected $connection = '';
    public $timestamps = true;

    public function __construct($connectionName)
    {
        $this->connection = $connectionName;
    }

   /* public  function planexamdetail()
    {
        return $this->hasMany('App\Models\School\Plan\PlanExamDetail', 'plan_code', 'plan_code');
    }

    public  function planaddetail()
    {
        return $this->hasMany('App\Models\School\Plan\PlanAdDetail', 'plan_code', 'plan_code');
    }

    public function planonlineexams()
    {
        return $this->hasMany('App\Models\School\Plan\PlanOnlineExam', 'plan_code', 'plan_code');
    }

    public function planmodelexams()
    {
        return $this->hasMany('App\Models\School\Plan\PlanModelExam', 'plan_code', 'plan_code');
    }

    public function plandailytasks()
    {
        return $this->hasMany('App\Models\School\Plan\PlanDailyTask', 'plan_code', 'plan_code');
    }*/


   /* public  function examcategory()
    {
        return $this->belongsTo('App\Models\ExamCategory', 'plan_course', 'ct_code');
    }*/

    /*public function userplandetail()
    {
        return $this->hasMany('App\Models\School\Payment\UserPlanDetail', 'plan_code', 'plan_code');
    }*/

}