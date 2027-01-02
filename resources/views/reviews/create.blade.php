@extends('layouts.app')
@section('title', 'Beri ulasan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card"><div class="card-body">
            <h5>Ulasan untuk {{ $session->tutor->name }}</h5>
            <p class="text-muted">{{ $session->tutorCourse->course->name }}: {{ $session->topic }}</p>
            <form method="POST" action="{{ route('reviews.store', $session) }}">
                @csrf
                <label class="form-label" for="rating">Rating</label>
                <select class="form-select mb-3" name="rating" id="rating" required>
                    <option value="">Pilih...</option>
                    @foreach ([5 => 'Sangat membantu', 4 => 'Membantu', 3 => 'Cukup', 2 => 'Kurang', 1 => 'Tidak membantu'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('rating') == $value)>{{ $value }} - {{ $label }}</option>
                    @endforeach
                </select>
                <label class="form-label" for="comment">Komentar (opsional)</label>
                <textarea class="form-control mb-3" name="comment" id="comment" rows="4" maxlength="500">{{ old('comment') }}</textarea>
                <button class="btn btn-primary">Kirim</button>
            </form>
        </div></div>
    </div>
</div>
@endsection
