@php $b = $banner ?? null; @endphp

<div>
    <label for="judul" class="block text-sm font-semibold text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
    <input type="text" name="judul" id="judul" value="{{ old('judul', $b?->judul) }}" required
           class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-amber-500 focus:border-amber-500 @error('judul') border-red-500 @enderror">
    @error('judul')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>

<div>
    <label for="subjudul" class="block text-sm font-semibold text-gray-700 mb-1">Sub Judul (Opsional)</label>
    <input type="text" name="subjudul" id="subjudul" value="{{ old('subjudul', $b?->subjudul) }}"
           class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-amber-500 focus:border-amber-500">
    @error('subjudul')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>

<div>
    <label for="gambar" class="block text-sm font-semibold text-gray-700 mb-1">Gambar @if(!$b)<span class="text-red-500">*</span>@endif</label>
    @if ($b?->gambar)
        <img src="{{ asset('storage/' . $b->gambar) }}" alt="{{ $b->judul }}" class="w-56 h-28 object-cover rounded-lg border border-gray-200 mb-2">
    @endif
    <input type="file" name="gambar" id="gambar" accept="image/*" @if(!$b) required @endif
           class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-amber-500 focus:border-amber-500">
    <p class="text-xs text-gray-400 mt-1">Disarankan rasio lebar (16:9), minimal 1280px. Format JPG/PNG/WEBP, maksimal 2MB.</p>
    @error('gambar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>

<div>
    <label for="link_url" class="block text-sm font-semibold text-gray-700 mb-1">Link Tujuan (Opsional)</label>
    <input type="url" name="link_url" id="link_url" value="{{ old('link_url', $b?->link_url) }}" placeholder="https://..."
           class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-amber-500 focus:border-amber-500">
    <p class="text-xs text-gray-400 mt-1">Harus diawali http:// atau https://. Kosongkan jika tidak perlu tombol.</p>
    @error('link_url')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>

<label for="is_active" class="flex items-start gap-3 p-4 bg-amber-50/60 border border-amber-200/60 rounded-xl cursor-pointer">
    <input type="checkbox" name="is_active" id="is_active" value="1"
           {{ old('is_active', $b?->is_active ?? true) ? 'checked' : '' }}
           class="mt-0.5 rounded border-gray-300 w-4 h-4 accent-amber-500">
    <span>
        <span class="block text-xs font-bold text-gray-800">Tampilkan di beranda</span>
        <span class="block text-[11px] text-gray-500 mt-0.5">Nonaktifkan untuk menyembunyikan banner tanpa menghapusnya.</span>
    </span>
</label>
