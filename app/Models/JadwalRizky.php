<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalRizky extends Model
{
    use HasFactory;
    protected $table = 't_jadwal_rizky';
    protected $primaryKey = 'id_jadwal';
    protected $fillable = ['kode_jadwal', 'id_kelas', 'id_pelajaran', 'id_guru', 'hari', 'jam_mulai', 'jam_selesai'];
    
    public function kelas()
    {
        return $this->belongsTo(KelasRizky::class, 'id_kelas');
    }
    
    public function pelajaran()
    {
        return $this->belongsTo(PelajaranRizky::class, 'id_pelajaran');
    }
    
    public function guru()
    {
        return $this->belongsTo(GuruRizky::class, 'id_guru');
    }
}