<?php

namespace App\Http\Controllers;

use App\Models\StudySession;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function create(Request $request, StudySession $studySession)
    {
        $this->check($request, $studySession);
        $studySession->load(['tutor', 'tutorCourse.course']);

        return view('reviews.create', ['session' => $studySession]);
    }

    public function store(Request $request, StudySession $studySession)
    {
        $this->check($request, $studySession);

        $studySession->review()->create($request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]));

        return redirect()->route('home')->with('success', 'Terima kasih atas ulasannya.');
    }

    private function check(Request $request, StudySession $session): void
    {
        abort_unless($session->student_id === $request->user()->id, 403);
        abort_unless($session->status === StudySession::DONE, 403, 'Sesi belum selesai.');
        abort_if($session->review()->exists(), 403, 'Sesi ini sudah diulas.');
    }
}
