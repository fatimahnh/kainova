<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    /**
     * Menampilkan halaman edit/index kontak.
     */
    public function index()
    {
        $kontak = Kontak::first() ?? new Kontak();
        return view('admin.kontak.index', compact('kontak'));
    }

    /**
     * Alias method edit agar kompatibel jika dipanggil via edit().
     */
    public function edit()
    {
        return $this->index();
    }

    /**
     * Memperbarui atau membuat data kontak.
     */
    public function update(Request $request)
    {
        $data = $request->validate([
            'email'      => 'nullable|email|max:255',
            'whatsapp'   => 'nullable|string|max:20',
            'instagram'  => 'nullable|string|max:255',
            'tiktok'     => 'nullable|string|max:255',
            'alamat'     => 'nullable|string',
            'maps_embed' => 'nullable|string',
        ]);

        $kontak = Kontak::first();

        if ($kontak) {
            $kontak->update($data);
        } else {
            Kontak::create($data);
        }

        return redirect()->back()->with('success', 'Informasi kontak berhasil diperbarui.');
    }
}