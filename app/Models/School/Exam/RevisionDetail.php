<?php

namespace App\Models\School\Exam;

use Illuminate\Database\Eloquent\Model;

class RevisionDetail extends Model
{
    //
    protected $connection = 'mysql_school';
    public $timestamps = true;

    public function revisionQuestion()
    {
    	return $this->belongsTo('App\Models\School\Exam\RevisionQuestion', 'exam_code', 'exam_code');
    }
}