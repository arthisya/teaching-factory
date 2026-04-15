<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kerjasama', function (Blueprint $table) {

            // Primary key
            $table->id('kerjasama_id');

            // Foreign key ke tabel produk
            $table->unsignedBigInteger('produk_id');
            $table->foreign('produk_id')
                  ->references('produk_id')
                  ->on('produk')
                  ->onDelete('cascade');

            // Foreign key ke tabel mitra
            $table->unsignedBigInteger('mitra_id');
            $table->foreign('mitra_id')
                  ->references('mitra_id')
                  ->on('mitra')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kerjasama');
    }
};
