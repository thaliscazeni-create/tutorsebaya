<?php

namespace App\Http\Controllers;

use App\Models\StudySession;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $sessions = $user->sessionsAsTutor()->where('status', StudySession::DONE)
            ->with('tutorCourse.course')->get();

        if ($sessions->isEmpty()) {
            return back()->with('error', 'Sertifikat tersedia setelah ada minimal satu sesi selesai.');
        }

        $rows = $sessions->groupBy(fn ($s) => $s->tutorCourse->course->name)->map(fn ($group) => [
            'sessions' => $group->count(),
            'hours' => $group->sum(fn ($s) => $s->durationHours()),
        ]);

        return Pdf::loadView('certificate', compact('user', 'rows'))
            ->setPaper('a4', 'landscape')
            ->download('sertifikat-tutor-'.$user->nim.'.pdf');
    }
}
