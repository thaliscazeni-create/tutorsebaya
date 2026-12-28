<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\TutorCourse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class TutorApplicationController extends Controller
{
    public function create(Request $request)
    {
        $applications = $request->user()->tutorCourses()->with('course')->latest()->get();

        // Mata kuliah yang pernah ditolak boleh diajukan lagi
        $taken = $applications->where('status', '!=', TutorCourse::REJECTED)->pluck('course_id');
        $courses = Course::whereNotIn('id', $taken)->orderBy('name')->get();

        return view('tutor.apply', compact('applications', 'courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'grade' => ['required', Rule::in(config('tutorsebaya.grades'))],
            'transcript' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        if (! $request->user()->phone) {
            return back()->with('error', 'Isi nomor WhatsApp di profil dulu, agar mahasiswa bisa menghubungimu.');
        }

        $existing = $request->user()->tutorCourses()->where('course_id', $data['course_id'])->first();

        if ($existing && $existing->status !== TutorCourse::REJECTED) {
            return back()->with('error', 'Mata kuliah ini sudah kamu ajukan.');
        }

        // Disimpan di disk privat (storage/app/private), tidak bisa dibuka lewat URL publik
        $path = $request->file('transcript')->store('transcripts');

        if ($existing && $existing->transcript_path !== 'transcripts/contoh.pdf') {
            Storage::delete($existing->transcript_path);
        }

        $request->user()->tutorCourses()->updateOrCreate(
            ['course_id' => $data['course_id']],
            ['grade' => $data['grade'], 'transcript_path' => $path, 'status' => TutorCourse::PENDING,
                'admin_note' => null, 'verified_at' => null],
        );

        return redirect()->route('tutor.apply')->with('success', 'Pengajuan terkirim, menunggu verifikasi admin.');
    }
}
