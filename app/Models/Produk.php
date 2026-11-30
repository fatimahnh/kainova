<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $fillable = [
        'kategori_id',
        'nama',
        'slug',
        'deskripsi',
        'warna',
        'nomor_wa',
        'is_unggulan',
        'is_eco',
        'bahan_asal',
        'cerita_asal_bahan',
        'cerita_proses',
        'cerita_manfaat',
        'foto_1',
        'foto_2',
        'foto_3',
        'foto_4',
    ];

    protected $casts = [
        'is_unggulan' => 'boolean',
        'is_eco'      => 'boolean',
    ];

    // Hanya produk Eco / Upcycled (SDG 12)
    public function scopeEco($query)
    {
        return $query->where('is_eco', true);
    }

    // Apakah produk punya Product Story yang terisi
    public function getPunyaCeritaAttribute(): bool
    {
        return filled($this->cerita_asal_bahan) || filled($this->cerita_proses) || filled($this->cerita_manfaat);
    }

    // Galeri proses inovasi yang terhubung ke produk ini
    public function galeriInovasi()
    {
        return $this->hasMany(Dokumentasi::class, 'produk_id');
    }

    // Relasi ke KategoriProduk
    public function kategori()
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_id');
    }
}