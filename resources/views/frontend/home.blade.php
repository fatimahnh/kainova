@extends('layouts.frontend')

@section('title', 'KAINOVA - Beranda')

@section('content')

@php $r = fn ($name) => Route::has($name) ? route($name) : '#'; @endphp

{{-- ===================== HERO ===================== --}}
<section class="relative overflow-hidden bg-gradient-to-b from-orange-50 via-white to-white">
    <div class="absolute inset-0 weave"></div>
    <div class="absolute -top-24 -right-24 w-[420px] h-[420px] rounded-full bg-orange-200/50 blur-3xl"></div>
    <div class="absolute bottom-0 -left-20 w-72 h-72 rounded-full bg-amber-200/40 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-24 grid lg:grid-cols-2 gap-12 items-center">
        <div>
            <span class="rise inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-orange-200 text-orange-600 text-[11px] font-extrabold shadow-sm">
                <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>TEKNIK PEMBUATAN KAIN · SMKN 2 KARANGANYAR
            </span>

            <h1 class="rise font-serif text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-[1.1] mt-5" style="animation-delay:.1s">
                Berkarya dengan
                <span class="relative text-orange-500">Kain,
                    <svg class="absolute -bottom-2 left-0 w-full" viewBox="0 0 200 10" preserveAspectRatio="none" aria-hidden="true">
                        <path class="thread" d="M2 6C40 1 80 10 120 5s60-3 78 1" stroke="#FDBA74" stroke-width="3" fill="none" stroke-linecap="round"/>
                    </svg>
                </span>
                Menciptakan Masa Depan
            </h1>

            <p class="rise mt-6 text-stone-600 leading-relaxed max-w-xl" style="animation-delay:.2s">
                Menyiapkan talenta kreatif dan profesional dalam kriya tekstil tradisional serta industri manufaktur garmen modern.
                Dari desain serat hingga karya busana adibusana bernilai seni tinggi.
            </p>

            <div class="rise mt-8 flex flex-wrap gap-3" style="animation-delay:.3s">
                <a href="{{ route('produk') }}" class="px-7 py-3.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold shadow-xl shadow-orange-200 hover:-translate-y-0.5 transition">
                    Lihat Produk Kami
                </a>
                <a href="{{ route('profil') }}" class="px-7 py-3.5 rounded-xl bg-white border-2 border-stone-200 hover:border-orange-500 hover:text-orange-500 text-sm font-bold transition">
                    Tentang Kami
                </a>
            </div>

          
        </div>

        {{-- Sisi kanan: ilustrasi kain --}}
        <div class="relative mx-auto w-full max-w-[540px] aspect-square">

            {{-- lapisan belakang: cincin + lingkaran + gulungan kain --}}
            <svg viewBox="0 0 500 500" class="absolute inset-0 w-full h-full" aria-hidden="true">
                <defs>
                    <linearGradient id="f1" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FDBA74"/><stop offset="1" stop-color="#F97316"/></linearGradient>
                    <linearGradient id="f2" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#6EE7B7"/><stop offset="1" stop-color="#059669"/></linearGradient>
                    <pattern id="stripe" width="14" height="14" patternUnits="userSpaceOnUse" patternTransform="rotate(45)"><rect width="5" height="14" fill="#fff" opacity=".25"/></pattern>
                </defs>
                <circle class="spin" cx="250" cy="250" r="225" fill="none" stroke="#FDBA74" stroke-width="2" stroke-dasharray="4 12"/>
                <circle cx="250" cy="250" r="190" fill="#FFEDD5"/>
                    <g class="fl" style="--r:-6deg;transform-origin:250px 260px">
                        <rect x="130" y="190" width="240" height="150" rx="75" fill="url(#f1)"/>
                        <rect x="130" y="190" width="240" height="150" rx="75" fill="url(#stripe)"/>
                        <ellipse cx="370" cy="265" rx="40" ry="75" fill="#EA580C"/>
                        <ellipse cx="370" cy="265" rx="26" ry="55" fill="#FED7AA"/>
                        <ellipse cx="370" cy="265" rx="10" ry="22" fill="#9A3412"/>
                        <path d="M130 300c-40 10-60 50-110 52" stroke="#FB923C" stroke-width="26" stroke-linecap="round" fill="none"/>
                    </g>
            </svg>

            {{-- lapisan depan: hiasan kain, benang, gunting (selalu tampil, tidak menghalangi klik) --}}
            <svg viewBox="0 0 500 500" class="absolute inset-0 w-full h-full z-20 pointer-events-none" aria-hidden="true">
                <g class="fl2" style="--r:8deg;transform-origin:120px 140px"><path d="M60 120q40-30 80 0t80 0v70q-40 30-80 0t-80 0z" fill="url(#f2)"/><path d="M60 120q40-30 80 0t80 0v70q-40 30-80 0t-80 0z" fill="url(#stripe)"/></g>
                <g class="fl2" style="transform-origin:390px 400px"><rect x="350" y="360" width="80" height="22" rx="6" fill="#92400E"/><rect x="356" y="378" width="68" height="46" fill="#FDBA74"/><path d="M356 386h68M356 396h68M356 406h68M356 416h68" stroke="#F97316" stroke-width="3"/><rect x="350" y="420" width="80" height="22" rx="6" fill="#92400E"/></g>
                <g class="fl" style="transform-origin:210px 420px"><path d="M140 450L300 380" stroke="#78716C" stroke-width="5" stroke-linecap="round"/></g>
                <path class="thread" d="M296 384C330 360 340 400 360 380" stroke="#F97316" stroke-width="3" fill="none" stroke-linecap="round"/>
                <g class="fl" style="--r:-20deg;transform-origin:130px 380px"><circle cx="100" cy="410" r="14" fill="none" stroke="#EA580C" stroke-width="6"/><circle cx="135" cy="425" r="14" fill="none" stroke="#EA580C" stroke-width="6"/><path d="M110 400l70-60M142 415l40-75" stroke="#A8A29E" stroke-width="6" stroke-linecap="round"/></g>
                <path class="fl2" d="M420 110l8 20 20 8-20 8-8 20-8-20-20-8 20-8z" fill="#FBBF24"/>
                <path class="fl" d="M60 330c20-30 50-30 60-20-5 30-35 40-60 20z" fill="#10B981"/>
            </svg>

            <div class="fl absolute -top-2 -right-2 bg-white rounded-2xl shadow-xl px-4 py-3 border border-orange-100 flex items-center gap-3 z-30">
                <span class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 grid place-items-center"><i class="fa-solid fa-leaf"></i></span>
                <span class="text-[11px] leading-tight"><b class="block text-sm">Eco Innovation</b>SDG 12</span>
            </div>
            
        </div>
    </div>
    <svg class="block w-full h-12 text-white" viewBox="0 0 1440 48" preserveAspectRatio="none" aria-hidden="true"><path fill="currentColor" d="M0 48V20c240 30 480 30 720 10s480-20 720 0v18z"/></svg>
