@extends('layouts.app')
@section('title', 'Verifikasi email')

@section('content')
<div class="row justify-content-center py-lg-5">
    <div class="col-md-7 col-lg-6">
        <div class="card text-center">
            <div class="card-body p-4 p-lg-5">
                <span class="ts-empty-icon mb-3" style="width: 76px; height: 76px; font-size: 2rem;">
                    <i class="bi bi-envelope-paper-heart"></i>
                </span>
                <h3 class="fw-bold mb-2">Cek email kampusmu</h3>
                <p class="text-muted mb-3">
                    Kami sudah mengirimkan link verifikasi ke alamat email berikut. Klik link tersebut sebelum memakai fitur lengkap Tutor Sebaya.
                </p>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill mb-4" style="background: #f0fdfa; border: 1px solid #ccfbf1;">
                    <i class="bi bi-envelope-at text-primary"></i>
                    <strong class="text-dark small">{{ auth()->user()->email }}</strong>
                </div>
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button class="btn btn-primary rounded-pill px-4">
                        <i class="bi bi-arrow-clockwise me-1"></i>Kirim ulang email verifikasi
                    </button>
                </form>
                <div class="small text-muted mt-3">
                    Tidak menemukan email? Coba cek folder <em>Spam</em> atau <em>Promosi</em>.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
