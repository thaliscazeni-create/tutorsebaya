@extends('layouts.app')
@section('title', 'Verifikasi email')

@section('content')
<div class="card">
    <div class="card-body">
        <h4>Cek email kampusmu</h4>
        <p>Kami mengirim link verifikasi ke <strong>{{ auth()->user()->email }}</strong>. Klik link itu sebelum memakai fitur.</p>
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="btn btn-outline-primary">Kirim ulang</button>
        </form>
    </div>
</div>
@endsection
