<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user', function (Blueprint $table) {
            $table->id('user_id');                 
            $table->string('username', 100);
            $table->string('password');

            // Level user:
            // 1 = User Biasa
            // 2 = Pengurus Prodi
            // 3 = Pengurus PCR
            $table->tinyInteger('level');  

            // FK ke tabel prod
            $table->unsignedBigInteger('prod_id')->nullable();
            $table->foreign('prod_id')
                  ->references('prod_id')
                  ->on('prod')
                  ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user');
    }
};
