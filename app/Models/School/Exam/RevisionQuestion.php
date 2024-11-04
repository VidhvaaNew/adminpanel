<?php

namespace App\Models\School\Exam;

use Illuminate\Database\Eloquent\Model;

class RevisionQuestion extends Model
{
    //
    protected $connection = 'mysql_school';
    public $timestamps = true;

    public function revisiondetail()
    {
    	return $this->belongsTo('App\Models\School\Exam\revisionDetail', 'exam_code', 'exam_code');
    }
}