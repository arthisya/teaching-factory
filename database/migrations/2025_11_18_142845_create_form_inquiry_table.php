<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('form_inquiry', function (Blueprint $table) {
            $table->id('form_id');                   // Primary Key

            // FK to produk
            $table->unsignedBigInteger('produk_id');
            $table->foreign('produk_id')
                  ->references('produk_id')
                  ->on('produk')
                  ->cascadeOnDelete();

            // FK to user
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                  ->references('user_id')
                  ->on('user')
                  ->cascadeOnDelete();

            // FK to prod
            $table->unsignedBigInteger('prod_id');
            $table->foreign('prod_id')
                  ->references('prod_id')
                  ->on('prod')
                  ->cascadeOnDelete();

            $table->text('inquiry_deskripsi')->nullable();
            $table->date('tanggal')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_inquiry');
    }
};