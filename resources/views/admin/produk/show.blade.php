@extends('layouts.admin')

@section('content')

<!-- HEADER HALAMAN -->
<div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-kainova-navy via-[#14213d] to-kainova-dark p-6 sm:p-7 mb-6 shadow-lg">
    <div class="absolute -right-12 -top-12 w-56 h-56 rounded-full bg-kainova-amber/10 blur-2xl"></div>
    <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-5">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-white/10 text-[10px] font-semibold text-amber-300 uppercase tracking-wider mb-3">
                <i data-lucide="eye" class="w-3 h-3"></i> Detail Produk
            </span>
            <h2 class="font-extrabold text-xl sm:text-2xl text-white leading-tight">Detail Produk Karya Tekstil</h2>
            <p class="text-xs sm:text-sm text-gray-300 mt-1.5 max-w-xl">Informasi lengkap tentang karya tekstil dan opsi kontak pemesanan.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.produk.index') }}" class="flex-1 md:flex-none py-2.5 px-4 bg-white/10 hover:bg-white/20 border border-white/10 text-white font-bold text-xs rounded-xl transition inline-flex items-center justify-center gap-2">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Kembali
            </a>
            <a href="{{ route('admin.produk.edit', $produk->id) }}" class="flex-1 md:flex-none py-2.5 px-4 bg-gradient-to-r from-kainova-amber to-kainova-orange text-black font-bold text-xs rounded-xl shadow-md hover:opacity-95 transition inline-flex items-center justify-center gap-2">
                <i data-lucide="pencil" class="w-4 h-4"></i>
                Edit Produk
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

    <!-- KOLOM KIRI: GALERI -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-4 sm:p-5 lg:sticky lg:top-24">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-1 h-5 rounded-full bg-gradient-to-b from-kainova-amber to-kainova-orange"></div>
                <h3 class="font-bold text-sm text-kainova-navy">Galeri Foto</h3>
            </div>

            <!-- Foto besar -->
            <div class="aspect-square rounded-xl overflow-hidden bg-gray-50 border border-gray-200 flex items-center justify-center">
                @if($produk->foto_1)
                    <img id="main-photo" src="{{ asset('storage/' . $produk->foto_1) }}" alt="{{ $produk->nama }}" class="w-full h-full object-cover">
                @else
                    <div class="text-center text-gray-300">
                        <i data-lucide="image-off" class="w-10 h-10 mx-auto mb-2"></i>
                        <span class="text-xs">Tidak ada foto utama</span>
                    </div>
                @endif
            </div>

            <!-- Thumbnail -->
            <h4 class="font-bold text-[11px] text-gray-500 mt-4 mb-2">Semua Foto (Maks 4) - klik untuk memperbesar</h4>
            <div class="grid grid-cols-4 gap-2">
                @for($i = 1; $i <= 4; $i++)
                    @php $fotoKey = "foto_{$i}"; @endphp
                    @if($produk->$fotoKey)
                        <button type="button" data-thumb="{{ asset('storage/' . $produk->$fotoKey) }}"
                                class="aspect-square rounded-lg overflow-hidden border-2 {{ $i == 1 ? 'border-kainova-orange' : 'border-gray-200' }} hover:border-kainova-orange transition">
                            <img src="{{ asset('storage/' . $produk->$fotoKey) }}" alt="Foto {{ $i }}" class="w-full h-full object-cover" title="Foto {{ $i }}">
                        </button>
                    @else
                        <div class="aspect-square rounded-lg border border-dashed border-gray-200 bg-gray-50 flex items-center justify-center">
                            <span class="text-[10px] text-gray-300 font-bold">F{{ $i }}</span>
                        </div>
                    @endif
                @endfor
            </div>
        </div>
    </div>

    <!-- KOLOM KANAN: INFORMASI -->
    <div class="lg:col-span-3 space-y-6">
        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-5 sm:p-6 space-y-6">

            <!-- Judul & Status -->
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 pb-5 border-b border-gray-100">
                <div class="min-w-0">
                    <span class="inline-block px-2.5 py-1 bg-amber-50 text-kainova-orange font-semibold rounded-lg border border-amber-200/60 text-[11px]">
                        {{ $produk->kategori->nama ?? 'Tanpa Kategori' }}
                    </span>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-kainova-navy mt-2.5 break-words">{{ $produk->nama }}</h1>
                    <p class="text-[11px] text-gray-400 mt-1 break-all">Slug: {{ $produk->slug }}</p>
                </div>
                <div class="shrink-0">
                    @if($produk->is_unggulan)
                        <span class="px-3 py-1.5 bg-amber-100 text-amber-800 font-bold rounded-xl text-xs inline-flex items-center gap-1.5 border border-amber-200">
                            ⭐ Produk Unggulan
                        </span>
                    @else
                        <span class="px-3 py-1.5 bg-gray-100 text-gray-500 font-medium rounded-xl text-xs inline-flex">
                            Produk Biasa
                        </span>
                    @endif
                </div>
            </div>

            <!-- Info ringkas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-4 bg-gray-50/70 rounded-xl border border-gray-100">
                    <div class="flex items-center gap-2 mb-1.5 text-gray-400">
                        <i data-lucide="palette" class="w-4 h-4"></i>
                        <span class="text-[11px] font-semibold uppercase tracking-wider">Varian Warna / Motif</span>
                    </div>
                    <p class="text-sm font-bold text-gray-800 break-words">{{ $produk->warna ?? '-' }}</p>
                </div>

                <div class="p-4 bg-emerald-50/60 rounded-xl border border-emerald-100">
                    <div class="flex items-center gap-2 mb-1.5 text-emerald-600">
                        <i data-lucide="message-circle" class="w-4 h-4"></i>
                        <span class="text-[11px] font-semibold uppercase tracking-wider">Kontak Pemesanan (WA)</span>
                    </div>
                    @if($produk->nomor_wa)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $produk->nomor_wa) }}" target="_blank" class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:underline break-all">
                            <i data-lucide="phone" class="w-4 h-4"></i>
                            {{ $produk->nomor_wa }}
                        </a>
                    @else
                        <p class="text-sm text-gray-400">-</p>
                    @endif
                </div>
            </div>

            <!-- Deskripsi -->
            <div>
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-1 h-5 rounded-full bg-gradient-to-b from-kainova-amber to-kainova-orange"></div>
                    <h3 class="text-sm font-bold text-kainova-navy">Deskripsi Karya</h3>
                </div>
                <div class="p-4 sm:p-5 bg-gray-50/50 rounded-xl border border-gray-100 text-xs sm:text-sm text-gray-600 leading-relaxed whitespace-pre-line break-words">{{ $produk->deskripsi }}</div>
            </div>

            <!-- Waktu -->
            <div class="pt-5 border-t border-gray-100 grid grid-cols-1 sm:grid-cols-2 gap-4 text-[11px] text-gray-400">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="calendar-plus" class="w-4 h-4 text-gray-300"></i>
                    <div>
                        <span class="block font-medium">Ditambahkan Pada:</span>
                        <span class="font-semibold text-gray-600">{{ $produk->created_at ? $produk->created_at->format('d M Y, H:i') : '-' }}</span>
                    </div>
                </div>
                <div class="flex items-center gap-2.5">
                    <i data-lucide="calendar-check" class="w-4 h-4 text-gray-300"></i>
                    <div>
                        <span class="block font-medium">Terakhir Diperbarui:</span>
                        <span class="font-semibold text-gray-600">{{ $produk->updated_at ? $produk->updated_at->format('d M Y, H:i') : '-' }}</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

<script>
// Klik thumbnail untuk mengganti foto besar (hanya tampilan)
(function () {
    const main = document.getElementById('main-photo');
    if (!main) return;
    document.querySelectorAll('[data-thumb]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            main.src = btn.dataset.thumb;
            document.querySelectorAll('[data-thumb]').forEach(b => {
                b.classList.remove('border-kainova-orange'); b.classList.add('border-gray-200');
            });
            btn.classList.remove('border-gray-200'); btn.classList.add('border-kainova-orange');
        });
    });
})();
</script>
@endsection