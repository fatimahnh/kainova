@extends('layouts.admin')

@section('title', 'Manajemen Dokumentasi')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dokumentasi</h1>
            <p class="text-sm text-gray-500 mt-2">Kelola foto dan galeri kegiatan KAINOVA</p>
        </div>
        <a href="{{ route('admin.dokumentasi.create') }}" 
           class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg font-bold text-sm transition">
            + Tambah Dokumentasi
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-kainova-dark text-white font-semibold">
    <tr>
        <th class="px-6 py-3 w-16">No</th>
        <th class="px-6 py-3 w-32">Foto</th>
        <th class="px-6 py-3">Judul</th>
        <th class="px-6 py-3">Keterangan</th>
        <th class="px-6 py-3 w-36 text-center">Aksi</th>
    </tr>
</thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($dokumentasis as $key => $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-center">{{ $dokumentasis->firstItem() + $key }}</td>
                            <td class="px-6 py-4">
                                <img src="{{ $item->foto ? asset('storage/' . $item->foto) : 'https://via.placeholder.com/150' }}" 
                                     alt="{{ $item->judul }}" 
                                     class="w-20 h-14 object-cover rounded-md border border-gray-200">
                            </td>
                            <td class="px-6 py-4 font-semibold text-gray-900">{{ $item->judul }}</td>
                            
                            <td class="px-6 py-4 text-xs text-gray-500">{{ Str::limit($item->keterangan ?? '-', 50) }}</td>
                            <td class="px-6 py-4">
    <div class="flex items-center justify-center gap-1.5">
        <a href="{{ route('admin.dokumentasi.edit', $item->id) }}"
           class="p-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 transition"
           title="Edit">
            <i data-lucide="pencil" class="w-4 h-4"></i>
        </a>
        <form action="{{ route('admin.dokumentasi.destroy', $item->id) }}" method="POST" class="inline"
              onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumentasi ini?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition"
                    title="Hapus">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
            </button>
        </form>
    </div>
</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                                Belum ada data dokumentasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-200">
            {{ $dokumentasis->links() }}
        </div>
    </div>
</div>
@endsection