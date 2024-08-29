<?php

namespace App\Models\School\Plan;

use Illuminate\Database\Eloquent\Model;

class PlanDailyTask extends Model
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

    public  function board()
    {
        return $this->belongsTo('App\Models\School\BoardDetail', 'board_code', 'board_code');
    }

    public  function standard()
    {
        return $this->belongsTo('App\Models\School\StandardDetail', 'standard_code', 'standard_code');
    }

    public  function group()
    {
        return $this->belongsTo('App\Models\School\GroupDetail', 'group_code', 'group_code');
    }

    public  function medium()
    {
        return $this->belongsTo('App\Models\School\LanguageDetail', 'language_code', 'language_code');
    }

    public  function dailytask()
    {
        return $this->belongsTo('App\Models\School\Exam\DailyTask', 'daily_task_code', 'daily_code');
    }

    public  function dailytaskquestion()
    {
        return $this->hasMany('App\Models\School\Exam\DailyTaskQuestion', 'daily_task_code', 'exam_code');
    }

    public  function dailytaskresult()
    {
        return $this->hasMany('App\Models\School\Exam\DailyTaskResult', 'plan_code', 'plan_code');
    }

    public  function dailyexamresult()
    {
        return $this->hasMany('App\Models\School\Exam\DailyTaskResult', 'daily_code', 'daily_task_code');
    }*/

}