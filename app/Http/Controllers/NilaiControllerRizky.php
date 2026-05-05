<?php

namespace App\Http\Controllers;

use App\Models\NilaiRizky;
use Illuminate\Http\Request;

class NilaiControllerRizky extends Controller
{
    public function index()
    {
        $data = NilaiRizky::with(['siswa', 'pelajaran'])->get();
        return view('nilai_rizky', compact('data'));
    }
}