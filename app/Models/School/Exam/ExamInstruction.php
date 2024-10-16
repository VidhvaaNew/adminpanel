<?php

namespace App\Models\School\Exam;

use Illuminate\Database\Eloquent\Model;

class ExamInstruction extends Model
{
    //
    protected $connection = 'mysql_school';
    public $timestamps = true;

    public function examtype()
    {
    	return $this->belongsTo('App\Models\School\ExamVidhvaaExamList', 'exam_type_id', 'id');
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

}