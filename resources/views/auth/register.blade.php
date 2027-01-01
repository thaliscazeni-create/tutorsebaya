@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<div class="row justify-content-center py-lg-3">
    <div class="col-xl-10 col-lg-11">
        <div class="ts-auth-card row g-0">
            <div class="col-lg-4 ts-auth-aside d-flex flex-column justify-content-between">
                <div class="position-relative">
                    <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(255,255,255,0.14); color: #fde68a;">
                        <i class="bi bi-stars me-1"></i>Bergabung Gratis
                    </span>
                    <h3 class="fw-bold text-white mb-3">Mulai belajar bareng kakak tingkat</h3>
                    <p class="small mb-4" style="color: rgba(240, 253, 250, 0.85); line-height: 1.65;">
                        Pendaftaran hanya terbuka untuk mahasiswa aktif menggunakan email resmi kampus.
                    </p>
                    <div class="d-grid gap-3 small">
                        <div class="d-flex align-items-start gap-2">
                            <span class="ts-auth-check"><i class="bi bi-1-circle"></i></span>
                            <span>Isi data diri dan nomor WhatsApp aktif</span>
                        </div>
                        <div class="d-flex align-items-start gap-2">
                            <span class="ts-auth-check"><i class="bi bi-2-circle"></i></span>
                            <span>Klik link verifikasi di email kampusmu</span>
                        </div>
                        <div class="d-flex align-items-start gap-2">
                            <span class="ts-auth-check"><i class="bi bi-3-circle"></i></span>
                            <span>Langsung cari tutor atau ajukan diri jadi tutor</span>
                        </div>
                    </div>
                </div>
                <div class="position-relative small pt-4 mt-4 border-top border-light border-opacity-25" style="color: rgba(240, 253, 250, 0.78);">
                    <i class="bi bi-lock-fill me-1"></i>Data mahasiswa tersimpan aman.
                </div>
            </div>

            <div class="col-lg-8 bg-white p-4 p-lg-5">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                    <div>
                        <h4 class="fw-bold mb-1">Daftar sebagai mahasiswa</h4>
                        <p class="text-muted small mb-0">
                            Khusus email <span class="badge rounded-pill ts-badge-teal">{{ '@'.config('tutorsebaya.email_domain') }}</span>
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('register') }}" class="row g-3">
                    @csrf
                    @foreach ([
                        ['name', 'Nama lengkap', 'text', 12, 'Contoh: Budi Santoso'],
                        ['email', 'Email kampus', 'email', 6, 'nama@' . config('tutorsebaya.email_domain')],
                        ['nim', 'NIM', 'text', 6, '1202210001'],
                        ['study_program', 'Program studi', 'text', 6, 'S1 Sistem Informasi'],
                        ['batch_year', 'Angkatan (tahun)', 'number', 6, '2024'],
                        ['phone', 'Nomor WhatsApp (08...)', 'text', 12, '081234567890'],
                        ['password', 'Kata sandi (min. 8, huruf dan angka)', 'password', 6, 'Minimal 8 karakter'],
                        ['password_confirmation', 'Ulangi kata sandi', 'password', 6, 'Ketik ulang kata sandi'],
                    ] as [$field, $label, $type, $width, $placeholder])
                        <div class="col-md-{{ $width }}">
                            <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                            <input class="form-control @error($field) is-invalid @enderror" type="{{ $type }}"
                                name="{{ $field }}" id="{{ $field }}"
                                value="{{ $type === 'password' ? '' : old($field) }}"
                                placeholder="{{ $placeholder }}" required>
                        </div>
                    @endforeach
                    <div class="col-12 mt-4">
                        <button class="btn btn-primary w-100 py-2 rounded-pill">
                            <i class="bi bi-person-plus-fill me-2"></i>Daftar Akun Mahasiswa
                        </button>
                    </div>
                </form>

                <div class="text-center small text-muted pt-3 mt-4 border-top">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
