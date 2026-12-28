<?php

return [
    // Hanya email dengan domain ini yang boleh mendaftar
    'email_domain' => env('CAMPUS_EMAIL_DOMAIN', 'student.telkomuniversity.ac.id'),
    'timezone' => 'Asia/Jakarta',

    // Nilai minimal untuk mengajukan diri menjadi tutor
    'grades' => ['A', 'AB', 'B'],

    'booking_days_ahead' => 14,   // paling jauh pesan 14 hari ke depan
    'booking_min_hours' => 3,     // paling lambat pesan 3 jam sebelum mulai
    'max_pending_bookings' => 3,  // batas pesanan yang masih menunggu
];
