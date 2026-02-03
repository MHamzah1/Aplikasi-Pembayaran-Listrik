@extends('layouts.app-simple')

@section('title', 'Tambah Pelanggan')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Tambah Pelanggan</h2>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    <form action="{{ route('pelanggan.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nomor_kwh">Nomor KWH</label>
            <input type="text" name="nomor_kwh" id="nomor_kwh" value="{{ old('nomor_kwh') }}" required>
        </div>

        <div class="form-group">
            <label for="nama_pelanggan">Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" id="nama_pelanggan" value="{{ old('nama_pelanggan') }}" required>
        </div>

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" value="{{ old('username') }}" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea name="alamat" id="alamat" rows="3" required>{{ old('alamat') }}</textarea>
        </div>

        <div class="form-group">
            <label for="id_tarif">Tarif</label>
            <select name="id_tarif" id="id_tarif" required>
                <option value="">-- Pilih Tarif --</option>
                @foreach($tarifs as $tarif)
                    <option value="{{ $tarif->id_tarif }}" {{ old('id_tarif') == $tarif->id_tarif ? 'selected' : '' }}>
                        {{ $tarif->daya }} VA - Rp {{ number_format($tarif->tarifperkwh, 0, ',', '.') }}/kWh
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
