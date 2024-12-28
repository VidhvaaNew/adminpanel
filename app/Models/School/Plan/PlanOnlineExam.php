<?php

namespace App\Models\School\Plan;

use Illuminate\Database\Eloquent\Model;

class PlanOnlineExam extends Model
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

    public  function onlineexam()
    {
        return $this->hasOne('App\Models\School\Exam\OnlineExam', 'online_code', 'online_exam_code');
    }

    public  function onlineexamresult()
    {
        return $this->hasMany('App\Models\School\Exam\OnlineExamResult', 'plan_code', 'plan_code');
    }*/

    /*public function scopeuserOnlineExamResult($query, $plancode, $usercode)
    {
        return $query->where('plan_code', $plancode)->where('user_code', $usercode);
    }*/

}