<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collab', function (Blueprint $table) {
            $table->id('collab_id');                  // Primary Key

            // FK to produk
            $table->unsignedBigInteger('produk_id');
            $table->foreign('produk_id')
                  ->references('produk_id')
                  ->on('produk')
                  ->cascadeOnDelete();

            // FK to matkul
            $table->unsignedBigInteger('matkul_id');
            $table->foreign('matkul_id')
                  ->references('matkul_id')
                  ->on('matkul')
                  ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collab');
    }
};
