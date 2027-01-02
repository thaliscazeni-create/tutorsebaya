@extends('layouts.app')
@section('title', 'Verifikasi tutor')

@section('content')
@php
    $pendingCount = $applications->where('status', 'menunggu')->count();
    $verifiedCount = $applications->where('status', 'terverifikasi')->count();
    $rejectedCount = $applications->where('status', 'ditolak')->count();
@endphp

<div class="ts-page-header-soft">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="ts-icon-box ts-icon-teal" style="width: 52px; height: 52px; font-size: 1.5rem;">
                <i class="bi bi-patch-check-fill"></i>
            </span>
            <div>
                <h4 class="fw-bold mb-1">Verifikasi tutor</h4>
                <p class="text-muted small mb-0">Periksa bukti transkrip dan setujui atau tolak pengajuan mahasiswa.</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="ts-stat-tile d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted fw-medium mb-1">Menunggu Verifikasi</div>
                <div class="stat-number" style="color: #b45309;">{{ $pendingCount }}</div>
            </div>
            <span class="ts-icon-box ts-icon-amber"><i class="bi bi-hourglass-split"></i></span>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="ts-stat-tile d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted fw-medium mb-1">Terverifikasi</div>
                <div class="stat-number text-success">{{ $verifiedCount }}</div>
            </div>
            <span class="ts-icon-box ts-icon-emerald"><i class="bi bi-check-circle-fill"></i></span>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="ts-stat-tile d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted fw-medium mb-1">Ditolak</div>
                <div class="stat-number text-danger">{{ $rejectedCount }}</div>
            </div>
            <span class="ts-icon-box ts-icon-rose"><i class="bi bi-x-circle-fill"></i></span>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-3 p-lg-4">
        <div class="table-responsive">
            <table class="table table-modern datatable align-middle">
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>Mata kuliah</th>
                        <th class="text-center">Nilai</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($applications as $item)
                        @php $initial = strtoupper(mb_substr(trim($item->user->name), 0, 1)); @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="ts-avatar ts-avatar-sm">{{ $initial }}</span>
                                    <div>
                                        <div class="fw-semibold text-dark">{{ $item->user->name }}</div>
                                        <div class="small text-muted">{{ $item->user->nim }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-medium text-dark">{{ $item->course->name }}</div>
                                <div class="small text-muted">{{ $item->course->code }}</div>
                            </td>
                            <td class="text-center"><span class="ts-grade-chip">{{ $item->grade }}</span></td>
                            <td>
                                <a href="{{ route('transcripts.show', $item) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                    <i class="bi bi-file-earmark-arrow-down me-1"></i>Unduh
                                </a>
                            </td>
                            <td>
                                <span class="ts-status-pill is-{{ $item->badge() }}">{{ $item->status }}</span>
                                @if ($item->admin_note)
                                    <div class="small text-muted mt-1">{{ $item->admin_note }}</div>
                                @endif
                            </td>
                            <td style="min-width: 240px;">
                                @if ($item->status !== 'terverifikasi')
                                    <form method="POST" action="{{ route('admin.verifications.update', $item) }}" class="d-inline"
                                        data-confirm="Setujui {{ $item->user->name }}?">
                                        @csrf @method('put')
                                        <input type="hidden" name="action" value="approve">
                                        <button class="btn btn-success btn-sm rounded-pill px-3 mb-2">
                                            <i class="bi bi-check-lg me-1"></i>Setujui
                                        </button>
                                    </form>
                                @endif
                                @if ($item->status !== 'ditolak')
                                    <form method="POST" action="{{ route('admin.verifications.update', $item) }}" class="d-flex gap-1">
                                        @csrf @method('put')
                                        <input type="hidden" name="action" value="reject">
                                        <input class="form-control form-control-sm" name="reason" placeholder="Tulis alasan..." required>
                                        <button class="btn btn-outline-danger btn-sm rounded-pill px-3 text-nowrap">
                                            {{ $item->status === 'terverifikasi' ? 'Cabut' : 'Tolak' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
