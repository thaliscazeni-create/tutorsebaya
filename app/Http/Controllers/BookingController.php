<?php

namespace App\Http\Controllers;

use App\Models\StudySession;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $sessions = $request->user()->bookingsAsStudent()
            ->with(['tutor', 'tutorCourse.course', 'review'])
            ->orderByDesc('date')->orderByDesc('start_time')->get();

        return view('bookings.index', compact('sessions'));
    }

    public function store(Request $request, User $tutor)
    {
        $data = $request->validate([
            'tutor_course_id' => ['required', 'integer'],
            'slot' => ['required', 'regex:/^\d+\|\d{4}-\d{2}-\d{2}$/'],
            'topic' => ['required', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $student = $request->user();

        if ($student->id === $tutor->id) {
            return back()->with('error', 'Tidak bisa memesan sesi dengan diri sendiri.');
        }

        [$scheduleId, $date] = explode('|', $data['slot']);
        $schedule = $tutor->schedules()->find($scheduleId);
        $tutorCourse = $tutor->verifiedCourses()->find($data['tutor_course_id']);

        if (! $schedule || ! $tutorCourse || ! in_array($date, $schedule->upcomingDates(), true)) {
            return back()->with('error', 'Jadwal tidak tersedia lagi.')->withInput();
        }

        // Transaksi + lock mencegah dua permintaan bersamaan lolos pemeriksaan
        $error = DB::transaction(function () use ($student, $tutor, $schedule, $tutorCourse, $date, $data) {
            User::whereKey($student->id)->lockForUpdate()->first();

            if ($student->bookingsAsStudent()->where('status', StudySession::PENDING)->whereDate('date', '>=', today())->count()
                >= config('tutorsebaya.max_pending_bookings')) {
                return 'Terlalu banyak pesanan yang masih menunggu. Tunggu jawaban atau batalkan salah satu.';
            }

            $slotTaken = StudySession::where('tutor_id', $tutor->id)->where('status', StudySession::ACCEPTED)
                ->overlapping($date, $schedule->start_time, $schedule->end_time)->exists();

            if ($slotTaken) {
                return 'Slot ini baru saja diambil.';
            }

            $clash = StudySession::where(fn ($q) => $q->where('student_id', $student->id)->orWhere('tutor_id', $student->id))
                ->whereIn('status', [StudySession::PENDING, StudySession::ACCEPTED])
                ->overlapping($date, $schedule->start_time, $schedule->end_time)->exists();

            if ($clash) {
                return 'Kamu sudah punya sesi di waktu tersebut.';
            }

            StudySession::create([
                'student_id' => $student->id, 'tutor_id' => $tutor->id,
                'tutor_course_id' => $tutorCourse->id, 'schedule_id' => $schedule->id,
                'date' => $date, 'start_time' => $schedule->start_time, 'end_time' => $schedule->end_time,
                'mode' => $schedule->mode, 'location' => $schedule->location,
                'topic' => $data['topic'], 'notes' => $data['notes'] ?? null,
            ]);

            return null;
        });

        return $error
            ? back()->with('error', $error)->withInput()
            : redirect()->route('bookings.index')->with('success', 'Pesanan terkirim, menunggu jawaban tutor.');
    }

    public function cancel(Request $request, StudySession $studySession)
    {
        abort_unless($studySession->student_id === $request->user()->id, 403);

        if (! in_array($studySession->status, [StudySession::PENDING, StudySession::ACCEPTED])
            || $studySession->startsAt()->isPast()) {
            return back()->with('error', 'Sesi ini tidak bisa dibatalkan.');
        }

        $studySession->update(['status' => StudySession::CANCELLED, 'reason' => 'Dibatalkan mahasiswa']);

        return back()->with('success', 'Pesanan dibatalkan.');
    }
}
