@extends('layouts.app')
@section('title', 'Profil')

@section('content')
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <h5>Profil saya</h5>
                <p class="text-muted">{{ $user->email }}@if ($user->nim) &middot; NIM {{ $user->nim }}@endif</p>
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('put')
                    <label class="form-label" for="name">Nama</label>
                    <input class="form-control mb-3" name="name" id="name" value="{{ old('name', $user->name) }}" required>
                    <label class="form-label" for="study_program">Program studi</label>
                    <input class="form-control mb-3" name="study_program" id="study_program" value="{{ old('study_program', $user->study_program) }}">
                    <label class="form-label" for="phone">Nomor WhatsApp</label>
                    <input class="form-control mb-3" name="phone" id="phone" value="{{ old('phone', $user->phone) }}">
                    <label class="form-label" for="bio">Tentang saya</label>
                    <textarea class="form-control mb-3" name="bio" id="bio" rows="3">{{ old('bio', $user->bio) }}</textarea>
                    <button class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        @if (! $user->isAdmin() && Route::has('tutor.apply'))
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Menjadi tutor</h5>
                    <ul class="list-unstyled">
                        @forelse ($user->tutorCourses as $item)
                            <li class="mb-1">{{ $item->course->name }}
                                <span class="badge text-bg-{{ $item->badge() }}">{{ $item->status }}</span></li>
                        @empty
                            <li class="text-muted">Belum pernah mengajukan.</li>
                        @endforelse
                    </ul>
                    <a href="{{ route('tutor.apply') }}" class="btn btn-outline-primary">Ajukan diri jadi tutor</a>
                    @if ($user->isTutor() && Route::has('certificate.download'))
                        <a href="{{ route('certificate.download') }}" class="btn btn-outline-success">Unduh sertifikat</a>
                    @endif
                </div>
            </div>
        @endif
        <div class="card">
            <div class="card-body">
                <h5>Ganti kata sandi</h5>
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('put')
                    <input class="form-control mb-2" type="password" name="current_password" placeholder="Kata sandi lama" required>
                    <input class="form-control mb-2" type="password" name="password" placeholder="Kata sandi baru" required>
                    <input class="form-control mb-2" type="password" name="password_confirmation" placeholder="Ulangi kata sandi baru" required>
                    <button class="btn btn-outline-dark">Ganti</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
