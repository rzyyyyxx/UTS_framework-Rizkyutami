<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KurikulumRizky extends Model
{
    use HasFactory;
    protected $table = 't_kurikulum_rizky';
    protected $primaryKey = 'id_kurikulum';
    protected $fillable = ['kode_kurikulum', 'nama_kurikulum', 'tahun_ajaran', 'is_aktif', 'keterangan'];
}