<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mitra', function (Blueprint $table) {
            $table->id('mitra_id');                            // PK
            $table->string('nama_mitra', 100);
            $table->string('nomor_kontakemail', 120);          // nomor atau email
            $table->string('status_kerjasama', 100)->nullable();
            $table->string('kontribusi_peran', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mitra');
    }
};
