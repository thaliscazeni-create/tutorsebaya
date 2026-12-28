<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TutorCatalogController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'mahasiswa'])->group(function () {
    Route::get('/tutor', [TutorCatalogController::class, 'index'])->name('tutors.index');
    Route::get('/tutor/{tutor}', [TutorCatalogController::class, 'show'])->name('tutors.show');
    Route::post('/tutor/{tutor}/pesan', [BookingController::class, 'store'])->name('bookings.store');

    Route::get('/pesanan', [BookingController::class, 'index'])->name('bookings.index');
    Route::put('/pesanan/{studySession}/batal', [BookingController::class, 'cancel'])->name('bookings.cancel');

    Route::resource('jadwal', ScheduleController::class)->middleware('tutor')
        ->parameters(['jadwal' => 'schedule'])->names('schedules')->except('show');
});
