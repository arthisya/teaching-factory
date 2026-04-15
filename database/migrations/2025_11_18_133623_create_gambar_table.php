<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gambar', function (Blueprint $table) {
            $table->id('gambar_id');                   // PK

            $table->text('gambar');                    // path / url / base64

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
        Schema::dropIfExists('gambar');
    }
};
