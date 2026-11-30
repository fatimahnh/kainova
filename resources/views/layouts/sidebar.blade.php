@php
    // [label, route, pola route aktif, ikon lucide]
    $menu = [
        ['label' => null, 'items' => [
            ['Dashboard', 'admin.dashboard', 'admin.dashboard', 'layout-dashboard'],
        ]],
        ['label' => 'Katalog', 'items' => [
            ['Katalog Produk', 'admin.produk.index', 'admin.produk.*', 'shopping-bag'],
            ['Kategori Produk', 'admin.kategori.index', 'admin.kategori.*', 'tags'],
        ]],
        ['label' => 'Eco Innovation', 'items' => [
            ['Artikel Edukasi', 'admin.artikel.index', 'admin.artikel.*', 'book-open'],
        ]],
        ['label' => 'Profil sekolah', 'items' => [
            ['Dokumentasi', 'admin.dokumentasi.index', 'admin.dokumentasi.*', 'camera'],
            ['Prestasi Siswa', 'admin.prestasi.index', 'admin.prestasi.*', 'award'],
            ['Daftar Guru', 'admin.guru.index', 'admin.guru.*', 'users'],
            ['Fasilitas Jurusan', 'admin.fasilitas.index', 'admin.fasilitas.*', 'building'],
            ['Sistem Alumni', 'admin.alumni.index', 'admin.alumni.*', 'graduation-cap'],
            ['Kontak', 'admin.kontak.index', 'admin.kontak.*', 'phone'],
        ]],
        ['label' => 'Sistem', 'items' => [
            ['AI Setting', 'admin.ai-setting.index', 'admin.ai-setting.*', 'bot'],
        ]],
    ];
    $sbName = ucfirst(auth()->user()->name ?? 'Admin');
@endphp

<aside class="sb h-full w-full overflow-y-auto flex flex-col p-4 text-white">
    <!-- Logo -->
    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-2 pt-1 pb-4">
        <x-logo class="w-11 h-11 flex-shrink-0" style="filter: drop-shadow(0 8px 12px rgba(234,88,12,.45))" />
        <div class="leading-tight">
            <span class="font-serif font-extrabold text-xl text-orange-300 block">KAINOVA</span>
            <span class="text-[11px] text-stone-400">Admin · SMKN 2 Karanganyar</span>
        </div>
    </a>

    <!-- Menu -->
    <nav class="flex-1" aria-label="Menu admin">
        @foreach($menu as $group)
            @if($group['label'])
                <p class="sb-label">{{ $group['label'] }}</p>
            @endif
            <div class="space-y-0.5">
                @foreach($group['items'] as [$text, $route, $pattern, $icon])
                    @php $active = request()->routeIs($pattern); @endphp
                    <a href="{{ route($route) }}" class="sb-link {{ $active ? 'is-active' : '' }}" @if($active) aria-current="page" @endif>
                        <span class="sb-ico"><i data-lucide="{{ $icon }}" class="w-4 h-4"></i></span>
                        {{ $text }}
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>

    <!-- Akun -->
    <div class="sb-user rounded-2xl p-3 mt-5">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-9 h-9 rounded-xl grid place-items-center text-white font-extrabold text-sm flex-shrink-0"
                 style="background:linear-gradient(180deg,#FB923C,#EA580C);box-shadow:inset 0 1px 0 rgba(255,255,255,.4)">
                {{ strtoupper(mb_substr($sbName, 0, 1)) }}
            </div>
            <div class="min-w-0 leading-tight">
                <p class="text-xs font-bold text-white truncate">{{ $sbName }}</p>
                <p class="text-[11px] text-stone-400 truncate">Administrator</p>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 text-xs font-bold text-red-300 hover:text-white hover:bg-red-500/80 bg-red-500/10 rounded-xl transition">
                <i data-lucide="log-out" class="w-4 h-4"></i> Keluar
            </button>
        </form>
    </div>
</aside>
