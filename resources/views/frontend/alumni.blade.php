@extends('layouts.frontend')

@section('title', 'Alumni - KAINOVA SMKN 2 Karanganyar')

@section('content')
@php $alumni = $alumni ?? collect(); @endphp

<x-page-hero eyebrow="Ikatan Alumni Kainova" title="Kisah Sukses Alumni KAINOVA"
    desc="Inspirasi, dedikasi, dan kontribusi nyata lulusan Teknik Pembuatan Kain dalam mewarnai industri tekstil tradisional dan modern tanah air." />

<section class="py-16 bg-gradient-to-b from-orange-50/60 to-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rv mb-8">
            <h2 class="font-serif text-2xl sm:text-3xl font-extrabold">Profil Alumni Berprestasi</h2>
            <p class="text-sm text-stone-500 mt-2">Cerita dan pengalaman alumni KAINOVA yang menjadi inspirasi bagi generasi berikutnya.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($alumni as $item)
                <figure class="rv group relative flex flex-col p-6 rounded-3xl bg-white border border-orange-100 shadow-sm hover:shadow-xl hover:shadow-orange-100 hover:-translate-y-1.5 transition duration-300">
                    <span class="absolute top-2 right-5 font-serif text-7xl text-orange-200 leading-none select-none group-hover:text-orange-300 transition">&rdquo;</span>

                    @if ($item->testimoni)
                        <blockquote class="relative text-sm text-stone-600 leading-relaxed italic mb-6">{{ $item->testimoni }}</blockquote>
                    @endif

                    <figcaption class="mt-auto pt-4 border-t border-orange-50 flex items-center gap-3">
                        @if ($item->foto)
                            <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}" loading="lazy" class="w-12 h-12 rounded-full object-cover ring-2 ring-orange-200 group-hover:scale-110 transition shrink-0">
                        @else
                            <span class="w-12 h-12 rounded-full bg-gradient-to-br from-orange-300 to-orange-500 text-white font-bold grid place-items-center shrink-0">{{ strtoupper(substr($item->nama ?? 'A', 0, 1)) }}</span>
                        @endif
                        <span class="min-w-0">
                            <b class="block text-sm text-stone-900">{{ $item->nama }}</b>
                            <span class="block text-[11px] text-stone-500 leading-snug">{{ $item->pekerjaan_saat_ini }}</span>
                            <span class="inline-block mt-1 px-2 py-0.5 rounded-full bg-orange-50 text-orange-600 text-[10px] font-bold">Angkatan {{ $item->tahun_lulus }}</span>
                        </span>
                    </figcaption>
                </figure>
            @empty
                <div class="col-span-full text-center py-12 text-stone-400 text-xs">Belum ada data alumni yang ditambahkan.</div>
            @endforelse
        </div>
    </div>
</section>
@endsection