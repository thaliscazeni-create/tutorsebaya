<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Schedule;
use App\Models\StudySession;
use App\Models\TutorCourse;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/** Data contoh dengan semua status, supaya tiap anggota bisa mengetes fiturnya sendiri. */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $domain = config('tutorsebaya.email_domain');
        $tutor = User::where('email', "tutor@$domain")->first();
        $student = User::where('email', "mahasiswa@$domain")->first();
        $candidate = User::where('email', "calon@$domain")->first();

        Storage::put('transcripts/contoh.pdf', $this->samplePdf());

        $courses = Course::orderBy('id')->take(3)->get();
        $verified = TutorCourse::create([
            'user_id' => $tutor->id, 'course_id' => $courses[0]->id, 'grade' => 'A',
            'transcript_path' => 'transcripts/contoh.pdf', 'status' => TutorCourse::VERIFIED, 'verified_at' => now(),
        ]);
        TutorCourse::create([
            'user_id' => $candidate->id, 'course_id' => $courses[1]->id, 'grade' => 'AB',
            'transcript_path' => 'transcripts/contoh.pdf',
        ]);

        $online = Schedule::create([
            'user_id' => $tutor->id, 'day' => today()->addDays(2)->isoWeekday(),
            'start_time' => '19:00', 'end_time' => '20:30', 'mode' => 'online',
            'location' => 'https://meet.google.com/abc-defg-hij',
        ]);
        Schedule::create([
            'user_id' => $tutor->id, 'day' => today()->addDays(4)->isoWeekday(),
            'start_time' => '13:00', 'end_time' => '14:00', 'mode' => 'offline', 'location' => 'Perpustakaan lantai 2',
        ]);

        $base = [
            'student_id' => $student->id, 'tutor_id' => $tutor->id, 'tutor_course_id' => $verified->id,
            'schedule_id' => $online->id, 'start_time' => '19:00', 'end_time' => '20:30',
            'mode' => 'online', 'location' => $online->location,
        ];

        StudySession::create($base + ['date' => today()->addDays(2), 'topic' => 'Perulangan bersarang', 'status' => StudySession::PENDING]);
        StudySession::create($base + ['date' => today()->addDays(9), 'topic' => 'Fungsi rekursif', 'status' => StudySession::ACCEPTED]);
        StudySession::create($base + ['date' => today()->subDays(5), 'topic' => 'Latihan array', 'status' => StudySession::ACCEPTED]);
        StudySession::create($base + [
            'date' => today()->subDays(12), 'topic' => 'Pengenalan variabel',
            'status' => StudySession::DONE, 'completed_at' => now()->subDays(12),
        ]);
        StudySession::create($base + [
            'date' => today()->subDays(19), 'topic' => 'Flowchart dasar',
            'status' => StudySession::DONE, 'completed_at' => now()->subDays(19),
        ])->review()->create(['rating' => 5, 'comment' => 'Penjelasannya runtut dan sabar.']);
    }

    private function samplePdf(): string
    {
        return "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n"
            ."3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 300 300]>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF";
    }
}
