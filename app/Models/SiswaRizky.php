<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiswaRizky extends Model
{
    use HasFactory;
    protected $table = 't_siswa_rizky';
    protected $primaryKey = 'id_siswa';
    protected $fillable = ['nis', 'nama_siswa', 'kelas'];
}