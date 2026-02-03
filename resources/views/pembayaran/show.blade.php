@extends('layouts.app-simple')

@section('title', 'Detail Pembayaran')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Bukti Pembayaran</h2>
        <a href="{{ route('pembayaran.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    <div style="text-align: center; margin-bottom: 30px;">
        <h1 style="color: #27ae60;">✓ LUNAS</h1>
    </div>

    <table>
        <tr>
            <th style="width: 200px;">No. Pembayaran</th>
            <td>{{ $pembayaran->id_pembayaran }}</td>
        </tr>
        <tr>
            <th>Tanggal Pembayaran</th>
            <td>{{ $pembayaran->tanggal_pembayaran->format('d F Y') }}</td>
        </tr>
        <tr>
            <th>No. KWH</th>
            <td>{{ $pembayaran->pelanggan->nomor_kwh }}</td>
        </tr>
        <tr>
            <th>Nama Pelanggan</th>
            <td>{{ $pembayaran->pelanggan->nama_pelanggan }}</td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td>{{ $pembayaran->pelanggan->alamat }}</td>
        </tr>
        <tr>
            <th>Tarif</th>
            <td>{{ $pembayaran->pelanggan->tarif->daya }} VA</td>
        </tr>
        <tr>
            <th>Periode</th>
            <td>{{ $pembayaran->bulan_bayar }}</td>
        </tr>
        <tr>
            <th>Jumlah Pemakaian</th>
            <td>{{ number_format($pembayaran->tagihan->jumlah_meter) }} kWh</td>
        </tr>
        <tr>
            <th>Biaya Listrik</th>
            <td>Rp {{ number_format($pembayaran->total_bayar - $pembayaran->biaya_admin, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Biaya Admin</th>
            <td>Rp {{ number_format($pembayaran->biaya_admin, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Total Bayar</th>
            <td><strong style="color: #27ae60; font-size: 1.3em;">Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <th>Petugas</th>
            <td>{{ $pembayaran->admin->nama_admin }}</td>
        </tr>
    </table>

    <div style="margin-top: 30px; text-align: center;">
        <button onclick="window.print()" class="btn btn-primary">Cetak Bukti Pembayaran</button>
    </div>
</div>
@endsection
