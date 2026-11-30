@extends('layouts.admin')

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 md:flex-row md:items-center">
    <div>
        <h2 class="text-kainova-navy text-xl font-bold">Kelola Fasilitas Jurusan</h2>
        <p class="text-xs text-gray-500 mt-2">Atur fasilitas praktik yang tampil di halaman Profil</p>
    </div>
    
    <a href="{{ route('admin.fasilitas.create') }}" 
       class="bg-gradient-to-r from-kainova-amber to-kainova-orange inline-flex w-fit items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-bold text-black shadow-md transition hover:opacity-95">
        <i data-lucide="plus" class="h-4 w-4"></i>
        <span>Tambah Fasilitas</span>
    </a>
</div>
<div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-kainova-navy text-white font-semibold">
                <tr>
                    <th class="p-4">No</th>
                    <th class="p-4">Foto</th>
                    <th class="p-4">Nama Fasilitas</th>
                    <th class="p-4">Deskripsi</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-gray-700">
                @forelse($fasilitas as $index => $item)
                <tr class="hover:bg-amber-50/30 transition">
                    <td class="p-4 font-semibold text-gray-400">{{ $fasilitas->firstItem() + $index }}</td>
                    <td class="p-4">
                        @if($item->foto)
                            <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}" class="w-14 h-10 object-cover rounded-lg border border-gray-200 shadow-sm">
                        @else
                            <div class="w-14 h-10 bg-gray-100 rounded-lg border border-gray-200 flex items-center justify-center text-gray-400">
                                <i data-lucide="image" class="w-4 h-4"></i>
                            </div>
                        @endif
                    </td>
                    <td class="p-4 font-bold text-kainova-navy">{{ $item->nama }}</td>
                    <td class="p-4 text-gray-500 max-w-xs">{{ \Illuminate\Support\Str::limit($item->deskripsi, 80) }}</td>
                    <td class="p-4 text-center">
                        <div class="flex items-center justify-center gap-1.5">
                            <a href="{{ route('admin.fasilitas.edit', $item->id) }}" class="p-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 transition" title="Edit">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('admin.fasilitas.destroy', $item->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin ingin menghapus fasilitas ini?')" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-12 text-center text-gray-400">
                        <i data-lucide="building" class="w-10 h-10 mx-auto mb-2 opacity-40"></i>
                        <p class="font-semibold text-sm">Belum ada fasilitas tersimpan.</p>
                        <p class="text-xs text-gray-400 mt-0.5">Klik "Tambah Fasilitas" di atas untuk menambahkan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($fasilitas->hasPages())
    <div class="p-4 border-t border-gray-100">
        {{ $fasilitas->links() }}
    </div>
    @endif
</div>
@endsection