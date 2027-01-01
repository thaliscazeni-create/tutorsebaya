<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\StudySession;
use App\Models\TutorCourse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            $courses = Schema::hasTable('courses')
                ? Course::withCount(['tutorCourses' => fn ($q) => $q->where('status', TutorCourse::VERIFIED)])
                    ->orderBy('semester')->orderBy('code')->take(8)->get()
                : collect();

            $stats = [
                'courses' => Schema::hasTable('courses') ? Course::count() : 0,
                'tutors' => Schema::hasTable('tutor_courses')
                    ? TutorCourse::where('status', TutorCourse::VERIFIED)->distinct('user_id')->count('user_id')
                    : 0,
                'sessions' => Schema::hasTable('study_sessions')
                    ? StudySession::whereIn('status', [StudySession::ACCEPTED, StudySession::DONE])->count()
                    : 0,
            ];

            return view('landing', compact('courses', 'stats'));
        }

        if ($user->isAdmin()) {
            return Route::has('admin.dashboard')
                ? redirect()->route('admin.dashboard')
                : view('home', ['upcoming' => collect(), 'summary' => null]);
        }

        $upcoming = StudySession::with(['tutor', 'student', 'tutorCourse.course'])
            ->where(fn ($q) => $q->where('student_id', $user->id)->orWhere('tutor_id', $user->id))
            ->where('status', StudySession::ACCEPTED)
            ->whereDate('date', '>=', today())
            ->orderBy('date')->orderBy('start_time')
            ->take(5)->get();

        $summary = [
            'upcoming' => StudySession::where(fn ($q) => $q->where('student_id', $user->id)->orWhere('tutor_id', $user->id))
                ->where('status', StudySession::ACCEPTED)->whereDate('date', '>=', today())->count(),
            'completed' => StudySession::where(fn ($q) => $q->where('student_id', $user->id)->orWhere('tutor_id', $user->id))
                ->where('status', StudySession::DONE)->count(),
            'verified_courses' => $user->verifiedCourses()->count(),
            'pending_courses' => $user->tutorCourses()->where('status', TutorCourse::PENDING)->count(),
        ];

        return view('home', compact('upcoming', 'summary'));
    }
}
