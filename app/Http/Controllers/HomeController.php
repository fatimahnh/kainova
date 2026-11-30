<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Artikel;
use App\Models\Banner;
use App\Models\Produk;

class HomeController extends Controller
{
    public function index()
    {
        $produkTerbaru    = Produk::latest()->take(3)->get();
        $testimoniTerbaru = Alumni::latest()->take(2)->get();

        // Carousel dinamis (dikelola admin)

        // Sorotan SDG 12
        $produkEco      = Produk::eco()->latest()->take(3)->get();
        $artikelTerbaru = Artikel::published()->latest()->take(3)->get();

        return view('frontend.home', compact(
            'produkTerbaru',
            'testimoniTerbaru',
            'produkEco',
            'artikelTerbaru'
        ));
    }
}
