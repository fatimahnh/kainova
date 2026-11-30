@extends('layouts.admin')

@section('title', 'Dashboard')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,800&display=swap" rel="stylesheet">
<style>
    .f-serif { font-family: 'Fraunces', Georgia, serif; }
    .weave {
        background-image: linear-gradient(90deg, rgba(249,115,22,.08) 1px, transparent 1px), linear-gradient(rgba(249,115,22,.08) 1px, transparent 1px);
        background-size: 22px 22px;
        -webkit-mask-image: radial-gradient(ellipse at 70% 30%, #000, transparent 70%);
        mask-image: radial-gradient(ellipse at 70% 30%, #000, transparent 70%);
    }
    @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-12px); } }
    @keyframes spin  { to { transform: rotate(360deg); } }
    @keyframes dash  { to { stroke-dashoffset: 0; } }
    @keyframes rise  { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: none; } }
    .fl   { animation: float 6s ease-in-out infinite; }
    .fl2  { animation: float 8s ease-in-out infinite .8s; }
    .spin { animation: spin 40s linear infinite; transform-origin: center; transform-box: fill-box; }
    .thread { stroke-dasharray: 900; stroke-dashoffset: 900; animation: dash 3s ease forwards .4s; }
    .rise { opacity: 0; animation: rise .8s ease forwards; }
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation: none !important; transition: none !important; }
        .rise { opacity: 1; }
        .thread { stroke-dashoffset: 0; }
    }
</style>
@endpush

@section('content')
@php
    // Aman walau controller belum mengirim variabel tertentu
    $totalProduk ??= 0;      $totalArtikel ??= 0;        $totalDokumentasi ??= 0;
    $totalPrestasi ??= 0;    $totalGuru ??= 0;       $totalAlumni ??= 0;    $totalFasilitas ??= 0;
    $produkTerbaru ??= collect();
    $artikelTerbaru ??= collect();

    $sekarang = now('Asia/Jakarta')->locale('id');
    $jam  = (int) $sekarang->format('G');
    $sapa = $jam < 11 ? 'pagi' : ($jam < 15 ? 'siang' : ($jam < 18 ? 'sore' : 'malam'));
    $nama = ucfirst(auth()->user()->name ?? 'Admin');
    $totalEntri = $totalProduk + $totalArtikel + $totalDokumentasi + $totalPrestasi + $totalGuru + $totalAlumni + $totalFasilitas;

    // [label, jumlah, route, ikon FontAwesome, o = oranye / e = hijau eco]
    $stats = [
        ['Produk Eco', $totalProduk, 'admin.produk.index', 'fa-bag-shopping', 'o'],
        ['Artikel Edukasi', $totalArtikel, 'admin.artikel.index', 'fa-book-open', 'e'],
        ['Dokumentasi', $totalDokumentasi, 'admin.dokumentasi.index', 'fa-camera', 'e'],
        ['Prestasi siswa', $totalPrestasi, 'admin.prestasi.index', 'fa-award', 'o'],
        ['Guru', $totalGuru, 'admin.guru.index', 'fa-chalkboard-user', 'o'],
        ['Alumni', $totalAlumni, 'admin.alumni.index', 'fa-user-graduate', 'o'],
        ['Fasilitas', $totalFasilitas, 'admin.fasilitas.index', 'fa-building-columns', 'o'],
    ];
@endphp

