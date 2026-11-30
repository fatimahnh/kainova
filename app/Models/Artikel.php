<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    use HasFactory;

    public const KATEGORI = [
        'tutorial' => 'Tutorial',
        'wawasan'  => 'Wawasan',
        'tips'     => 'Tips',
    ];

    protected $table = 'artikels';

    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'ringkasan',
        'isi',
        'gambar',
        'penulis',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function getKategoriLabelAttribute(): string
    {
        return self::KATEGORI[$this->kategori] ?? ucfirst($this->kategori);
    }

    // Perkiraan waktu baca (menit)
    public function getWaktuBacaAttribute(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags($this->isi)) / 200));
    }

    // Ubah teks isi (paragraf, daftar "- ", judul "## ") menjadi HTML yang aman
    public function getIsiHtmlAttribute(): string
    {
        $blocks = preg_split("/\n\s*\n/", trim(str_replace("\r\n", "\n", (string) $this->isi)));
        $html = '';

        foreach ($blocks as $block) {
            $lines = array_values(array_filter(array_map('trim', explode("\n", $block)), fn ($l) => $l !== ''));
            if (empty($lines)) {
                continue;
            }

            $semuaList = collect($lines)->every(fn ($l) => str_starts_with($l, '- '));

            if ($semuaList) {
                $html .= '<ul class="list-disc pl-5 space-y-1.5 mb-5">';
                foreach ($lines as $l) {
                    $html .= '<li>' . e(substr($l, 2)) . '</li>';
                }
                $html .= '</ul>';
            } elseif (str_starts_with($lines[0], '## ')) {
                $html .= '<h2 class="text-lg font-extrabold text-slate-900 mt-6 mb-2">' . e(substr($lines[0], 3)) . '</h2>';
                if (count($lines) > 1) {
                    $html .= '<p class="mb-5">' . nl2br(e(implode("\n", array_slice($lines, 1)))) . '</p>';
                }
            } else {
                $html .= '<p class="mb-5">' . nl2br(e(implode("\n", $lines))) . '</p>';
            }
        }

        return $html;
    }
}
