@extends('layouts.app')

@section('content')
<div class="bg-white border rounded-3 p-5 text-center">
    <h1 class="display-6 fw-bold">Belajar bareng kakak tingkat</h1>
    <p class="lead">Cari tutor untuk mata kuliah yang sulit, pesan jadwalnya, lalu belajar lewat Meet, Zoom, atau tatap muka di kampus. Gratis.</p>
    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Daftar dengan email kampus</a>
</div>
<div class="row g-3 mt-2">
    @foreach ([
        ['search', 'Cari tutor', 'Tutor sudah diperiksa nilainya oleh admin.'],
        ['calendar-check', 'Pesan sesi', 'Pilih jadwal yang cocok, tunggu tutor menerima.'],
        ['star', 'Beri ulasan', 'Bantu mahasiswa lain memilih tutor.'],
    ] as [$icon, $title, $text])
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <i class="bi bi-{{ $icon }} fs-2 text-primary"></i>
                    <h5 class="mt-2">{{ $title }}</h5>
                    <p class="mb-0 text-muted">{{ $text }}</p>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
