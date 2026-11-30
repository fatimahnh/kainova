@php
    // Label breadcrumb dari URL: /admin/{bagian}/{aksi}
    $labels = [
        'dashboard' => 'Dashboard', 'produk' => 'Katalog Produk', 'kategori' => 'Kategori Produk',
        'artikel' => 'Artikel Edukasi', 'banner' => 'Banner Carousel', 'dokumentasi' => 'Dokumentasi',
        'prestasi' => 'Prestasi Siswa', 'guru' => 'Daftar Guru', 'fasilitas' => 'Fasilitas Jurusan',
        'alumni' => 'Sistem Alumni', 'kontak' => 'Kontak & Media Sosial', 'ai-setting' => 'AI Setting',
    ];
    $seg = request()->segment(2) ?? 'dashboard';
    $bagian = $labels[$seg] ?? ucfirst(str_replace('-', ' ', $seg));
    $aksi = null;
    if (request()->segment(3) === 'create') { $aksi = 'Tambah baru'; }
    elseif (request()->segment(4) === 'edit') { $aksi = 'Ubah'; }
    elseif (request()->segment(3)) { $aksi = 'Detail'; }

    $authUser = auth()->user();
    $authName = ucfirst($authUser->name ?? 'Admin');
    $authMail = $authUser->email ?? '';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $bagian) · Admin KAINOVA</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // Disamakan dengan palet situs user: ember (oranye) + tinta hangat
                        kainova: {
                            navy: '#2A1F17',     /* espresso: judul, header tabel */
                            dark: '#1C1917',     /* tinta: sidebar */
                            amber: '#FB923C',    /* oranye terang (awal gradasi logo) */
                            orange: '#EA580C',   /* oranye tua (akhir gradasi logo) */
                            bg: '#FBF7F1'        /* krem hangat */
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        serif: ['Fraunces', 'Georgia', 'serif']
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,600..800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        :root {
            --canvas: #FBF7F1;
            --thread: #EADFD0;
            /* Bayangan hangat berlapis: tepi atas terang + kontak tipis + bayangan jauh yang lembut */
            --sh-rest: inset 0 1px 0 rgba(255,255,255,.95), 0 1px 2px rgba(74,48,24,.07), 0 12px 24px -16px rgba(74,48,24,.30);
            --sh-lift: inset 0 1px 0 rgba(255,255,255,.95), 0 2px 4px rgba(74,48,24,.08), 0 20px 34px -18px rgba(74,48,24,.42);
        }
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        html, body { max-width: 100%; overflow-x: hidden; }

        /* ---------- Kanvas: krem hangat + tenunan samar + dua pendar ---------- */
        .admin-canvas {
            position: fixed; inset: 0; z-index: -1; pointer-events: none;
            background:
                radial-gradient(900px 520px at 88% -8%, rgba(249,115,22,.11), transparent 60%),
                radial-gradient(720px 440px at -6% 108%, rgba(251,191,36,.12), transparent 60%),
                var(--canvas);
        }
        .admin-canvas::after {
            content: ''; position: absolute; inset: 0;
            background-image: linear-gradient(90deg, rgba(180,120,60,.06) 1px, transparent 1px), linear-gradient(rgba(180,120,60,.06) 1px, transparent 1px);
            background-size: 22px 22px;
            -webkit-mask-image: linear-gradient(180deg, #000, transparent 55%);
            mask-image: linear-gradient(180deg, #000, transparent 55%);
        }

        /* ---------- Sidebar ---------- */
        .sb {
            background:
                radial-gradient(380px 260px at 0% 0%, rgba(249,115,22,.22), transparent 65%),
                linear-gradient(90deg, rgba(251,146,60,.05) 1px, transparent 1px) 0 0 / 22px 22px,
                linear-gradient(rgba(251,146,60,.05) 1px, transparent 1px) 0 0 / 22px 22px,
                linear-gradient(180deg, #231D19, #171412);
            box-shadow: inset -1px 0 0 rgba(255,255,255,.06), 16px 0 32px -20px rgba(28,25,23,.7);
        }
        .sb-label { padding: 1rem .7rem .35rem; font-size: .72rem; font-weight: 700; color: #78716C; }
        .sb-link {
            position: relative; display: flex; align-items: center; gap: .7rem;
            padding: .42rem .6rem; border-radius: .9rem; color: #A8A29E;
            font-size: .8125rem; font-weight: 600; transition: background-color .2s, color .2s;
        }
        .sb-ico {
            width: 2rem; height: 2rem; flex-shrink: 0; border-radius: .65rem; display: grid; place-items: center;
            background: rgba(255,255,255,.05); box-shadow: inset 0 1px 0 rgba(255,255,255,.08);
            transition: background .2s, box-shadow .2s, color .2s;
        }
        .sb-link:hover { background: rgba(255,255,255,.05); color: #F5F5F4; }
        .sb-link.is-active { color: #fff; background: linear-gradient(90deg, rgba(249,115,22,.24), rgba(249,115,22,.04)); box-shadow: inset 0 0 0 1px rgba(251,146,60,.28); }
        .sb-link.is-active .sb-ico {
            color: #fff; background: linear-gradient(180deg, #FB923C, #EA580C);
            box-shadow: inset 0 1px 0 rgba(255,255,255,.42), 0 6px 14px -4px rgba(234,88,12,.75);
        }
        .sb-link.is-active::before {
            content: ''; position: absolute; left: -1rem; top: 24%; bottom: 24%; width: 3px;
            border-radius: 0 3px 3px 0; background: #FB923C; box-shadow: 0 0 12px rgba(251,146,60,.9);
        }
        .sb-user { background: rgba(255,255,255,.05); box-shadow: inset 0 1px 0 rgba(255,255,255,.07), inset 0 0 0 1px rgba(255,255,255,.04); }

        /* ---------- Topbar kaca ---------- */
        .topbar {
            background: rgba(255,252,248,.72);
            -webkit-backdrop-filter: saturate(1.4) blur(14px); backdrop-filter: saturate(1.4) blur(14px);
            box-shadow: 0 1px 0 rgba(234,223,208,.9), 0 10px 24px -20px rgba(74,48,24,.45);
        }

        /* ---------- Lapisan kedalaman untuk semua halaman admin ---------- */
        main { scrollbar-width: thin; scrollbar-color: #D9C7B0 transparent; }
        main :is(h1, h2) { font-family: 'Fraunces', Georgia, serif; letter-spacing: -.01em; }

        /* Kartu putih (semua variasi radius yang dipakai halaman) */
        main :is(.rounded-xl, .rounded-2xl, .rounded-3xl).bg-white {
            border-color: var(--thread);
            box-shadow: var(--sh-rest);
            transition: box-shadow .25s ease, transform .25s ease, border-color .25s ease;
        }
        main .hover\:shadow-md:hover { box-shadow: var(--sh-lift); transform: translateY(-2px); }

        /* Banner judul halaman: tekstur tenun + jahitan putus-putus */
        main [class*="from-kainova-navy"] {
            isolation: isolate;
            background-image: linear-gradient(135deg, #36291F 0%, #261C14 52%, #1C1917 100%);
            box-shadow: inset 0 1px 0 rgba(255,255,255,.13), 0 2px 6px rgba(42,31,23,.28), 0 26px 40px -26px rgba(42,31,23,.75);
        }
        main [class*="from-kainova-navy"]::before {
            content: ''; position: absolute; inset: 0; z-index: -1; pointer-events: none;
            background-image: linear-gradient(90deg, rgba(251,146,60,.10) 1px, transparent 1px), linear-gradient(rgba(251,146,60,.10) 1px, transparent 1px);
            background-size: 22px 22px;
            -webkit-mask-image: radial-gradient(ellipse at 88% 15%, #000, transparent 72%);
            mask-image: radial-gradient(ellipse at 88% 15%, #000, transparent 72%);
        }
        main [class*="from-kainova-navy"]::after {
            content: ''; position: absolute; inset: 9px; pointer-events: none;
            border: 1.5px dashed rgba(255,237,213,.16); border-radius: calc(1.5rem - 9px);
        }

        /* Tabel */
        main thead { background: linear-gradient(180deg, #35281E, #261C14) !important; box-shadow: inset 0 -2px 0 rgba(249,115,22,.55); }
        main tbody tr { transition: background-color .15s; }

        /* Tombol oranye: bertekstur seperti kancing, menekan saat diklik */
        main :is(a, button)[class*="from-kainova-amber"], main :is(a, button).bg-amber-500 {
            background-image: linear-gradient(180deg, #FB923C, #EA580C); color: #fff;
            box-shadow: inset 0 1px 0 rgba(255,255,255,.38), inset 0 -2px 0 rgba(154,52,18,.28), 0 9px 16px -7px rgba(234,88,12,.6);
            transition: transform .15s ease, box-shadow .15s ease, filter .15s ease;
        }
        main :is(a, button)[class*="from-kainova-amber"]:hover, main :is(a, button).bg-amber-500:hover { transform: translateY(-1px); filter: brightness(1.05); }
        main :is(a, button)[class*="from-kainova-amber"]:active, main :is(a, button).bg-amber-500:active { transform: translateY(0); box-shadow: inset 0 2px 5px rgba(154,52,18,.4); }

        /* Isian formulir: cekung ke dalam, menyala saat fokus */
        main :is(input:not([type=checkbox]):not([type=radio]):not([type=file]):not([type=color]), select, textarea) {
            background-color: #FFFDFA; border-color: #E4D8C8;
            box-shadow: inset 0 1px 2px rgba(74,48,24,.09);
            transition: border-color .15s, box-shadow .15s;
        }
        main :is(input:not([type=checkbox]):not([type=radio]):not([type=file]):not([type=color]), select, textarea):focus {
            border-color: #F97316; outline: none;
            box-shadow: inset 0 1px 2px rgba(74,48,24,.06), 0 0 0 4px rgba(249,115,22,.16);
        }
        a:focus-visible, button:focus-visible { outline: 2px solid #F97316; outline-offset: 2px; }

        /* ---------- Ubin statistik dashboard ---------- */
        .k-tile {
            position: relative; display: flex; align-items: center; gap: 1rem; padding: 1.05rem 1.15rem;
            background: linear-gradient(180deg, #fff, #FFFCF8); border: 1px solid var(--thread); border-radius: 1.15rem;
            box-shadow: var(--sh-rest); transition: box-shadow .25s ease, transform .25s ease;
        }
        .k-tile:hover { transform: translateY(-2px); box-shadow: var(--sh-lift); }
        .k-plate {
            width: 3rem; height: 3rem; flex-shrink: 0; border-radius: .95rem; display: grid; place-items: center; color: #fff;
            box-shadow: inset 0 1px 0 rgba(255,255,255,.45), inset 0 -3px 6px rgba(0,0,0,.14), 0 9px 14px -7px var(--glow);
        }
        .k-plate.o { background: linear-gradient(180deg, #FB923C, #EA580C); --glow: rgba(234,88,12,.7); }
        .k-plate.e { background: linear-gradient(180deg, #34D399, #059669); --glow: rgba(5,150,105,.65); }
        .k-plate.s { background: linear-gradient(180deg, #A8A29E, #57534E); --glow: rgba(68,64,60,.55); }

        /* Satu momen animasi: benang digambar saat halaman dibuka */
        @keyframes draw { to { stroke-dashoffset: 0; } }
        .thread-draw { stroke-dasharray: 1000; stroke-dashoffset: 1000; animation: draw 2.4s ease forwards .3s; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .thread-draw { stroke-dashoffset: 0; }
        }
    </style>

    @stack('styles')
</head>
<body class="bg-kainova-bg h-[100dvh] flex overflow-hidden text-stone-800 antialiased">
    <div class="admin-canvas" aria-hidden="true"></div>

    {{-- Simbol logo yang sama dengan situs user (dipakai <x-logo>) --}}
    <svg width="0" height="0" style="position:absolute" aria-hidden="true">
        <defs>
            <linearGradient id="lg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FB923C"/><stop offset="1" stop-color="#EA580C"/></linearGradient>
            <symbol id="kainova-logo" viewBox="0 0 48 48">
                <rect width="48" height="48" rx="14" fill="url(#lg)"/>
                <path d="M14 11v26M14 24l14-13M17.5 21.5L30 37" stroke="#fff" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                <path d="M30 37c4 0 7-3 7-7s-3-5-5-3 1 5 4 4" stroke="#FED7AA" stroke-width="2" stroke-linecap="round" fill="none"/>
                <circle cx="35" cy="12" r="2.6" fill="#FFEDD5"/>
            </symbol>
        </defs>
    </svg>

    <!-- Overlay gelap saat sidebar dibuka di HP -->
    <div id="sidebar-overlay" class="hidden fixed inset-0 bg-stone-950/55 backdrop-blur-sm z-30 lg:hidden"></div>

    <!-- Sidebar: laci geser di HP/tablet, tetap di samping untuk desktop -->
    <div id="sidebar-wrapper"
         class="fixed inset-y-0 left-0 z-40 w-64 max-w-[85vw] -translate-x-full transition-transform duration-300 ease-in-out
                lg:static lg:translate-x-0 lg:z-auto lg:max-w-none lg:flex-shrink-0">
        @include('layouts.sidebar')
    </div>

    <!-- Area utama -->
    <div class="flex-1 flex flex-col min-w-0 h-full">

        <header class="topbar px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3 flex-shrink-0 z-20">
            <div class="flex items-center gap-3 min-w-0">
                <button id="sidebar-toggle" type="button" aria-label="Buka menu"
                        class="lg:hidden p-2 -ml-1 rounded-xl bg-white text-stone-700 border border-stone-200 shadow-sm hover:bg-stone-50 transition flex-shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <nav aria-label="Navigasi halaman" class="flex items-center gap-2 text-sm min-w-0">
                    <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline text-stone-400 hover:text-orange-600 transition">Admin</a>
                    @if($seg !== 'dashboard')
                        <i data-lucide="chevron-right" class="hidden sm:block w-3.5 h-3.5 text-stone-300 flex-shrink-0"></i>
                    @endif
                    <span class="font-bold text-stone-800 truncate">{{ $bagian }}</span>
                    @if($aksi)
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-stone-300 flex-shrink-0"></i>
                        <span class="text-stone-500 truncate">{{ $aksi }}</span>
                    @endif
                </nav>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
                <a href="{{ route('home') }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-white border border-stone-200 text-xs font-bold text-stone-700 shadow-sm hover:border-orange-300 hover:text-orange-600 transition">
                    <i data-lucide="external-link" class="w-4 h-4"></i><span class="hidden sm:inline">Lihat situs</span>
                </a>
                <div class="flex items-center gap-3 sm:pl-3 sm:border-l sm:border-stone-200">
                    <div class="text-right hidden md:block leading-tight">
                        <p class="text-xs font-bold text-stone-800">{{ $authName }}</p>
                        <p class="text-[11px] text-stone-400">{{ $authMail }}</p>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-b from-kainova-amber to-kainova-orange grid place-items-center text-white font-extrabold text-sm"
                         style="box-shadow: inset 0 1px 0 rgba(255,255,255,.4), 0 8px 14px -6px rgba(234,88,12,.7)">
                        {{ strtoupper(mb_substr($authName, 0, 1)) }}
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto overflow-x-hidden p-4 sm:p-6 lg:p-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center gap-3"
                     style="box-shadow: inset 0 1px 0 rgba(255,255,255,.9), 0 10px 20px -14px rgba(5,150,105,.5)">
                    <span class="w-8 h-8 rounded-lg grid place-items-center text-white flex-shrink-0" style="background:linear-gradient(180deg,#34D399,#059669);box-shadow:inset 0 1px 0 rgba(255,255,255,.4)">
                        <i data-lucide="check" class="w-4 h-4"></i>
                    </span>
                    <p class="text-xs font-bold text-emerald-800">{{ session('success') }}</p>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-2xl flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg grid place-items-center text-white bg-red-500 flex-shrink-0"><i data-lucide="triangle-alert" class="w-4 h-4"></i></span>
                    <p class="text-xs font-bold text-red-800">{{ session('error') }}</p>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        lucide.createIcons();

        // Sidebar geser (HP & tablet)
        (function () {
            const wrapper = document.getElementById('sidebar-wrapper');
            const overlay = document.getElementById('sidebar-overlay');
            const toggle  = document.getElementById('sidebar-toggle');

            function setOpen(open) {
                wrapper.classList.toggle('-translate-x-full', !open);
                overlay.classList.toggle('hidden', !open);
            }

            toggle.addEventListener('click', () => setOpen(wrapper.classList.contains('-translate-x-full')));
            overlay.addEventListener('click', () => setOpen(false));
            document.addEventListener('keydown', e => { if (e.key === 'Escape') setOpen(false); });
            wrapper.querySelectorAll('a').forEach(a => a.addEventListener('click', () => setOpen(false)));
            window.addEventListener('resize', () => { if (window.innerWidth >= 1024) setOpen(false); });
        })();
    </script>

    @stack('scripts')
</body>
</html>
