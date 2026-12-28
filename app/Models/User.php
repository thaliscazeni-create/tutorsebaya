<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    // "role" sengaja tidak fillable agar tidak bisa diisi lewat form
    protected $fillable = ['name', 'email', 'nim', 'study_program', 'batch_year', 'phone', 'bio', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Tutor bukan role terpisah: mahasiswa yang punya minimal satu mata kuliah terverifikasi
    public function isTutor(): bool
    {
        return ! $this->isAdmin() && $this->verifiedCourses()->exists();
    }

    public function tutorCourses()
    {
        return $this->hasMany(TutorCourse::class);
    }

    public function verifiedCourses()
    {
        return $this->tutorCourses()->where('status', TutorCourse::VERIFIED);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function bookingsAsStudent()
    {
        return $this->hasMany(StudySession::class, 'student_id');
    }

    public function sessionsAsTutor()
    {
        return $this->hasMany(StudySession::class, 'tutor_id');
    }

    public function reviewsReceived()
    {
        return $this->hasManyThrough(Review::class, StudySession::class, 'tutor_id', 'study_session_id');
    }

    public function whatsappUrl(): ?string
    {
        if (! $this->phone) {
            return null;
        }

        return 'https://wa.me/'.preg_replace('/^0/', '62', preg_replace('/\D/', '', $this->phone));
    }
}
