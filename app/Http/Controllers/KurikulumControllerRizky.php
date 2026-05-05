<?php

namespace App\Http\Controllers;

use App\Models\KurikulumRizky;
use Illuminate\Http\Request;

class KurikulumControllerRizky extends Controller
{
    public function index()
    {
        $data = KurikulumRizky::all();
        
        // Jika data kosong, buat data dummy untuk testing
        if ($data->isEmpty()) {
            KurikulumRizky::create([
                'kode_kurikulum' => 'KUR2013',
                'nama_kurikulum' => 'Kurikulum 2013',
                'tahun_ajaran' => 2024,
                'is_aktif' => true,
                'keterangan' => 'Kurikulum Nasional'
            ]);
            KurikulumRizky::create([
                'kode_kurikulum' => 'KURMER',
                'nama_kurikulum' => 'Kurikulum Merdeka',
                'tahun_ajaran' => 2025,
                'is_aktif' => false,
                'keterangan' => 'Kurikulum Baru'
            ]);
            $data = KurikulumRizky::all();
        }
        
        return view('kurikulum_rizky', compact('data'));
    }
}