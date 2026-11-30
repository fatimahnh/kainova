@extends('layouts.admin')

@section('content')

<!-- HEADER HALAMAN -->
<div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-kainova-navy via-[#14213d] to-kainova-dark p-6 sm:p-7 mb-6 shadow-lg">
    <div class="absolute -right-12 -top-12 w-56 h-56 rounded-full bg-kainova-amber/10 blur-2xl"></div>
    <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-5">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-white/10 text-[10px] font-semibold text-amber-300 uppercase tracking-wider mb-3">
                <i data-lucide="pencil" class="w-3 h-3"></i> Edit Produk
            </span>
            <h2 class="font-extrabold text-xl sm:text-2xl text-white leading-tight">Edit Produk Karya Tekstil</h2>
            <p class="text-xs sm:text-sm text-gray-300 mt-1.5 max-w-xl">Perbarui informasi karya, nomor WhatsApp pemesanan, dan foto produk.</p>
        </div>
        <a href="{{ route('admin.produk.index') }}" class="py-2.5 px-4 bg-white/10 hover:bg-white/20 border border-white/10 text-white font-bold text-xs rounded-xl transition inline-flex items-center justify-center gap-2 w-full md:w-fit">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali
        </a>
    </div>
</div>

@if ($errors->any())
<div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-xs rounded-r-xl shadow-sm">
    <div class="font-bold mb-1 flex items-center gap-2">
        <i data-lucide="alert-circle" class="w-4 h-4"></i>
        <span>Terdapat kesalahan pada inputan Anda:</span>
    </div>
    <ul class="list-disc list-inside space-y-0.5 ml-2">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('admin.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- KOLOM KIRI: INFORMASI -->
        <div class="lg:col-span-2 space-y-6">

            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-5 sm:p-6 space-y-5">
                <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                    <div class="w-1 h-5 rounded-full bg-gradient-to-b from-kainova-amber to-kainova-orange"></div>
                    <div>
                        <h3 class="font-bold text-sm text-kainova-navy leading-none">Informasi Produk</h3>
                        <p class="text-[11px] text-gray-400 mt-1">Data utama yang tampil di katalog</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="nama" class="block text-xs font-bold text-gray-700 mb-2">Nama Produk <span class="text-red-500">*</span></label>
                        <input type="text" name="nama" id="nama" value="{{ old('nama', $produk->nama) }}" required placeholder="Contoh: Outer Batik Modern Etnik" class="w-full text-xs rounded-xl border border-gray-200 bg-gray-50/50 p-3 outline-none focus:bg-white focus:border-kainova-orange focus:ring-2 focus:ring-amber-100 transition">
                    </div>

                    <div>
                        <label for="kategori_id" class="block text-xs font-bold text-gray-700 mb-2">Kategori Produk <span class="text-red-500">*</span></label>
                        <select name="kategori_id" id="kategori_id" required class="w-full text-xs rounded-xl border border-gray-200 bg-gray-50/50 p-3 outline-none focus:bg-white focus:border-kainova-orange focus:ring-2 focus:ring-amber-100 transition">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->id }}" {{ old('kategori_id', $produk->kategori_id) == $kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="warna" class="block text-xs font-bold text-gray-700 mb-2">Varian Warna / Motif</label>
                    <input type="text" name="warna" id="warna" value="{{ old('warna', $produk->warna) }}" placeholder="Contoh: Merah, Cokelat Terracotta, Indigo" class="w-full text-xs rounded-xl border border-gray-200 bg-gray-50/50 p-3 outline-none focus:bg-white focus:border-kainova-orange focus:ring-2 focus:ring-amber-100 transition">
                </div>

                <div>
                    <label for="deskripsi" class="block text-xs font-bold text-gray-700 mb-2">Deskripsi Produk <span class="text-red-500">*</span></label>
                    <textarea name="deskripsi" id="deskripsi" rows="5" required placeholder="Jelaskan detail bahan, proses pembuatan, atau keunggulan karya tekstil ini..." class="w-full text-xs rounded-xl border border-gray-200 bg-gray-50/50 p-3 outline-none focus:bg-white focus:border-kainova-orange focus:ring-2 focus:ring-amber-100 transition">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: KONTAK & STATUS -->
        <div class="space-y-6">

            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-5 sm:p-6 space-y-4">
                <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                    <div class="w-1 h-5 rounded-full bg-gradient-to-b from-emerald-400 to-emerald-600"></div>
                    <div>
                        <h3 class="font-bold text-sm text-kainova-navy leading-none">Kontak Pemesanan</h3>
                        <p class="text-[11px] text-gray-400 mt-1">Tombol WhatsApp di halaman produk</p>
                    </div>
                </div>

                <div>
                    <label for="nomor_wa" class="block text-xs font-bold text-gray-700 mb-2">Nomor WhatsApp Pemesanan</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center text-emerald-500"><i data-lucide="phone" class="w-4 h-4"></i></span>
                        <input type="text" name="nomor_wa" id="nomor_wa" value="{{ old('nomor_wa', $produk->nomor_wa) }}" placeholder="081234567890" class="w-full text-xs rounded-xl border border-gray-200 bg-gray-50/50 p-3 pl-10 outline-none focus:bg-white focus:border-kainova-orange focus:ring-2 focus:ring-amber-100 transition">
                    </div>
                    <span class="text-[10px] text-gray-400 mt-1.5 block">Nomor ini akan terhubung langsung ke tombol pemesanan di halaman detail produk.</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-5 sm:p-6 space-y-4">
                <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                    <div class="w-1 h-5 rounded-full bg-gradient-to-b from-kainova-amber to-kainova-orange"></div>
                    <div>
                        <h3 class="font-bold text-sm text-kainova-navy leading-none">Status Produk</h3>
                        <p class="text-[11px] text-gray-400 mt-1">Atur prioritas tampil</p>
                    </div>
                </div>

                <label for="is_unggulan" class="flex items-start gap-3 p-4 bg-amber-50/60 border border-amber-200/60 rounded-xl cursor-pointer hover:bg-amber-50 transition">
                    <input type="checkbox" name="is_unggulan" id="is_unggulan" value="1" {{ old('is_unggulan', $produk->is_unggulan) ? 'checked' : '' }} class="mt-0.5 rounded border-gray-300 w-4 h-4 accent-amber-500">
                    <span>
                        <span class="block text-xs font-bold text-gray-800">⭐ Jadikan Produk Unggulan</span>
                        <span class="block text-[11px] text-gray-500 mt-0.5">Akan ditampilkan di urutan teratas.</span>
                    </span>
                </label>
            </div>
        </div>
    </div>

    <!-- ECO / UPCYCLED & PRODUCT STORY (SDG 12) -->
    <div class="bg-white rounded-2xl border border-emerald-200/80 shadow-sm p-5 sm:p-6">
        <div class="flex items-center gap-3 pb-4 mb-5 border-b border-gray-100">
            <span class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center"><i class="fa-solid fa-leaf"></i></span>
            <div>
                <h3 class="text-sm font-extrabold text-gray-900 leading-none">Eco Innovation &amp; Product Story</h3>
                <p class="text-[11px] text-gray-500 mt-1">Untuk produk dari sisa kain / bahan daur ulang (SDG 12).</p>
            </div>
        </div>

        <label for="is_eco" class="flex items-start gap-3 p-4 bg-emerald-50/70 border border-emerald-200/70 rounded-xl cursor-pointer hover:bg-emerald-50 transition mb-5">
            <input type="checkbox" name="is_eco" id="is_eco" value="1" {{ old('is_eco', $produk->is_eco) ? 'checked' : '' }} class="mt-0.5 rounded border-gray-300 w-4 h-4 accent-emerald-600">
            <span>
                <span class="block text-xs font-bold text-gray-800">🌿 Tandai sebagai produk Eco / Upcycled</span>
                <span class="block text-[11px] text-gray-500 mt-0.5">Muncul di menu Eco Innovation &rarr; Eco Product dan mendapat badge Eco.</span>
            </span>
        </label>

        <div id="eco-fields" class="space-y-4 {{ old('is_eco', $produk->is_eco) ? '' : 'hidden' }}">
            <div>
                <label for="bahan_asal" class="block text-xs font-bold text-gray-700 mb-1">Bahan Asal</label>
                <input type="text" name="bahan_asal" id="bahan_asal" value="{{ old('bahan_asal', $produk->bahan_asal) }}" placeholder="Contoh: Sisa kain perca praktik menjahit"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-emerald-500 focus:border-emerald-500 @error('bahan_asal') border-red-500 @enderror">
                @error('bahan_asal')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="cerita_asal_bahan" class="block text-xs font-bold text-gray-700 mb-1">Cerita: Asal Bahan</label>
                <textarea name="cerita_asal_bahan" id="cerita_asal_bahan" rows="3" placeholder="Dari mana bahan ini berasal?"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-emerald-500 focus:border-emerald-500">{{ old('cerita_asal_bahan', $produk->cerita_asal_bahan) }}</textarea>
                @error('cerita_asal_bahan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="cerita_proses" class="block text-xs font-bold text-gray-700 mb-1">Cerita: Proses Pembuatan</label>
                <textarea name="cerita_proses" id="cerita_proses" rows="3" placeholder="Bagaimana bahan diolah menjadi produk?"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-emerald-500 focus:border-emerald-500">{{ old('cerita_proses', $produk->cerita_proses) }}</textarea>
                @error('cerita_proses')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="cerita_manfaat" class="block text-xs font-bold text-gray-700 mb-1">Cerita: Manfaat</label>
                <textarea name="cerita_manfaat" id="cerita_manfaat" rows="3" placeholder="Apa nilai guna dan manfaat produk ini?"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-emerald-500 focus:border-emerald-500">{{ old('cerita_manfaat', $produk->cerita_manfaat) }}</textarea>
                @error('cerita_manfaat')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var cb = document.getElementById('is_eco');
            var box = document.getElementById('eco-fields');
            if (cb && box) cb.addEventListener('change', function () { box.classList.toggle('hidden', !cb.checked); });
        });
    </script>

    <!-- FOTO PRODUK -->
    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-5 sm:p-6">
        <div class="flex items-center gap-3 pb-4 mb-5 border-b border-gray-100">
            <div class="w-1 h-5 rounded-full bg-gradient-to-b from-kainova-amber to-kainova-orange"></div>
            <div>
                <h3 class="font-bold text-sm text-kainova-navy leading-none">Foto Produk (Maksimal 4 Foto)</h3>
                <p class="text-[11px] text-gray-400 mt-1">Klik foto untuk menggantinya. Kosongkan jika tidak ingin mengubah foto.</p>
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            @for($i = 1; $i <= 4; $i++)
                @php $fotoKey = "foto_{$i}"; @endphp
                <div class="rounded-xl border border-gray-200 bg-gray-50/50 p-3">
                    <span class="block text-xs font-bold text-gray-700 mb-2">
                        Foto {{ $i }}{{ $i == 1 ? ' (Utama)' : '' }}
                        @if($i == 1)<span class="text-red-500">*</span>@else<span class="text-gray-400 font-normal">(Opsional)</span>@endif
                    </span>

                    <label for="foto_{{ $i }}" class="block cursor-pointer group">
                        <div class="relative aspect-square rounded-lg overflow-hidden border-2 border-dashed border-gray-300 group-hover:border-kainova-orange bg-white flex items-center justify-center transition">
                            <img id="prev-{{ $i }}"
                                 src="{{ $produk->$fotoKey ? asset('storage/' . $produk->$fotoKey) : '' }}"
                                 alt="Foto {{ $i }}"
                                 class="{{ $produk->$fotoKey ? '' : 'hidden' }} absolute inset-0 w-full h-full object-cover">
                            <div id="ph-{{ $i }}" class="{{ $produk->$fotoKey ? 'hidden' : '' }} text-center text-gray-300 group-hover:text-kainova-orange transition px-2">
                                <i data-lucide="image-plus" class="w-7 h-7 mx-auto mb-1"></i>
                                <span class="block text-[10px] font-semibold">Kosong - klik untuk pilih</span>
                            </div>
                            @if($produk->$fotoKey)
                            <span class="absolute bottom-1.5 right-1.5 px-2 py-0.5 rounded-md bg-black/60 text-white text-[9px] font-semibold opacity-0 group-hover:opacity-100 transition">Ganti foto</span>
                            @endif
                        </div>
                    </label>

                    <input type="file" name="foto_{{ $i }}" id="foto_{{ $i }}" data-photo="{{ $i }}" accept="image/*" class="sr-only">
                    <p id="name-{{ $i }}" class="text-[10px] text-gray-400 mt-2 truncate text-center">{{ $produk->$fotoKey ? 'Foto saat ini terpasang' : 'Belum ada file' }}</p>
                </div>
            @endfor
        </div>
    </div>

    <!-- TOMBOL -->
    <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">
        <a href="{{ route('admin.produk.index') }}" class="py-2.5 px-5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition text-center">
            Batal
        </a>
        <button type="submit" class="py-2.5 px-6 bg-gradient-to-r from-kainova-amber to-kainova-orange text-black font-bold text-xs rounded-xl shadow-md hover:opacity-95 transition inline-flex items-center justify-center gap-2">
            <i data-lucide="save" class="w-4 h-4"></i>
            Perbarui Produk
        </button>
    </div>
</form>

<script>
// Pratinjau foto pengganti sebelum disimpan (hanya tampilan)
document.querySelectorAll('input[data-photo]').forEach(function (input) {
    input.addEventListener('change', function () {
        const n = input.dataset.photo;
        const img = document.getElementById('prev-' + n);
        const ph = document.getElementById('ph-' + n);
        const name = document.getElementById('name-' + n);
        const file = input.files && input.files[0];
        if (!file) { return; }
        img.src = URL.createObjectURL(file);
        img.classList.remove('hidden');
        ph.classList.add('hidden');
        name.textContent = 'Baru: ' + file.name;
    });
});
</script>
@endsection