<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\KategoriProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    // TAMPILKAN SEMUA PRODUK
    public function index()
    {
        $produk = Produk::with('kategori')->latest()->get();
        return view('admin.produk.index', compact('produk'));
    }

    public function show($id)
    {
        $produk = Produk::with('kategori')->findOrFail($id);

        return view('admin.produk.show', compact('produk'));
    }

    // FORM TAMBAH PRODUK
    public function create()
    {
        $kategori = KategoriProduk::all();
        return view('admin.produk.create', compact('kategori'));
    }

    // SIMPAN PRODUK BARU
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori_produks,id',
            'nama'        => 'required|string|max:255',
            'deskripsi'   => 'required|string',
            'warna'       => 'nullable|string|max:100',
            'nomor_wa'    => 'nullable|string|max:20',
            'bahan_asal'        => 'nullable|string|max:255',
            'cerita_asal_bahan' => 'nullable|string|max:3000',
            'cerita_proses'     => 'nullable|string|max:3000',
            'cerita_manfaat'    => 'nullable|string|max:3000',
            'foto_1'      => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'foto_2'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'foto_3'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'foto_4'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = [
            'kategori_id' => $request->kategori_id,
            'nama'        => $request->nama,
            'slug'        => Str::slug($request->nama) . '-' . time(),
            'deskripsi'   => $request->deskripsi,
            'warna'       => $request->warna,
            'nomor_wa'    => $request->nomor_wa,
            'is_unggulan' => $request->has('is_unggulan') ? 1 : 0,
            'is_eco'      => $request->has('is_eco') ? 1 : 0,
            'bahan_asal'        => $request->bahan_asal,
            'cerita_asal_bahan' => $request->cerita_asal_bahan,
            'cerita_proses'     => $request->cerita_proses,
            'cerita_manfaat'    => $request->cerita_manfaat,
        ];

        // Process Upload 4 Foto
        for ($i = 1; $i <= 4; $i++) {
            $field = "foto_{$i}";
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store('produk', 'public');
            }
        }

        Produk::create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    // FORM EDIT PRODUK
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        $kategori = KategoriProduk::all();
        return view('admin.produk.edit', compact('produk', 'kategori'));
    }

    // UPDATE PRODUK
    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'kategori_id' => 'required|exists:kategori_produks,id',
            'nama'        => 'required|string|max:255',
            'deskripsi'   => 'required|string',
            'warna'       => 'nullable|string|max:100',
            'nomor_wa'    => 'nullable|string|max:20',
            'bahan_asal'        => 'nullable|string|max:255',
            'cerita_asal_bahan' => 'nullable|string|max:3000',
            'cerita_proses'     => 'nullable|string|max:3000',
            'cerita_manfaat'    => 'nullable|string|max:3000',
            'foto_1'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'foto_2'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'foto_3'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'foto_4'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $produk->kategori_id = $request->kategori_id;
        $produk->nama        = $request->nama;
        $produk->slug        = Str::slug($request->nama) . '-' . time();
        $produk->deskripsi   = $request->deskripsi;
        $produk->warna       = $request->warna;
        $produk->nomor_wa    = $request->nomor_wa;
        $produk->is_unggulan = $request->has('is_unggulan') ? 1 : 0;
        $produk->is_eco            = $request->has('is_eco') ? 1 : 0;
        $produk->bahan_asal        = $request->bahan_asal;
        $produk->cerita_asal_bahan = $request->cerita_asal_bahan;
        $produk->cerita_proses     = $request->cerita_proses;
        $produk->cerita_manfaat    = $request->cerita_manfaat;

        // Update 4 Foto
        for ($i = 1; $i <= 4; $i++) {
            $field = "foto_{$i}";
            if ($request->hasFile($field)) {
                if ($produk->$field && Storage::disk('public')->exists($produk->$field)) {
                    Storage::disk('public')->delete($produk->$field);
                }
                $produk->$field = $request->file($field)->store('produk', 'public');
            }
        }

        $produk->save();

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    // HAPUS PRODUK
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        // Hapus semua foto dari storage
        for ($i = 1; $i <= 4; $i++) {
            $field = "foto_{$i}";
            if ($produk->$field && Storage::disk('public')->exists($produk->$field)) {
                Storage::disk('public')->delete($produk->$field);
            }
        }

        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus!');
    }
}