<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pencipta', function (Blueprint $table) {
            $table->id('pencipta_id');              // PK
            $table->string('nama_pencipta', 100);
            $table->string('role', 100)->nullable(); // contoh: developer, designer, dsb.
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pencipta');
    }
};
