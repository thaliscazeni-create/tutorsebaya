@extends('layouts.app')

@section('content')
@php
    $user = auth()->user();
    $hour = now(config('tutorsebaya.timezone'))->hour;
    $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
    $initial = strtoupper(mb_substr(trim($user->name), 0, 1));
    $summary = $summary ?? ['upcoming' => $upcoming->count(), 'completed' => 0, 'verified_courses' => 0, 'pending_courses' => 0];
@endphp

{{-- Greeting Banner --}}
<div class="ts-page-header">
    <div class="row g-3 align-items-center position-relative">
        <div class="col-md-8 d-flex align-items-center gap-3">
            <span class="ts-avatar ts-avatar-lg d-none d-sm-inline-flex">{{ $initial }}</span>
            <div>
                <div class="small mb-1" style="color: rgba(240, 253, 250, 0.85);">
                    <i class="bi bi-sun-fill text-warning me-1"></i>{{ $greeting }}
                    @if ($user->nim) &bull; NIM {{ $user->nim }} @endif
                </div>
                <h2 class="fw-bold mb-1">Halo, {{ $user->name }}</h2>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    @if ($user->study_program)
                        <span class="badge rounded-pill" style="background: rgba(255,255,255,0.16); color: #fff;">
                            <i class="bi bi-mortarboard me-1"></i>{{ $user->study_program }}
                        </span>
                    @endif
                    @if ($user->isTutor())
                        <span class="badge rounded-pill" style="background: #fef3c7; color: #92400e;">
                            <i class="bi bi-patch-check-fill me-1"></i>Tutor Terverifikasi
                        </span>
                    @else
                        <span class="badge rounded-pill" style="background: rgba(255,255,255,0.16); color: #fff;">
                            <i class="bi bi-person me-1"></i>Mahasiswa
                        </span>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4 text-md-end">
            @if (! $user->isAdmin() && Route::has('tutor.apply'))
                <a href="{{ route('tutor.apply') }}" class="btn ts-btn-white rounded-pill px-4">
                    <i class="bi bi-patch-plus me-1"></i>{{ $user->isTutor() ? 'Tambah Mata Kuliah Tutor' : 'Ajukan Jadi Tutor' }}
                </a>
            @else
                <a href="{{ route('profile.edit') }}" class="btn ts-btn-white rounded-pill px-4">
                    <i class="bi bi-person-gear me-1"></i>Kelola Profil
                </a>
            @endif
        </div>
    </div>
</div>

@unless ($user->hasVerifiedEmail())
    <div class="alert alert-warning ts-alert d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-4">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-envelope-exclamation-fill fs-5"></i>
            <span><strong>Email kampus belum diverifikasi.</strong> Verifikasi dulu agar semua fitur bisa dipakai.</span>
        </div>
        <a href="{{ route('verification.notice') }}" class="btn btn-warning btn-sm rounded-pill px-3 fw-semibold">
            Verifikasi sekarang
        </a>
    </div>
@endunless

{{-- Quick Stats --}}
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="ts-stat-tile d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted fw-medium mb-1">Sesi Mendatang</div>
                <div class="stat-number">{{ $summary['upcoming'] }}</div>
            </div>
            <span class="ts-icon-box ts-icon-teal"><i class="bi bi-calendar-event-fill"></i></span>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="ts-stat-tile d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted fw-medium mb-1">Sesi Selesai</div>
                <div class="stat-number text-success">{{ $summary['completed'] }}</div>
            </div>
            <span class="ts-icon-box ts-icon-emerald"><i class="bi bi-check-circle-fill"></i></span>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="ts-stat-tile d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted fw-medium mb-1">Mata Kuliah Tutor</div>
                <div class="stat-number" style="color: #b45309;">{{ $summary['verified_courses'] }}</div>
                @if ($summary['pending_courses'] > 0)
                    <div class="small text-warning fw-medium">{{ $summary['pending_courses'] }} menunggu verifikasi</div>
                @endif
            </div>
            <span class="ts-icon-box ts-icon-amber"><i class="bi bi-patch-check-fill"></i></span>
        </div>
    </div>
</div>

