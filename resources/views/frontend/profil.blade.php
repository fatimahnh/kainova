@extends('layouts.frontend')

@section('title', 'Profil Jurusan - KAINOVA SMKN 2 Karanganyar')

@section('content')

<x-page-hero eyebrow="Profil Jurusan" title="Kriya Kreatif Batik & Tekstil"
    desc="Mengenal sejarah, arah pengembangan, para pengajar, dan fasilitas praktik standar industri di jurusan Teknik Pembuatan Kain." />

@php
    // Teks tetap: ubah langsung di sini
    $riwayat = [
        ['2004', 'Awal Berdirinya Jurusan', 'Jurusan resmi dibuka pada tahun ajaran 2004/2005 atas anjuran Bupati Karanganyar dengan nama Program Studi Teknik Pembuatan Kain, untuk memenuhi kebutuhan industri lokal.'],
        ['2021', 'Menjadi SMK Pusat Keunggulan', 'Sekolah secara resmi ditetapkan sebagai SMK Pusat Keunggulan dan bekerja sama langsung dengan berbagai pabrik tekstil besar.'],
        ['2024', 'Memperluas Jaringan Pendidikan', 'Jurusan memperluas jaringan pendidikan vokasi melalui kerja sama dengan AK-Tekstil Solo.'],
    ];
    $misi = [
        'Menanamkan keimanan dan ketaqwaan kepada Tuhan YME melalui pengamalan ajaran agama.',
        'Mewujudkan profil lulusan yang kompetitif, kolaboratif, dan bernalar kritis.',
        'Menyelenggarakan pembelajaran yang berkualitas, berwawasan global dan berbudaya lingkungan.',
    ];
@endphp

