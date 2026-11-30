@extends('layouts.frontend')

@section('title', $artikel->judul . ' - Edukasi KAINOVA')

@section('content')

{{-- progres baca --}}
<div class="fixed top-[72px] inset-x-0 h-1 z-40 bg-transparent"><div id="read-progress" class="h-full w-0 bg-gradient-to-r from-emerald-400 to-orange-500"></div></div>

<div class="relative bg-gradient-to-b from-emerald-50/70 to-white py-10 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6">

        <a href="{{ route('edukasi') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-stone-200 text-stone-700 text-xs font-bold hover:bg-emerald-600 hover:text-white hover:border-emerald-600 transition shadow-sm mb-6">
            <i class="fa-solid fa-arrow-left text-[10px]"></i> Kembali ke Edukasi
        </a>

        <article class="bg-white rounded-3xl border border-stone-200/80 shadow-xl shadow-emerald-100/40 overflow-hidden">
            @if ($artikel->gambar)
                <img src="{{ asset('storage/' . $artikel->gambar) }}" alt="{{ $artikel->judul }}" class="w-full max-h-96 object-cover">
            @else
                <div class="h-32 bg-gradient-to-br from-emerald-200 to-orange-100 grid place-items-center text-emerald-500 text-4xl"><i class="fa-solid fa-leaf"></i></div>
            @endif

            <div class="p-6 sm:p-10">
                <div class="flex flex-wrap items-center gap-2 text-[10px] font-bold mb-4">
                    <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100">{{ $artikel->kategori_label }}</span>
                    <span class="text-stone-400 font-semibold"><i class="fa-regular fa-clock mr-1"></i>{{ $artikel->waktu_baca }} menit baca</span>
                    <span class="text-stone-300">&bull;</span>
                    <span class="text-stone-400 font-semibold">{{ $artikel->created_at?->translatedFormat('d F Y') }}</span>
                </div>

                <h1 class="font-serif text-2xl sm:text-4xl font-extrabold leading-tight mb-4">{{ $artikel->judul }}</h1>

                @if ($artikel->penulis)
                    <p class="text-xs text-stone-400 mb-6 flex items-center gap-2">
                        <span class="w-7 h-7 rounded-full bg-gradient-to-br from-orange-300 to-orange-500 text-white text-[11px] font-bold grid place-items-center">{{ strtoupper(substr($artikel->penulis, 0, 1)) }}</span>
                        Oleh <span class="font-bold text-stone-600">{{ $artikel->penulis }}</span>
                    </p>
                @endif

                <p class="text-sm text-stone-600 italic border-l-4 border-emerald-400 bg-emerald-50/50 rounded-r-xl pl-4 pr-3 py-3 mb-8">{{ $artikel->ringkasan }}</p>

                <div class="article-body text-sm sm:text-[15px] text-stone-700 leading-relaxed">
                    {!! $artikel->isi_html !!}
                </div>

                <div class="mt-10 pt-6 border-t border-stone-100 flex flex-wrap items-center justify-between gap-3">
                    <span class="text-xs font-bold text-stone-500">Bagikan artikel ini</span>
                    <div class="flex gap-2">
                        <a target="_blank" rel="noopener" href="https://wa.me/?text={{ urlencode($artikel->judul . ' - ' . url()->current()) }}"
                           class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold transition"><i class="fa-brands fa-whatsapp mr-1.5"></i>WhatsApp</a>
                        <button type="button" id="copy-link" class="px-4 py-2 rounded-xl border border-stone-200 hover:border-orange-500 hover:text-orange-500 text-xs font-bold transition"><i class="fa-regular fa-copy mr-1.5"></i><span>Salin tautan</span></button>
                    </div>
                </div>
            </div>
        </article>

        @if ($terkait->isNotEmpty())
            <div class="mt-12">
                <h2 class="font-serif text-xl font-extrabold mb-5">Artikel lainnya</h2>
                <div class="grid sm:grid-cols-3 gap-4">
                    @foreach ($terkait as $t)
                        <a href="{{ route('edukasi.show', $t->slug) }}" class="rv group bg-white rounded-2xl border border-stone-200/80 p-5 hover:shadow-xl hover:shadow-emerald-100 hover:-translate-y-1 transition">
                            <span class="text-[10px] font-bold text-emerald-700">{{ $t->kategori_label }}</span>
                            <h3 class="text-xs font-bold leading-snug mt-1.5 line-clamp-3 group-hover:text-emerald-700 transition">{{ $t->judul }}</h3>
                            <span class="inline-block mt-3 text-[11px] font-bold text-orange-500 group-hover:translate-x-1 transition">Baca <i class="fa-solid fa-arrow-right text-[9px]"></i></span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var bar = document.getElementById('read-progress');
    window.addEventListener('scroll', function () {
        var h = document.documentElement;
        var p = h.scrollTop / Math.max(1, h.scrollHeight - h.clientHeight);
        bar.style.width = Math.min(100, Math.max(0, p * 100)) + '%';
    }, { passive: true });

    var btn = document.getElementById('copy-link');
    btn.addEventListener('click', function () {
        var label = btn.querySelector('span');
        function done() { label.textContent = 'Tersalin!'; setTimeout(function () { label.textContent = 'Salin tautan'; }, 1800); }
        if (navigator.clipboard) { navigator.clipboard.writeText(window.location.href).then(done); }
        else { var t = document.createElement('input'); t.value = window.location.href; document.body.appendChild(t); t.select(); document.execCommand('copy'); t.remove(); done(); }
    });
})();
</script>
@endpush