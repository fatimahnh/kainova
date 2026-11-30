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
    Schema::table('dokumentasis', function (Blueprint $table) {
        $table->dropColumn(['jenis', 'produk_id']);
    });
}

public function down(): void
{
    Schema::table('dokumentasis', function (Blueprint $table) {
        $table->string('jenis')->nullable();
        $table->unsignedBigInteger('produk_id')->nullable();
    });
}
};
