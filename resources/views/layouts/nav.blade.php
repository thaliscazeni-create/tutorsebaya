{{-- Menu hanya muncul jika route fiturnya sudah ada, jadi file ini tidak perlu diedit tiap branch --}}
@php
    $menus = [];
    if (auth()->check() && auth()->user()->isAdmin()) {
        $menus = [
            ['admin.dashboard', 'Dashboard', 'admin.dashboard'],
            ['admin.verifications.index', 'Verifikasi Tutor', 'admin.verifications.*'],
            ['admin.courses.index', 'Mata Kuliah', 'admin.courses.*'],
        ];
    } elseif (auth()->check()) {
        $menus = [
            ['tutors.index', 'Cari Tutor', 'tutors.*'],
            ['bookings.index', 'Pesanan Saya', 'bookings.*'],
        ];
        if (auth()->user()->isTutor()) {
            $menus[] = ['schedules.index', 'Jadwal Saya', 'schedules.*'];
            $menus[] = ['teaching.index', 'Permintaan Sesi', 'teaching.*'];
        }
    }
@endphp
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a href="{{ route('home') }}" class="navbar-brand"><i class="bi bi-mortarboard-fill me-2"></i>Tutor Sebaya</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                @foreach ($menus as [$route, $label, $pattern])
                    @if (Route::has($route))
                        <li class="nav-item">
                            <a class="nav-link @if (request()->routeIs($pattern)) active @endif" href="{{ route($route) }}">{{ $label }}</a>
                        </li>
                    @endif
                @endforeach
            </ul>
            @auth
                <a href="{{ route('profile.edit') }}" class="btn btn-outline-light me-2 my-1">
                    <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                </a>
                <form action="{{ route('logout') }}" method="POST" class="my-1">
                    @csrf
                    <button class="btn btn-light">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light me-2 my-1">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-light my-1">Daftar</a>
            @endauth
        </div>
    </div>
</nav>
