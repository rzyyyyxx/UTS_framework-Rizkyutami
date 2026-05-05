@extends('layouts.master_rizky')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <h2>🏠 Dashboard</h2>
</div>

<div class="stats">
    <div class="stat-card"><h3>Kurikulum</h3><div class="number">{{ $kurikulumCount ?? 0 }}</div></div>
    <div class="stat-card"><h3>Kelas</h3><div class="number">{{ $kelasCount ?? 0 }}</div></div>
    <div class="stat-card"><h3>Jadwal</h3><div class="number">{{ $jadwalCount ?? 0 }}</div></div>
    <div class="stat-card"><h3>Nilai</h3><div class="number">{{ $nilaiCount ?? 0 }}</div></div>
</div>

<div style="background:white; padding:20px; border-radius:8px; margin-top:20px;">
    <h3>Selamat Datang di Aplikasi SIAKAD</h3>
    <p style="margin-top:10px;">Gunakan menu di samping untuk mengelola data kurikulum, kelas, jadwal, dan nilai.</p>
    <hr style="margin:15px 0;">
    <p><strong>Nama:</strong> Rizky Utami</p>
    <p><strong>Mata Kuliah:</strong> Pemrograman Framework</p>
    <p><strong>UTS - 05 Mei 2026</strong></p>
</div>
@endsection