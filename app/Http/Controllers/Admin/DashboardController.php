<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\Artikel;
use App\Models\Banner;
use App\Models\Dokumentasi;
use App\Models\Fasilitas;
use App\Models\Guru;
use App\Models\Prestasi;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk      = Produk::count();
        $totalArtikel     = Artikel::count();
        $totalDokumentasi = Dokumentasi::count();
        $totalPrestasi    = Prestasi::count();
        $totalGuru        = Guru::count();
        $totalAlumni      = Alumni::count();
        $totalFasilitas   = Fasilitas::count();

        $produkTerbaru  = Produk::with('kategori')->latest()->take(5)->get();
        $artikelTerbaru = Artikel::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProduk', 'totalArtikel', 'totalDokumentasi',
            'totalPrestasi', 'totalGuru', 'totalAlumni', 'totalFasilitas',
            'produkTerbaru', 'artikelTerbaru'
        ));
    }
}