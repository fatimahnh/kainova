@extends('layouts.frontend')

@section('title', 'Prestasi - KAINOVA SMKN 2 Karanganyar')

@section('content')
@php
    $utama = $utama ?? null;
    $koleksi = $koleksi ?? collect();
@endphp

<x-page-hero eyebrow="Kreativitas Teruji di Kancah Nasional" title="Prestasi & Penghargaan Siswa"
    desc="Dedikasi tiada henti melestarikan budaya dan memenangkan apresiasi di berbagai kejuaraan kriya tekstil nasional." />

<section class="py-14 bg-gradient-to-b from-orange-50/50 to-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        @if ($utama)
            <div class="rv relative overflow-hidden rounded-[2rem] bg-white border border-orange-100 shadow-xl shadow-orange-100/60 p-5 md:p-7 grid md:grid-cols-12 gap-7 items-center">
                <span class="absolute -top-16 -right-16 w-56 h-56 rounded-full bg-orange-100/70"></span>
                <div class="relative md:col-span-5">
                    <div class="absolute -inset-2 rounded-3xl bg-gradient-to-br from-orange-300 to-amber-200 -rotate-2 opacity-60"></div>
                    <img src="{{ $utama->foto ? asset('storage/' . $utama->foto) : asset('images/placeholder.jpg') }}" alt="{{ $utama->judul }}"
                         class="relative w-full h-64 md:h-80 object-cover rounded-2xl bg-orange-50">
                </div>
                <div class="relative md:col-span-7">
                    <div class="flex flex-wrap items-center gap-3 mb-3">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-orange-500 text-white text-[10px] font-bold uppercase tracking-wider rounded-full shadow">
                            <i class="fa-solid fa-trophy"></i> Prestasi Terbaru
                        </span>
                        @if ($utama->tanggal_diraih)
                            <span class="text-[11px] text-stone-500 font-semibold">Tahun {{ \Carbon\Carbon::parse($utama->tanggal_diraih)->format('Y') }}</span>
                        @endif
                    </div>
                    <h2 class="font-serif text-2xl md:text-3xl font-extrabold leading-snug mb-3">{{ $utama->judul }}</h2>
                    @if ($utama->deskripsi)
                        <p class="text-sm text-stone-600 leading-relaxed mb-5">{{ $utama->deskripsi }}</p>
                    @endif
                    <div class="flex flex-wrap gap-3 text-xs">
                        <span class="px-3 py-2 rounded-xl bg-orange-50 border border-orange-100"><i class="fa-solid fa-user text-orange-500 mr-1.5"></i><b>Peraih:</b> {{ $utama->peraih }}</span>
                        <span class="px-3 py-2 rounded-xl bg-orange-50 border border-orange-100"><i class="fa-solid fa-medal text-orange-500 mr-1.5"></i>Tingkat {{ $utama->tingkat }}</span>
                    </div>
                </div>
            </div>
        @endif

        <div class="rv mt-14 mb-6">
            <h2 class="font-serif text-2xl font-extrabold">Koleksi Penghargaan KAINOVA</h2>
            <div class="w-14 h-1 bg-orange-500 rounded-full mt-2"></div>
        </div>

        <div class="grid md:grid-cols-2 gap-5">
            @forelse ($koleksi as $item)
                <div class="rv group flex gap-4 p-5 rounded-2xl bg-white border border-stone-200/80 shadow-sm hover:shadow-xl hover:shadow-orange-100 hover:-translate-y-1 transition duration-300">
                    <span class="w-14 h-14 shrink-0 rounded-2xl bg-gradient-to-br from-amber-300 to-orange-500 text-white text-xl grid place-items-center shadow group-hover:rotate-6 group-hover:scale-110 transition">
                        <i class="fa-solid fa-award"></i>
                    </span>
                    <div class="min-w-0">
                        <div class="flex items-center gap-3 text-[10px] font-bold">
                            <span class="text-orange-600 uppercase tracking-wider">{{ $item->tingkat }}</span>
                            @if ($item->tanggal_diraih)
                                <span class="text-stone-400">Tahun {{ \Carbon\Carbon::parse($item->tanggal_diraih)->format('Y') }}</span>
                            @endif
                        </div>
                        <h3 class="font-extrabold text-sm leading-snug mt-1">{{ $item->judul }}</h3>
                        <p class="text-[11px] text-stone-500 mt-1">Pemenang: {{ $item->peraih }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-10 text-stone-400 text-xs">
                    {{ $utama ? 'Belum ada koleksi prestasi lainnya.' : 'Belum ada data prestasi yang ditambahkan.' }}
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection