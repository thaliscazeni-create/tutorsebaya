<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    public const DAYS = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];

    protected $fillable = ['user_id', 'day', 'start_time', 'end_time', 'mode', 'location'];

    // Jam selalu disimpan dalam format HH:MM:SS agar mudah dibandingkan
    protected function startTime(): Attribute
    {
        return Attribute::set(fn (string $value) => strlen($value) === 5 ? $value.':00' : $value);
    }

    protected function endTime(): Attribute
    {
        return Attribute::set(fn (string $value) => strlen($value) === 5 ? $value.':00' : $value);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dayName(): string
    {
        return self::DAYS[$this->day];
    }

    public function timeRange(): string
    {
        return substr($this->start_time, 0, 5).' - '.substr($this->end_time, 0, 5);
    }

    /** Tanggal-tanggal terdekat yang masih bisa dipesan untuk jadwal ini. */
    public function upcomingDates(): array
    {
        $dates = [];
        $earliest = now()->addHours(config('tutorsebaya.booking_min_hours'));

        for ($i = 0; $i <= config('tutorsebaya.booking_days_ahead'); $i++) {
            $date = today()->addDays($i);

            if ($date->isoWeekday() === (int) $this->day
                && Carbon::parse($date->toDateString().' '.$this->start_time)->gt($earliest)) {
                $dates[] = $date->toDateString();
            }
        }

        return $dates;
    }
}
