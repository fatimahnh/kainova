
@props(['item', 'eco' => false])

@php
    $gambar = $item->foto_1 ?? ($item->foto_utama ?? null);
    $href = !empty($item->slug)
        ? route('produk.detail', $item->slug)
        : '#';
@endphp

<a href="{{ $href }}"
    class="rv group flex flex-col bg-white rounded-3xl border border-stone-200/80 overflow-hidden shadow-sm hover:shadow-2xl hover:shadow-orange-100 hover:-translate-y-1.5 transition duration-300">

    <div class="relative aspect-[4/3] bg-gradient-to-br from-orange-100 to-amber-50 overflow-hidden">

        @if ($gambar)
            <img src="{{ asset('storage/' . $gambar) }}"
                alt="{{ $item->nama }}"
                loading="lazy"
                class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
        @else
            <div class="w-full h-full grid place-items-center text-orange-300 text-5xl">
                <i class="fa-solid fa-shirt"></i>
            </div>
        @endif

        {{-- Label Eco --}}
        @if ($eco)
            <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-600 text-white text-[10px] font-extrabold rounded-full shadow-lg">
                <i class="fa-solid fa-leaf"></i> Eco
            </span>
        @endif

        <span class="absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-black/30 to-transparent opacity-0 group-hover:opacity-100 transition"></span>
    </div>

    <div class="p-5 flex flex-col flex-1">

        <span class="text-[10px] font-bold tracking-widest text-orange-600 uppercase">
            {{ $item->kategori->nama ?? 'Karya Tekstil' }}
        </span>

        <h3 class="font-extrabold text-stone-900 leading-snug mt-1 line-clamp-2 group-hover:text-orange-600 transition">
            {{ $item->nama }}
        </h3>

        @if ($eco && !empty($item->bahan_asal))
            <p class="mt-3 text-[11px] text-emerald-700 bg-emerald-50 border border-emerald-100 rounded-xl px-3 py-1.5">
                <span class="font-bold">Bahan:</span>
                {{ $item->bahan_asal }}
            </p>
        @endif

        @if (!empty($item->deskripsi))
            <p class="text-xs text-stone-500 leading-relaxed line-clamp-2 mt-3">
                {{ $item->deskripsi }}
            </p>
        @endif

        <div class="mt-auto pt-4 flex items-center justify-between">

            <span class="text-xs font-bold {{ $eco ? 'text-emerald-700' : 'text-stone-400' }}">
                {{ !empty($item->punya_cerita)
                    ? 'Baca cerita produk'
                    : ($eco ? 'Lihat detail' : 'Produk Terbaru') }}
            </span>

            <span class="w-8 h-8 rounded-full bg-orange-50 text-orange-500 grid place-items-center group-hover:bg-orange-500 group-hover:text-white transition">
                <i class="fa-solid fa-arrow-right text-[11px] -rotate-45 group-hover:rotate-0 transition"></i>
            </span>

        </div>
    </div>
</a>
