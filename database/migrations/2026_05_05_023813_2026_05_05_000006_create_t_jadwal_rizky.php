<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_jadwal_rizky', function (Blueprint $table) {
            $table->id('id_jadwal');
            $table->string('kode_jadwal', 20)->unique();
            $table->unsignedBigInteger('id_kelas');
            $table->unsignedBigInteger('id_pelajaran');
            $table->unsignedBigInteger('id_guru');
            $table->string('hari', 20);
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->timestamps();

            $table->foreign('id_kelas')->references('id_kelas')->on('t_kelas_rizky');
            $table->foreign('id_pelajaran')->references('id_pelajaran')->on('t_pelajaran_rizky');
            $table->foreign('id_guru')->references('id_guru')->on('t_guru_rizky');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_jadwal_rizky');
    }
};