<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukti', function (Blueprint $table) {
            $table->id('bukti_id');                       // PK
            $table->string('nama_dokumen', 150);
            $table->text('dokumen');                      // path / link / file

            // FK ke produk
            $table->unsignedBigInteger('produk_id');
            $table->foreign('produk_id')
                  ->references('produk_id')
                  ->on('produk')
                  ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukti');
    }
};
