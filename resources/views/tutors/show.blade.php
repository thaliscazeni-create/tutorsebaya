@extends('layouts.app')
@section('title', $tutor->name)

@section('content')
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card mb-3"><div class="card-body">
            <h4 class="mb-0">{{ $tutor->name }}</h4>
            <div class="text-muted">{{ $tutor->study_program }} {{ $tutor->batch_year }}
                @if ($rating) &middot; <i class="bi bi-star-fill text-warning"></i> {{ number_format($rating, 1) }} @endif</div>
            <p class="mt-2">{{ $tutor->bio }}</p>
            @foreach ($tutor->verifiedCourses as $item)
                <span class="badge text-bg-success">{{ $item->course->name }} (nilai {{ $item->grade }})</span>
            @endforeach
        </div></div>
        <div class="card"><div class="card-body">
            <h5>Ulasan</h5>
            @forelse ($reviews as $review)
                <div class="border-bottom py-2">
                    <strong>{{ $review->studySession->student->name }}</strong>
                    <span class="text-warning">{{ str_repeat('★', $review->rating) }}</span>
                    <div>{{ $review->comment }}</div>
                </div>
            @empty
                <p class="text-muted mb-0">Belum ada ulasan.</p>
            @endforelse
        </div></div>
    </div>
    <div class="col-lg-5">
        <div class="card"><div class="card-body">
            <h5>Pesan sesi</h5>
            @if ($day)
                <p class="small text-muted">
                    Menampilkan hari {{ \App\Models\Schedule::DAYS[$day] }}.
                    <a href="{{ route('tutors.show', $tutor) }}">Lihat semua hari</a>
                </p>
            @endif
            @if (count($slots))
                <form method="POST" action="{{ route('bookings.store', $tutor) }}">
                    @csrf
                    <label class="form-label" for="tutor_course_id">Mata kuliah</label>
                    <select class="form-select mb-3" name="tutor_course_id" id="tutor_course_id">
                        @foreach ($tutor->verifiedCourses as $item)
                            <option value="{{ $item->id }}" @selected(old('tutor_course_id', $tutor->verifiedCourses->firstWhere('course_id', request()->integer('course_id'))?->id) == $item->id)>{{ $item->course->name }}</option>
                        @endforeach
                    </select>
                    <label class="form-label" for="slot">Jadwal dan tanggal</label>
                    <select class="form-select mb-3" name="slot" id="slot">
                        @foreach ($slots as $slot)
                            @php $value = $slot['schedule']->id.'|'.$slot['date']; @endphp
                            <option value="{{ $value }}" @selected(old('slot') === $value)>
                                {{ \Carbon\Carbon::parse($slot['date'])->translatedFormat('l, d M') }},
                                {{ $slot['schedule']->timeRange() }} ({{ $slot['schedule']->mode }})
                            </option>
                        @endforeach
                    </select>
                    <label class="form-label" for="topic">Topik</label>
                    <input class="form-control mb-3" name="topic" id="topic" maxlength="150" value="{{ old('topic') }}" required>
                    <label class="form-label" for="notes">Catatan (opsional)</label>
                    <textarea class="form-control mb-3" name="notes" id="notes" rows="3">{{ old('notes') }}</textarea>
                    <button class="btn btn-primary w-100">Kirim pesanan</button>
                </form>
            @else
                <p class="text-muted mb-0">Tidak ada slot kosong dalam {{ config('tutorsebaya.booking_days_ahead') }} hari ke depan.</p>
            @endif
        </div></div>
    </div>
</div>
@endsection
