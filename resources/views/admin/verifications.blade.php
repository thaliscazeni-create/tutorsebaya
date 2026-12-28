@extends('layouts.app')
@section('title', 'Verifikasi tutor')

@section('content')
<h4>Verifikasi tutor</h4>
<div class="table-responsive bg-white border rounded-3 p-3">
    <table class="table datatable align-middle">
        <thead><tr><th>Mahasiswa</th><th>Mata kuliah</th><th>Nilai</th><th>Bukti</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach ($applications as $item)
                <tr>
                    <td>{{ $item->user->name }}<div class="small text-muted">{{ $item->user->nim }}</div></td>
                    <td>{{ $item->course->name }}</td>
                    <td>{{ $item->grade }}</td>
                    <td><a href="{{ route('transcripts.show', $item) }}">Unduh</a></td>
                    <td><span class="badge text-bg-{{ $item->badge() }}">{{ $item->status }}</span></td>
                    <td>
                        @if ($item->status !== 'terverifikasi')
                            <form method="POST" action="{{ route('admin.verifications.update', $item) }}" class="d-inline"
                                data-confirm="Setujui {{ $item->user->name }}?">
                                @csrf @method('put')
                                <input type="hidden" name="action" value="approve">
                                <button class="btn btn-success btn-sm mb-1">Setujui</button>
                            </form>
                        @endif
                        @if ($item->status !== 'ditolak')
                            <form method="POST" action="{{ route('admin.verifications.update', $item) }}" class="d-flex gap-1">
                                @csrf @method('put')
                                <input type="hidden" name="action" value="reject">
                                <input class="form-control form-control-sm" name="reason" placeholder="Alasan" required>
                                <button class="btn btn-outline-danger btn-sm">{{ $item->status === 'terverifikasi' ? 'Cabut' : 'Tolak' }}</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
