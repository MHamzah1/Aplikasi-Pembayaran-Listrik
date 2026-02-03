@extends('layouts.app-simple')

@section('title', 'Data Tagihan')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Data Tagihan</h2>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. KWH</th>
                <th>Nama Pelanggan</th>
                <th>Bulan/Tahun</th>
                <th>Jumlah Meter (kWh)</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tagihans as $index => $tagihan)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $tagihan->pelanggan->nomor_kwh }}</td>
                <td>{{ $tagihan->pelanggan->nama_pelanggan }}</td>
                <td>{{ $tagihan->bulan }}/{{ $tagihan->tahun }}</td>
                <td>{{ number_format($tagihan->jumlah_meter) }} kWh</td>
                <td>
                    @if($tagihan->status == 'sudah_bayar')
                        <span class="badge badge-success">Lunas</span>
                    @else
                        <span class="badge badge-warning">Belum Bayar</span>
                    @endif
                </td>
                <td class="action-buttons">
                    <a href="{{ route('tagihan.show', $tagihan->id_tagihan) }}" class="btn btn-info">Detail</a>
                    @if($tagihan->status == 'belum_bayar')
                        <a href="{{ route('pembayaran.create', $tagihan->id_tagihan) }}" class="btn btn-success">Bayar</a>
                    @endif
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
