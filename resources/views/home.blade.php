@extends('layouts.app')

@section('content')
<h4>Halo, {{ auth()->user()->name }}</h4>
<hr>
@unless (auth()->user()->hasVerifiedEmail())
    <div class="alert alert-warning">Email belum diverifikasi. <a href="{{ route('verification.notice') }}">Verifikasi sekarang</a>.</div>
@endunless

<h5>Sesi terdekat</h5>
<div class="list-group">
    @forelse ($upcoming as $session)
        <div class="list-group-item">
            <strong>{{ $session->tutorCourse->course->name }}</strong>: {{ $session->topic }}<br>
            <span class="text-muted">{{ $session->schedule_label() }}, dengan
                {{ $session->tutor_id === auth()->id() ? $session->student->name : $session->tutor->name }}</span>
        </div>
    @empty
        <div class="list-group-item text-muted">Belum ada sesi yang dijadwalkan.</div>
    @endforelse
</div>
@endsection
