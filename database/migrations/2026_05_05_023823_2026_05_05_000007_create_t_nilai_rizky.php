<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_nilai_rizky', function (Blueprint $table) {
            $table->id('id_nilai');
            $table->string('kode_nilai', 20)->unique();
            $table->unsignedBigInteger('id_siswa');
            $table->unsignedBigInteger('id_pelajaran');
            $table->unsignedBigInteger('id_kurikulum');
            $table->float('nilai_tugas')->default(0);
            $table->float('nilai_uts')->default(0);
            $table->float('nilai_uas')->default(0);
            $table->float('nilai_akhir')->nullable();
            $table->string('grade', 2)->nullable();
            $table->timestamps();

            $table->foreign('id_siswa')->references('id_siswa')->on('t_siswa_rizky');
            $table->foreign('id_pelajaran')->references('id_pelajaran')->on('t_pelajaran_rizky');
            $table->foreign('id_kurikulum')->references('id_kurikulum')->on('t_kurikulum_rizky');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_nilai_rizky');
    }
};