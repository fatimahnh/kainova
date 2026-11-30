@extends('layouts.frontend')

@section('title', 'KAINOVA - Dokumentasi')

@section('content')

<x-page-hero eyebrow="Galeri & Dokumentasi" title="Dokumentasi Kegiatan KAINOVA"
    desc="Mengabadikan momentum pembelajaran siswa, kejuaraan nasional, proses kriya batik tulis tradisional, hingga peragaan busana karya mandiri vokasi." />

<section class="py-14 bg-gradient-to-b from-orange-50/50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            @forelse ($dokumentasi as $item)
                @php $src = $item->foto ? asset('storage/' . $item->foto) : null; @endphp
                <article class="rv group bg-white rounded-3xl border border-stone-200/80 p-3 shadow-sm hover:shadow-2xl hover:shadow-orange-100 hover:-translate-y-1.5 transition duration-300">
                    <button type="button" @if ($src) data-doc data-src="{{ $src }}" data-judul="{{ $item->judul }}" data-ket="{{ $item->keterangan }}" @endif
                            class="relative block w-full h-60 rounded-2xl overflow-hidden bg-gradient-to-br from-orange-100 to-amber-50 {{ $src ? 'cursor-zoom-in' : 'cursor-default' }}">
                        @if ($src)
                            <img src="{{ $src }}" alt="{{ $item->judul }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                            <span class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition grid place-items-center">
                                <i class="fa-solid fa-magnifying-glass-plus text-white text-2xl opacity-0 group-hover:opacity-100 scale-75 group-hover:scale-100 transition"></i>
                            </span>
                        @else
                            <span class="w-full h-full grid place-items-center text-orange-300 text-4xl"><i class="fa-regular fa-image"></i></span>
                        @endif
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/90 backdrop-blur text-[10px] font-extrabold text-stone-600 shadow">
                            <i class="fa-regular fa-calendar mr-1 text-orange-500"></i>{{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d M Y') }}
                        </span>
                    </button>
                    <div class="px-3 pt-4 pb-3">
                        <h3 class="font-extrabold text-stone-900 leading-snug group-hover:text-orange-600 transition">{{ $item->judul }}</h3>
                        @if ($item->keterangan)
                            <p class="text-xs text-stone-500 mt-1.5 line-clamp-2 leading-relaxed">{{ $item->keterangan }}</p>
                        @endif
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-16 text-stone-400 font-medium text-xs">Belum ada dokumentasi yang diunggah.</div>
            @endforelse
        </div>

        @if ($dokumentasi->hasPages())
            <div class="mt-8">{{ $dokumentasi->links() }}</div>
        @endif
    </div>
</section>

{{-- Lightbox --}}
<div id="lightbox" class="hidden fixed inset-0 z-[100] bg-stone-900/90 backdrop-blur-sm p-4 sm:p-8 items-center justify-center">
    <button type="button" id="lb-close" aria-label="Tutup" class="absolute top-4 right-4 w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white grid place-items-center"><i class="fa-solid fa-xmark"></i></button>
    <figure class="max-w-4xl w-full text-center">
        <img id="lb-img" src="" alt="" class="max-h-[75vh] mx-auto rounded-2xl shadow-2xl object-contain">
        <figcaption class="mt-4 text-white">
            <b id="lb-judul" class="block text-lg"></b>
            <span id="lb-ket" class="block text-sm text-stone-300 mt-1"></span>
        </figcaption>
    </figure>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var lb = document.getElementById('lightbox'), img = document.getElementById('lb-img');
    function close() { lb.classList.add('hidden'); lb.classList.remove('flex'); document.body.style.overflow = ''; }
    document.querySelectorAll('[data-doc]').forEach(function (b) {
        b.addEventListener('click', function () {
            img.src = b.dataset.src; img.alt = b.dataset.judul;
            document.getElementById('lb-judul').textContent = b.dataset.judul;
            document.getElementById('lb-ket').textContent = b.dataset.ket || '';
            lb.classList.remove('hidden'); lb.classList.add('flex'); document.body.style.overflow = 'hidden';
        });
    });
    document.getElementById('lb-close').addEventListener('click', close);
    lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
})();
</script>
@endpush