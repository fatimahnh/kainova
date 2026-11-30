@props(['a'])
<a href="{{ route('edukasi.show', $a->slug) }}" class="rv group flex flex-col bg-white rounded-3xl border border-stone-200/80 overflow-hidden shadow-sm hover:shadow-2xl hover:shadow-emerald-100 hover:-translate-y-1.5 transition duration-300">
    <div class="aspect-[16/9] bg-gradient-to-br from-emerald-100 to-amber-50 overflow-hidden grid place-items-center">
        @if ($a->gambar)
            <img src="{{ asset('storage/' . $a->gambar) }}" alt="{{ $a->judul }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
        @else
            <i class="fa-solid fa-book-open text-4xl text-emerald-300 group-hover:scale-125 transition"></i>
        @endif
    </div>
    <div class="p-5 flex flex-col flex-1">
        <div class="flex items-center gap-2 text-[10px] font-bold mb-3">
            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100">{{ $a->kategori_label }}</span>
            <span class="text-stone-400 font-semibold"><i class="fa-regular fa-clock mr-1"></i>{{ $a->waktu_baca }} menit baca</span>
        </div>
        <h3 class="font-extrabold text-stone-900 text-sm leading-snug mb-2 group-hover:text-emerald-700 transition">{{ $a->judul }}</h3>
        <p class="text-xs text-stone-500 leading-relaxed line-clamp-3 mb-4">{{ $a->ringkasan }}</p>
        <div class="mt-auto flex items-center justify-between text-[11px]">
            <span class="text-stone-400 font-semibold">{{ $a->created_at?->translatedFormat('d M Y') }}</span>
            <span class="font-bold text-emerald-700 group-hover:translate-x-1 transition">Baca <i class="fa-solid fa-arrow-right text-[10px]"></i></span>
        </div>
    </div>
</a>