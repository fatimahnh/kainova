@extends('layouts.frontend')

@section('title', 'KAINOVA - Edukasi Tekstil Berkelanjutan')

@section('content')

<x-page-hero tone="emerald" eyebrow="Eco Innovation • SDG 12" title="Edukasi Tekstil Berkelanjutan"
    desc="Artikel dan tutorial tentang pemanfaatan kain perca, teknik pengolahan bahan tekstil, dan produksi yang lebih bertanggung jawab.">
    <form method="GET" action="{{ route('edukasi') }}" class="mt-7 flex max-w-md gap-2">
        @if ($kategori)<input type="hidden" name="kategori" value="{{ $kategori }}">@endif
        <div class="relative flex-1">
            <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-stone-400 text-xs"></i>
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari artikel..."
                   class="w-full rounded-xl border border-emerald-200 bg-white pl-10 pr-4 py-3 text-xs text-stone-800 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-400">
        </div>
        <button type="submit" class="px-6 py-3 bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold rounded-xl shadow-lg shadow-orange-200 transition">Cari</button>
    </form>
</x-page-hero>

<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Filter kategori --}}
        <div class="flex flex-wrap gap-2 mb-10">
            <a href="{{ route('edukasi', array_filter(['q' => $q])) }}"
               class="px-5 py-2 rounded-full text-xs font-bold border transition {{ !$kategori ? 'bg-emerald-600 text-white border-emerald-600 shadow-lg shadow-emerald-100' : 'bg-white text-stone-600 border-stone-200 hover:border-emerald-400 hover:text-emerald-700' }}">
                Semua
            </a>
            @foreach ($kategoriList as $key => $label)
                <a href="{{ route('edukasi', array_filter(['kategori' => $key, 'q' => $q])) }}"
                   class="px-5 py-2 rounded-full text-xs font-bold border transition {{ $kategori === $key ? 'bg-emerald-600 text-white border-emerald-600 shadow-lg shadow-emerald-100' : 'bg-white text-stone-600 border-stone-200 hover:border-emerald-400 hover:text-emerald-700' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            @forelse ($artikels as $a)
                <x-artikel-card :a="$a" />
            @empty
                <div class="col-span-full text-center py-16">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-emerald-50 text-emerald-300 grid place-items-center text-2xl"><i class="fa-solid fa-book-open"></i></div>
                    <p class="text-stone-400 font-medium text-xs">Belum ada artikel yang cocok.</p>
                </div>
            @endforelse
        </div>

        @if ($artikels->hasPages())
            <div>{{ $artikels->links() }}</div>
        @endif
    </div>
</section>
@endsection