@extends('layouts.master_rizky')

@section('title', 'Data Kelas')

@section('content')
<div class="page-header">
    <h2>🏫 Data Kelas</h2>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Kode Kelas</th>
            <th>Nama Kelas</th>
            <th>Tingkat</th>
            <th>Jurusan</th>
            <th>Kapasitas</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $item)
        <tr>
            <td>{{ $item->id_kelas }}</td>
            <td>{{ $item->kode_kelas }}</td>
            <td>{{ $item->nama_kelas }}</td>
            <td>{{ $item->tingkat }}</td>
            <td>{{ $item->jurusan }}</td>
            <td>{{ $item->kapasitas }} Siwa</td>
        </tr>
        @empty
            <tr class="empty-data">
                <td colspan="6">Belum ada data kelas</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection