@extends('layouts.app')
@section('title', 'Permintaan sesi')

@section('content')
<h4>Permintaan dan sesi mengajar</h4>
<div class="table-responsive bg-white border rounded-3 p-3">
    <table class="table datatable align-middle">
        <thead><tr><th>Jadwal</th><th>Sesi</th><th>Mahasiswa</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach ($sessions as $session)
                <tr>
                    <td data-order="{{ $session->startsAt()->timestamp }}">{{ $session->schedule_label() }}</td>
                    <td><strong>{{ $session->tutorCourse->course->name }}</strong><div>{{ $session->topic }}</div>
                        <div class="small text-muted">{{ $session->notes }}</div></td>
                    <td>{{ $session->student->name }}
                        @if ($session->status === 'diterima' && $session->student->whatsappUrl())
                            <div><a href="{{ $session->student->whatsappUrl() }}" target="_blank" rel="noopener">WhatsApp</a></div>
                        @endif
                    </td>
                    <td>
                        <span class="badge text-bg-{{ $session->badge() }}">{{ $session->status }}</span>
                        @if ($session->status === 'menunggu' && $session->startsAt()->isPast())<div class="small text-danger">lewat waktu</div>@endif
                        @if ($session->reason)<div class="small text-muted">{{ $session->reason }}</div>@endif
                    </td>
                    <td>
                        @if ($session->status === 'menunggu')
                            @if ($session->startsAt()->isFuture())
                                <form method="POST" action="{{ route('teaching.update', $session) }}" class="mb-1">
                                    @csrf @method('put')
                                    <input type="hidden" name="action" value="accept">
                                    <button class="btn btn-success btn-sm">Terima</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('teaching.update', $session) }}" class="d-flex gap-1">
                                @csrf @method('put')
                                <input type="hidden" name="action" value="reject">
                                <input class="form-control form-control-sm" name="reason" placeholder="Alasan" required>
                                <button class="btn btn-outline-danger btn-sm">Tolak</button>
                            </form>
                        @elseif ($session->status === 'diterima' && $session->endsAt()->isPast())
                            <form method="POST" action="{{ route('teaching.update', $session) }}" data-confirm="Tandai sesi selesai?">
                                @csrf @method('put')
                                <input type="hidden" name="action" value="complete">
                                <button class="btn btn-primary btn-sm">Tandai selesai</button>
                            </form>
                        @elseif ($session->status === 'diterima')
                            @if ($session->mode === 'online')
                                <a href="{{ $session->location }}" target="_blank" rel="noopener" class="btn btn-primary btn-sm mb-1">Buka link</a>
                            @endif
                            @if ($session->startsAt()->isFuture())
                                <form method="POST" action="{{ route('teaching.update', $session) }}" class="d-flex gap-1">
                                    @csrf @method('put')
                                    <input type="hidden" name="action" value="cancel">
                                    <input class="form-control form-control-sm" name="reason" placeholder="Alasan" required>
                                    <button class="btn btn-outline-danger btn-sm">Batalkan</button>
                                </form>
                            @endif
                        @elseif ($session->status === 'selesai')
                            <form method="POST" action="{{ route('materials.store', $session) }}" enctype="multipart/form-data" class="d-flex gap-1">
                                @csrf
                                <input class="form-control form-control-sm" type="file" name="material" accept=".pdf" required>
                                <button class="btn btn-outline-dark btn-sm">Unggah</button>
                            </form>
                            @if ($session->material_path)
                                <a href="{{ route('materials.download', $session) }}" class="small">{{ $session->material_name }}</a>
                            @endif
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
