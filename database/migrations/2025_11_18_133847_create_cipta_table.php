<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cipta', function (Blueprint $table) {
            $table->id('cipta_id');                 // PK

            // FK ke produk
            $table->unsignedBigInteger('produk_id');
            $table->foreign('produk_id')
                  ->references('produk_id')
                  ->on('produk')
                  ->cascadeOnDelete();

            // FK ke pencipta
            $table->unsignedBigInteger('pencipta_id');
            $table->foreign('pencipta_id')
                  ->references('pencipta_id')
                  ->on('pencipta')
                  ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cipta');
    }
};
