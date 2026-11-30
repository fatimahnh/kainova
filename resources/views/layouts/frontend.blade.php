<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'KAINOVA')</title>
    <meta name="theme-color" content="#F97316">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,600;9..144,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                colors: {
                    ember: '#F97316', emberd: '#EA580C', cream: '#FFF7ED', ink: '#1C1917',
                    'kainova-amber': '#F97316', 'kainova-cream': '#FFF7ED', 'kainova-black': '#1C1917',
                    'kainova-brown': '#523A28', 'kainova-dark': '#1C1917'
                },
                fontFamily: {
                    sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    serif: ['Fraunces', 'Georgia', 'serif']
                }
            } }
        }
    </script>

    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        .weave {
            background-image: linear-gradient(90deg, rgba(249,115,22,.08) 1px, transparent 1px), linear-gradient(rgba(249,115,22,.08) 1px, transparent 1px);
            background-size: 22px 22px;
            -webkit-mask-image: radial-gradient(ellipse at 70% 30%, #000, transparent 70%);
            mask-image: radial-gradient(ellipse at 70% 30%, #000, transparent 70%);
        }
        @keyframes float { 0%,100% { transform: translateY(0) rotate(var(--r,0deg)); } 50% { transform: translateY(-14px) rotate(var(--r,0deg)); } }
        @keyframes spin { to { transform: rotate(360deg); } }
        @keyframes dash { to { stroke-dashoffset: 0; } }
        @keyframes rise { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: none; } }
        .fl { animation: float 6s ease-in-out infinite; }
        .fl2 { animation: float 8s ease-in-out infinite .8s; }
        .spin { animation: spin 40s linear infinite; transform-origin: center; transform-box: fill-box; }
        .thread { stroke-dasharray: 900; stroke-dashoffset: 900; animation: dash 3s ease forwards .4s; }
        .rise { opacity: 0; animation: rise .8s ease forwards; }
        .rv { opacity: 0; transform: translateY(28px); transition: opacity .7s ease, transform .7s ease, box-shadow .3s; }
        .rv.in { opacity: 1; transform: none; }
        .nav-link { position: relative; }
        .nav-link::after { content: ''; position: absolute; left: 0; bottom: -6px; height: 2px; width: 0; background: #F97316; transition: width .3s; }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }
        .article-body h2 { font-family: Fraunces, serif; font-weight: 800; font-size: 1.4rem; margin: 2rem 0 .75rem; color: #1C1917; }
        .article-body h3 { font-weight: 800; font-size: 1.1rem; margin: 1.5rem 0 .5rem; }
        .article-body p { margin-bottom: 1rem; }
        .article-body ul { list-style: disc; padding-left: 1.4rem; margin-bottom: 1rem; }
        .article-body ol { list-style: decimal; padding-left: 1.4rem; margin-bottom: 1rem; }
        .article-body a { color: #EA580C; text-decoration: underline; }
        .article-body img { border-radius: 1rem; margin: 1.5rem 0; max-width: 100%; height: auto; }
        .article-body blockquote { border-left: 4px solid #FDBA74; padding-left: 1rem; color: #78716C; font-style: italic; margin: 1.5rem 0; }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .rv, .rise { opacity: 1; transform: none; }
            .thread { stroke-dashoffset: 0; }
        }
    </style>
    @stack('head')
</head>
<body class="bg-white text-stone-900 antialiased">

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

@php
    $r = fn ($name) => Route::has($name) ? route($name) : '#';
    $nav = [
        ['Home', url('/'), request()->is('/')],
        ['Profil', $r('profil'), request()->routeIs('profil')],
        ['Product', $r('produk'), request()->routeIs('produk*')],
        ['Edukasi', $r('edukasi'), request()->routeIs('edukasi*')],
        ['Dokumentasi', $r('dokumentasi'), request()->routeIs('dokumentasi')],
        ['Prestasi', $r('prestasi'), request()->routeIs('prestasi')],
        ['Alumni', $r('alumni'), request()->routeIs('alumni')],
    ];
@endphp

<header id="navbar" class="sticky top-0 z-50 bg-white/85 backdrop-blur border-b border-orange-100 transition-shadow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-[72px] flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <x-logo class="w-11 h-11 drop-shadow" />
            <span class="leading-tight">
                <b class="block font-serif text-xl font-extrabold tracking-wide">KAINOVA</b>
                <small class="text-[11px] text-stone-500">SMKN 2 Karanganyar</small>
            </span>
        </a>

        <nav class="hidden lg:flex gap-7 text-sm font-semibold text-stone-600">
            @foreach ($nav as [$label, $href, $active])
                <a href="{{ $href }}" class="nav-link hover:text-orange-500 transition {{ $active ? 'active text-orange-500' : '' }}">{{ $label }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-3">
            <button id="menu-btn" type="button" aria-label="Buka menu" class="lg:hidden w-11 h-11 rounded-xl border border-orange-100 text-stone-700 grid place-items-center">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden lg:hidden border-t border-orange-100 bg-white px-4 py-4 space-y-1">
        @foreach ($nav as [$label, $href, $active])
            <a href="{{ $href }}" class="block px-4 py-3 rounded-xl text-sm font-bold {{ $active ? 'bg-orange-50 text-orange-600' : 'text-stone-600 hover:bg-orange-50' }}">{{ $label }}</a>
        @endforeach
    </div>
</header>

<main>
    @yield('content')
</main>

@php
    $contact = \App\Models\Kontak::first();

    $socialUrl = function ($value, $base) {
        $value = trim((string) $value);
        if ($value === '') return null;
        if (preg_match('#^https?://#i', $value)) return $value;
        return $base . ltrim($value, '@/');
    };

    $instagram = $socialUrl($contact->instagram ?? null, 'https://www.instagram.com/');
    $tiktok    = $socialUrl($contact->tiktok ?? null, 'https://www.tiktok.com/@');

    if (filled($contact->maps_url ?? null)) {
        $mapsLink = $contact->maps_url;
    } elseif (filled($contact->alamat ?? null)) {
        $mapsLink = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($contact->alamat);
    } else {
        $mapsLink = 'https://www.google.com/maps/search/?api=1&query=SMKN+2+Karanganyar';
    }
@endphp

<footer class="bg-stone-900 text-stone-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-8 grid md:grid-cols-2 lg:grid-cols-12 gap-10">

        <div class="lg:col-span-4">
            <div class="flex items-center gap-3">
                <x-logo class="w-12 h-12" />
                <div>
                    <b class="font-serif text-xl text-white">KAINOVA</b>
                    <p class="text-[11px] font-bold text-orange-400 tracking-wider">SMKN 2 KARANGANYAR</p>
                </div>
            </div>

            <p class="text-sm mt-5 max-w-sm leading-relaxed text-stone-400">
                Sistem Informasi Teknik Pembuatan Kain SMKN 2 Karanganyar.
                Mengembangkan kreativitas dan inovasi produk tekstil berkelanjutan.
            </p>

            @if ($instagram || $tiktok)
                <div class="flex gap-3 mt-6">
                    @if ($instagram)
                        <a href="{{ $instagram }}" target="_blank" rel="noopener" aria-label="Instagram KAINOVA"
                           class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 grid place-items-center text-stone-300 hover:bg-orange-500 hover:border-orange-500 hover:text-white transition">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    @endif
                    @if ($tiktok)
                        <a href="{{ $tiktok }}" target="_blank" rel="noopener" aria-label="TikTok KAINOVA"
                           class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 grid place-items-center text-stone-300 hover:bg-orange-500 hover:border-orange-500 hover:text-white transition">
                            <i class="fa-brands fa-tiktok"></i>
                        </a>
                    @endif
                </div>
            @endif
        </div>

        <div class="lg:col-span-2">
            <h4 class="text-white font-bold mb-4">Tautan Cepat</h4>
            <ul class="space-y-2.5 text-sm">
                @foreach ($nav as [$label, $href])
                    <li>
                        <a href="{{ $href }}" class="hover:text-orange-400 transition">
                            {{ $label === 'Profil' ? 'Profil Jurusan' : $label }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="lg:col-span-3">
            <h4 class="text-white font-bold mb-4">Hubungi Kami</h4>

            <ul class="space-y-3 text-sm text-stone-400">

                @if ($contact && $contact->alamat)
                    <li class="flex gap-2">
                        <i class="fa-solid fa-location-dot w-5 mt-1 text-orange-400"></i>
                        <a href="{{ $mapsLink }}" target="_blank" rel="noopener"
                           class="hover:text-orange-400 transition">
                            {{ $contact->alamat }}
                        </a>
                    </li>
                @endif

                @if ($contact && $contact->email)
                    <li class="flex gap-2">
                        <i class="fa-solid fa-envelope w-5 mt-1 text-orange-400"></i>
                        <a href="mailto:{{ $contact->email }}" class="hover:text-orange-400 transition break-all">
                            {{ $contact->email }}
                        </a>
                    </li>
                @endif

                @if ($contact && $contact->whatsapp)
                    <li class="flex gap-2">
                        <i class="fa-brands fa-whatsapp w-5 mt-1 text-orange-400"></i>
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $contact->whatsapp) }}"
                           target="_blank" rel="noopener" class="hover:text-orange-400 transition">
                            {{ $contact->whatsapp }}
                        </a>
                    </li>
                @endif

                @if ($instagram)
                    <li class="flex gap-2">
                        <i class="fa-brands fa-instagram w-5 mt-1 text-orange-400"></i>
                        <a href="{{ $instagram }}" target="_blank" rel="noopener"
                           class="hover:text-orange-400 transition break-all">
                            {{ '@' . ltrim(basename(parse_url($instagram, PHP_URL_PATH) ?: ''), '@') }}
                        </a>
                    </li>
                @endif

                @if ($tiktok)
                    <li class="flex gap-2">
                        <i class="fa-brands fa-tiktok w-5 mt-1 text-orange-400"></i>
                        <a href="{{ $tiktok }}" target="_blank" rel="noopener"
                           class="hover:text-orange-400 transition break-all">
                            {{ '@' . ltrim(basename(parse_url($tiktok, PHP_URL_PATH) ?: ''), '@') }}
                        </a>
                    </li>
                @endif

            </ul>
        </div>

        <div class="lg:col-span-3">
            <h4 class="text-white font-bold mb-4">Lokasi Kami</h4>

            <div class="h-40 rounded-2xl overflow-hidden border border-white/10 bg-stone-800 [&_iframe]:w-full [&_iframe]:h-full [&_iframe]:border-0">
                @if ($contact && $contact->maps_embed && str_contains($contact->maps_embed, '<iframe'))
                    {!! $contact->maps_embed !!}
                @else
                    <a href="{{ $mapsLink }}" target="_blank" rel="noopener"
                       class="group relative grid place-items-center h-full">
                        <div class="text-center">
                            <i class="fa-solid fa-location-dot text-3xl text-orange-400 group-hover:-translate-y-1 transition"></i>
                            <span class="block text-xs font-bold text-white mt-2">Buka di Google Maps</span>
                        </div>
                    </a>
                @endif
            </div>

            <a href="{{ $mapsLink }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 mt-3 text-xs font-bold text-orange-400 hover:text-orange-300 transition">
                Buka di Google Maps <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
            </a>
        </div>

    </div>

    <div class="border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-wrap justify-between gap-2 text-xs text-stone-500">

            <span>
                &copy; {{ date('Y') }} KAINOVA SMKN 2 Karanganyar.
                All rights reserved.
            </span>

            <span class="flex gap-4">
                <a href="#" class="hover:text-orange-400 transition">Kebijakan Privasi</a>
                <a href="#" class="hover:text-orange-400 transition">Syarat &amp; Ketentuan</a>
            </span>

        </div>
    </div>
</footer>

<script>
    var menuBtn = document.getElementById('menu-btn'), menu = document.getElementById('mobile-menu'), nb = document.getElementById('navbar');
    menuBtn.addEventListener('click', function () { menu.classList.toggle('hidden'); });
    window.addEventListener('scroll', function () { nb.classList.toggle('shadow-md', window.scrollY > 8); }, { passive: true });

    var io = new IntersectionObserver(function (es) {
        es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
    }, { threshold: .12 });
    document.querySelectorAll('.rv').forEach(function (el, i) { el.style.transitionDelay = (i % 3) * 90 + 'ms'; io.observe(el); });
</script>
@stack('scripts')
</body>
</html>