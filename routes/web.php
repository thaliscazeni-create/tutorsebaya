<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// Setiap anggota cukup menambah file sendiri di routes/fitur/, jadi web.php tidak perlu diedit bersama
foreach (glob(__DIR__.'/fitur/*.php') as $file) {
    require $file;
}
