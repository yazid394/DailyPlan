@php
    $daftarNotifikasi = $notifications ?? collect();
    $jumlahAktif = $unreadCount ?? $daftarNotifikasi->count();
    $namaLengkap = Auth::user()?->name ?? 'Pengguna';
    $namaDepan = explode(' ', trim($namaLengkap))[0] ?: 'Pengguna';
    $inisial = Auth::user()?->initials ?? 'U';

    $menuAplikasi = [
        ['label' => 'Beranda', 'url' => route('dashboard'), 'aktif' => request()->routeIs('dashboard')],
        ['label' => 'Pantau Tugas', 'url' => route('task.index'), 'aktif' => request()->routeIs('task.*')],
        [
            'label' => 'Kalender',
            'url' => route('calender.index'),
            'aktif' => request()->routeIs('calender.*', 'calendar.*'),
        ],
        ['label' => 'Kemajuan', 'url' => route('progress.index'), 'aktif' => request()->routeIs('progress*')],
    ];
@endphp

<header class="fixed top-4 left-0 right-0 z-50 px-4 pointer-events-none">
    <nav
        class="pointer-events-auto mx-auto max-w-6xl rounded-full bg-white/90 backdrop-blur-md border border-[#233D7B]/10 shadow-md px-5 py-2.5 flex items-center justify-between gap-4">

        {{-- 1. Logo Brand --}}
        <a href="{{ route('dashboard') }}" class="text-[22px] font-extrabold tracking-tight"
            style="font-family: 'Plus Jakarta Sans', sans-serif;">
            <span class="text-[#233D7B]">Daily</span><span class="text-[#EAA549]">Plan</span>
        </a>

        {{-- 2. Menu Navigasi Utama (Desktop) --}}
        <div class="hidden md:flex items-center gap-1">
            @foreach ($menuAplikasi as $item)
                <a href="{{ $item['url'] }}"
                    class="px-4 py-2 rounded-full text-sm font-bold transition {{ $item['aktif'] ? 'bg-[#233D7B] text-white' : 'text-[#233D7B] hover:bg-[#FDF8E2]' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>

        {{-- 3. Tombol Notifikasi, Profil & Menu HP --}}
        <div class="flex items-center gap-2.5">

            {{-- Dropdown Notifikasi --}}
            <div class="relative dp-dropdown-box">
                <button type="button" onclick="toggleDropdown('dropdown-notif')"
                    class="relative w-9 h-9 rounded-full bg-[#FDF8E2] border border-[#233D7B]/10 text-[#233D7B] flex items-center justify-center hover:bg-[#FBEBC0] transition">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    @if ($jumlahAktif > 0)
                        <span id="notif-badge"
                            class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-[#EAA549] text-[#233D7B] text-[10px] font-extrabold flex items-center justify-center">
                            {{ $jumlahAktif }}
                        </span>
                    @endif
                </button>

                <div id="dropdown-notif"
                    class="dp-dropdown-menu hidden absolute right-0 mt-3 w-80 sm:w-96 rounded-2xl bg-white border border-[#233D7B]/10 shadow-xl overflow-hidden">
                    {{-- Header Notifikasi + Tombol Tandai Dibaca --}}
                    <div class="px-4 py-3 border-b border-[#FDF8E2] flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="font-extrabold text-sm text-[#233D7B]">Notifikasi</span>
                            <span id="notif-pill-count"
                                class="text-[11px] font-extrabold px-2.5 py-0.5 rounded-full bg-[#FDF8E2] text-[#233D7B]">
                                {{ $jumlahAktif }} Aktif
                            </span>
                        </div>

                        @if ($jumlahAktif > 0)
                            <button type="button" id="btn-baca-notif" onclick="tandaiNotifDibaca()"
                                class="inline-flex items-center gap-1 text-[11px] font-extrabold text-[#233D7B] hover:text-[#EAA549] transition cursor-pointer">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7M12 17l7-7" />
                                </svg>
                                Tandai dibaca
                            </button>
                        @endif
                    </div>

                    {{-- Daftar Item Notifikasi dengan Ikon SVG --}}
                    <div id="notif-list" class="max-h-72 overflow-y-auto divide-y divide-[#FDF8E2]">
                        @forelse ($daftarNotifikasi as $notif)
                            <a href="{{ $notif['link'] }}" onclick="tandaiSatuNotif(this)"
                                class="notif-row flex items-start gap-3 px-4 py-3 hover:bg-[#FDF8E2]/60 transition">
                                {{-- Kotak Ikon SVG sesuai Jenis Notif --}}
                                <span
                                    class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 text-[#233D7B]"
                                    style="background: {{ $notif['warna'] ?? '#FDF8E2' }};">
                                    @if (($notif['jenis'] ?? '') === 'sleep')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M20.4 15.4A9 9 0 018.6 3.6 9 9 0 1012 21a9 9 0 008.4-5.6z" />
                                        </svg>
                                    @elseif (($notif['jenis'] ?? '') === 'deadline')
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 9v4m0 4h.01M10.3 3.9L2.6 17.3A2 2 0 004.3 20h15.4a2 2 0 001.7-2.7L13.7 3.9a2 2 0 00-3.4 0z" />
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <circle cx="12" cy="12" r="9" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                                        </svg>
                                    @endif
                                </span>

                                {{-- Teks Judul & Subteks --}}
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-extrabold text-[#233D7B] truncate">{{ $notif['judul'] }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $notif['subteks'] }}</p>
                                </div>

                                {{-- Badge Label Kanan --}}
                                @if (!empty($notif['label']))
                                    <span
                                        class="px-2 py-0.5 rounded-full text-[10px] font-extrabold text-[#233D7B] shrink-0"
                                        style="background: {{ $notif['warna'] ?? '#FDF8E2' }};">
                                        {{ $notif['label'] }}
                                    </span>
                                @endif
                            </a>
                        @empty
                            <div class="p-6 text-center text-xs text-slate-500">
                                Semua beres! Belum ada notifikasi baru hari ini.
                            </div>
                        @endforelse
                    </div>

                    <a href="{{ route('task.index') }}"
                        class="block py-2.5 text-center text-xs font-extrabold bg-[#FDF8E2] text-[#233D7B] hover:bg-[#FBEBC0] transition">
                        Lihat Semua Tugas →
                    </a>
                </div>
            </div>

            {{-- Dropdown Profil User --}}
            <div class="relative dp-dropdown-box hidden md:block">
                <button type="button" onclick="toggleDropdown('dropdown-profil')"
                    class="flex items-center gap-2 pl-1.5 pr-3 py-1 rounded-full bg-[#FDF8E2] border border-[#233D7B]/10 text-[#233D7B] hover:bg-[#FBEBC0] transition">
                    <span
                        class="w-7 h-7 rounded-full bg-[#233D7B] text-white text-xs font-extrabold flex items-center justify-center uppercase">
                        {{ $inisial }}
                    </span>
                    <span class="text-xs font-extrabold">{{ $namaDepan }}</span>
                </button>

                <div id="dropdown-profil"
                    class="dp-dropdown-menu hidden absolute right-0 mt-3 w-56 rounded-2xl bg-white border border-[#233D7B]/10 shadow-xl overflow-hidden">
                    <div class="px-4 py-3 border-b border-[#FDF8E2]">
                        <p class="text-sm font-extrabold text-[#233D7B] truncate">{{ $namaLengkap }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ Auth::user()?->email }}</p>
                    </div>
                    <a href="{{ route('profile.index') }}"
                        class="flex items-center gap-2 px-4 py-2.5 text-xs font-bold text-[#233D7B] hover:bg-[#FDF8E2]">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="8" r="4" />
                            <path stroke-linecap="round" d="M5 20c0-3.5 3.1-6 7-6s7 2.5 7 6" />
                        </svg>
                        Profil Saya
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="border-t border-[#FDF8E2]">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-2 px-4 py-2.5 text-xs font-bold text-red-600 hover:bg-red-50">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1" />
                            </svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>

            {{-- Tombol Hamburger Khusus Layar HP --}}
            <div class="relative dp-dropdown-box md:hidden">
                <button type="button" onclick="toggleDropdown('dropdown-mobile')"
                    class="w-9 h-9 rounded-full bg-[#FDF8E2] border border-[#233D7B]/10 text-[#233D7B] flex items-center justify-center">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div id="dropdown-mobile"
                    class="dp-dropdown-menu hidden absolute right-0 mt-3 w-60 rounded-2xl bg-white border border-[#233D7B]/10 shadow-xl p-2 space-y-1">
                    @foreach ($menuAplikasi as $item)
                        <a href="{{ $item['url'] }}"
                            class="block px-3 py-2 rounded-xl text-xs font-bold {{ $item['aktif'] ? 'bg-[#233D7B] text-white' : 'text-[#233D7B]' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                    <hr class="border-[#FDF8E2] my-1">
                    <a href="{{ route('profile.index') }}"
                        class="block px-3 py-2 rounded-xl text-xs font-bold text-[#233D7B]">Profil Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full text-left px-3 py-2 rounded-xl text-xs font-bold text-red-600">Keluar</button>
                    </form>
                </div>
            </div>

        </div>
    </nav>
</header>

<script>
    const kunciNotif = 'dailyplan_notif_dibaca_{{ now()->toDateString() }}';

    // 1. Buka/tutup dropdown
    function toggleDropdown(idTarget) {
        document.querySelectorAll('.dp-dropdown-menu').forEach(menu => {
            if (menu.id !== idTarget) menu.classList.add('hidden');
        });
        document.getElementById(idTarget)?.classList.toggle('hidden');
    }

    // 2. Tandai semua notifikasi sudah dibaca
    function tandaiNotifDibaca() {
        localStorage.setItem(kunciNotif, '1');
        document.getElementById('notif-badge')?.classList.add('hidden');
        document.getElementById('btn-baca-notif')?.classList.add('hidden');

        const pill = document.getElementById('notif-pill-count');
        if (pill) pill.textContent = '0 Aktif';

        document.querySelectorAll('.notif-row').forEach(row => row.classList.add('opacity-50'));
    }

    // 3. Tandai satu item meredup saat diklik
    function tandaiSatuNotif(el) {
        el.classList.add('opacity-50');
    }

    // Cek status dibaca saat halaman dimuat & tutup dropdown jika klik di luar
    document.addEventListener('DOMContentLoaded', () => {
        if (localStorage.getItem(kunciNotif) === '1') tandaiNotifDibaca();
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.dp-dropdown-box')) {
            document.querySelectorAll('.dp-dropdown-menu').forEach(menu => menu.classList.add('hidden'));
        }
    });
</script>
