<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class ProdukController extends Controller
{
    public function detail($slug)
    {
        $produk = Produk::with('kategori')->where('slug', $slug)->firstOrFail();

        return view('frontend.produk.detail', compact('produk'));
    }
}