</section>


{{-- ===================== ECO INNOVATION ===================== --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rv text-center max-w-2xl mx-auto mb-12">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-extrabold">
                <i class="fa-solid fa-leaf"></i> SDG 12 &bull; KONSUMSI &amp; PRODUKSI BERTANGGUNG JAWAB
            </span>
            <h2 class="font-serif text-3xl sm:text-4xl font-extrabold mt-4">Eco Innovation</h2>
            <p class="text-sm text-stone-500 mt-3 leading-relaxed">
                Dari sisa kain menjadi karya. KAINOVA memperkenalkan, mendokumentasikan, dan mempromosikan inovasi pemanfaatan bahan tekstil oleh siswa Teknik Pembuatan Kain.
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-6 mb-14">
            <a href="{{ route('edukasi') }}" class="rv group relative overflow-hidden p-8 rounded-3xl bg-gradient-to-br from-emerald-50 to-white border border-emerald-100 hover:shadow-xl transition">
                <div class="relative z-10 w-14 h-14 rounded-2xl bg-emerald-600 text-white grid place-items-center text-xl group-hover:rotate-6 transition"><i class="fa-solid fa-book-open"></i></div>
                <h3 class="relative z-10 font-extrabold text-lg mt-5">Edukasi</h3>
                <p class="relative z-10 text-sm text-stone-500 mt-1">Artikel dan tutorial pemanfaatan kain perca.</p>
                <span class="absolute -right-6 -bottom-6 w-28 h-28 rounded-full bg-emerald-100 group-hover:scale-150 transition duration-500"></span>
            </a>
            <a href="{{ route('produk', ['eco' => 1]) }}" class="rv group relative overflow-hidden p-8 rounded-3xl bg-gradient-to-br from-orange-50 to-white border border-orange-100 hover:shadow-xl transition">
            <div class="relative z-10 w-14 h-14 rounded-2xl bg-orange-500 text-white grid place-items-center text-xl group-hover:-rotate-6 transition"><i class="fa-solid fa-seedling"></i></div>
                <h3 class="relative z-10 font-extrabold text-lg mt-5">Eco Product</h3>
                <p class="relative z-10 text-sm text-stone-500 mt-1">Kumpulan produk kreatif berbahan tekstil berkelanjutan.</p>
                <span class="absolute -right-6 -bottom-6 w-28 h-28 rounded-full bg-orange-100 group-hover:scale-150 transition duration-500"></span>
            </a>
        </div>

        @if ($produkEco->isNotEmpty())
            <div class="rv flex items-end justify-between mb-6">
                <h3 class="text-xl font-extrabold">Produk Eco Terbaru</h3>
                <a href="{{ route('produk', ['eco' => 1]) }}" class="text-xs font-bold text-emerald-700 hover:underline">Lihat semua &rarr;</a>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-14">
                @foreach ($produkEco as $item)
                    <x-product-card :item="$item" :eco="true" />
                @endforeach
            </div>
        @endif

        @if ($artikelTerbaru->isNotEmpty())
            <div class="rv flex items-end justify-between mb-6">
                <h3 class="text-xl font-extrabold">Edukasi Terbaru</h3>
                <a href="{{ route('edukasi') }}" class="text-xs font-bold text-emerald-700 hover:underline">Lihat semua &rarr;</a>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                @foreach ($artikelTerbaru as $a)
                    <x-artikel-card :a="$a" />
                @endforeach
            </div>
        @endif
    </div>
</section>


{{-- ===================== AKSES CEPAT ===================== --}}
@php
    $akses = [
        ['Profil Jurusan', 'Sejarah, Visi Misi & Fasilitas', 'fa-building-columns', $r('profil')],
        ['Dokumentasi', 'Galeri Kegiatan Siswa', 'fa-images', $r('dokumentasi')],
        ['Prestasi Siswa', 'Kemenangan Kriya Nasional', 'fa-award', $r('prestasi')],
        ['Alumni', 'Kisah Sukses Lulusan', 'fa-user-graduate', $r('alumni')],
        ['Kontak & Layanan', 'Hubungi Hub Masyarakat', 'fa-envelope', Route::has('kontak') ? route('kontak') : '#kontak'],
    ];
@endphp
<section class="py-20 bg-orange-50/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rv text-center mb-12">
            <h2 class="font-serif text-3xl font-extrabold">Akses Cepat Informasi</h2>
            <div class="w-16 h-1 bg-orange-500 rounded-full mx-auto mt-3"></div>
            <p class="text-sm text-stone-500 mt-4 max-w-xl mx-auto">Temukan informasi penting seputar program, karya, prestasi, dan layanan KAINOVA dengan lebih mudah.</p>
        </div>
        <div class="flex flex-wrap justify-center gap-5">
            @foreach ($akses as [$judul, $sub, $icon, $href])
                <a href="{{ $href }}" class="rv group flex items-center gap-4 p-6 rounded-2xl bg-white border border-orange-100 w-full sm:w-[calc(50%-10px)] lg:w-[calc(33.333%-14px)] hover:-translate-y-1.5 hover:shadow-xl hover:shadow-orange-100 transition">
                    <span class="w-12 h-12 shrink-0 rounded-xl bg-orange-100 text-orange-600 group-hover:bg-orange-500 group-hover:text-white grid place-items-center group-hover:scale-110 transition"><i class="fa-solid {{ $icon }}"></i></span>
                    <span>
                        <b class="block text-lg group-hover:text-orange-600 transition">{{ $judul }}</b>
                        <small class="text-stone-500">{{ $sub }}</small>
                    </span>
                    <i class="fa-solid fa-arrow-right ml-auto text-stone-300 group-hover:text-orange-500 group-hover:translate-x-1 transition"></i>
                </a>
            @endforeach
        </div>
    </div>
</section>


{{-- ===================== PRODUK TERBARU ===================== --}}
<section id="produk" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rv flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <span class="text-xs font-bold tracking-widest text-orange-500 uppercase">Galeri Kreativitas Siswa</span>
                <h2 class="font-serif text-3xl font-extrabold mt-1">Karya Produk Tekstil Terbaru</h2>
            </div>
            <a href="{{ route('produk') }}" class="w-fit px-5 py-2.5 rounded-full border border-stone-300 text-xs font-bold hover:border-orange-500 hover:text-orange-500 transition">
                Selengkapnya <i class="fa-solid fa-arrow-up-right-from-square ml-1 text-[10px]"></i>
            </a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($produkTerbaru as $item)
                <x-product-card :item="$item" />
            @empty
                <div class="col-span-full text-center py-16">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-orange-50 text-orange-300 grid place-items-center text-2xl"><i class="fa-solid fa-box-open"></i></div>
                    <p class="text-sm font-semibold text-stone-600">Belum ada produk.</p>
                    <p class="text-xs text-stone-400 mt-1">Produk terbaru akan tampil di sini.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>


{{-- ===================== TESTIMONI ALUMNI ===================== --}}
<section id="alumni" class="py-20 bg-gradient-to-b from-orange-50 to-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rv text-center mb-12">
            <span class="text-xs font-bold tracking-widest text-orange-500 uppercase">Cerita Para Lulusan</span>
            <h2 class="font-serif text-3xl font-extrabold mt-1">Apa Kata Alumni &amp; Industri?</h2>
            <div class="w-16 h-1 bg-orange-400 rounded-full mx-auto mt-3"></div>
            <p class="text-sm text-stone-500 mt-4 max-w-xl mx-auto">Pengalaman dan cerita alumni KAINOVA setelah melanjutkan perjalanan pendidikan maupun memasuki dunia kerja.</p>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            @forelse ($testimoniTerbaru as $item)
                <figure class="rv relative flex flex-col justify-between p-8 rounded-3xl bg-white border border-orange-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition">
                    <span class="absolute top-2 right-6 font-serif text-8xl text-orange-200 leading-none select-none">&rdquo;</span>
                    <blockquote class="relative text-sm text-stone-600 leading-relaxed italic mb-6">"{{ $item->testimoni }}"</blockquote>
                    <figcaption class="pt-4 border-t border-orange-50 flex items-center gap-3">
                        <span class="w-10 h-10 rounded-full bg-gradient-to-br from-orange-300 to-orange-500 text-white grid place-items-center font-bold">{{ strtoupper(substr($item->nama ?? 'A', 0, 1)) }}</span>
                        <span class="text-xs text-stone-500">
                            <b class="block text-sm text-stone-900">{{ $item->nama }}</b>
                            Alumni Angkatan {{ $item->tahun_lulus }} &bull; {{ $item->pekerjaan_saat_ini }}
                        </span>
                    </figcaption>
                </figure>
            @empty
                <div class="col-span-full text-center py-8 text-stone-500">Belum ada testimoni dari alumni.</div>
            @endforelse
        </div>
    </div>
</section>


{{-- ===================== AJAKAN ===================== --}}
<section class="px-4 sm:px-6 lg:px-8 pb-20 bg-white">
    <div class="rv relative max-w-7xl mx-auto overflow-hidden rounded-[2rem] bg-gradient-to-br from-orange-500 to-orange-600 text-white px-8 py-14 sm:px-14 text-center">
        <span class="absolute -top-16 -left-10 w-56 h-56 rounded-full bg-white/10"></span>
        <span class="absolute -bottom-20 -right-10 w-72 h-72 rounded-full bg-white/10"></span>
        <h2 class="relative font-serif text-3xl sm:text-4xl font-extrabold">Lihat karya hebat siswa KAINOVA</h2>
        <p class="relative mt-3 text-orange-50 max-w-xl mx-auto text-sm">Dari batik tulis sampai busana adibusana, semuanya lahir dari tangan kreatif siswa Teknik Pembuatan Kain.</p>
        <a href="{{ route('produk') }}" class="relative inline-flex mt-7 px-8 py-3.5 rounded-xl bg-white text-orange-600 font-bold text-sm shadow-xl hover:-translate-y-0.5 transition">Jelajahi Produk</a>
    </div>
</section>

@endsection