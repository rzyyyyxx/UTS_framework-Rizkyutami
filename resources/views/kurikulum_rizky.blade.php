@extends('layouts.master_rizky')

@section('title', 'Data Kurikulum')

@section('content')
<div class="page-header">
    <h2>📖 Data Kurikulum</h2>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Kode Kurikulum</th>
            <th>Nama Kurikulum</th>
            <th>Tahun Ajaran</th>
            <th>Status</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $item)
        <tr>
            <td>{{ $item->id_kurikulum }}</td>
            <td>{{ $item->kode_kurikulum }}</td>
            <td>{{ $item->nama_kurikulum }}</td>
            <td>{{ $item->tahun_ajaran }}</td>
            <td>
                <span class="badge {{ $item->is_aktif ? 'badge-active' : 'badge-inactive' }}">
                    {{ $item->is_aktif ? 'Aktif' : 'Tidak Aktif' }}
                </span>
            </td>
            <td>{{ $item->keterangan ?? '-' }}</td>
        </tr>
        @empty
            <tr class="empty-data">
                <td colspan="6">Belum ada data kurikulum</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection