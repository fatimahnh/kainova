@extends('layouts.admin')

@section('title', 'Artikel Edukasi')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Artikel Edukasi</h1>
            <p class="text-sm text-gray-500 mt-2">Kelola artikel dan tutorial tekstil berkelanjutan (Eco Innovation)</p>
        </div>
        <a href="{{ route('admin.artikel.create') }}" class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg font-bold text-sm transition">
            + Tambah Artikel
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-kainova-dark text-white font-semibold">
                    <tr>
                        <th class="px-6 py-3 w-16">No</th>
                        <th class="px-6 py-3 w-28">Gambar</th>
                        <th class="px-6 py-3">Judul</th>
                        <th class="px-6 py-3 w-32">Kategori</th>
                        <th class="px-6 py-3 w-28">Status</th>
                        <th class="px-6 py-3 w-36 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($artikels as $key => $a)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-center">{{ $artikels->firstItem() + $key }}</td>
                            <td class="px-6 py-4">
                                @if ($a->gambar)
                                    <img src="{{ asset('storage/' . $a->gambar) }}" alt="{{ $a->judul }}" class="w-20 h-14 object-cover rounded-md border border-gray-200">
                                @else
                                    <div class="w-20 h-14 rounded-md bg-emerald-50 text-emerald-300 flex items-center justify-center"><i data-lucide="book-open" class="w-5 h-5"></i></div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-semibold text-gray-900 block">{{ $a->judul }}</span>
                                <span class="text-xs text-gray-400">{{ Str::limit($a->ringkasan, 70) }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-100 text-[10px] font-bold">{{ $a->kategori_label }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($a->is_published)
                                    <span class="px-2.5 py-1 rounded-lg bg-green-100 text-green-700 text-[10px] font-bold">Terbit</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-lg bg-gray-100 text-gray-500 text-[10px] font-bold">Draft</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-1.5">
                                    @if ($a->is_published)
                                        <a href="{{ route('edukasi.show', $a->slug) }}" target="_blank" class="p-2 bg-emerald-50 text-emerald-600 rounded-lg hover:bg-emerald-100 transition" title="Lihat">
                                            <i data-lucide="external-link" class="w-4 h-4"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.artikel.edit', $a->id) }}" class="p-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 transition" title="Edit">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('admin.artikel.destroy', $a->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus artikel ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition" title="Hapus">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada artikel.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-200">{{ $artikels->links() }}</div>
    </div>
</div>
@endsection
