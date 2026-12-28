<?php

namespace App\Http\Controllers;

use App\Models\StudySession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class HomeController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return view('landing');
        }

        if ($user->isAdmin()) {
            return Route::has('admin.dashboard') ? redirect()->route('admin.dashboard') : view('home', ['upcoming' => collect()]);
        }

        $upcoming = StudySession::with(['tutor', 'student', 'tutorCourse.course'])
            ->where(fn ($q) => $q->where('student_id', $user->id)->orWhere('tutor_id', $user->id))
            ->where('status', StudySession::ACCEPTED)
            ->whereDate('date', '>=', today())
            ->orderBy('date')->orderBy('start_time')
            ->take(5)->get();

        return view('home', compact('upcoming'));
    }
}
