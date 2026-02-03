@extends('layouts.app-simple')

@section('title', 'Detail Tagihan')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Detail Tagihan</h2>
        <a href="{{ route('tagihan.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    <table>
        <tr>
            <th style="width: 200px;">ID Tagihan</th>
            <td>{{ $tagihan->id_tagihan }}</td>
        </tr>
        <tr>
            <th>No. KWH</th>
            <td>{{ $tagihan->pelanggan->nomor_kwh }}</td>
        </tr>
        <tr>
            <th>Nama Pelanggan</th>
            <td>{{ $tagihan->pelanggan->nama_pelanggan }}</td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td>{{ $tagihan->pelanggan->alamat }}</td>
        </tr>
        <tr>
            <th>Tarif</th>
            <td>{{ $tagihan->pelanggan->tarif->daya }} VA - Rp {{ number_format($tagihan->pelanggan->tarif->tarifperkwh, 0, ',', '.') }}/kWh</td>
        </tr>
        <tr>
            <th>Periode</th>
            <td>{{ $tagihan->bulan }}/{{ $tagihan->tahun }}</td>
        </tr>
        <tr>
            <th>Meter Awal</th>
            <td>{{ number_format($tagihan->penggunaan->meter_awal) }}</td>
        </tr>
        <tr>
            <th>Meter Akhir</th>
            <td>{{ number_format($tagihan->penggunaan->meter_akhir) }}</td>
        </tr>
        <tr>
            <th>Jumlah Pemakaian</th>
            <td><strong>{{ number_format($tagihan->jumlah_meter) }} kWh</strong></td>
        </tr>
        <tr>
            <th>Biaya Listrik</th>
            <td>Rp {{ number_format($tagihan->jumlah_meter * $tagihan->pelanggan->tarif->tarifperkwh, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Biaya Admin</th>
            <td>Rp 2.500</td>
        </tr>
        <tr>
            <th>Total Tagihan</th>
            <td><strong style="color: #e74c3c; font-size: 1.2em;">Rp {{ number_format(($tagihan->jumlah_meter * $tagihan->pelanggan->tarif->tarifperkwh) + 2500, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <th>Status</th>
            <td>
                @if($tagihan->status == 'sudah_bayar')
                    <span class="badge badge-success">Lunas</span>
                @else
                    <span class="badge badge-warning">Belum Bayar</span>
                @endif
            </td>
        </tr>
    </table>

    @if($tagihan->status == 'belum_bayar')
    <div style="margin-top: 20px;">
        <a href="{{ route('pembayaran.create', $tagihan->id_tagihan) }}" class="btn btn-success">Bayar Sekarang</a>
    </div>
    @endif
</div>
@endsection
