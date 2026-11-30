<?php

namespace Database\Seeders;

use App\Models\Artikel;
use Illuminate\Database\Seeder;

/**
 * Artikel edukasi contoh untuk menu Eco Innovation (SDG 12).
 * Jalankan: php artisan db:seed --class=EcoInnovationSeeder
 * Isi artikel bersifat umum; silakan ubah/tambah dari Admin > Artikel Edukasi.
 */
class EcoInnovationSeeder extends Seeder
{
    public function run(): void
    {
        $artikels = [
            [
                'judul'     => 'Kain Perca Tidak Selalu Sampah: 5 Ide Pemanfaatannya',
                'kategori'  => 'tips',
                'ringkasan' => 'Sisa potongan kain dari praktik menjahit masih bisa dijadikan produk bernilai guna. Berikut lima ide sederhana untuk memulai.',
                'isi'       => "Setiap proses menjahit selalu menyisakan potongan kain. Potongan kecil ini sering langsung dibuang, padahal masih bisa dimanfaatkan.\n\nBerikut beberapa ide pemanfaatan kain perca:\n\n- Patchwork: potongan kain disambung menjadi lembaran baru untuk tas, dompet, atau sarung bantal.\n- Aksesori: scrunchie, bandana, dan bros bisa dibuat dari potongan kecil.\n- Tempat pensil dan pouch: cocok untuk potongan berukuran sedang.\n- Keset dan alas gelas: potongan kain dijalin atau dijahit berlapis.\n- Isian boneka atau bantal: potongan terkecil dapat dikumpulkan sebagai bahan isian.\n\nKunci utamanya adalah memilah perca berdasarkan jenis, warna, dan ukuran sejak awal, sehingga mudah dipilih saat akan digunakan.",
                'penulis'   => 'Tim Kainova',
            ],
            [
                'judul'     => 'Mengenal Eco Print: Mewarnai Kain dengan Daun dan Bunga',
                'kategori'  => 'tutorial',
                'ringkasan' => 'Eco print adalah teknik memindahkan warna dan bentuk tumbuhan ke kain secara alami. Kenali alat, bahan, dan langkah dasarnya.',
                'isi'       => "Eco print adalah teknik mencetak motif dari daun, bunga, atau bagian tumbuhan lain langsung ke permukaan kain. Warna dan bentuk berasal dari tumbuhan, sehingga hasilnya unik pada setiap lembar.\n\nBahan dan alat umum:\n\n- Kain berserat alam (katun, sutra, atau linen) yang sudah dicuci bersih\n- Daun dan bunga segar\n- Panci kukus atau panci rebus\n- Tali dan pipa/gulungan sebagai penggulung\n\nLangkah dasar:\n\n- Susun daun atau bunga di atas kain yang sudah dibasahi.\n- Lipat atau gulung kain dengan rapat lalu ikat.\n- Kukus atau rebus gulungan sesuai petunjuk pengajar.\n- Dinginkan, buka gulungan, lalu angin-anginkan sebelum dicuci.\n\nSelain hemat bahan kimia sintetis, eco print juga bisa dipakai untuk memperindah kain perca sehingga bernilai lebih.",
                'penulis'   => 'Tim Kainova',
            ],
            [
                'judul'     => 'Produksi Tekstil yang Bertanggung Jawab: Mulai dari Hal Kecil di Sekolah',
                'kategori'  => 'wawasan',
                'ringkasan' => 'SDG 12 mengajak kita memproduksi dan mengonsumsi secara bertanggung jawab. Di bidang tekstil, langkah ini bisa dimulai dari kebiasaan di bengkel praktik.',
                'isi'       => "Tujuan ke-12 dari Tujuan Pembangunan Berkelanjutan (SDGs) adalah Konsumsi dan Produksi yang Bertanggung Jawab. Industri tekstil berkaitan langsung dengan tujuan ini karena penggunaan bahan baku dan sisa produksinya.\n\nDi lingkungan sekolah kejuruan, beberapa kebiasaan sederhana bisa diterapkan:\n\n- Merencanakan pola potong agar sisa kain seminimal mungkin.\n- Memilah dan menyimpan perca untuk dipakai kembali.\n- Memperbaiki dan memodifikasi pakaian sebelum memutuskan membuang.\n- Mempublikasikan hasil karya dari bahan sisa agar orang lain terinspirasi.\n\nKainova hadir sebagai wadah untuk memperkenalkan karya-karya tersebut, sekaligus media belajar bagi siswa dan masyarakat.",
                'penulis'   => 'Tim Kainova',
            ],
        ];

        foreach ($artikels as $a) {
            Artikel::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($a['judul'])],
                $a + ['is_published' => true]
            );
        }
    }
}
