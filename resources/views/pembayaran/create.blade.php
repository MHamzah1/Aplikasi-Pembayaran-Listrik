@extends('layouts.app-simple')

@section('title', 'Proses Pembayaran')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Proses Pembayaran</h2>
        <a href="{{ route('tagihan.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    <h3 style="margin-bottom: 20px;">Informasi Tagihan</h3>
    <table style="margin-bottom: 30px;">
        <tr>
            <th style="width: 200px;">No. KWH</th>
            <td>{{ $tagihan->pelanggan->nomor_kwh }}</td>
        </tr>
        <tr>
            <th>Nama Pelanggan</th>
            <td>{{ $tagihan->pelanggan->nama_pelanggan }}</td>
        </tr>
        <tr>
            <th>Periode</th>
            <td>{{ $tagihan->bulan }}/{{ $tagihan->tahun }}</td>
        </tr>
        <tr>
            <th>Jumlah Pemakaian</th>
            <td>{{ number_format($tagihan->jumlah_meter) }} kWh</td>
        </tr>
        <tr>
            <th>Tarif/kWh</th>
            <td>Rp {{ number_format($tagihan->pelanggan->tarif->tarifperkwh, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Biaya Listrik</th>
            <td>Rp {{ number_format($biaya_listrik, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Biaya Admin</th>
            <td>Rp {{ number_format($biaya_admin, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Total Bayar</th>
            <td><strong style="color: #27ae60; font-size: 1.3em;">Rp {{ number_format($total_bayar, 0, ',', '.') }}</strong></td>
        </tr>
    </table>

    <form action="{{ route('pembayaran.store') }}" method="POST">
        @csrf
        <input type="hidden" name="id_tagihan" value="{{ $tagihan->id_tagihan }}">
        <input type="hidden" name="id_pelanggan" value="{{ $tagihan->id_pelanggan }}">
        <input type="hidden" name="total_bayar" value="{{ $total_bayar }}">

        <div class="form-group">
            <label for="id_user">Petugas / Admin</label>
            <select name="id_user" id="id_user" required>
                <option value="">-- Pilih Petugas --</option>
                @foreach($admins as $admin)
                    <option value="{{ $admin->id_user }}">{{ $admin->nama_admin }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success" onclick="return confirm('Konfirmasi pembayaran?')">Proses Pembayaran</button>
    </form>
</div>
@endsection
