@extends('layouts.app')
@section('title', 'Form jadwal')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card"><div class="card-body">
            <h5>{{ $schedule->exists ? 'Edit' : 'Buka' }} jadwal</h5>
            <form method="POST" action="{{ $schedule->exists ? route('schedules.update', $schedule) : route('schedules.store') }}">
                @csrf
                @if ($schedule->exists) @method('put') @endif
                <label class="form-label" for="day">Hari</label>
                <select class="form-select mb-3" name="day" id="day">
                    @foreach (\App\Models\Schedule::DAYS as $number => $name)
                        <option value="{{ $number }}" @selected(old('day', $schedule->day) == $number)>{{ $name }}</option>
                    @endforeach
                </select>
                <div class="row">
                    @foreach (['start_time' => 'Jam mulai', 'end_time' => 'Jam selesai'] as $field => $label)
                        <div class="col-6 mb-3">
                            <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                            <input class="form-control" type="time" name="{{ $field }}" id="{{ $field }}"
                                value="{{ old($field, $schedule->$field ? substr($schedule->$field, 0, 5) : '') }}" required>
                        </div>
                    @endforeach
                </div>
                <label class="form-label" for="mode">Mode</label>
                <select class="form-select mb-3" name="mode" id="mode">
                    @foreach (['online', 'offline'] as $mode)
                        <option @selected(old('mode', $schedule->mode) === $mode)>{{ $mode }}</option>
                    @endforeach
                </select>
                <label class="form-label" for="location">Link Meet/Zoom/Teams (online) atau tempat (offline)</label>
                <input class="form-control mb-3" name="location" id="location" value="{{ old('location', $schedule->location) }}" required>
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('schedules.index') }}" class="btn btn-link">Batal</a>
            </form>
        </div></div>
    </div>
</div>
@endsection
