<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PelajaranRizky extends Model
{
    use HasFactory;
    protected $table = 't_pelajaran_rizky';
    protected $primaryKey = 'id_pelajaran';
    protected $fillable = ['kode_pelajaran', 'nama_pelajaran', 'jumlah_jam'];
}