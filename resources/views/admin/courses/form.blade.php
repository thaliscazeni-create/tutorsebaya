@extends('layouts.app')
@section('title', 'Form mata kuliah')

@section('content')
<div class="row justify-content-center py-lg-3">
    <div class="col-md-7 col-lg-6">
        <div class="mb-3">
            <a href="{{ route('admin.courses.index') }}" class="text-decoration-none small fw-semibold text-muted">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke daftar mata kuliah
            </a>
        </div>
        <div class="card">
            <div class="ts-card-header-clean">
                <div class="d-flex align-items-center gap-2">
                    <span class="ts-icon-box ts-icon-teal" style="width: 38px; height: 38px; font-size: 1.1rem; border-radius: 10px;">
                        <i class="bi bi-{{ $course->exists ? 'pencil-square' : 'plus-circle' }}"></i>
                    </span>
                    <h5 class="mb-0 fw-bold">{{ $course->exists ? 'Edit' : 'Tambah' }} mata kuliah</h5>
                </div>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}">
                    @csrf
                    @if ($course->exists) @method('put') @endif
                    <div class="mb-3">
                        <label class="form-label" for="code">Kode mata kuliah</label>
                        <input class="form-control @error('code') is-invalid @enderror" name="code" id="code"
                            value="{{ old('code', $course->code) }}" placeholder="Contoh: SI101" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="name">Nama mata kuliah</label>
                        <input class="form-control @error('name') is-invalid @enderror" name="name" id="name"
                            value="{{ old('name', $course->name) }}" placeholder="Contoh: Algoritma dan Pemrograman" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="semester">Semester</label>
                        <input class="form-control @error('semester') is-invalid @enderror" type="number" min="1" max="8"
                            name="semester" id="semester" value="{{ old('semester', $course->semester) }}" placeholder="1 - 8" required>
                        <div class="form-text">Isi angka semester antara 1 sampai 8.</div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-check2-circle me-1"></i>Simpan
                        </button>
                        <a href="{{ route('admin.courses.index') }}" class="btn btn-light border rounded-pill px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
