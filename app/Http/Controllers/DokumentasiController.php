<?php

namespace App\Http\Controllers;

use App\Models\Dokumentasi;
use Illuminate\Http\Request;

class DokumentasiController extends Controller
{
    public function index()
{
    $dokumentasi = Dokumentasi::latest()->paginate(9);

    return view('frontend.dokumentasi', compact('dokumentasi'));
}
}