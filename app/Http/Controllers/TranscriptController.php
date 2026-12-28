<?php

namespace App\Http\Controllers;

use App\Models\TutorCourse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TranscriptController extends Controller
{
    public function __invoke(Request $request, TutorCourse $tutorCourse)
    {
        abort_unless($request->user()->isAdmin() || $request->user()->id === $tutorCourse->user_id, 403);
        abort_unless(Storage::exists($tutorCourse->transcript_path), 404);

        return Storage::download($tutorCourse->transcript_path);
    }
}
