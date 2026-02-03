@extends('layouts.app-simple')

@section('title', 'Data Penggunaan')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Data Penggunaan Listrik</h2>
        <a href="{{ route('penggunaan.create') }}" class="btn btn-primary">+ Tambah Penggunaan</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Pelanggan</th>
                <th>Bulan/Tahun</th>
                <th>Meter Awal</th>
                <th>Meter Akhir</th>
                <th>Pemakaian (kWh)</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penggunaans as $index => $penggunaan)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $penggunaan->pelanggan->nama_pelanggan }}</td>
                <td>{{ $penggunaan->bulan }}/{{ $penggunaan->tahun }}</td>
                <td>{{ number_format($penggunaan->meter_awal) }}</td>
                <td>{{ number_format($penggunaan->meter_akhir) }}</td>
                <td><strong>{{ number_format($penggunaan->meter_akhir - $penggunaan->meter_awal) }} kWh</strong></td>
                <td class="action-buttons">
                    <a href="{{ route('penggunaan.edit', $penggunaan->id_penggunaan) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('penggunaan.destroy', $penggunaan->id_penggunaan) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
