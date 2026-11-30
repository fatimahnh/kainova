@extends('layouts.admin')

@section('content')

<!-- HEADER HALAMAN -->
<div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-kainova-navy via-[#14213d] to-kainova-dark p-6 sm:p-7 mb-6 shadow-lg">
    <div class="absolute -right-12 -top-12 w-56 h-56 rounded-full bg-kainova-amber/10 blur-2xl"></div>
    <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-5">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-white/10 text-[10px] font-semibold text-amber-300 uppercase tracking-wider mb-3">
                <i data-lucide="shopping-bag" class="w-3 h-3"></i> Katalog Produk
            </span>
            <h2 class="font-extrabold text-xl sm:text-2xl text-white leading-tight">Kelola Produk Karya Tekstil</h2>
            <p class="text-xs sm:text-sm text-gray-300 mt-1.5 max-w-xl">Atur katalog produk lengkap beserta foto karya dan kontak WhatsApp pemesanan.</p>
        </div>
        <a href="{{ route('admin.produk.create') }}" class="py-2.5 px-5 bg-gradient-to-r from-kainova-amber to-kainova-orange text-black font-bold text-xs rounded-xl shadow-md hover:opacity-95 hover:-translate-y-0.5 transition inline-flex items-center justify-center gap-2 w-full md:w-fit">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Tambah Produk Baru
        </a>
    </div>
</div>

@if($produk->count())

<!-- TABEL (TABLET & DESKTOP) -->
<div class="hidden md:block bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-kainova-navy text-white font-semibold">
                <tr>
                    <th class="p-4">No</th>
                    <th class="p-4">Foto Produk (Maks 4)</th>
                    <th class="p-4">Nama Produk</th>
                    <th class="p-4">Kategori</th>
                    <th class="p-4">Nomor WhatsApp</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-gray-700">
                @foreach($produk as $index => $item)
                <tr class="hover:bg-amber-50/40 transition">
                    <td class="p-4 font-semibold text-gray-400">{{ $index + 1 }}</td>
                    <td class="p-4">
                        <div class="flex items-center gap-1.5">
                            @for($i = 1; $i <= 4; $i++)
                                @php $fotoKey = "foto_{$i}"; @endphp
                                @if($item->$fotoKey)
                                    <img src="{{ asset('storage/' . $item->$fotoKey) }}" alt="{{ $item->nama }}" class="w-11 h-11 object-cover rounded-lg border border-gray-200 shadow-sm" title="Foto {{ $i }}">
                                @else
                                    <div class="w-11 h-11 bg-gray-50 rounded-lg border border-dashed border-gray-200 flex items-center justify-center text-[9px] text-gray-300">F{{ $i }}</div>
                                @endif
                            @endfor
                        </div>
                    </td>
                    <td class="p-4 max-w-[220px]">
                        <div class="font-bold text-kainova-navy break-words">{{ $item->nama }}</div>
                        <div class="text-[10px] text-gray-400 break-all">{{ $item->slug }}</div>
                    </td>
                    <td class="p-4">
                        <span class="px-2.5 py-1 bg-amber-50 text-kainova-orange font-semibold rounded-lg border border-amber-200/60 text-[11px] whitespace-nowrap">
                            {{ $item->kategori->nama ?? '-' }}
                        </span>
                    </td>
                    <td class="p-4">
                        @if($item->nomor_wa)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $item->nomor_wa) }}" target="_blank" class="inline-flex items-center gap-1 text-emerald-600 hover:underline font-medium text-[11px] whitespace-nowrap">
                                <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                                {{ $item->nomor_wa }}
                            </a>
                        @else
                            <span class="text-gray-400 text-[11px]">-</span>
                        @endif
                    </td>
                    <td class="p-4">
                        @if($item->is_unggulan)
                            <span class="px-2.5 py-1 bg-amber-100 text-amber-800 font-bold rounded-lg text-[10px] whitespace-nowrap">⭐ Unggulan</span>
                        @else
                            <span class="px-2.5 py-1 bg-gray-100 text-gray-500 rounded-lg text-[10px]">Biasa</span>
                        @endif
                    </td>
                    <td class="p-4 text-center">
                        <div class="flex items-center justify-center gap-1.5">
                            <a href="{{ route('admin.produk.show', $item->id) }}" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition" title="Detail">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>
                            <a href="{{ route('admin.produk.edit', $item->id) }}" class="p-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 transition" title="Edit">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('admin.produk.destroy', $item->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin ingin menghapus produk ini?')" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- KARTU (HP) -->
<div class="md:hidden space-y-4">
    @foreach($produk as $index => $item)
    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
        <!-- Foto -->
        <div class="grid grid-cols-4 gap-1 p-3 pb-0">
            @for($i = 1; $i <= 4; $i++)
                @php $fotoKey = "foto_{$i}"; @endphp
                @if($item->$fotoKey)
                    <img src="{{ asset('storage/' . $item->$fotoKey) }}" alt="{{ $item->nama }}" class="w-full aspect-square object-cover rounded-lg border border-gray-200">
                @else
                    <div class="w-full aspect-square bg-gray-50 rounded-lg border border-dashed border-gray-200 flex items-center justify-center text-[9px] text-gray-300">F{{ $i }}</div>
                @endif
            @endfor
        </div>

        <div class="p-4 space-y-3">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[10px] text-gray-400 font-semibold">#{{ $index + 1 }}</p>
                    <h3 class="font-bold text-sm text-kainova-navy break-words">{{ $item->nama }}</h3>
                    <p class="text-[10px] text-gray-400 break-all">{{ $item->slug }}</p>
                </div>
                @if($item->is_unggulan)
                    <span class="px-2.5 py-1 bg-amber-100 text-amber-800 font-bold rounded-lg text-[10px] shrink-0">⭐ Unggulan</span>
                @else
                    <span class="px-2.5 py-1 bg-gray-100 text-gray-500 rounded-lg text-[10px] shrink-0">Biasa</span>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2 text-[11px]">
                <span class="px-2.5 py-1 bg-amber-50 text-kainova-orange font-semibold rounded-lg border border-amber-200/60">
                    {{ $item->kategori->nama ?? '-' }}
                </span>
                @if($item->nomor_wa)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $item->nomor_wa) }}" target="_blank" class="inline-flex items-center gap-1 text-emerald-600 font-medium">
                        <i data-lucide="phone" class="w-3.5 h-3.5"></i> {{ $item->nomor_wa }}
                    </a>
                @endif
            </div>

            <div class="grid grid-cols-3 gap-2 pt-1">
                <a href="{{ route('admin.produk.show', $item->id) }}" class="py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition text-[11px] font-bold inline-flex items-center justify-center gap-1.5">
                    <i data-lucide="eye" class="w-3.5 h-3.5"></i> Detail
                </a>
                <a href="{{ route('admin.produk.edit', $item->id) }}" class="py-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 transition text-[11px] font-bold inline-flex items-center justify-center gap-1.5">
                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i> Edit
                </a>
                <form action="{{ route('admin.produk.destroy', $item->id) }}" method="POST" class="contents">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Yakin ingin menghapus produk ini?')" class="py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition text-[11px] font-bold inline-flex items-center justify-center gap-1.5">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

@else
<!-- KOSONG -->
<div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-12 text-center text-gray-400">
    <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-500">
        <i data-lucide="package" class="w-8 h-8"></i>
    </div>
    <p class="font-bold text-sm text-gray-600">Belum ada produk tekstil tersimpan.</p>
    <p class="text-xs text-gray-400 mt-1">Klik "Tambah Produk Baru" di atas untuk menambahkan.</p>
</div>
@endif

@endsection