<?php

namespace App\Http\Controllers;

use App\Models\StudySession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    public function store(Request $request, StudySession $studySession)
    {
        abort_unless($studySession->tutor_id === $request->user()->id, 403);
        abort_unless($studySession->status === StudySession::DONE, 403, 'Materi diunggah setelah sesi selesai.');

        $request->validate(['material' => ['required', 'file', 'mimes:pdf', 'max:5120']]);

        $file = $request->file('material');
        $path = $file->store('materials');

        if ($studySession->material_path) {
            Storage::delete($studySession->material_path);
        }

        $studySession->update(['material_path' => $path, 'material_name' => $file->getClientOriginalName()]);

        return back()->with('success', 'Materi diunggah.');
    }

    public function download(Request $request, StudySession $studySession)
    {
        abort_unless(in_array($request->user()->id, [$studySession->student_id, $studySession->tutor_id]), 403);
        abort_unless($studySession->material_path && Storage::exists($studySession->material_path), 404);

        // Garis miring tidak boleh ada di nama file unduhan
        return Storage::download($studySession->material_path, str_replace(['/', '\\'], '-', $studySession->material_name));
    }
}
