<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['study_session_id', 'rating', 'comment'];

    public function studySession()
    {
        return $this->belongsTo(StudySession::class);
    }
}
