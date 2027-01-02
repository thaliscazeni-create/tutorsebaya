<footer class="ts-footer">
    <div class="container">
        <div class="row g-4 align-items-start pb-4 border-bottom">
            <div class="col-lg-5">
                <a href="{{ route('home') }}" class="ts-brand mb-2">
                    <span class="ts-brand-icon" style="width: 34px; height: 34px; font-size: 1rem;">
                        <i class="bi bi-mortarboard-fill"></i>
                    </span>
                    <span>Tutor Sebaya</span>
                </a>
                <p class="text-muted mb-0 mt-2 pe-lg-5">
                    Ruang belajar kolaboratif antar mahasiswa untuk saling membantu memahami mata kuliah — terverifikasi admin dan 100% gratis.
                </p>
            </div>
            <div class="col-6 col-lg-3">
                <h6 class="fw-bold text-dark mb-2 small text-uppercase" style="letter-spacing: 0.06em;">Navigasi</h6>
                <ul class="list-unstyled mb-0 d-grid gap-2">
                    <li><a href="{{ route('home') }}" class="text-decoration-none text-muted">Beranda</a></li>
                    @auth
                        <li><a href="{{ route('profile.edit') }}" class="text-decoration-none text-muted">Profil Saya</a></li>
                        @if (! auth()->user()->isAdmin() && Route::has('tutor.apply'))
                            <li><a href="{{ route('tutor.apply') }}" class="text-decoration-none text-muted">Ajukan Jadi Tutor</a></li>
                        @endif
                    @else
                        <li><a href="{{ route('login') }}" class="text-decoration-none text-muted">Masuk Akun</a></li>
                        <li><a href="{{ route('register') }}" class="text-decoration-none text-muted">Daftar Mahasiswa</a></li>
                    @endauth
                </ul>
            </div>
            <div class="col-6 col-lg-4">
                <h6 class="fw-bold text-dark mb-2 small text-uppercase" style="letter-spacing: 0.06em;">Info Kampus</h6>
                <div class="d-grid gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-envelope-at text-primary"></i>
                        <span class="text-break">{{ '@'.config('tutorsebaya.email_domain') }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check text-primary"></i>
                        <span>Tutor terverifikasi nilai minimal {{ collect(config('tutorsebaya.grades'))->last() }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-clock text-primary"></i>
                        <span>Zona waktu {{ config('tutorsebaya.timezone') }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 pt-3 small">
            <span>&copy; {{ date('Y') }} Tutor Sebaya. Dibuat untuk mahasiswa.</span>
            <span class="d-inline-flex align-items-center gap-1">
                <i class="bi bi-heart-fill text-danger"></i> Belajar bareng, lulus bareng
            </span>
        </div>
    </div>
</footer>
