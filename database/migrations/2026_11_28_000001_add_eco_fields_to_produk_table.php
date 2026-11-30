<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->boolean('is_eco')->default(false)->after('is_unggulan');
            $table->string('bahan_asal')->nullable()->after('is_eco');
            $table->text('cerita_asal_bahan')->nullable()->after('bahan_asal');
            $table->text('cerita_proses')->nullable()->after('cerita_asal_bahan');
            $table->text('cerita_manfaat')->nullable()->after('cerita_proses');
        });
    }

    public function down(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->dropColumn(['is_eco', 'bahan_asal', 'cerita_asal_bahan', 'cerita_proses', 'cerita_manfaat']);
        });
    }
};