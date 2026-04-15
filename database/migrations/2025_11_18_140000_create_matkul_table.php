<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatkulTable extends Migration
{
    public function up()
    {
        Schema::create('matkul', function (Blueprint $table) {
            $table->id('matkul_id');
            $table->string('nama_matkul', 100);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('matkul');
    }
}
