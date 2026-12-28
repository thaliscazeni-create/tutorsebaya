@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-body p-4">
                <h4 class="mb-3">Masuk</h4>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <label class="form-label" for="email">Email kampus</label>
                    <input class="form-control mb-3" type="email" name="email" id="email" value="{{ old('email') }}" required autofocus>
                    <label class="form-label" for="password">Kata sandi</label>
                    <input class="form-control mb-3" type="password" name="password" id="password" required>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <button class="btn btn-primary w-100">Masuk</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
