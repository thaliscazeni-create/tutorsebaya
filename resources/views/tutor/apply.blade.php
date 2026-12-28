@extends('layouts.app')
@section('title', 'Ajukan jadi tutor')

@section('content')
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card"><div class="card-body">
            <h5>Ajukan mata kuliah</h5>
            <p class="text-muted">Nilai minimal {{ collect(config('tutorsebaya.grades'))->last() }}. Lampirkan transkrip (PDF/JPG/PNG, maks. 2 MB).</p>
            <form method="POST" action="{{ route('tutor.apply.store') }}" enctype="multipart/form-data">
                @csrf
                <label class="form-label" for="course_id">Mata kuliah</label>
                <select class="form-select mb-3" name="course_id" id="course_id" required>
                    <option value="">Pilih...</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>{{ $course->code }} - {{ $course->name }}</option>
                    @endforeach
                </select>
                <label class="form-label" for="grade">Nilai</label>
                <select class="form-select mb-3" name="grade" id="grade" required>
                    @foreach (config('tutorsebaya.grades') as $grade)
                        <option @selected(old('grade') === $grade)>{{ $grade }}</option>
                    @endforeach
                </select>
                <label class="form-label" for="transcript">Bukti transkrip</label>
                <input class="form-control mb-3" type="file" name="transcript" id="transcript" accept=".pdf,.jpg,.jpeg,.png" required>
                <button class="btn btn-primary">Kirim pengajuan</button>
            </form>
        </div></div>
    </div>
    <div class="col-lg-7">
        <div class="card"><div class="card-body">
            <h5>Riwayat pengajuan</h5>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Mata kuliah</th><th>Nilai</th><th>Status</th><th>Transkrip</th></tr></thead>
                    <tbody>
                        @forelse ($applications as $item)
                            <tr>
                                <td>{{ $item->course->name }}</td>
                                <td>{{ $item->grade }}</td>
                                <td><span class="badge text-bg-{{ $item->badge() }}">{{ $item->status }}</span>
                                    @if ($item->admin_note)<div class="small text-danger">{{ $item->admin_note }}</div>@endif</td>
                                <td><a href="{{ route('transcripts.show', $item) }}">Unduh</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted">Belum ada pengajuan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div></div>
    </div>
</div>
@endsection
