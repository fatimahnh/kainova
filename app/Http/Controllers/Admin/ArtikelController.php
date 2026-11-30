<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ArtikelController extends Controller
{
    public function index()
    {
        $artikels = Artikel::latest()->paginate(10);
        return view('admin.artikel.index', compact('artikels'));
    }

    public function create()
    {
        return view('admin.artikel.create', ['kategoriList' => Artikel::KATEGORI]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true));

        $data['slug'] = $this->uniqueSlug($data['judul']);
        $data['is_published'] = $request->has('is_published');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('artikel', 'public');
        }

        Artikel::create($data);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Artikel $artikel)
    {
        return view('admin.artikel.edit', [
            'artikel'      => $artikel,
            'kategoriList' => Artikel::KATEGORI,
        ]);
    }

    public function update(Request $request, Artikel $artikel)
    {
        $data = $request->validate($this->rules(false));

        // slug hanya berubah jika judul berubah (agar link lama tetap valid)
        if ($data['judul'] !== $artikel->judul) {
            $data['slug'] = $this->uniqueSlug($data['judul'], $artikel->id);
        }
        $data['is_published'] = $request->has('is_published');

        if ($request->hasFile('gambar')) {
            if ($artikel->gambar) {
                Storage::disk('public')->delete($artikel->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('artikel', 'public');
        }

        $artikel->update($data);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Artikel $artikel)
    {
        if ($artikel->gambar) {
            Storage::disk('public')->delete($artikel->gambar);
        }
        $artikel->delete();

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }

    private function rules(bool $isCreate = false): array
    {
        return [
            'judul'     => 'required|string|max:255',
            'kategori'  => ['required', Rule::in(array_keys(Artikel::KATEGORI))],
            'ringkasan' => 'required|string|max:300',
            'isi'       => 'required|string',
            'penulis'   => 'nullable|string|max:100',
            'gambar'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }

    private function uniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug($judul) ?: 'artikel';
        $slug = $base;
        $i = 2;

        while (Artikel::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
