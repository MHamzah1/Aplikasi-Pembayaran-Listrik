@extends('layouts.app-simple')

@section('title', 'Data Pembayaran')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Data Pembayaran</h2>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>No. KWH</th>
                <th>Nama Pelanggan</th>
                <th>Bulan Bayar</th>
                <th>Total Bayar</th>
                <th>Petugas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pembayarans as $index => $pembayaran)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $pembayaran->tanggal_pembayaran->format('d/m/Y') }}</td>
                <td>{{ $pembayaran->pelanggan->nomor_kwh }}</td>
                <td>{{ $pembayaran->pelanggan->nama_pelanggan }}</td>
                <td>{{ $pembayaran->bulan_bayar }}</td>
                <td>Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}</td>
                <td>{{ $pembayaran->admin->nama_admin }}</td>
                <td>
                    <a href="{{ route('pembayaran.show', $pembayaran->id_pembayaran) }}" class="btn btn-info">Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center;">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
