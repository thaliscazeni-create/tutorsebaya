<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::withCount('tutorCourses')->orderBy('code')->get();

        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.courses.form', ['course' => new Course]);
    }

    public function store(Request $request)
    {
        Course::create($this->validated($request, new Course));

        return redirect()->route('admin.courses.index')->with('success', 'Mata kuliah ditambahkan.');
    }

    public function edit(Course $course)
    {
        return view('admin.courses.form', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $course->update($this->validated($request, $course));

        return redirect()->route('admin.courses.index')->with('success', 'Mata kuliah diperbarui.');
    }

    public function destroy(Course $course)
    {
        if ($course->tutorCourses()->exists()) {
            return back()->with('error', 'Tidak bisa dihapus karena sudah dipakai tutor.');
        }

        $course->delete();

        return back()->with('success', 'Mata kuliah dihapus.');
    }

    private function validated(Request $request, Course $course): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('courses')->ignore($course->id)],
            'name' => ['required', 'string', 'max:150'],
            'semester' => ['required', 'integer', 'between:1,8'],
        ]);
    }
}
