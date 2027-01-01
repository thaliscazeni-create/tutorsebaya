@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="row justify-content-center py-lg-4">
    <div class="col-xl-9 col-lg-10">
        <div class="ts-auth-card row g-0">
            <div class="col-md-5 ts-auth-aside d-flex flex-column justify-content-between">
                <div class="position-relative">
                    <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(255,255,255,0.14); color: #fde68a;">
                        <i class="bi bi-mortarboard-fill me-1"></i>Tutor Sebaya
                    </span>
                    <h3 class="fw-bold text-white mb-3">Selamat datang kembali!</h3>
                    <p class="small mb-4" style="color: rgba(240, 253, 250, 0.85); line-height: 1.65;">
                        Masuk untuk melihat jadwal belajar, memesan sesi baru, atau mengelola pengajuan tutor sebaya kamu.
                    </p>
                    <div class="d-grid gap-3 small">
                        <div class="d-flex align-items-center gap-2">
                            <span class="ts-auth-check"><i class="bi bi-shield-check"></i></span>
                            <span>Tutor terverifikasi admin</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="ts-auth-check"><i class="bi bi-calendar2-check"></i></span>
                            <span>Jadwal online &amp; tatap muka</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="ts-auth-check"><i class="bi bi-gift"></i></span>
                            <span>100% gratis untuk mahasiswa</span>
                        </div>
                    </div>
                </div>
                <div class="position-relative small pt-4 mt-4 border-top border-light border-opacity-25" style="color: rgba(240, 253, 250, 0.78);">
                    Khusus email {{ '@'.config('tutorsebaya.email_domain') }}
                </div>
            </div>

            <div class="col-md-7 bg-white p-4 p-lg-5">
                <h4 class="fw-bold mb-1">Masuk ke akun</h4>
                <p class="text-muted small mb-4">Gunakan email kampus dan kata sandi terdaftar.</p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="email">Email kampus</label>
                        <div class="input-group ts-input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input class="form-control @error('email') is-invalid @enderror" type="email" name="email" id="email"
                                value="{{ old('email') }}" placeholder="nama{{ '@'.config('tutorsebaya.email_domain') }}" required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password">Kata sandi</label>
                        <div class="input-group ts-input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input class="form-control @error('password') is-invalid @enderror" type="password" name="password" id="password"
                                placeholder="Masukkan kata sandi" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small" for="remember">Ingat saya</label>
                        </div>
                    </div>

                    <button class="btn btn-primary w-100 py-2 rounded-pill mb-3">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                    </button>
                </form>

                <div class="text-center small text-muted pt-3 border-top">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Daftar sekarang</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
