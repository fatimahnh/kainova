@extends('layouts.frontend')

@section('title', $produk->nama . ' - Detail Karya')

@section('content')
<div class="bg-gray-50/50 py-10 min-h-screen">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Top Navigation Bar (Tombol Kembali & Breadcrumb) -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <!-- Tombol Kembali -->
            <a href="{{ route('produk') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-gray-200 text-gray-700 text-xs font-bold hover:bg-amber-500 hover:text-white hover:border-amber-500 transition duration-200 shadow-sm">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali ke Katalog</span>
            </a>

            <!-- Breadcrumb -->
            <nav class="flex items-center gap-2 text-xs text-gray-500">
                <a href="{{ route('produk') }}" class="hover:text-amber-600 font-medium">Katalog Karya</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                <span class="text-gray-400">{{ $produk->kategori->nama ?? 'Detail' }}</span>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                <span class="text-gray-900 font-semibold truncate max-w-[150px] sm:max-w-xs">{{ $produk->nama }}</span>
            </nav>
        </div>

        <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden p-6 lg:p-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
                
                <!-- KIRI: Gallery 4 Foto (Col 7) -->
                <div class="lg:col-span-7">
                    <!-- Foto Utama / Display -->
                    <div class="aspect-square rounded-2xl overflow-hidden bg-gray-100 border border-gray-200 mb-4 shadow-sm">
                        <img id="mainImage" src="{{ asset('storage/' . ($produk->foto_1 ?? $produk->foto_utama)) }}" alt="{{ $produk->nama }}" class="w-full h-full object-cover transition duration-300">
                    </div>

                    <!-- Thumbnails / Opsi 4 Foto -->
                    <div class="grid grid-cols-4 gap-3">
                        @for($i = 1; $i <= 4; $i++)
                            @php $fotoKey = "foto_{$i}"; @endphp
                            @if(!empty($produk->$fotoKey))
                            <button onclick="changeMainImage('{{ asset('storage/' . $produk->$fotoKey) }}', this)" 
                                    class="thumb-btn aspect-square rounded-xl overflow-hidden border-2 transition relative {{ $i == 1 ? 'border-amber-500 opacity-100' : 'border-transparent opacity-60 hover:opacity-100' }}">
                                <img src="{{ asset('storage/' . $produk->$fotoKey) }}" alt="Foto {{ $i }}" class="w-full h-full object-cover">
                            </button>
                            @endif
                        @endfor
                    </div>
                </div>

                <!-- KANAN: Informasi & Pemesanan (Col 5) -->
                <div class="lg:col-span-5 flex flex-col justify-between">
                    <div>
                        <!-- Header Detail -->
                        <div class="flex items-center gap-2 mb-3">
                            <span class="px-3 py-1 bg-amber-50 text-amber-600 font-bold rounded-lg border border-amber-200/60 text-xs">
                                {{ $produk->kategori->nama ?? 'Karya Tekstil' }}
                            </span>
                            @if($produk->is_eco)
                            <span class="px-2.5 py-1 bg-emerald-600 text-white font-extrabold rounded-lg text-[10px] inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-leaf"></i> Eco / Upcycled
                            </span>
                            @endif
                            @if($produk->is_unggulan)
                            <span class="px-2.5 py-1 bg-amber-400 text-black font-extrabold rounded-lg text-[10px]">
                                ⭐ Unggulan
                            </span>
                            @endif
                        </div>

                        <h1 class="text-2xl lg:text-3xl font-extrabold text-gray-900 tracking-tight mb-4">
                            {{ $produk->nama }}
                        </h1>

                        <!-- Informasi Warna -->
                        @if($produk->warna)
                        <div class="mb-6 p-3.5 bg-gray-50 rounded-2xl border border-gray-100 flex items-center justify-between">
                            <span class="text-xs font-semibold text-gray-500">Pilihan Warna / Motif:</span>
                            <span class="text-xs font-bold text-gray-800 bg-white px-3 py-1 rounded-xl shadow-xs border border-gray-200">
                                {{ $produk->warna }}
                            </span>
                        </div>
                        @endif

                        @if($produk->is_eco && $produk->bahan_asal)
                        <div class="mb-6 p-3.5 bg-emerald-50 rounded-2xl border border-emerald-100 flex items-center justify-between gap-3">
                            <span class="text-xs font-semibold text-emerald-700 shrink-0">Bahan Asal:</span>
                            <span class="text-xs font-bold text-emerald-900 text-right">{{ $produk->bahan_asal }}</span>
                        </div>
                        @endif

                        <!-- Deskripsi Produk -->
                        <div class="mb-8">
                            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Deskripsi Karya</h3>
                            <div class="text-xs text-gray-600 leading-relaxed space-y-2 whitespace-pre-line">
                                {{ $produk->deskripsi }}
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Pesan WhatsApp -->
                    <div class="pt-6 border-t border-gray-100">
                        @php
                            $rawWa = $produk->no_wa ?? $produk->nomor_wa ?? $produk->no_hp ?? '6281234567890';
                            $cleanWa = preg_replace('/[^0-9]/', '', $rawWa);
                            if (str_starts_with($cleanWa, '0')) {
                                $cleanWa = '62' . substr($cleanWa, 1);
                            }
                            $waMessage = rawurlencode("Halo, saya tertarik dan ingin memesan produk karya tekstil: *{$produk->nama}* (Slug: {$produk->slug}). Mohon info selengkapnya.");
                        @endphp

                        <a href="https://wa.me/{{ $cleanWa }}?text={{ $waMessage }}" 
                           target="_blank" 
                           class="w-full py-3.5 px-6 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-2xl shadow-lg shadow-emerald-600/20 transition duration-200 flex items-center justify-center gap-2">
                            <i data-lucide="message-circle" class="w-5 h-5"></i>
                            <span>Pesan via WhatsApp</span>
                        </a>
                        <p class="text-[11px] text-gray-400 text-center mt-2.5">
                            Hubungi langsung kreator/pengelola produk untuk konsultasi & pemesanan.
                        </p>
                    </div>

                </div>

            </div>
        </div>

        @if($produk->is_eco && $produk->punya_cerita)
        <!-- PRODUCT STORY -->
        <div class="mt-8 bg-white rounded-3xl border border-emerald-200/70 shadow-sm overflow-hidden">
            <div class="bg-emerald-900 text-white px-6 lg:px-8 py-5">
                <span class="inline-flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-widest text-emerald-300">
                    <i class="fa-solid fa-leaf"></i> Product Story &bull; SDG 12
                </span>
                <h2 class="text-lg font-extrabold mt-1">Cerita di balik {{ $produk->nama }}</h2>
            </div>

            <div class="p-6 lg:p-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                @php
                    $tahapan = [
                        ['icon' => 'fa-box-open',  'judul' => 'Asal Bahan', 'isi' => $produk->cerita_asal_bahan],
                        ['icon' => 'fa-scissors',  'judul' => 'Proses',     'isi' => $produk->cerita_proses],
                        ['icon' => 'fa-hand-holding-heart', 'judul' => 'Manfaat', 'isi' => $produk->cerita_manfaat],
                    ];
                @endphp

                @foreach($tahapan as $i => $t)
                    @if(filled($t['isi']))
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm">
                                <i class="fa-solid {{ $t['icon'] }}"></i>
                            </span>
                            <div>
                                <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wide">Langkah {{ $i + 1 }}</span>
                                <h3 class="text-sm font-extrabold text-gray-900 leading-none">{{ $t['judul'] }}</h3>
                            </div>
                        </div>
                        <p class="text-xs text-gray-600 leading-relaxed whitespace-pre-line">{{ $t['isi'] }}</p>
                    </div>
                    @endif
                @endforeach
            </div>

            <div class="px-6 lg:px-8 pb-6">
                <a href="{{ route('produk') }}" class="text-xs font-bold text-emerald-700 hover:underline">
                    Lihat produk Eco lainnya &rarr;
                </a>
            </div>
        </div>
        @endif

    </div>
</div>

<script>
    function changeMainImage(src, element) {
        document.getElementById('mainImage').src = src;
        
        // Reset border semua thumbnail
        document.querySelectorAll('.thumb-btn').forEach(btn => {
            btn.classList.remove('border-amber-500', 'opacity-100');
            btn.classList.add('border-transparent', 'opacity-60');
        });

        // Set border aktif pada thumbnail terpilih
        element.classList.remove('border-transparent', 'opacity-60');
        element.classList.add('border-amber-500', 'opacity-100');
    }
</script>
@endsection