@extends('layouts.app-simple')

@section('title', 'Edit Level')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Edit Level</h2>
        <a href="{{ route('level.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    <form action="{{ route('level.update', $level->id_level) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="nama_level">Nama Level</label>
            <input type="text" name="nama_level" id="nama_level" value="{{ old('nama_level', $level->nama_level) }}" required>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>
@endsection
