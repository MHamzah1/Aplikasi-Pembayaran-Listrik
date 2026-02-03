@extends('layouts.app-simple')

@section('title', 'Data Level')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Data Level</h2>
        <a href="{{ route('level.create') }}" class="btn btn-primary">+ Tambah Level</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Level</th>
                <th>Nama Level</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($levels as $index => $level)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $level->id_level }}</td>
                <td>{{ $level->nama_level }}</td>
                <td class="action-buttons">
                    <a href="{{ route('level.edit', $level->id_level) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('level.destroy', $level->id_level) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center;">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