{{-- Main Content --}}
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="ts-card-header-clean">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-calendar2-week text-primary fs-5"></i>
                    <h5 class="mb-0 fw-bold">Sesi terdekat</h5>
                </div>
                <span class="badge rounded-pill ts-badge-teal px-3 py-2">{{ $upcoming->count() }} terjadwal</span>
            </div>
            <div class="card-body p-4">
                @if ($upcoming->isNotEmpty())
                    <div class="d-grid gap-3">
                        @foreach ($upcoming as $session)
                            @php
                                $partner = $session->tutor_id === auth()->id() ? $session->student : $session->tutor;
                                $roleLabel = $session->tutor_id === auth()->id() ? 'Mahasiswa' : 'Tutor';
                            @endphp
                            <div class="ts-session-item d-flex gap-3 align-items-start">
                                <div class="ts-date-box">
                                    <div class="ts-date-month">{{ $session->date->translatedFormat('M') }}</div>
                                    <div class="ts-date-day">{{ $session->date->format('d') }}</div>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                                        <div>
                                            <span class="badge rounded-pill ts-badge-teal me-1">{{ $session->tutorCourse->course->code ?? 'MK' }}</span>
                                            <strong class="text-dark">{{ $session->tutorCourse->course->name }}</strong>
                                        </div>
                                        <span class="ts-status-pill is-{{ $session->badge() }}">{{ $session->status }}</span>
                                    </div>
                                    <div class="fw-medium mb-2">{{ $session->topic }}</div>
                                    <div class="d-flex flex-wrap gap-3 small text-muted">
                                        <span><i class="bi bi-clock me-1 text-primary"></i>{{ substr($session->start_time, 0, 5) }} - {{ substr($session->end_time, 0, 5) }} WIB</span>
                                        <span><i class="bi bi-{{ $session->mode === 'online' ? 'camera-video' : 'geo-alt' }} me-1 text-primary"></i>{{ ucfirst($session->mode ?? 'online') }}</span>
                                        <span><i class="bi bi-person me-1 text-primary"></i>{{ $roleLabel }}: {{ $partner->name }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="ts-empty-state">
                        <span class="ts-empty-icon"><i class="bi bi-calendar2-x"></i></span>
                        <h6 class="fw-bold mb-1">Belum ada sesi yang dijadwalkan</h6>
                        <p class="text-muted small mb-3 mx-auto" style="max-width: 360px;">
                            Sesi belajar yang sudah diterima akan muncul di sini lengkap dengan tanggal, waktu, dan partner belajarmu.
                        </p>
                        @if (Route::has('tutors.index'))
                            <a href="{{ route('tutors.index') }}" class="btn btn-primary btn-sm rounded-pill px-4">
                                <i class="bi bi-search me-1"></i>Cari Tutor Sekarang
                            </a>
                        @elseif (Route::has('tutor.apply'))
                            <a href="{{ route('tutor.apply') }}" class="btn btn-outline-primary btn-sm rounded-pill px-4">
                                <i class="bi bi-patch-plus me-1"></i>Ajukan Diri Jadi Tutor
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="ts-card-header-clean">
                <h5 class="mb-0 fw-bold"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Akses cepat</h5>
            </div>
            <div class="card-body p-3 d-grid gap-2">
                @if (Route::has('tutors.index'))
                    <a href="{{ route('tutors.index') }}" class="btn btn-light border text-start d-flex align-items-center justify-content-between py-2 px-3 rounded-3">
                        <span><i class="bi bi-search text-primary me-2"></i>Cari Tutor</span>
                        <i class="bi bi-chevron-right small text-muted"></i>
                    </a>
                @endif
                @if (Route::has('bookings.index'))
                    <a href="{{ route('bookings.index') }}" class="btn btn-light border text-start d-flex align-items-center justify-content-between py-2 px-3 rounded-3">
                        <span><i class="bi bi-calendar-check text-primary me-2"></i>Pesanan Saya</span>
                        <i class="bi bi-chevron-right small text-muted"></i>
                    </a>
                @endif
                @if ($user->isTutor() && Route::has('schedules.index'))
                    <a href="{{ route('schedules.index') }}" class="btn btn-light border text-start d-flex align-items-center justify-content-between py-2 px-3 rounded-3">
                        <span><i class="bi bi-clock text-primary me-2"></i>Kelola Jadwal Saya</span>
                        <i class="bi bi-chevron-right small text-muted"></i>
                    </a>
                @endif
                @if (! $user->isAdmin() && Route::has('tutor.apply'))
                    <a href="{{ route('tutor.apply') }}" class="btn btn-light border text-start d-flex align-items-center justify-content-between py-2 px-3 rounded-3">
                        <span><i class="bi bi-patch-check text-primary me-2"></i>Pengajuan Tutor</span>
                        <i class="bi bi-chevron-right small text-muted"></i>
                    </a>
                @endif
                <a href="{{ route('profile.edit') }}" class="btn btn-light border text-start d-flex align-items-center justify-content-between py-2 px-3 rounded-3">
                    <span><i class="bi bi-person-circle text-primary me-2"></i>Edit Profil &amp; Sandi</span>
                    <i class="bi bi-chevron-right small text-muted"></i>
                </a>
            </div>
        </div>

        <div class="card border-0" style="background: linear-gradient(135deg, #f0fdfa 0%, #ccfbf1 100%);">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-lightbulb-fill text-warning fs-5"></i>
                    <h6 class="fw-bold mb-0">Tips singkat</h6>
                </div>
                <p class="small text-secondary mb-0" style="line-height: 1.65;">
                    Pastikan nomor WhatsApp di profil selalu aktif agar tutor maupun mahasiswa mudah berkoordinasi sebelum sesi dimulai.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
