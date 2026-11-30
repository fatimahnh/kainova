<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;

class EdukasiController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');
        $q = trim((string) $request->query('q', ''));

        $artikels = Artikel::published()
            ->when(array_key_exists((string) $kategori, Artikel::KATEGORI), fn ($query) => $query->where('kategori', $kategori))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('judul', 'like', "%{$q}%")
                      ->orWhere('ringkasan', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('frontend.eco.edukasi', [
            'artikels'     => $artikels,
            'kategoriList' => Artikel::KATEGORI,
            'kategori'     => $kategori,
            'q'            => $q,
        ]);
    }

    public function show(string $slug)
    {
        $artikel = Artikel::published()->where('slug', $slug)->firstOrFail();

        $terkait = Artikel::published()
            ->where('id', '!=', $artikel->id)
            ->latest()
            ->take(3)
            ->get();

        return view('frontend.eco.edukasi-detail', compact('artikel', 'terkait'));
    }
}
