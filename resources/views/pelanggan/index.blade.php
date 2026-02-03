@extends('layouts.app-simple')

@section('title', 'Data Pelanggan')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Data Pelanggan</h2>
        <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">+ Tambah Pelanggan</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. KWH</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Alamat</th>
                <th>Tarif</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pelanggans as $index => $pelanggan)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $pelanggan->nomor_kwh }}</td>
                <td>{{ $pelanggan->nama_pelanggan }}</td>
                <td>{{ $pelanggan->username }}</td>
                <td>{{ Str::limit($pelanggan->alamat, 30) }}</td>
                <td>{{ $pelanggan->tarif->daya }} VA</td>
                <td class="action-buttons">
                    <a href="{{ route('pelanggan.edit', $pelanggan->id_pelanggan) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('pelanggan.destroy', $pelanggan->id_pelanggan) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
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
