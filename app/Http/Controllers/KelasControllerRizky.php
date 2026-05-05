<?php

namespace App\Http\Controllers;

use App\Models\KelasRizky;
use Illuminate\Http\Request;

class KelasControllerRizky extends Controller
{
    public function index()
    {
        $data = KelasRizky::all();
        return view('kelas_rizky', compact('data'));
    }
}