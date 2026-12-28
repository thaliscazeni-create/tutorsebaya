@extends('layouts.app')
@section('title', 'Mata kuliah')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4 class="mb-0">Mata kuliah</h4>
    <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">Tambah</a>
</div>
<div class="table-responsive bg-white border rounded-3 p-3">
    <table class="table datatable">
        <thead><tr><th>Kode</th><th>Nama</th><th>Semester</th><th>Pengajuan tutor</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach ($courses as $course)
                <tr>
                    <td>{{ $course->code }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->semester }}</td>
                    <td>{{ $course->tutor_courses_count }}</td>
                    <td>
                        <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-outline-dark btn-sm"><i class="bi bi-pencil-square"></i></a>
                        <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" class="d-inline"
                            data-confirm="Hapus {{ $course->name }}?">
                            @csrf @method('delete')
                            <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
