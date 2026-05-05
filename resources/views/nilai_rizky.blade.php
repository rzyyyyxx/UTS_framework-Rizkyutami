@extends('layouts.master_rizky')

@section('title', 'Data Nilai')

@section('content')
<div class="page-header">
    <h2>⭐ Data Nilai Siswa</h2>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Kode Nilai</th>
            <th>Siswa</th>
            <th>Pelajaran</th>
            <th>Tugas (20%)</th>
            <th>UTS (40%)</th>
            <th>UAS (40%)</th>
            <th>Nilai Akhir</th>
            <th>Grade</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $item)
        <tr>
            <td>{{ $item->id_nilai }}</td>
            <td>{{ $item->kode_nilai }}</td>
            <td>{{ $item->siswa->nama_siswa ?? '-' }}</td>
            <td>{{ $item->pelajaran->nama_pelajaran ?? '-' }}</td>
            <td>{{ $item->nilai_tugas }}</td>
            <td>{{ $item->nilai_uts }}</td>
            <td>{{ $item->nilai_uas }}</td>
            <td>{{ number_format($item->nilai_akhir, 2) }}</td>
            <td class="grade-{{ $item->grade }}">{{ $item->grade }}</td>
        </tr>
        @empty
            <tr class="empty-data">
                <td colspan="9">Belum ada data nilai</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection