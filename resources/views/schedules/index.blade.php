@extends('layouts.app')
@section('title', 'Jadwal saya')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4 class="mb-0">Jadwal mingguan</h4>
    <a href="{{ route('schedules.create') }}" class="btn btn-primary">Buka jadwal</a>
</div>
<div class="table-responsive bg-white border rounded-3 p-3">
    <table class="table">
        <thead><tr><th>Hari</th><th>Jam</th><th>Mode</th><th>Lokasi / link</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse ($schedules as $schedule)
                <tr>
                    <td>{{ $schedule->dayName() }}</td>
                    <td>{{ $schedule->timeRange() }}</td>
                    <td>{{ $schedule->mode }}</td>
                    <td class="text-break">{{ $schedule->location }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('schedules.edit', $schedule) }}" class="btn btn-outline-dark btn-sm"><i class="bi bi-pencil-square"></i></a>
                        <form method="POST" action="{{ route('schedules.destroy', $schedule) }}" class="d-inline" data-confirm="Hapus jadwal ini?">
                            @csrf @method('delete')
                            <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted">Belum ada jadwal. Kamu belum muncul di pencarian tutor.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
