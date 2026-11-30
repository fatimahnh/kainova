<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tabel 'fasilitas' sudah dibuat lebih dulu di migration
        // create_kainova_tables (lengkap dengan nama, deskripsi, dan foto).
        // Migration ini hanya sebagaicadangan untuk instalasi lama, sehingga
        // perlu dijaga agar tidak bentrok saat migrate dari nol.
        if (Schema::hasTable('fasilitas')) {
            return;
        }

        Schema::create('fasilitas', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fasilitas');
    }
};
