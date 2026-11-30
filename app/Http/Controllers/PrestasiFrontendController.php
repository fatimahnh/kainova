<?php

namespace App\Http\Controllers;

use App\Models\Prestasi; // Sesuaikan dengan nama Model Prestasi Anda
use Illuminate\Http\Request;

class PrestasiFrontendController extends Controller
{
    public function index()
    {
        // 1. Ambil 1 prestasi paling terbaru sebagai $utama
        $utama = Prestasi::latest('tanggal_diraih')->first();

        // 2. Ambil seluruh sisa prestasi sebagai $koleksi (kecuali yang sudah masuk $utama)
        $koleksi = Prestasi::when($utama, function ($query) use ($utama) {
            return $query->where('id', '!=', $utama->id);
        })->latest('tanggal_diraih')->get();

        // 3. Pass variabel $utama dan $koleksi ke view
        return view('frontend.prestasi', compact('utama', 'koleksi'));
    }
}