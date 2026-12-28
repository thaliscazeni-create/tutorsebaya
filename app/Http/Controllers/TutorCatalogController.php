<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Schedule;
use App\Models\StudySession;
use App\Models\TutorCourse;
use App\Models\User;
use Illuminate\Http\Request;

class TutorCatalogController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'course_id' => ['nullable', 'integer'],
            'day' => ['nullable', 'integer', 'between:1,7'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
        ]);

        $tutors = User::where('role', 'mahasiswa')
            ->where('id', '!=', $request->user()->id)
            ->whereHas('tutorCourses', fn ($q) => $q->where('status', TutorCourse::VERIFIED)
                ->when($filter['course_id'] ?? null, fn ($q, $id) => $q->where('course_id', $id)))
            ->whereHas('schedules', fn ($q) => $q->when($filter['day'] ?? null, fn ($q, $day) => $q->where('day', $day)))
            ->when($filter['rating'] ?? null, fn ($q, $rating) => $q->whereIn('id', function ($sub) use ($rating) {
                $sub->select('study_sessions.tutor_id')->from('reviews')
                    ->join('study_sessions', 'study_sessions.id', '=', 'reviews.study_session_id')
                    ->groupBy('study_sessions.tutor_id')
                    ->havingRaw('AVG(reviews.rating) >= ?', [(int) $rating]);
            }))
            ->with('verifiedCourses.course')
            ->withAvg('reviewsReceived', 'rating')
            ->withCount('reviewsReceived')
            ->orderByDesc('reviews_received_avg_rating')->orderBy('name')
            ->paginate(9)->withQueryString();

        $courses = Course::orderBy('name')->get();

        return view('tutors.index', compact('tutors', 'courses', 'filter'));
    }

    public function show(Request $request, User $tutor)
    {
        abort_unless($tutor->isTutor(), 404);

        $tutor->load(['verifiedCourses.course', 'schedules' => fn ($q) => $q->orderBy('day')->orderBy('start_time')]);
        $reviews = $tutor->reviewsReceived()->with('studySession.student')->latest('reviews.created_at')->take(10)->get();
        $rating = $tutor->reviewsReceived()->avg('rating');

        // Hari yang dibawa dari halaman pencarian (kalau ada)
        $day = $request->integer('day');
        $day = array_key_exists($day, Schedule::DAYS) ? $day : null;

        // Slot = pasangan jadwal + tanggal yang belum diambil orang lain
        $booked = StudySession::where('tutor_id', $tutor->id)->where('status', StudySession::ACCEPTED)
            ->whereDate('date', '>=', today())->get();
        $slots = [];

        foreach ($tutor->schedules->when($day, fn ($items) => $items->where('day', $day)) as $schedule) {
            foreach ($schedule->upcomingDates() as $date) {
                $taken = $booked->contains(fn ($s) => $s->date->toDateString() === $date
                    && $s->start_time < $schedule->end_time && $s->end_time > $schedule->start_time);

                if (! $taken) {
                    $slots[] = ['schedule' => $schedule, 'date' => $date];
                }
            }
        }

        usort($slots, fn ($a, $b) => [$a['date'], $a['schedule']->start_time] <=> [$b['date'], $b['schedule']->start_time]);

        return view('tutors.show', compact('tutor', 'reviews', 'rating', 'slots', 'day'));
    }
}
