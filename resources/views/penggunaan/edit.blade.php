@extends('layouts.app-simple')

@section('title', 'Edit Penggunaan')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Edit Penggunaan Listrik</h2>
        <a href="{{ route('penggunaan.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    <form action="{{ route('penggunaan.update', $penggunaan->id_penggunaan) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="id_pelanggan">Pelanggan</label>
            <select name="id_pelanggan" id="id_pelanggan" required>
                <option value="">-- Pilih Pelanggan --</option>
                @foreach($pelanggans as $pelanggan)
                    <option value="{{ $pelanggan->id_pelanggan }}" {{ old('id_pelanggan', $penggunaan->id_pelanggan) == $pelanggan->id_pelanggan ? 'selected' : '' }}>
                        {{ $pelanggan->nomor_kwh }} - {{ $pelanggan->nama_pelanggan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="bulan">Bulan</label>
            <select name="bulan" id="bulan" required>
                <option value="">-- Pilih Bulan --</option>
                @for($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ old('bulan', $penggunaan->bulan) == $i ? 'selected' : '' }}>
                        {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                    </option>
                @endfor
            </select>
        </div>

        <div class="form-group">
            <label for="tahun">Tahun</label>
            <input type="number" name="tahun" id="tahun" value="{{ old('tahun', $penggunaan->tahun) }}" min="2000" required>
        </div>

        <div class="form-group">
            <label for="meter_awal">Meter Awal</label>
            <input type="number" name="meter_awal" id="meter_awal" value="{{ old('meter_awal', $penggunaan->meter_awal) }}" min="0" required>
        </div>

        <div class="form-group">
            <label for="meter_akhir">Meter Akhir</label>
            <input type="number" name="meter_akhir" id="meter_akhir" value="{{ old('meter_akhir', $penggunaan->meter_akhir) }}" min="0" required>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>
@endsection
