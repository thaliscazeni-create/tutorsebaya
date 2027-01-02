@extends('layouts.app')
@section('title', 'Ajukan jadi tutor')

@section('content')
@php
    $minGrade = collect(config('tutorsebaya.grades'))->last();
@endphp

<div class="ts-page-header-soft">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="ts-icon-box ts-icon-teal" style="width: 52px; height: 52px; font-size: 1.5rem;">
                <i class="bi bi-patch-check-fill"></i>
            </span>
            <div>
                <h4 class="fw-bold mb-1">Ajukan diri menjadi tutor</h4>
                <p class="text-muted small mb-0">
                    Pilih mata kuliah yang pernah kamu tempuh dengan nilai minimal <strong>{{ $minGrade }}</strong> dan unggah bukti transkrip.
                </p>
            </div>
        </div>
        <span class="badge rounded-pill ts-badge-teal px-3 py-2 align-self-start align-self-md-center">
            <i class="bi bi-shield-check me-1"></i>Diperiksa Admin
        </span>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="ts-card-header-clean">
                <h5 class="mb-0 fw-bold"><i class="bi bi-send-plus text-primary me-2"></i>Form pengajuan</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('tutor.apply.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="course_id">Mata kuliah</label>
                        <select class="form-select @error('course_id') is-invalid @enderror" name="course_id" id="course_id" required>
                            <option value="">Pilih mata kuliah...</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>{{ $course->code }} - {{ $course->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="grade">Nilai yang diperoleh</label>
                        <select class="form-select @error('grade') is-invalid @enderror" name="grade" id="grade" required>
                            @foreach (config('tutorsebaya.grades') as $grade)
                                <option @selected(old('grade') === $grade)>{{ $grade }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="transcript">Bukti transkrip nilai</label>
                        <div class="ts-upload-box">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi bi-file-earmark-arrow-up-fill text-primary fs-4"></i>
                                <div>
                                    <div class="small fw-bold text-dark">PDF, JPG, atau PNG</div>
                                    <div class="text-muted" style="font-size: 0.78rem;">Ukuran maksimal 2 MB &bull; Disimpan privat</div>
                                </div>
                            </div>
                            <input class="form-control form-control-sm @error('transcript') is-invalid @enderror"
                                type="file" name="transcript" id="transcript" accept=".pdf,.jpg,.jpeg,.png"
                                data-file-preview="#transcript-filename" required>
                            <div id="transcript-filename" class="small text-muted mt-2">Belum ada file dipilih</div>
                        </div>
                    </div>

                    <button class="btn btn-primary w-100 rounded-pill py-2">
                        <i class="bi bi-send-check me-1"></i>Kirim pengajuan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card h-100">
            <div class="ts-card-header-clean">
                <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat pengajuan</h5>
                <span class="badge rounded-pill bg-light text-secondary border">{{ $applications->count() }} pengajuan</span>
            </div>
            <div class="card-body p-0">
                @if ($applications->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-modern align-middle">
                            <thead>
                                <tr>
                                    <th>Mata kuliah</th>
                                    <th class="text-center">Nilai</th>
                                    <th>Status</th>
                                    <th class="text-end">Transkrip</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($applications as $item)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $item->course->name }}</div>
                                            <div class="small text-muted">{{ $item->course->code }}</div>
                                        </td>
                                        <td class="text-center"><span class="ts-grade-chip">{{ $item->grade }}</span></td>
                                        <td>
                                            <span class="ts-status-pill is-{{ $item->badge() }}">{{ $item->status }}</span>
                                            @if ($item->admin_note)
                                                <div class="small text-danger mt-1">
                                                    <i class="bi bi-info-circle me-1"></i>{{ $item->admin_note }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('transcripts.show', $item) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                                <i class="bi bi-download me-1"></i>Unduh
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="ts-empty-state">
                        <span class="ts-empty-icon"><i class="bi bi-inbox"></i></span>
                        <h6 class="fw-bold mb-1">Belum ada pengajuan</h6>
                        <p class="text-muted small mb-0">
                            Kirim pengajuan pertamamu lewat form di samping untuk mulai menjadi tutor sebaya.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
