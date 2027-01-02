{{-- Menu hanya muncul jika route fiturnya sudah ada, jadi file ini tidak perlu diedit tiap branch --}}
@php
    $menus = [];
    if (auth()->check() && auth()->user()->isAdmin()) {
        $menus = [
            ['admin.dashboard', 'Dashboard', 'admin.dashboard', 'speedometer2'],
            ['admin.verifications.index', 'Verifikasi Tutor', 'admin.verifications.*', 'patch-check'],
            ['admin.courses.index', 'Mata Kuliah', 'admin.courses.*', 'journal-bookmark'],
        ];
    } elseif (auth()->check()) {
        $menus = [
            ['tutors.index', 'Cari Tutor', 'tutors.*', 'search'],
            ['bookings.index', 'Pesanan Saya', 'bookings.*', 'calendar-check'],
        ];
        if (auth()->user()->isTutor()) {
            $menus[] = ['schedules.index', 'Jadwal Saya', 'schedules.*', 'clock'];
            $menus[] = ['teaching.index', 'Permintaan Sesi', 'teaching.*', 'inbox'];
        }
    }
    $userInitial = auth()->check() ? strtoupper(mb_substr(trim(auth()->user()->name), 0, 1)) : '';
@endphp
<nav class="navbar navbar-expand-lg ts-navbar sticky-top">
    <div class="container">
        <a href="{{ route('home') }}" class="ts-brand me-lg-4">
            <span class="ts-brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
            <span>
                Tutor Sebaya
                <span class="ts-brand-sub">Portal Belajar Kampus</span>
            </span>
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto gap-1">
                @foreach ($menus as [$route, $label, $pattern, $icon])
                    @if (Route::has($route))
                        <li class="nav-item">
                            <a class="nav-link @if (request()->routeIs($pattern)) active @endif" href="{{ route($route) }}">
                                <i class="bi bi-{{ $icon }}"></i>{{ $label }}
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
            <div class="d-flex flex-wrap align-items-center gap-2 mt-2 mt-lg-0">
                @auth
                    <a href="{{ route('profile.edit') }}" class="ts-user-pill">
                        <span class="ts-avatar ts-avatar-sm">{{ $userInitial }}</span>
                        <span class="d-inline-flex align-items-center gap-2">
                            <span>{{ auth()->user()->name }}</span>
                            @if (auth()->user()->isAdmin())
                                <span class="badge rounded-pill ts-badge-amber" style="font-size: 0.68rem;">Admin</span>
                            @elseif (auth()->user()->isTutor())
                                <span class="badge rounded-pill ts-badge-teal" style="font-size: 0.68rem;">Tutor</span>
                            @endif
                        </span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-2">
                            <i class="bi bi-box-arrow-right me-1"></i>Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill px-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-primary rounded-pill px-4">
                        Daftar Gratis
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
