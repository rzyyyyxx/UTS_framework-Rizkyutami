@extends('layouts.master_rizky')

@section('title', 'Data Jadwal')

@section('content')
<div class="page-header">
    <h2>📅 Data Jadwal Pelajaran</h2>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Kode Jadwal</th>
            <th>Kelas</th>
            <th>Pelajaran</th>
            <th>Guru</th>
            <th>Hari</th>
            <th>Jam Mulai</th>
            <th>Jam Selesai</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $item)
        <tr>
            <td>{{ $item->id_jadwal }}</td>
            <td>{{ $item->kode_jadwal }}</td>
            <td>{{ $item->kelas->nama_kelas ?? '-' }}</td>
            <td>{{ $item->pelajaran->nama_pelajaran ?? '-' }}</td>
            <td>{{ $item->guru->nama_guru ?? '-' }}</td>
            <td>{{ $item->hari }}</td>
            <td>{{ $item->jam_mulai }}</td>
            <td>{{ $item->jam_selesai }}</td>
        </tr>
        @empty
            <tr class="empty-data">
                <td colspan="8">Belum ada data jadwal</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection