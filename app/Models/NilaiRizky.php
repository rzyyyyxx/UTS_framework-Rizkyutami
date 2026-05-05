<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiRizky extends Model
{
    use HasFactory;
    protected $table = 't_nilai_rizky';
    protected $primaryKey = 'id_nilai';
    protected $fillable = ['kode_nilai', 'id_siswa', 'id_pelajaran', 'id_kurikulum', 'nilai_tugas', 'nilai_uts', 'nilai_uas', 'nilai_akhir', 'grade'];
    
    protected static function booted()
    {
        static::saving(function ($nilai) {
            $nilai->nilai_akhir = ($nilai->nilai_tugas * 0.2) + ($nilai->nilai_uts * 0.4) + ($nilai->nilai_uas * 0.4);
            
            if ($nilai->nilai_akhir >= 85) $nilai->grade = 'A';
            elseif ($nilai->nilai_akhir >= 75) $nilai->grade = 'B';
            elseif ($nilai->nilai_akhir >= 65) $nilai->grade = 'C';
            elseif ($nilai->nilai_akhir >= 50) $nilai->grade = 'D';
            else $nilai->grade = 'E';
        });
    }
    
    public function siswa()
    {
        return $this->belongsTo(SiswaRizky::class, 'id_siswa');
    }
    
    public function pelajaran()
    {
        return $this->belongsTo(PelajaranRizky::class, 'id_pelajaran');
    }
}