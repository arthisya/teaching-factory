<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id('produk_id'); // PK
            $table->string('nama_produk', 150);

            // kategori hanya 2 pilihan
            $table->enum('kategori', ['Jasa', 'Produk']);

            $table->text('deskripsi')->nullable();
            $table->unsignedBigInteger('rating_id')->nullable();

            // status ketersediaan hanya 2 pilihan
            $table->enum('status_ketersediaan', ['Tersedia', 'Tidak Tersedia'])
                  ->default('Tersedia');

            $table->date('tanggal_pembuatan')->nullable();
            $table->decimal('harga', 12, 2)->default(0);

            // ⭐ FIELD BARU : Nomor Kontak
            $table->string('nomor_kontak', 30)->nullable();

            $table->unsignedBigInteger('prod_id');

            $table->foreign('prod_id')
                  ->references('prod_id')
                  ->on('prod')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
