<?php

namespace App\Http\Controllers;

use App\Models\KurikulumRizky;
use App\Models\KelasRizky;
use App\Models\JadwalRizky;
use App\Models\NilaiRizky;

class DashboardControllerRizky extends Controller
{
    public function index()
    {
        $kurikulumCount = KurikulumRizky::count();
        $kelasCount = KelasRizky::count();
        $jadwalCount = JadwalRizky::count();
        $nilaiCount = NilaiRizky::count();
        
        return view('dashboard_rizky', compact('kurikulumCount', 'kelasCount', 'jadwalCount', 'nilaiCount'));
    }
}