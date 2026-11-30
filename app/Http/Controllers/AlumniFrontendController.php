<?php

namespace App\Http\Controllers;

use App\Models\Alumni; // Sesuaikan dengan nama Model Alumni Anda
use Illuminate\Http\Request;

class AlumniFrontendController extends Controller
{
    public function index()
    {
        // Ambil data alumni dari database
        $alumni = Alumni::latest()->get();

        // Pass variabel $alumni ke view
        return view('frontend.alumni', compact('alumni'));
    }
}