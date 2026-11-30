@php $a = $artikel ?? null; @endphp

<div>
    <label for="judul" class="block text-sm font-semibold text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
    <input type="text" name="judul" id="judul" value="{{ old('judul', $a?->judul) }}" required
           class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-amber-500 focus:border-amber-500 @error('judul') border-red-500 @enderror">
    @error('judul')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label for="kategori" class="block text-sm font-semibold text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
        <select name="kategori" id="kategori" required
                class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-amber-500 focus:border-amber-500">
            @foreach ($kategoriList as $key => $label)
                <option value="{{ $key }}" @selected(old('kategori', $a?->kategori ?? 'wawasan') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('kategori')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="penulis" class="block text-sm font-semibold text-gray-700 mb-1">Penulis (Opsional)</label>
        <input type="text" name="penulis" id="penulis" value="{{ old('penulis', $a?->penulis) }}"
               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-amber-500 focus:border-amber-500">
        @error('penulis')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
</div>

<div>
    <label for="ringkasan" class="block text-sm font-semibold text-gray-700 mb-1">Ringkasan <span class="text-red-500">*</span></label>
    <textarea name="ringkasan" id="ringkasan" rows="2" maxlength="300" required
              class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-amber-500 focus:border-amber-500 @error('ringkasan') border-red-500 @enderror">{{ old('ringkasan', $a?->ringkasan) }}</textarea>
    <p class="text-xs text-gray-400 mt-1">Maksimal 300 karakter. Tampil di daftar artikel.</p>
    @error('ringkasan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>

<div>
    <label for="isi" class="block text-sm font-semibold text-gray-700 mb-1">Isi Artikel <span class="text-red-500">*</span></label>
    <textarea name="isi" id="isi" rows="14" required
              class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm font-mono focus:ring-amber-500 focus:border-amber-500 @error('isi') border-red-500 @enderror">{{ old('isi', $a?->isi) }}</textarea>
    <p class="text-xs text-gray-400 mt-1">
        Pisahkan paragraf dengan satu baris kosong. Awali baris dengan <code>- </code> untuk daftar poin, atau <code>## </code> untuk sub-judul.
    </p>
    @error('isi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>

<div>
    <label for="gambar" class="block text-sm font-semibold text-gray-700 mb-1">Gambar Sampul (Opsional)</label>
    @if ($a?->gambar)
        <img src="{{ asset('storage/' . $a->gambar) }}" alt="{{ $a->judul }}" class="w-40 h-24 object-cover rounded-lg border border-gray-200 mb-2">
    @endif
    <input type="file" name="gambar" id="gambar" accept="image/*"
           class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-amber-500 focus:border-amber-500">
    <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, WEBP (maksimal 2MB).</p>
    @error('gambar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>

<label for="is_published" class="flex items-start gap-3 p-4 bg-emerald-50/70 border border-emerald-200/70 rounded-xl cursor-pointer">
    <input type="checkbox" name="is_published" id="is_published" value="1"
           {{ old('is_published', $a?->is_published ?? true) ? 'checked' : '' }}
           class="mt-0.5 rounded border-gray-300 w-4 h-4 accent-emerald-600">
    <span>
        <span class="block text-xs font-bold text-gray-800">Terbitkan artikel</span>
        <span class="block text-[11px] text-gray-500 mt-0.5">Jika dimatikan, artikel disimpan sebagai draft dan tidak tampil di website.</span>
    </span>
</label>
