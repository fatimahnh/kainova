@extends('layouts.admin')

@section('title', 'Kelola Kontak & Lokasi')

@section('content')
<div class="p-6 max-w-4xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Kelola Informasi Kontak & Lokasi</h1>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form action="{{ route('admin.kontak.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- WhatsApp -->
                <div>
                    <label for="whatsapp" class="block text-sm font-semibold text-gray-700 mb-1">Nomor WhatsApp</label>
                    <input type="text" name="whatsapp" id="whatsapp" value="{{ old('whatsapp', $kontak->whatsapp) }}" placeholder="08xxxxxxxxxx"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-amber-500 focus:border-amber-500">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $kontak->email) }}" placeholder="info@kainova.id"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-amber-500 focus:border-amber-500">
                </div>

                <!-- Instagram -->
                <div>
                    <label for="instagram" class="block text-sm font-semibold text-gray-700 mb-1">Link Instagram</label>
                    <input type="text" name="instagram" id="instagram" value="{{ old('instagram', $kontak->instagram) }}" placeholder="https://instagram.com/..."
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-amber-500 focus:border-amber-500">
                </div>

                <!-- TikTok -->
                <div>
                    <label for="tiktok" class="block text-sm font-semibold text-gray-700 mb-1">Link TikTok</label>
                    <input type="text" name="tiktok" id="tiktok" value="{{ old('tiktok', $kontak->tiktok) }}" placeholder="https://tiktok.com/@..."
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-amber-500 focus:border-amber-500">
                </div>
            </div>

            <!-- Alamat -->
            <div>
                <label for="alamat" class="block text-sm font-semibold text-gray-700 mb-1">Alamat Lengkap</label>
                <textarea name="alamat" id="alamat" rows="3" placeholder="Jl. Contoh No. 123..."
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-amber-500 focus:border-amber-500">{{ old('alamat', $kontak->alamat) }}</textarea>
            </div>

            <!-- Google Maps Embed Link -->
            <div>
                <label for="maps_embed" class="block text-sm font-semibold text-gray-700 mb-1">URL / Embed Code Google Maps</label>
                <textarea name="maps_embed" id="maps_embed" rows="3" placeholder="Masukkan URL Embed Google Maps (src='https://www.google.com/maps/embed?...')"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-amber-500 focus:border-amber-500">{{ old('maps_embed', $kontak->maps_embed) }}</textarea>
                <p class="text-xs text-gray-400 mt-1">Salin atribut <b>src</b> dari kode 'Embed a map' di Google Maps, atau salin seluruh tag <code>&lt;iframe&gt;</code>.</p>
            </div>

            <!-- Submit -->
            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="submit" class="px-5 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-bold rounded-lg transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection