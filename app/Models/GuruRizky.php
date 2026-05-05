<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuruRizky extends Model
{
    use HasFactory;
    protected $table = 't_guru_rizky';
    protected $primaryKey = 'id_guru';
    protected $fillable = ['nip', 'nama_guru', 'mata_pelajaran'];
}