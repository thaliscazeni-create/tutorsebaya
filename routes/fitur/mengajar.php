<?php

use App\Http\Controllers\CertificateController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TeachingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'mahasiswa'])->group(function () {
    // Tidak memakai middleware "tutor": riwayat tetap bisa dikelola walau verifikasi dicabut.
    // Kepemilikan sesi dicek di controller.
    Route::get('/mengajar', [TeachingController::class, 'index'])->name('teaching.index');
    Route::put('/mengajar/{studySession}', [TeachingController::class, 'update'])->name('teaching.update');
    Route::post('/mengajar/{studySession}/materi', [MaterialController::class, 'store'])->name('materials.store');
    Route::get('/materi/{studySession}', [MaterialController::class, 'download'])->name('materials.download');

    Route::get('/ulasan/{studySession}', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/ulasan/{studySession}', [ReviewController::class, 'store'])->name('reviews.store');

    Route::get('/sertifikat', CertificateController::class)->name('certificate.download');
});
