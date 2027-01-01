@extends('layouts.app')

@section('content')
@php
    $courses = $courses ?? collect();
    $stats = $stats ?? ['courses' => 0, 'tutors' => 0, 'sessions' => 0];
    $minGrade = collect(config('tutorsebaya.grades'))->last();
@endphp

{{-- Hero Section --}}
<section class="ts-hero mb-4">
    <div class="row g-4 align-items-center position-relative">
        <div class="col-lg-7">
            <span class="ts-hero-eyebrow mb-3">
                <i class="bi bi-stars text-warning"></i>
                Platform Peer-Tutoring Kampus &bull; 100% Gratis
            </span>
            <h1 class="ts-hero-title mb-3">
                Belajar bareng <span class="ts-hero-highlight">kakak tingkat</span> jadi lebih mudah &amp; terarah
            </h1>
            <p class="ts-hero-lead mb-4 pe-lg-4">
                Temukan tutor terverifikasi untuk mata kuliah yang menantang, atur jadwal belajar sesuai waktumu, lalu diskusi lewat Google Meet, Zoom, atau tatap muka di kampus.
            </p>
            <div class="d-flex flex-wrap gap-3 mb-4">
                <a href="{{ route('register') }}" class="btn ts-btn-white btn-lg rounded-pill px-4">
                    <i class="bi bi-person-plus-fill me-2"></i>Daftar dengan Email Kampus
                </a>
                <a href="{{ route('login') }}" class="btn ts-btn-glass btn-lg rounded-pill px-4">
                    Sudah punya akun? Masuk
                </a>
            </div>
            <div class="ts-hero-trust">
                <span><i class="bi bi-check-circle-fill text-warning me-1"></i>Khusus email kampus</span>
                <span><i class="bi bi-check-circle-fill text-warning me-1"></i>Transkrip dicek admin</span>
                <span><i class="bi bi-check-circle-fill text-warning me-1"></i>Online &amp; tatap muka</span>
            </div>
        </div>

        {{-- Interactive-style preview mockup card --}}
        <div class="col-lg-5">
            <div class="ts-preview-stack">
                <div class="d-flex justify-content-end mb-2 me-2">
                    <span class="ts-floating-chip">
                        <span class="ts-icon-box ts-icon-emerald" style="width: 30px; height: 30px; font-size: 0.9rem; border-radius: 9px;">
                            <i class="bi bi-patch-check-fill"></i>
                        </span>
                        <span><strong class="d-block lh-1">Terverifikasi Admin</strong><small class="text-muted">Nilai minimal {{ $minGrade }}</small></span>
                    </span>
                </div>

                <div class="ts-preview-card">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="ts-avatar">RA</span>
                            <div>
                                <div class="fw-bold lh-sm">Rizky Aditya</div>
                                <div class="small text-muted">S1 Sistem Informasi &bull; Tutor</div>
                            </div>
                        </div>
                        <span class="badge rounded-pill ts-badge-amber px-2 py-1">
                            <i class="bi bi-star-fill text-warning me-1"></i>5.0
                        </span>
                    </div>

                    <div class="p-3 rounded-3 mb-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge ts-badge-teal rounded-pill">SI101</span>
                            <span class="ts-grade-chip" style="min-width: 30px; font-size: 0.78rem; padding: 0.12rem 0.45rem;">Nilai A</span>
                        </div>
                        <div class="fw-bold mt-1">Algoritma dan Pemrograman</div>
                        <div class="small text-muted">Topik: Fungsi rekursif &amp; latihan soal</div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge rounded-pill bg-light text-dark border px-3 py-2 fw-medium">
                            <i class="bi bi-calendar3 text-primary me-1"></i>Kamis, 19:00 WIB
                        </span>
                        <span class="badge rounded-pill bg-light text-dark border px-3 py-2 fw-medium">
                            <i class="bi bi-camera-video text-primary me-1"></i>Google Meet
                        </span>
                    </div>

                    <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                        <span class="small text-muted">Biaya sesi</span>
                        <span class="fw-bold text-success"><i class="bi bi-gift me-1"></i>Gratis</span>
                    </div>
                </div>

                <div class="d-flex justify-content-start mt-2 ms-2">
                    <span class="ts-floating-chip">
                        <span class="ts-icon-box ts-icon-amber" style="width: 30px; height: 30px; font-size: 0.9rem; border-radius: 9px;">
                            <i class="bi bi-chat-quote-fill"></i>
                        </span>
                        <span class="small">&ldquo;Penjelasannya runtut dan sabar.&rdquo;</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Stats Strip --}}
<section class="ts-stats-strip mb-5">
    <div class="row g-3 text-center">
        <div class="col-6 col-md-3">
            <div class="stat-number">{{ $stats['courses'] > 0 ? $stats['courses'] : '8+' }}</div>
            <div class="small text-muted fw-medium mt-1">Mata Kuliah Aktif</div>
        </div>
        <div class="col-6 col-md-3 border-start-md">
            <div class="stat-number">{{ $stats['tutors'] > 0 ? $stats['tutors'] : '100%' }}</div>
            <div class="small text-muted fw-medium mt-1">{{ $stats['tutors'] > 0 ? 'Tutor Terverifikasi' : 'Transkrip Dicek Admin' }}</div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-number">{{ $stats['sessions'] > 0 ? $stats['sessions'] : '2 Mode' }}</div>
            <div class="small text-muted fw-medium mt-1">{{ $stats['sessions'] > 0 ? 'Sesi Belajar Terjadwal' : 'Online & Tatap Muka' }}</div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-number text-success">Rp0</div>
            <div class="small text-muted fw-medium mt-1">Gratis Untuk Mahasiswa</div>
        </div>
    </div>