{{-- ===================== HERO ===================== --}}
<section class="relative overflow-hidden rounded-[2rem] border border-orange-100 bg-gradient-to-b from-orange-50 via-white to-white mb-8">
    <div class="absolute inset-0 weave"></div>
    <div class="absolute -top-24 -right-24 w-[380px] h-[380px] rounded-full bg-orange-200/50 blur-3xl"></div>
    <div class="absolute bottom-0 -left-20 w-64 h-64 rounded-full bg-amber-200/40 blur-3xl"></div>

    <div class="relative px-6 sm:px-10 py-10 lg:py-14 grid lg:grid-cols-2 gap-10 items-center">
        <div>
            <span class="rise inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-orange-200 text-orange-600 text-[11px] font-extrabold shadow-sm">
                <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>PORTAL ADMIN · SMKN 2 KARANGANYAR
            </span>

            <h1 class="rise f-serif text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-[1.15] mt-5 text-stone-900" style="animation-delay:.1s">
                Selamat {{ $sapa }},
                <span class="relative text-orange-500">{{ $nama }}
                    <svg class="absolute -bottom-2 left-0 w-full" viewBox="0 0 200 10" preserveAspectRatio="none" aria-hidden="true">
                        <path class="thread" d="M2 6C40 1 80 10 120 5s60-3 78 1" stroke="#FDBA74" stroke-width="3" fill="none" stroke-linecap="round"/>
                    </svg>
                </span>
            </h1>

            <p class="rise mt-5 text-stone-600 leading-relaxed max-w-lg text-sm sm:text-base" style="animation-delay:.2s">
                Kelola produk, artikel, dan dokumentasi KAINOVA dari satu tempat. Setiap perubahan langsung tampil di situs.
            </p>
            <p class="rise mt-1 text-xs text-stone-400" style="animation-delay:.25s">{{ $sekarang->translatedFormat('l, d F Y') }}</p>

            <div class="rise mt-7 flex flex-wrap gap-3" style="animation-delay:.3s">
                <a href="{{ route('admin.produk.create') }}" class="px-6 py-3 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold shadow-xl shadow-orange-200 hover:-translate-y-0.5 transition">
                    <i class="fa-solid fa-plus mr-1.5 text-xs"></i> Tambah Produk
                </a>
                <a href="{{ route('admin.artikel.create') }}" class="px-6 py-3 rounded-xl bg-white border-2 border-stone-200 hover:border-orange-500 hover:text-orange-500 text-sm font-bold transition">
                    <i class="fa-solid fa-pen-nib mr-1.5 text-xs"></i> Tulis Artikel
                </a>
            </div>

            <div class="rise mt-8 grid grid-cols-3 gap-4 max-w-sm" style="animation-delay:.4s">
                <div><b class="f-serif text-3xl text-orange-500">{{ $totalProduk }}</b><p class="text-[11px] text-stone-500">Produk</p></div>
                <div><b class="f-serif text-3xl text-orange-500">{{ $totalArtikel }}</b><p class="text-[11px] text-stone-500">Artikel</p></div>
                <div><b class="f-serif text-3xl text-orange-500">{{ $totalPrestasi }}</b><p class="text-[11px] text-stone-500">Prestasi</p></div>
            </div>
        </div>

        {{-- Sisi kanan: lingkaran benang + kartu melayang --}}
        <div class="relative mx-auto w-full max-w-[360px] hidden lg:block">
            <div class="relative aspect-square">
                <svg viewBox="0 0 500 500" class="absolute inset-0 w-full h-full" aria-hidden="true">
                    <circle class="spin" cx="250" cy="250" r="225" fill="none" stroke="#FDBA74" stroke-width="2" stroke-dasharray="4 12"/>
                    <circle cx="250" cy="250" r="190" fill="#FFEDD5"/>
                </svg>
                <div class="absolute inset-0 grid place-items-center text-center">
                    <div>
                        <b class="f-serif block text-6xl font-extrabold text-orange-500 leading-none">{{ $totalEntri }}</b>
                        <span class="block text-xs font-semibold text-stone-600 mt-2">entri konten<br>di situs</span>
                    </div>
                </div>

                <div class="fl absolute -top-2 -right-2 bg-white rounded-2xl shadow-xl px-4 py-3 border border-orange-100 flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 grid place-items-center"><i class="fa-solid fa-leaf"></i></span>
                    <span class="text-[11px] leading-tight"><b class="block text-sm">{{ $totalDokumentasi }} dokumentasi</b>Galeri & inovasi</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===================== RINGKASAN ===================== --}}
<section class="mb-8">
    <div class="mb-5">
        <h2 class="f-serif text-2xl font-extrabold text-stone-900">Ringkasan Konten</h2>
        <div class="w-16 h-1 bg-orange-500 rounded-full mt-2"></div>
    </div>

    <div class="grid grid-cols-1 min-[480px]:grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach($stats as [$label, $jumlah, $route, $ikon, $tone])
            <a href="{{ route($route) }}"
               class="group flex items-center gap-4 p-5 rounded-2xl bg-white border {{ $tone === 'e' ? 'border-emerald-100 hover:shadow-emerald-100' : 'border-orange-100 hover:shadow-orange-100' }} hover:-translate-y-1.5 hover:shadow-xl transition">
                <span class="w-12 h-12 shrink-0 rounded-xl grid place-items-center text-lg group-hover:text-white group-hover:scale-110 transition {{ $tone === 'e' ? 'bg-emerald-100 text-emerald-600 group-hover:bg-emerald-600' : 'bg-orange-100 text-orange-600 group-hover:bg-orange-500' }}">
                    <i class="fa-solid {{ $ikon }}"></i>
                </span>
                <span class="min-w-0">
                    <b class="block f-serif text-3xl font-extrabold leading-none text-stone-900">{{ $jumlah }}</b>
                    <small class="block text-xs text-stone-500 mt-1.5 truncate">{{ $label }}</small>
                </span>
                <i class="fa-solid fa-arrow-right ml-auto text-stone-300 group-hover:text-orange-500 group-hover:translate-x-1 transition"></i>
            </a>
        @endforeach
    </div>
</section>

