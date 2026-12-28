@extends('layouts.app')
@section('title', 'Pesanan saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Pesanan dan riwayat sesi</h4>
    <a href="{{ route('tutors.index') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Tambah pesanan
    </a>
</div>
<div class="table-responsive bg-white border rounded-3 p-3">
    <table class="table datatable align-middle">
        <thead><tr><th>Jadwal</th><th>Sesi</th><th>Tutor</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach ($sessions as $session)
                <tr>
                    <td data-order="{{ $session->startsAt()->timestamp }}">{{ $session->schedule_label() }}</td>
                    <td><strong>{{ $session->tutorCourse->course->name }}</strong><div>{{ $session->topic }}</div></td>
                    <td>{{ $session->tutor->name }}</td>
                    <td>
                        <span class="badge text-bg-{{ $session->badge() }}">{{ $session->status }}</span>
                        @if ($session->reason)<div class="small text-muted">{{ $session->reason }}</div>@endif
                    </td>
                    <td>
                        {{-- Link pertemuan dan WhatsApp baru muncul setelah tutor menerima --}}
                        @if ($session->status === 'diterima')
                            @if ($session->mode === 'online')
                                <a href="{{ $session->location }}" target="_blank" rel="noopener" class="btn btn-primary btn-sm mb-1">Buka link</a>
                            @else
                                <div class="small">Tempat: {{ $session->location }}</div>
                            @endif
                            @if ($session->tutor->whatsappUrl())
                                <a href="{{ $session->tutor->whatsappUrl() }}" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm mb-1">WhatsApp</a>
                            @endif
                        @endif
                        @if (in_array($session->status, ['menunggu', 'diterima']) && $session->startsAt()->isFuture())
                            <form method="POST" action="{{ route('bookings.cancel', $session) }}" class="d-inline" data-confirm="Batalkan sesi ini?">
                                @csrf @method('put')
                                <button class="btn btn-outline-danger btn-sm mb-1">Batalkan</button>
                            </form>
                        @endif
                        @if ($session->material_path && Route::has('materials.download'))
                            <a href="{{ route('materials.download', $session) }}" class="btn btn-outline-dark btn-sm mb-1">Materi</a>
                        @endif
                        @if ($session->status === 'selesai' && ! $session->review && Route::has('reviews.create'))
                            <a href="{{ route('reviews.create', $session) }}" class="btn btn-warning btn-sm mb-1">Beri ulasan</a>
                        @elseif ($session->review)
                            <span class="text-warning">{{ str_repeat('★', $session->review->rating) }}</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
