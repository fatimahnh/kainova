@extends('layouts.admin')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="font-bold text-xl text-kainova-navy">Tambah Fasilitas</h2>
        <p class="text-xs text-gray-500">Fasilitas ini akan tampil di halaman Profil jurusan</p>
    </div>
    <a href="{{ route('admin.fasilitas.index') }}" class="px-3.5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition flex items-center gap-1.5">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        Kembali
    </a>
</div>

<div class="bg-white p-6 md:p-8 rounded-2xl border border-gray-200/80 shadow-sm max-w-4xl">
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-600 text-xs rounded-xl">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.fasilitas.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Fasilitas <span class="text-red-500">*</span></label>
            <input type="text" name="nama" required value="{{ old('nama') }}" placeholder="Contoh: Laboratorium Batik" class="w-full text-xs p-3 border border-gray-300 rounded-xl outline-none focus:border-kainova-orange">
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">Deskripsi <span class="text-red-500">*</span></label>
            <textarea name="deskripsi" rows="4" required placeholder="Jelaskan fasilitas ini secara singkat..." class="w-full text-xs p-3 border border-gray-300 rounded-xl outline-none focus:border-kainova-orange">{{ old('deskripsi') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">Foto Fasilitas <span class="text-red-500">*</span></label>
            <input type="file" name="foto" required accept="image/*" class="w-full text-xs p-2.5 border border-gray-300 rounded-xl outline-none bg-gray-50 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-kainova-navy file:text-white hover:file:opacity-90">
            <p class="text-[10px] text-gray-400 mt-1">Format: JPG, PNG, WEBP (Maksimal 2MB)</p>
        </div>

        <div class="pt-4 flex justify-end gap-3 border-t border-gray-100">
            <a href="{{ route('admin.fasilitas.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold text-xs rounded-xl transition">Batal</a>
            <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-kainova-amber to-kainova-orange text-black font-bold text-xs rounded-xl shadow-md hover:opacity-95 transition">
                Simpan Fasilitas
            </button>
        </div>
    </form>
</div>
@endsection