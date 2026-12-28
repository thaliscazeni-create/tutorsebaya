@extends('layouts.app')
@section('title', 'Form mata kuliah')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card"><div class="card-body">
            <h5>{{ $course->exists ? 'Edit' : 'Tambah' }} mata kuliah</h5>
            <form method="POST" action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}">
                @csrf
                @if ($course->exists) @method('put') @endif
                <label class="form-label" for="code">Kode</label>
                <input class="form-control mb-3" name="code" id="code" value="{{ old('code', $course->code) }}" required>
                <label class="form-label" for="name">Nama</label>
                <input class="form-control mb-3" name="name" id="name" value="{{ old('name', $course->name) }}" required>
                <label class="form-label" for="semester">Semester</label>
                <input class="form-control mb-3" type="number" min="1" max="8" name="semester" id="semester" value="{{ old('semester', $course->semester) }}" required>
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.courses.index') }}" class="btn btn-link">Batal</a>
            </form>
        </div></div>
    </div>
</div>
@endsection
