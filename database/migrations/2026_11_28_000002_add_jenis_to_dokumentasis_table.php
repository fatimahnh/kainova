<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dokumentasis', function (Blueprint $table) {
            // kegiatan = dokumentasi biasa | inovasi = galeri proses/karya inovasi tekstil
            $table->string('jenis', 20)->default('kegiatan')->after('keterangan');
            $table->unsignedBigInteger('produk_id')->nullable()->after('jenis');
        });
    }

    public function down(): void
    {
        Schema::table('dokumentasis', function (Blueprint $table) {
            $table->dropColumn(['jenis', 'produk_id']);
        });
    }
};