{{-- ===================== TERBARU ===================== --}}
<section class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-8">

    <div class="p-6 rounded-3xl bg-white border border-orange-100 shadow-sm">
        <div class="flex items-end justify-between mb-4">
            <h3 class="f-serif text-xl font-extrabold text-stone-900">Produk Terbaru</h3>
            <a href="{{ route('admin.produk.index') }}" class="text-xs font-bold text-orange-600 hover:underline">Lihat semua &rarr;</a>
        </div>

        @forelse($produkTerbaru as $p)
            <a href="{{ route('admin.produk.edit', $p->id) }}" class="group flex items-center gap-3 py-3 border-t border-orange-50 first:border-t-0">
                @if($p->foto_1)
                    <img src="{{ asset('storage/' . $p->foto_1) }}" alt="{{ $p->nama }}" class="w-12 h-12 object-cover rounded-xl border border-orange-100 shrink-0">
                @else
                    <span class="w-12 h-12 rounded-xl bg-orange-50 text-orange-300 grid place-items-center shrink-0"><i class="fa-solid fa-image"></i></span>
                @endif
                <span class="min-w-0 flex-1">
                    <b class="block text-sm text-stone-900 truncate group-hover:text-orange-600 transition">{{ $p->nama }}</b>
                    <small class="block text-xs text-stone-400 truncate">{{ $p->kategori->nama ?? 'Tanpa kategori' }}</small>
                </span>
                <small class="text-[11px] text-stone-400 shrink-0">{{ $p->created_at?->locale('id')->diffForHumans() }}</small>
            </a>
        @empty
            <div class="text-center py-10">
                <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-orange-50 text-orange-300 grid place-items-center text-xl"><i class="fa-solid fa-box-open"></i></div>
                <p class="text-sm font-semibold text-stone-600">Belum ada produk.</p>
                <a href="{{ route('admin.produk.create') }}" class="inline-block mt-2 text-xs font-bold text-orange-600 hover:underline">Tambah produk pertama</a>
            </div>
        @endforelse
    </div>

    <div class="p-6 rounded-3xl bg-white border border-emerald-100 shadow-sm">
        <div class="flex items-end justify-between mb-4">
            <h3 class="f-serif text-xl font-extrabold text-stone-900">Artikel Terbaru</h3>
            <a href="{{ route('admin.artikel.index') }}" class="text-xs font-bold text-emerald-700 hover:underline">Lihat semua &rarr;</a>
        </div>

        @forelse($artikelTerbaru as $a)
            <a href="{{ route('admin.artikel.edit', $a->id) }}" class="group flex items-center gap-3 py-3 border-t border-emerald-50 first:border-t-0">
                @if($a->gambar)
                    <img src="{{ asset('storage/' . $a->gambar) }}" alt="{{ $a->judul }}" class="w-12 h-12 object-cover rounded-xl border border-emerald-100 shrink-0">
                @else
                    <span class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-300 grid place-items-center shrink-0"><i class="fa-solid fa-book-open"></i></span>
                @endif
                <span class="min-w-0 flex-1">
                    <b class="block text-sm text-stone-900 truncate group-hover:text-emerald-700 transition">{{ $a->judul }}</b>
                    <small class="block text-xs text-stone-400 truncate">{{ $a->is_published ? 'Terbit' : 'Draf' }}@if($a->penulis) &bull; {{ $a->penulis }}@endif</small>
                </span>
                <small class="text-[11px] text-stone-400 shrink-0">{{ $a->created_at?->locale('id')->diffForHumans() }}</small>
            </a>
        @empty
            <div class="text-center py-10">
                <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-emerald-50 text-emerald-300 grid place-items-center text-xl"><i class="fa-solid fa-book-open"></i></div>
                <p class="text-sm font-semibold text-stone-600">Belum ada artikel.</p>
                <a href="{{ route('admin.artikel.create') }}" class="inline-block mt-2 text-xs font-bold text-emerald-700 hover:underline">Tulis artikel pertama</a>
            </div>
        @endforelse
    </div>
</section>

{{-- ===================== AJAKAN ===================== --}}
<section class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-orange-500 to-orange-600 text-white px-8 py-10 sm:px-12 text-center">
    <span class="absolute -top-16 -left-10 w-56 h-56 rounded-full bg-white/10"></span>
    <span class="absolute -bottom-20 -right-10 w-72 h-72 rounded-full bg-white/10"></span>
    <h2 class="relative f-serif text-2xl sm:text-3xl font-extrabold">Ada karya baru dari siswa?</h2>
    <p class="relative mt-2 text-orange-50 max-w-xl mx-auto text-sm">Tambahkan produk, tulis artikel, atau unggah dokumentasi supaya langsung tampil di situs KAINOVA.</p>
    <div class="relative mt-6 flex flex-wrap justify-center gap-3">
        <a href="{{ route('admin.produk.create') }}" class="px-6 py-3 rounded-xl bg-white text-orange-600 font-bold text-sm shadow-xl hover:-translate-y-0.5 transition">Tambah Produk</a>
        <a href="{{ route('admin.artikel.create') }}" class="px-6 py-3 rounded-xl bg-white/15 border border-white/30 text-white font-bold text-sm hover:bg-white/25 transition">Tulis Artikel</a>
        <a href="{{ route('admin.dokumentasi.create') }}" class="px-6 py-3 rounded-xl bg-white/15 border border-white/30 text-white font-bold text-sm hover:bg-white/25 transition">Unggah Dokumentasi</a>
    </div>
</section>
@endsection