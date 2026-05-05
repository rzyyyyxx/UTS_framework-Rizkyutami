<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_kurikulum_rizky', function (Blueprint $table) {
            $table->id('id_kurikulum');
            $table->string('kode_kurikulum', 20)->unique();
            $table->string('nama_kurikulum', 100);
            $table->integer('tahun_ajaran');
            $table->boolean('is_aktif')->default(false);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_kurikulum_rizky');
    }
};