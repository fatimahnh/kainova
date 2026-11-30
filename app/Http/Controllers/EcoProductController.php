<?php

namespace App\Http\Controllers;

use App\Models\KategoriProduk;
use App\Models\Produk;
use Illuminate\Http\Request;

class EcoProductController extends Controller
{
    public function index(Request $request)
{
    $q = $request->query('q', '');
    $eco = $request->query('eco');

    $produk = Produk::query()
        ->when($q, function ($query) use ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_produk', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            });
        })
        ->when($eco == '1', function ($query) {
            $query->where('is_eco', 1);
        })
        ->latest()
        ->paginate(9)
        ->withQueryString();

    return view('frontend.eco.product', compact('produk', 'q', 'eco'));
}
}
