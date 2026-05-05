<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KelasRizky extends Model
{
    use HasFactory;
    protected $table = 't_kelas_rizky';
    protected $primaryKey = 'id_kelas';
    protected $fillable = ['kode_kelas', 'nama_kelas', 'tingkat', 'jurusan', 'kapasitas'];
}