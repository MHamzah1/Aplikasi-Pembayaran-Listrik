@extends('layouts.app-simple')

@section('title', 'Data Tarif')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Data Tarif</h2>
        <a href="{{ route('tarif.create') }}" class="btn btn-primary">+ Tambah Tarif</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Tarif</th>
                <th>Daya (VA)</th>
                <th>Tarif/kWh</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tarifs as $index => $tarif)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $tarif->id_tarif }}</td>
                <td>{{ number_format($tarif->daya) }} VA</td>
                <td>Rp {{ number_format($tarif->tarifperkwh, 0, ',', '.') }}</td>
                <td class="action-buttons">
                    <a href="{{ route('tarif.edit', $tarif->id_tarif) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('tarif.destroy', $tarif->id_tarif) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
