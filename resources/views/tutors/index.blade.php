@extends('layouts.app')
@section('title', 'Cari tutor')

@section('content')
<h4>Cari tutor</h4>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-5">
        <select class="form-select" name="course_id">
            <option value="">Semua mata kuliah</option>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}" @selected(($filter['course_id'] ?? '') == $course->id)>{{ $course->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select class="form-select" name="day">
            <option value="">Semua hari</option>
            @foreach (\App\Models\Schedule::DAYS as $number => $name)
                <option value="{{ $number }}" @selected(($filter['day'] ?? '') == $number)>{{ $name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select class="form-select" name="rating">
            <option value="">Semua rating</option>
            @foreach ([4, 3, 2] as $rating)
                <option value="{{ $rating }}" @selected(($filter['rating'] ?? '') == $rating)>{{ $rating }} ke atas</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2 d-flex gap-2">
        <button class="btn btn-primary flex-fill">Cari</button>
        <a href="{{ route('tutors.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="row g-3">
    @forelse ($tutors as $tutor)
        <div class="col-md-4">
            <div class="card h-100"><div class="card-body d-flex flex-column">
                <h5 class="mb-0">{{ $tutor->name }}</h5>
                <div class="text-muted small">{{ $tutor->study_program }} {{ $tutor->batch_year }}</div>
                <div class="my-2">
                    @if ($tutor->reviews_received_count)
                        <i class="bi bi-star-fill text-warning"></i> {{ number_format($tutor->reviews_received_avg_rating, 1) }} ({{ $tutor->reviews_received_count }} ulasan)
                    @else
                        <span class="text-muted">Belum ada ulasan</span>
                    @endif
                </div>
                <div class="mb-3">
                    @foreach ($tutor->verifiedCourses as $item)
                        <span class="badge text-bg-light border">{{ $item->course->name }}</span>
                    @endforeach
                </div>
                <a href="{{ route('tutors.show', array_filter(['tutor' => $tutor->id, 'course_id' => $filter['course_id'] ?? null, 'day' => $filter['day'] ?? null])) }}"
                    class="btn btn-outline-primary mt-auto">Lihat jadwal</a>
            </div></div>
        </div>
    @empty
        <div class="col-12 text-muted">Belum ada tutor yang cocok.</div>
    @endforelse
</div>
<div class="mt-3">{{ $tutors->links() }}</div>
@endsection