{{-- ===== SEJARAH & VISI MISI ===== --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-10">

        <div class="lg:col-span-7">
            <div class="rv">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-orange-500 mb-1">Perjalanan Jurusan</p>
                <h2 class="font-serif text-3xl font-extrabold">Sejarah Jurusan</h2>
                <p class="text-stone-600 leading-7 mt-4">
                    Jurusan Tekstil di SMK Negeri 2 Karanganyar kini berkembang menjadi program keahlian Teknik Pembuatan Kain
                    yang bekerja sama langsung dengan berbagai pabrik tekstil besar.
                </p>
            </div>

            {{-- timeline benang --}}
            <ol class="relative mt-10 ml-5 border-l-2 border-dashed border-orange-200 space-y-10">
                @foreach ($riwayat as [$tahun, $judul, $isi])
                    <li class="rv relative pl-8">
                        <span class="absolute -left-[22px] top-0 w-10 h-10 rounded-full bg-orange-500 text-white text-[11px] font-extrabold grid place-items-center ring-4 ring-white shadow-lg shadow-orange-200">{{ $tahun }}</span>
                        <div class="p-5 rounded-2xl bg-orange-50/60 border border-orange-100 hover:shadow-lg hover:-translate-y-0.5 transition">
                            <h3 class="font-extrabold">{{ $judul }}</h3>
                            <p class="text-sm text-stone-600 leading-6 mt-1">{{ $isi }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>

            <div class="rv mt-10 p-5 rounded-2xl bg-orange-50 border border-orange-100 flex items-start gap-3">
                <span class="w-10 h-10 shrink-0 rounded-xl bg-orange-500 text-white grid place-items-center"><i class="fa-solid fa-landmark"></i></span>
                <div>
                    <p class="text-sm font-semibold leading-6">Terus berkembang mengikuti kebutuhan industri tekstil dan perkembangan pendidikan vokasi.</p>
                    <p class="text-[11px] text-stone-400 mt-1">Teknik Pembuatan Kain — SMKN 2 Karanganyar</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="rv lg:sticky lg:top-24 relative overflow-hidden p-7 rounded-3xl bg-gradient-to-br from-orange-50 to-white border border-orange-100 shadow-sm">
                <span class="absolute -top-10 -right-10 w-40 h-40 rounded-full bg-orange-100"></span>
                <div class="relative flex items-center gap-3 mb-6">
                    <span class="w-11 h-11 rounded-xl bg-orange-500 text-white grid place-items-center shadow"><i class="fa-solid fa-bullseye"></i></span>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-orange-500">Arah Pengembangan</p>
                        <h3 class="text-xl font-extrabold">Visi &amp; Misi</h3>
                    </div>
                </div>

                <div class="relative p-4 rounded-2xl bg-white border border-orange-100 mb-6">
                    <h4 class="font-bold text-sm flex items-center gap-2 mb-2"><span class="w-2 h-2 rounded-full bg-orange-500"></span>Visi</h4>
                    <p class="text-sm text-stone-600 leading-6">Terwujudnya Lulusan yang Berkarakter, Berprestasi, Berwawasan Global dan Berbudaya Lingkungan.</p>
                </div>

                <h4 class="relative font-bold text-sm flex items-center gap-2 mb-4"><span class="w-2 h-2 rounded-full bg-orange-500"></span>Misi Utama</h4>
                <div class="relative space-y-4">
                    @foreach ($misi as $i => $m)
                        <div class="flex items-start gap-3">
                            <span class="w-7 h-7 shrink-0 rounded-lg bg-orange-100 text-orange-600 text-[10px] font-extrabold grid place-items-center">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <p class="text-sm text-stone-600 leading-5">{{ $m }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== GURU ===== --}}
<section class="py-16 bg-orange-50/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rv text-center mb-10">
            <span class="text-xs font-bold tracking-widest text-orange-500 uppercase">Tim Pengajar</span>
            <h2 class="font-serif text-3xl font-extrabold mt-1">Daftar Guru &amp; Instruktur Ahli</h2>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            @forelse ($gurus as $guru)
                <div class="rv group bg-white rounded-2xl border border-orange-100 shadow-sm overflow-hidden hover:shadow-xl hover:-translate-y-1.5 transition duration-300">
                    <div class="relative w-full aspect-[3/4] overflow-hidden bg-gradient-to-br from-orange-100 to-amber-50 grid place-items-center">
                        @if ($guru->foto)
                            <img src="{{ asset('storage/' . $guru->foto) }}" alt="{{ $guru->nama }}" loading="lazy" class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                        @else
                            <i class="fa-solid fa-user text-5xl text-orange-300"></i>
                        @endif
                        <span class="absolute bottom-0 inset-x-0 h-1 bg-orange-500 scale-x-0 group-hover:scale-x-100 origin-left transition duration-500"></span>
                    </div>
                    <div class="p-4 sm:p-5">
                        <h3 class="font-bold text-sm sm:text-base leading-snug break-words">{{ $guru->nama }}</h3>
                        <p class="text-[11px] sm:text-xs text-orange-600 font-semibold mt-0.5">{{ $guru->jabatan ?: 'Tenaga Pengajar' }}</p>
                        <p class="text-[11px] sm:text-xs text-stone-500 mt-2 break-words">{{ $guru->mata_pelajaran ?: '-' }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-8 text-stone-400 text-xs">Belum ada data guru yang ditambahkan.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- ===== FASILITAS ===== --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rv text-center mb-10">
            <span class="text-xs font-bold tracking-widest text-orange-500 uppercase">Ruang Praktik</span>
            <h2 class="font-serif text-3xl font-extrabold mt-1">Fasilitas Praktik Standar Industri</h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse ($fasilitas as $item)
                <div class="rv group bg-orange-50/60 rounded-2xl border border-orange-100 overflow-hidden hover:shadow-xl hover:-translate-y-1.5 transition duration-300">
                    <div class="h-40 bg-gradient-to-br from-orange-100 to-amber-50 overflow-hidden grid place-items-center">
                        @if ($item->foto)
                            <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        @else
                            <i class="fa-solid fa-industry text-4xl text-orange-300"></i>
                        @endif
                    </div>
                    <div class="p-5">
                        <h3 class="font-extrabold text-sm text-stone-900 mb-1.5 group-hover:text-orange-600 transition">{{ $item->nama }}</h3>
                        <p class="text-[11px] text-stone-500 leading-relaxed">{{ $item->deskripsi ?: 'Fasilitas pendukung kegiatan belajar mengajar dan praktik industri siswa.' }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-8 text-stone-400 text-xs">Belum ada data fasilitas yang ditambahkan.</div>
            @endforelse
        </div>
    </div>
</section>

@endsection