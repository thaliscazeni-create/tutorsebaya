@extends('layouts.app')
@section('title', 'Profil')

@section('content')
@php
    $initial = strtoupper(mb_substr(trim($user->name), 0, 1));
@endphp

<div class="ts-page-header-soft">
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="ts-avatar ts-avatar-lg">{{ $initial }}</span>
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h4 class="fw-bold mb-0">{{ $user->name }}</h4>
                    @if ($user->isAdmin())
                        <span class="badge rounded-pill ts-badge-amber">Admin</span>
                    @elseif ($user->isTutor())
                        <span class="badge rounded-pill ts-badge-teal"><i class="bi bi-patch-check-fill me-1"></i>Tutor Terverifikasi</span>
                    @else
                        <span class="badge rounded-pill bg-light text-secondary border">Mahasiswa</span>
                    @endif
                </div>
                <div class="small text-muted mt-1">
                    <i class="bi bi-envelope me-1"></i>{{ $user->email }}
                    @if ($user->nim)
                        <span class="mx-1">&bull;</span><i class="bi bi-person-vcard me-1"></i>NIM {{ $user->nim }}
                    @endif
                </div>
            </div>
        </div>
        @if ($user->study_program)
            <span class="badge rounded-pill bg-white border text-dark px-3 py-2 align-self-start align-self-sm-center">
                <i class="bi bi-mortarboard text-primary me-1"></i>{{ $user->study_program }}
                @if ($user->batch_year) &bull; {{ $user->batch_year }} @endif
            </span>
        @endif
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="ts-card-header-clean">
                <h5 class="mb-0 fw-bold"><i class="bi bi-person-lines-fill text-primary me-2"></i>Informasi profil</h5>
                <span class="small text-muted">Email &amp; NIM bersifat tetap</span>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('put')
                    <div class="mb-3">
                        <label class="form-label" for="name">Nama lengkap</label>
                        <input class="form-control @error('name') is-invalid @enderror" name="name" id="name" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="study_program">Program studi</label>
                            <input class="form-control @error('study_program') is-invalid @enderror" name="study_program" id="study_program" value="{{ old('study_program', $user->study_program) }}" placeholder="S1 Sistem Informasi">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="phone">Nomor WhatsApp</label>
                            <input class="form-control @error('phone') is-invalid @enderror" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" placeholder="081234567890">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="bio">Tentang saya</label>
                        <textarea class="form-control @error('bio') is-invalid @enderror" name="bio" id="bio" rows="4" placeholder="Ceritakan singkat minat belajarmu atau pengalaman mengajar...">{{ old('bio', $user->bio) }}</textarea>
                        <div class="form-text">Akan ditampilkan pada profil tutor jika kamu sudah terverifikasi.</div>
                    </div>
                    <button class="btn btn-primary rounded-pill px-4">
                        <i class="bi bi-check2-circle me-1"></i>Simpan perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5 d-grid gap-4 align-content-start">
        @if (! $user->isAdmin() && Route::has('tutor.apply'))
            <div class="card">
                <div class="ts-card-header-clean">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-patch-check-fill text-primary me-2"></i>Status tutor</h5>
                </div>
                <div class="card-body p-4">
                    @if ($user->tutorCourses->isNotEmpty())
                        <div class="d-grid gap-2 mb-3">
                            @foreach ($user->tutorCourses as $item)
                                <div class="d-flex align-items-center justify-content-between gap-2 p-2 px-3 rounded-3 bg-light border">
                                    <span class="small fw-semibold text-dark">{{ $item->course->name }}</span>
                                    <span class="ts-status-pill is-{{ $item->badge() }}">{{ $item->status }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-3 rounded-3 bg-light border text-center mb-3">
                            <i class="bi bi-award fs-3 text-primary d-block mb-1"></i>
                            <div class="small fw-semibold text-dark">Belum pernah mengajukan jadi tutor</div>
                            <div class="small text-muted">Punya nilai bagus? Bagikan ilmumu ke sesama mahasiswa!</div>
                        </div>
                    @endif
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('tutor.apply') }}" class="btn btn-primary btn-sm rounded-pill px-3">
                            <i class="bi bi-plus-circle me-1"></i>Ajukan diri jadi tutor
                        </a>
                        @if ($user->isTutor() && Route::has('certificate.download'))
                            <a href="{{ route('certificate.download') }}" class="btn btn-outline-success btn-sm rounded-pill px-3">
                                <i class="bi bi-download me-1"></i>Unduh sertifikat
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <div class="card">
            <div class="ts-card-header-clean">
                <h5 class="mb-0 fw-bold"><i class="bi bi-shield-lock-fill text-secondary me-2"></i>Ganti kata sandi</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('profile.password') }}" class="d-grid gap-3">
                    @csrf
                    @method('put')
                    <div>
                        <label class="form-label" for="current_password">Kata sandi lama</label>
                        <input class="form-control" type="password" name="current_password" id="current_password" placeholder="Masukkan kata sandi saat ini" required>
                    </div>
                    <div>
                        <label class="form-label" for="password">Kata sandi baru</label>
                        <input class="form-control" type="password" name="password" id="password" placeholder="Min. 8 karakter, huruf & angka" required>
                    </div>
                    <div>
                        <label class="form-label" for="password_confirmation">Ulangi kata sandi baru</label>
                        <input class="form-control" type="password" name="password_confirmation" id="password_confirmation" placeholder="Ketik ulang kata sandi baru" required>
                    </div>
                    <div>
                        <button class="btn btn-outline-dark rounded-pill px-4">
                            <i class="bi bi-key me-1"></i>Perbarui kata sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
