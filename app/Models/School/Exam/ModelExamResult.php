<?php

namespace App\Models\School\Exam;

use Illuminate\Database\Eloquent\Model;

class ModelExamResult extends Model
{
    //
    protected $connection = 'mysql_school';
    public $timestamps = true;

    public function modelexam()
    {
    	return $this->belongsTo('App\Models\School\Exam\ModelExam', 'mq_code', 'mq_code');
    }

    public  function language()
    {
    	return $this->belongsTo('App\Models\School\LanguageDetail', 'language_code', 'language_code');
    }

    public function userdetail()
    {
    	return $this->belongsTo('App\Models\School\UserDetail', 'user_code', 'user_code');
    }

}