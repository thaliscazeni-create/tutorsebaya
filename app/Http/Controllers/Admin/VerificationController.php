<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudySession;
use App\Models\TutorCourse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerificationController extends Controller
{
    public function index()
    {
        $applications = TutorCourse::with(['user', 'course'])
            ->orderByRaw("CASE WHEN status = 'menunggu' THEN 0 ELSE 1 END")
            ->latest()->get();

        return view('admin.verifications', compact('applications'));
    }

    public function update(Request $request, TutorCourse $tutorCourse)
    {
        $data = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'reason' => ['nullable', 'required_if:action,reject', 'string', 'max:200'],
        ], ['reason.required_if' => 'Tulis alasan penolakan.']);

        $approved = $data['action'] === 'approve';

        DB::transaction(function () use ($tutorCourse, $data, $approved) {
            $tutorCourse->update([
                'status' => $approved ? TutorCourse::VERIFIED : TutorCourse::REJECTED,
                'admin_note' => $approved ? null : $data['reason'],
                'verified_at' => $approved ? now() : null,
            ]);

            // Verifikasi dicabut: sesi yang belum berlangsung ikut dibatalkan
            if (! $approved) {
                $tutorCourse->studySessions()
                    ->whereIn('status', [StudySession::PENDING, StudySession::ACCEPTED])
                    ->whereDate('date', '>=', today())
                    ->update(['status' => StudySession::CANCELLED, 'reason' => 'Verifikasi tutor dicabut admin']);
            }
        });

        return back()->with('success', $approved ? 'Tutor terverifikasi.' : 'Pengajuan ditolak.');
    }
}
