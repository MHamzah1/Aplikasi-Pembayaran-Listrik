@extends('layouts.app-simple')

@section('title', 'Edit Tarif')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Edit Tarif</h2>
        <a href="{{ route('tarif.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    <form action="{{ route('tarif.update', $tarif->id_tarif) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="daya">Daya (VA)</label>
            <input type="number" name="daya" id="daya" value="{{ old('daya', $tarif->daya) }}" required>
        </div>

        <div class="form-group">
            <label for="tarifperkwh">Tarif per kWh (Rp)</label>
            <input type="number" name="tarifperkwh" id="tarifperkwh" value="{{ old('tarifperkwh', $tarif->tarifperkwh) }}" step="0.01" required>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>
@endsection
