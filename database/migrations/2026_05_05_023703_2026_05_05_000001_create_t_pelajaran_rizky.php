<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_pelajaran_rizky', function (Blueprint $table) {
            $table->id('id_pelajaran');
            $table->string('kode_pelajaran', 20)->unique();
            $table->string('nama_pelajaran', 100);
            $table->integer('jumlah_jam');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_pelajaran_rizky');
    }
};