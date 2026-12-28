<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class StudySession extends Model
{
    public const PENDING = 'menunggu';
    public const ACCEPTED = 'diterima';
    public const REJECTED = 'ditolak';
    public const DONE = 'selesai';
    public const CANCELLED = 'dibatalkan';

    protected $fillable = [
        'student_id', 'tutor_id', 'tutor_course_id', 'schedule_id', 'date', 'start_time', 'end_time',
        'mode', 'location', 'topic', 'notes', 'status', 'reason', 'material_path', 'material_name', 'completed_at',
    ];

    protected function casts(): array
    {
        return ['date' => 'date', 'completed_at' => 'datetime'];
    }

    protected function startTime(): Attribute
    {
        return Attribute::set(fn (string $value) => strlen($value) === 5 ? $value.':00' : $value);
    }

    protected function endTime(): Attribute
    {
        return Attribute::set(fn (string $value) => strlen($value) === 5 ? $value.':00' : $value);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function tutorCourse()
    {
        return $this->belongsTo(TutorCourse::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    /** Sesi yang waktunya bertabrakan pada tanggal yang sama. */
    public function scopeOverlapping(Builder $query, string $date, string $start, string $end): Builder
    {
        return $query->whereDate('date', $date)
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start);
    }

    public function startsAt(): Carbon
    {
        return Carbon::parse($this->date->toDateString().' '.$this->start_time);
    }

    public function endsAt(): Carbon
    {
        return Carbon::parse($this->date->toDateString().' '.$this->end_time);
    }

    public function durationHours(): float
    {
        return round($this->startsAt()->diffInMinutes($this->endsAt()) / 60, 2);
    }

    public function schedule_label(): string
    {
        return $this->date->translatedFormat('l, d M Y').', '.substr($this->start_time, 0, 5).' - '.substr($this->end_time, 0, 5);
    }

    public function badge(): string
    {
        return [
            'menunggu' => 'warning', 'diterima' => 'primary', 'ditolak' => 'danger',
            'selesai' => 'success', 'dibatalkan' => 'secondary',
        ][$this->status];
    }
}
