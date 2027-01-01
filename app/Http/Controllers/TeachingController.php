<?php

namespace App\Http\Controllers;

use App\Models\StudySession;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeachingController extends Controller
{
    public function index(Request $request)
    {
        $sessions = $request->user()->sessionsAsTutor()
            ->with(['student', 'tutorCourse.course', 'review'])
            ->orderByDesc('date')->orderByDesc('start_time')->get();

        return view('teaching.index', compact('sessions'));
    }

    public function update(Request $request, StudySession $studySession)
    {
        abort_unless($studySession->tutor_id === $request->user()->id, 403);

        $data = $request->validate([
            'action' => ['required', 'in:accept,reject,cancel,complete'],
            'reason' => ['nullable', 'required_if:action,reject,cancel', 'string', 'max:200'],
        ], ['reason.required_if' => 'Tulis alasannya agar mahasiswa tahu.']);

        $message = DB::transaction(function () use ($request, $studySession, $data) {
            // Lock tutor supaya dua sesi yang bentrok tidak bisa diterima bersamaan
            User::whereKey($request->user()->id)->lockForUpdate()->first();
            $session = $studySession->fresh();

            return match ($data['action']) {
                'accept' => $this->accept($session),
                'reject' => $this->change($session, StudySession::PENDING, StudySession::REJECTED, $data['reason']),
                'cancel' => $session->startsAt()->isPast()
                    ? 'Sesi sudah lewat waktu mulai.'
                    : $this->change($session, StudySession::ACCEPTED, StudySession::CANCELLED, 'Dibatalkan tutor: '.$data['reason']),
                'complete' => $this->complete($session),
            };
        });

        return $message ? back()->with('error', $message) : back()->with('success', 'Status sesi diperbarui.');
    }

    private function accept(StudySession $session): ?string
    {
        if ($session->status !== StudySession::PENDING || $session->startsAt()->isPast()) {
            return 'Permintaan ini sudah tidak bisa diterima.';
        }

        if ($session->tutorCourse->status !== 'terverifikasi') {
            return 'Verifikasi mata kuliah ini sudah tidak berlaku.';
        }

        $clash = StudySession::where(fn ($q) => $q->where('tutor_id', $session->tutor_id)->orWhere('student_id', $session->tutor_id))
            ->where('status', StudySession::ACCEPTED)
            ->overlapping($session->date->toDateString(), $session->start_time, $session->end_time)->exists();

        if ($clash) {
            return 'Kamu sudah punya sesi lain di waktu tersebut.';
        }

        $session->update(['status' => StudySession::ACCEPTED]);

        // Permintaan lain untuk slot yang sama otomatis ditolak
        StudySession::where('tutor_id', $session->tutor_id)->where('status', StudySession::PENDING)
            ->overlapping($session->date->toDateString(), $session->start_time, $session->end_time)
            ->update(['status' => StudySession::REJECTED, 'reason' => 'Slot sudah terisi']);

        return null;
    }

    private function complete(StudySession $session): ?string
    {
        if ($session->endsAt()->isFuture()) {
            return 'Sesi baru bisa ditandai selesai setelah jam berakhir.';
        }

        $error = $this->change($session, StudySession::ACCEPTED, StudySession::DONE);

        if (! $error) {
            $session->update(['completed_at' => now()]);
        }

        return $error;
    }

    private function change(StudySession $session, string $from, string $to, ?string $reason = null): ?string
    {
        if ($session->status !== $from) {
            return 'Status sesi sudah berubah, muat ulang halaman.';
        }

        $session->update(['status' => $to, 'reason' => $reason]);

        return null;
    }
}
