@extends('layouts.app-simple')

@section('title', 'Tambah Tarif')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Tambah Tarif</h2>
        <a href="{{ route('tarif.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    <form action="{{ route('tarif.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="daya">Daya (VA)</label>
            <input type="number" name="daya" id="daya" value="{{ old('daya') }}" required>
        </div>

        <div class="form-group">
            <label for="tarifperkwh">Tarif per kWh (Rp)</label>
            <input type="number" name="tarifperkwh" id="tarifperkwh" value="{{ old('tarifperkwh') }}" step="0.01" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
