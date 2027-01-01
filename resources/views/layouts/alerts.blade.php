@foreach (['success' => ['success', 'check-circle-fill'], 'error' => ['danger', 'exclamation-triangle-fill']] as $key => [$color, $icon])
    @if (session($key))
        <div class="alert alert-{{ $color }} ts-alert alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="bi bi-{{ $icon }} fs-5 flex-shrink-0"></i>
            <div>{{ session($key) }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
@endforeach

@if ($errors->any())
    <div class="alert alert-danger ts-alert mb-4" role="alert">
        <div class="d-flex align-items-center gap-2 fw-bold mb-1">
            <i class="bi bi-exclamation-circle-fill fs-5"></i>
            <span>Mohon periksa kembali isian berikut:</span>
        </div>
        <ul class="mb-0 ps-4 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