</section>

{{-- Keunggulan Section --}}
<section class="mb-5">
    <div class="text-center mb-4">
        <span class="ts-section-label mb-2"><i class="bi bi-award"></i>Kenapa Tutor Sebaya</span>
        <h2 class="fw-bold mb-2">Dirancang biar belajar makin nyaman</h2>
        <p class="text-muted mx-auto mb-0" style="max-width: 560px;">
            Tidak perlu bingung cari teman diskusi sebelum kuis atau UTS. Semua tutor sudah diseleksi dan punya jadwal jelas.
        </p>
    </div>

    <div class="row g-4">
        @foreach ([
            ['patch-check-fill', 'ts-icon-teal', 'Tutor Terverifikasi', 'Setiap calon tutor melampirkan bukti transkrip dengan nilai minimal ' . $minGrade . ' dan diperiksa langsung oleh admin.'],
            ['calendar-check-fill', 'ts-icon-sky', 'Jadwal Fleksibel', 'Pilih slot belajar yang cocok — bisa online lewat Meet/Zoom atau diskusi langsung di perpustakaan kampus.'],
            ['star-fill', 'ts-icon-amber', 'Ulasan Jujur', 'Lihat rating dan komentar mahasiswa lain setelah sesi selesai agar lebih yakin memilih tutor.'],
        ] as [$icon, $tone, $title, $text])
            <div class="col-md-4">
                <div class="card ts-card-hover h-100">
                    <div class="card-body p-4">
                        <span class="ts-icon-box {{ $tone }} mb-3">
                            <i class="bi bi-{{ $icon }}"></i>
                        </span>
                        <h5 class="fw-bold mb-2">{{ $title }}</h5>
                        <p class="text-muted mb-0" style="font-size: 0.94rem; line-height: 1.65;">{{ $text }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Cara Kerja Section --}}
<section class="mb-5">
    <div class="card border-0" style="background: linear-gradient(135deg, #ffffff 0%, #f0fdfa 100%); border: 1px solid #ccfbf1 !important;">
        <div class="card-body p-4 p-lg-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-4">
                <div>
                    <span class="ts-section-label mb-2"><i class="bi bi-signpost-split"></i>Alur Singkat</span>
                    <h2 class="fw-bold mb-0">Mulai belajar dalam 3 langkah</h2>
                </div>
                <span class="small text-muted">Cepat, rapi, tanpa ribet chat satu-satu.</span>
            </div>

            <div class="row g-4">
                @foreach ([
                    ['01', 'person-vcard', 'Daftar dengan Email Kampus', 'Buat akun mahasiswa menggunakan email ' . '@' . config('tutorsebaya.email_domain') . ' lalu verifikasi emailmu.'],
                    ['02', 'journal-check', 'Cari Tutor & Pesan Sesi', 'Pilih mata kuliah yang dibutuhkan, tentukan jadwal dan topik, lalu tunggu tutor menyetujui pesanan.'],
                    ['03', 'trophy', 'Belajar & Beri Ulasan', 'Ikuti sesi belajar hingga tuntas dan tulis ulasan untuk membantu sesama mahasiswa.'],
                ] as [$num, $icon, $title, $desc])
                    <div class="col-md-4">
                        <div class="bg-white border rounded-4 p-4 h-100">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="ts-step-num">{{ $num }}</span>
                                <i class="bi bi-{{ $icon }} fs-4 text-primary opacity-75"></i>
                            </div>
                            <h5 class="fw-bold mb-2">{{ $title }}</h5>
                            <p class="text-muted small mb-0" style="line-height: 1.65;">{{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Mata Kuliah Populer --}}
@if ($courses->isNotEmpty())
    <section class="mb-5">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-4">
            <div>
                <span class="ts-section-label mb-2"><i class="bi bi-book"></i>Katalog Mata Kuliah</span>
                <h2 class="fw-bold mb-0">Mata kuliah yang bisa dipelajari</h2>
            </div>
            <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">
                Gabung untuk cari tutor <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3">
            @foreach ($courses as $course)
                <div class="col-sm-6 col-lg-3">
                    <div class="ts-course-card d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge ts-badge-teal rounded-pill">{{ $course->code }}</span>
                                <span class="small text-muted">Smt {{ $course->semester }}</span>
                            </div>
                            <h6 class="fw-bold mb-2 lh-base">{{ $course->name }}</h6>
                        </div>
                        <div class="small text-muted pt-2 border-top d-flex align-items-center gap-1">
                            <i class="bi bi-person-check text-primary"></i>
                            <span>{{ $course->tutor_courses_count }} tutor terverifikasi</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif

{{-- Bottom CTA --}}
<section class="ts-cta-band">
    <div class="row g-4 align-items-center position-relative" style="z-index: 1;">
        <div class="col-lg-8">
            <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(255,255,255,0.14); color: #fde68a;">
                <i class="bi bi-megaphone-fill me-1"></i>Terbuka untuk Mahasiswa Berprestasi
            </span>
            <h2 class="fw-bold text-white mb-2">Punya nilai bagus di mata kuliah tertentu?</h2>
            <p class="mb-0" style="color: rgba(240, 253, 250, 0.85);">
                Bantu adik tingkat memahami materi sambil mengasah kemampuan mengajar dan dapatkan sertifikat kontribusi tutor.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="{{ route('register') }}" class="btn ts-btn-white btn-lg rounded-pill px-4">
                Daftar Sekarang <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>
@endsection
