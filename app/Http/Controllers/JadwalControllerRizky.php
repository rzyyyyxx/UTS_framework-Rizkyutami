<?php

namespace App\Http\Controllers;

use App\Models\JadwalRizky;
use Illuminate\Http\Request;

class JadwalControllerRizky extends Controller
{
    public function index()
    {
        $data = JadwalRizky::with(['kelas', 'pelajaran', 'guru'])->get();
        return view('jadwal_rizky', compact('data'));
    }
}