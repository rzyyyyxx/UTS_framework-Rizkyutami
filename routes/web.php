<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardControllerRizky;
use App\Http\Controllers\KurikulumControllerRizky;
use App\Http\Controllers\KelasControllerRizky;
use App\Http\Controllers\JadwalControllerRizky;
use App\Http\Controllers\NilaiControllerRizky;

// Halaman utama (Dashboard)
Route::get('/', [DashboardControllerRizky::class, 'index']);
Route::get('/dashboard_rizky', [DashboardControllerRizky::class, 'index']);

// Modul Kurikulum
Route::get('/kurikulum_rizky', [KurikulumControllerRizky::class, 'index']);

// Modul Kelas
Route::get('/kelas_rizky', [KelasControllerRizky::class, 'index']);

// Modul Jadwal
Route::get('/jadwal_rizky', [JadwalControllerRizky::class, 'index']);

// Modul Nilai
Route::get('/nilai_rizky', [NilaiControllerRizky::class, 'index']);