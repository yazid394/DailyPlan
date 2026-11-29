@extends('layout.app')

@section('content')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    @endpush

    <main class="dp-landing">
        {{-- Navbar --}}
        <div id="floating-navbar-wrapper" class="dp-floating-navbar-wrap">
            <nav id="floating-navbar" aria-label="Navigasi utama landing page">
                <a class="dp-floating-brand" href="{{ url('/') }}" aria-label="DailyPlan">
                    <span class="dp-wordmark"><span class="dp-text-navy">Daily</span><span class="dp-text-gold">Plan</span></span>
                </a>

                <div class="dp-nav-menu" aria-label="Menu halaman">
                    <span id="nav-pill-indicator" aria-hidden="true"></span>
                    <a class="dp-nav-link" href="#beranda">Beranda</a>
                    <a class="dp-nav-link" href="#fitur">Fitur</a>
                    <a class="dp-nav-link" href="#mulai">Mulai</a>
                </div>

                <div class="dp-nav-actions">
                    <a class="dp-nav-login" href="{{ route('login') }}">Masuk</a>
                    <a class="dp-nav-cta" href="{{ route('register') }}">
                        Daftar Gratis
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </a>
                </div>

                <button type="button" id="nav-menu-toggle" class="dp-menu-toggle" aria-controls="mobile-nav-panel" aria-expanded="false" aria-label="Buka menu navigasi">
                    <span class="dp-menu-toggle-lines" aria-hidden="true">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>

                <div id="mobile-nav-panel" class="dp-mobile-nav-panel" aria-label="Menu navigasi seluler">
                    <a class="dp-mobile-nav-link" href="#beranda">Beranda <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M8 5l5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg></a>
                    <a class="dp-mobile-nav-link" href="#fitur">Fitur <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M8 5l5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg></a>
                    <a class="dp-mobile-nav-link" href="#mulai">Mulai <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M8 5l5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg></a>

                    <div class="dp-mobile-nav-actions">
                        <a class="dp-nav-login" href="{{ route('login') }}">Masuk</a>
                        <a class="dp-nav-cta" href="{{ route('register') }}">
                            Daftar Gratis
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                        </a>
                    </div>
                </div>
            </nav>
        </div>

        {{-- Hero --}}
        <div class="dp-hero-section">
            <div id="beranda" class="dp-hero">
                <div class="dp-hero-copy">
                    <div class="dp-eyebrow"><span class="dp-eyebrow-label">Rencana rapi, hari lebih tenang</span></div>

                    <h1 class="dp-hero-title">Plan Your Day, Your Way</h1>
                    <p class="dp-landing-lead">Tingkatkan produktivitas harianmu dengan rencana yang lebih terarah, dan jangan pernah melewatkan deadline penting lagi.</p>

                    <div class="dp-hero-actions">
                        <a href="{{ route('register') }}" class="dp-cta dp-cta-primary">
                            Daftar Gratis
                            <svg class="dp-icon" fill="none" stroke="#233D7B" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6l6 6-6 6"></path></svg>
                        </a>
                        <a href="{{ route('login') }}" class="dp-cta dp-cta-outline">Masuk</a>
                    </div>

                    <div class="dp-social-proof">
                        <div class="dp-avatars">
                            <div class="dp-avatar dp-avatar--gold"></div>
                            <div class="dp-avatar dp-avatar--navy"></div>
                            <div class="dp-avatar dp-avatar--white"></div>
                        </div>
                        <span class="dp-social-proof-text">Dipakai <span class="dp-stat-number" data-stat-target="12000">12.000</span>+ pelajar produktif</span>
                    </div>
                </div>

                <div class="dp-hero-art">
                    <div class="dp-parallax dp-hero-glow" data-depth="-6"></div>
                    <img class="dp-parallax dp-mascot" data-depth="10" src="{{ asset('images/maskot/Maskot2-DailyPlan.png') }}" alt="Maskot DailyPlan" />

                    <div class="dp-float-card dp-task-card dp-parallax" data-depth="14">
                        <div class="dp-task-title">Rencana hari ini</div>

                        <label class="dp-task-item">
                            <input type="checkbox" class="dp-mini-check" checked />
                            <span class="dp-check-box" aria-hidden="true"><svg fill="none" stroke="#FFFFFF" stroke-width="3" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"></path></svg></span><span class="dp-task-label">Rangkum Bab 4 Basis Data</span>
                        </label>

                        <label class="dp-task-item">
                            <input type="checkbox" class="dp-mini-check" checked />
                            <span class="dp-check-box" aria-hidden="true"><svg fill="none" stroke="#FFFFFF" stroke-width="3" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"></path></svg></span><span class="dp-task-label">Latihan Soal Algoritma</span>
                        </label>

                        <label class="dp-task-item">
                            <input type="checkbox" class="dp-mini-check" />
                            <span class="dp-check-box" aria-hidden="true"><svg fill="none" stroke="#FFFFFF" stroke-width="3" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"></path></svg></span><span class="dp-task-label">Review Jadwal Mingguan</span>
                        </label>
                    </div>

                    <div class="dp-float-card dp-focus-card dp-parallax" data-depth="18">
                        <div class="dp-focus-title">
                            <svg class="dp-icon dp-icon-sm" fill="none" stroke="#EAA549" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"></path></svg>
                            Fokus hari ini
                        </div>
                        <div class="dp-focus-number" data-focus-number>67%</div>
                        <div class="dp-focus-track">
                            <div class="dp-focus-fill" data-focus-fill></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Fitur --}}
        <div id="fitur" class="dp-features">
            <div class="dp-reveal dp-section-heading">
                <div class="dp-section-kicker">Semua yang kamu butuhkan</div>
                <h2 class="dp-section-title">Kenapa Pilih DailyPlan?</h2>
                <p class="dp-section-intro">Lebih dari sekadar to-do list—teman kecil untuk rutinitas yang lebih tenang, terarah, dan konsisten.</p>
            </div>

            <div class="dp-feature-grid">
                <div class="dp-feature-card dp-reveal">
                    <div class="dp-feature-top">
                        <div class="dp-feature-icon">
                            <svg class="dp-icon dp-icon-lg" fill="none" stroke="#233D7B" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 8h13v6a5 5 0 01-5 5H9a5 5 0 01-5-5V8zM17 9h2a3 3 0 010 6h-2M7 3v2m4-2v2"></path></svg>
                        </div>
                        <div class="dp-feature-label">Jaga Energi</div>
                    </div>
                    <h3 class="dp-feature-title">Smart Break Reminder</h3>
                    <p class="dp-card-text">Pengingat istirahat cerdas membantu kamu menjaga fokus tanpa lupa memberi jeda untuk diri sendiri.</p>
                    <div class="dp-feature-preview">
                        <div class="dp-preview-time">05:00</div>
                        <div>
                            <div class="dp-preview-title dp-preview-title--spaced">Waktunya rehat</div>
                            <div class="dp-preview-bar"></div>
                        </div>
                    </div>
                </div>

                <div class="dp-feature-card dp-reveal">
                    <div class="dp-feature-top">
                        <div class="dp-feature-icon">
                            <svg class="dp-icon dp-icon-lg" fill="none" stroke="#233D7B" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <div class="dp-feature-label">Tepat Waktu</div>
                    </div>
                    <h3 class="dp-feature-title">Visual Deadline Tracker</h3>
                    <p class="dp-card-text">Lihat deadline secara visual, atur prioritas, dan selesaikan tugas sebelum waktunya habis.</p>
                    <div class="dp-feature-preview dp-preview-column">
                        <div class="dp-preview-line">
                            <div class="dp-preview-title">Presentasi Biologi</div>
                            <div class="dp-preview-deadline">2 hari</div>
                        </div>
                        <div class="dp-preview-segments">
                            <div class="dp-segment"></div>
                            <div class="dp-segment-muted"></div>
                        </div>
                    </div>
                </div>

                <div class="dp-feature-card dp-reveal">
                    <div class="dp-feature-top">
                        <div class="dp-feature-icon">
                            <svg class="dp-icon dp-icon-lg" fill="none" stroke="#233D7B" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20V10m6 10V4m6 16v-7m4 7H2"></path></svg>
                        </div>
                        <div class="dp-feature-label">Makin Konsisten</div>
                    </div>
                    <h3 class="dp-feature-title">Statistik Produktivitas</h3>
                    <p class="dp-card-text">Pantau progres harian dan temukan pola belajar terbaikmu lewat statistik yang mudah dipahami.</p>
                    <div class="dp-feature-preview dp-preview-chart">
                        <div class="dp-chart-bar dp-chart-bar--20"></div>
                        <div class="dp-chart-bar dp-chart-bar--34"></div>
                        <div class="dp-chart-bar dp-chart-bar--50"></div>
                        <div class="dp-chart-bar dp-chart-bar--30"></div>
                        <div class="dp-chart-bar dp-chart-bar--42"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- CTA & Footer --}}
        <div id="mulai" class="dp-cta-section">
            <div class="dp-reveal dp-cta-content">
                <div class="dp-eyebrow">
                    <span class="dp-eyebrow-label dp-eyebrow-label-inline"><svg class="dp-icon dp-icon-sm" fill="none" stroke="#233D7B" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3z"></path></svg> Mulai perubahan kecil hari ini</span>
                </div>

                <h2 class="dp-cta-title">Siap mengubah cara belajarmu?</h2>
                <p class="dp-cta-text">Susun rencana, jaga fokus, dan rayakan setiap progres bersama DailyPlan.</p>

                <a href="{{ route('register') }}" class="dp-cta dp-cta-primary dp-cta-primary--spaced">
                    Mulai Sekarang
                    <svg class="dp-icon" fill="none" stroke="#233D7B" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6l6 6-6 6"></path></svg>
                </a>
            </div>

            <div class="dp-footer">
                <a href="{{ url('/') }}" class="dp-footer-brand" aria-label="DailyPlan">
                    <span class="dp-wordmark"><span class="dp-text-white">Daily</span><span class="dp-text-gold">Plan</span></span>
                </a>
                <div class="dp-footer-copy">© 2026 DailyPlan by Yazid Diansyah. All rights reserved.</div>
            </div>
        </div>
    </main>

    @push('scripts')
        <script src="{{ asset('js/landing.js') }}" defer></script>
    @endpush
@endsection
