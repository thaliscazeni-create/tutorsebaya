@extends('layouts.app')
@section('title', 'Mata kuliah')

@section('content')
<div class="ts-page-header-soft">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="ts-icon-box ts-icon-teal" style="width: 52px; height: 52px; font-size: 1.5rem;">
                <i class="bi bi-journal-bookmark-fill"></i>
            </span>
            <div>
                <h4 class="fw-bold mb-1">Kelola mata kuliah</h4>
                <p class="text-muted small mb-0">{{ $courses->count() }} mata kuliah terdaftar pada katalog Tutor Sebaya.</p>
            </div>
        </div>
        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary rounded-pill px-4 align-self-start align-self-sm-center">
            <i class="bi bi-plus-lg me-1"></i>Tambah mata kuliah
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body p-3 p-lg-4">
        <div class="table-responsive">
            <table class="table table-modern datatable align-middle">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama mata kuliah</th>
                        <th>Semester</th>
                        <th class="text-center">Pengajuan tutor</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($courses as $course)
                        <tr>
                            <td><span class="badge rounded-pill ts-badge-teal px-3 py-2">{{ $course->code }}</span></td>
                            <td class="fw-semibold text-dark">{{ $course->name }}</td>
                            <td><span class="badge rounded-pill bg-light text-dark border px-3 py-1">Semester {{ $course->semester }}</span></td>
                            <td class="text-center">
                                <span class="badge rounded-pill {{ $course->tutor_courses_count > 0 ? 'ts-badge-teal' : 'bg-light text-muted border' }} px-3 py-1">
                                    {{ $course->tutor_courses_count }} pengajuan
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-outline-dark btn-sm rounded-pill px-3 me-1" title="Edit">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>
                                <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" class="d-inline"
                                    data-confirm="Hapus {{ $course->name }}?">
                                    @csrf @method('delete')
                                    <button class="btn btn-outline-danger btn-sm rounded-pill px-2" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
