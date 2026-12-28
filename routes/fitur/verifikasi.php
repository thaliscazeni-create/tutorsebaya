<?php

use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\TranscriptController;
use App\Http\Controllers\TutorApplicationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'mahasiswa'])->group(function () {
    Route::get('/jadi-tutor', [TutorApplicationController::class, 'create'])->name('tutor.apply');
    Route::post('/jadi-tutor', [TutorApplicationController::class, 'store'])->name('tutor.apply.store');
});

// Hanya admin atau pemilik transkrip (dicek di controller)
Route::get('/transkrip/{tutorCourse}', TranscriptController::class)
    ->middleware(['auth', 'verified'])->name('transcripts.show');

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('mata-kuliah', CourseController::class)
        ->parameters(['mata-kuliah' => 'course'])->names('courses')->except('show');
    Route::get('/verifikasi', [VerificationController::class, 'index'])->name('verifications.index');
    Route::put('/verifikasi/{tutorCourse}', [VerificationController::class, 'update'])->name('verifications.update');
});

