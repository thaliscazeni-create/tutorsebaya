@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-body p-4">
                <h4>Daftar sebagai mahasiswa</h4>
                <p class="text-muted">Khusus email {{ '@'.config('tutorsebaya.email_domain') }}</p>
                <form method="POST" action="{{ route('register') }}" class="row g-3">
                    @csrf
                    @foreach ([
                        ['name', 'Nama lengkap', 'text', 12],
                        ['email', 'Email kampus', 'email', 6],
                        ['nim', 'NIM', 'text', 6],
                        ['study_program', 'Program studi', 'text', 6],
                        ['batch_year', 'Angkatan (tahun)', 'number', 6],
                        ['phone', 'Nomor WhatsApp (08...)', 'text', 12],
                        ['password', 'Kata sandi (min. 8, huruf dan angka)', 'password', 6],
                        ['password_confirmation', 'Ulangi kata sandi', 'password', 6],
                    ] as [$field, $label, $type, $width])
                        <div class="col-md-{{ $width }}">
                            <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                            <input class="form-control @error($field) is-invalid @enderror" type="{{ $type }}"
                                name="{{ $field }}" id="{{ $field }}" value="{{ $type === 'password' ? '' : old($field) }}" required>
                        </div>
                    @endforeach
                    <div class="col-12"><button class="btn btn-primary w-100">Daftar</button></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
