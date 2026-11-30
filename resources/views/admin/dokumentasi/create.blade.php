@extends('layouts.admin')

@section('title', 'Tambah Dokumentasi')

@section('content')
<div class="p-6 max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Tambah Dokumentasi Baru</h1>
        <a href="{{ route('admin.dokumentasi.index') }}" class="text-sm text-gray-600 hover:underline">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form action="{{ route('admin.dokumentasi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Judul -->
            <div>
                <label for="judul" class="block text-sm font-semibold text-gray-700 mb-1">Judul Dokumentasi <span class="text-red-500">*</span></label>
                <input type="text" name="judul" id="judul" value="{{ old('judul') }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-amber-500 focus:border-amber-500 @error('judul') border-red-500 @enderror">
                @error('judul')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Foto -->
            <div>
                <label for="foto" class="block text-sm font-semibold text-gray-700 mb-1">Upload Foto <span class="text-red-500">*</span></label>
                <input type="file" name="foto" id="foto" accept="image/*" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-amber-500 focus:border-amber-500 @error('foto') border-red-500 @enderror">
                <p class="text-xs text-gray-400 mt-1">Format: JPG, JPEG, PNG, WEBP (Maksimal 2MB)</p>
                @error('foto')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            
            <!-- Produk terkait (hanya galeri inovasi) -->
            

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    var j = document.getElementById('jenis'), w = document.getElementById('produk-wrap');
                    if (j && w) j.addEventListener('change', function () { w.classList.toggle('hidden', j.value !== 'inovasi'); });
                });
            </script>

            <!-- Keterangan -->
            <div>
                <label for="keterangan" class="block text-sm font-semibold text-gray-700 mb-1">Keterangan / Deskripsi (Opsional)</label>
                <textarea name="keterangan" id="keterangan" rows="4" 
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-amber-500 focus:border-amber-500 @error('keterangan') border-red-500 @enderror">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol Submit -->
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.dokumentasi.index') }}" class="px-5 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-bold rounded-lg transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-bold rounded-lg transition">
                    Simpan Dokumentasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection