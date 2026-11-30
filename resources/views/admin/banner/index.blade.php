@extends('layouts.admin')

@section('title', 'Banner Carousel')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Banner Carousel</h1>
            <p class="text-sm text-gray-500 mt-2">Kelola slide carousel di halaman beranda. Hanya banner aktif yang ditampilkan.</p>
        </div>
        <a href="{{ route('admin.banner.create') }}" class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg font-bold text-sm transition">
            + Tambah Banner
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-kainova-dark text-white font-semibold">
                    <tr>
                        <th class="px-6 py-3 w-16">No</th>
                        <th class="px-6 py-3 w-40">Gambar</th>
                        <th class="px-6 py-3">Judul</th>
                        <th class="px-6 py-3 w-28">Status</th>
                        <th class="px-6 py-3 w-32 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($banners as $key => $b)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-center">{{ $banners->firstItem() + $key }}</td>
                            <td class="px-6 py-4">
                                <img src="{{ asset('storage/' . $b->gambar) }}" alt="{{ $b->judul }}" class="w-32 h-16 object-cover rounded-md border border-gray-200">
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-semibold text-gray-900 block">{{ $b->judul }}</span>
                                @if ($b->subjudul)<span class="text-xs text-gray-400">{{ Str::limit($b->subjudul, 70) }}</span>@endif
                            </td>
                            <td class="px-6 py-4">
                                @if ($b->is_active)
                                    <span class="px-2.5 py-1 rounded-lg bg-green-100 text-green-700 text-[10px] font-bold">Aktif</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-lg bg-gray-100 text-gray-500 text-[10px] font-bold">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.banner.edit', $b->id) }}" class="p-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 transition" title="Edit">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('admin.banner.destroy', $b->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus banner ini?')">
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
                        <tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada banner. Jika kosong, beranda memakai tampilan hero bawaan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-200">{{ $banners->links() }}</div>
    </div>
</div>
@endsection
