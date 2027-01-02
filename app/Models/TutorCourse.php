<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutorCourse extends Model
{
    public const PENDING = 'menunggu';
    public const VERIFIED = 'terverifikasi';
    public const REJECTED = 'ditolak';

    protected $fillable = ['user_id', 'course_id', 'grade', 'transcript_path', 'status', 'admin_note', 'verified_at'];

    protected function casts(): array
    {
        return ['verified_at' => 'datetime'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function studySessions()
    {
        return $this->hasMany(StudySession::class);
    }

    public function badge(): string
    {
        return ['menunggu' => 'warning', 'terverifikasi' => 'success', 'ditolak' => 'danger'][$this->status];
    }
}
