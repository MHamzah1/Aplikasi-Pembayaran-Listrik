<?php

namespace App\Http\Controllers;

use App\Models\Penggunaan;
use App\Models\Pelanggan;
use App\Models\Tagihan;
use Illuminate\Http\Request;

class PenggunaanController extends Controller
{
    public function index()
    {
        $penggunaans = Penggunaan::with('pelanggan')->get();
        return view('penggunaan.index', compact('penggunaans'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::all();
        return view('penggunaan.create', compact('pelanggans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2000',
            'meter_awal' => 'required|integer|min:0',
            'meter_akhir' => 'required|integer|gte:meter_awal',
        ]);

        $penggunaan = Penggunaan::create($request->all());

        // Buat tagihan otomatis
        $jumlah_meter = $request->meter_akhir - $request->meter_awal;
        Tagihan::create([
            'id_penggunaan' => $penggunaan->id_penggunaan,
            'id_pelanggan' => $request->id_pelanggan,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'jumlah_meter' => $jumlah_meter,
            'status' => 'belum_bayar',
        ]);

        return redirect()->route('penggunaan.index')->with('success', 'Penggunaan berhasil ditambahkan!');
    }

    public function edit(Penggunaan $penggunaan)
    {
        $pelanggans = Pelanggan::all();
        return view('penggunaan.edit', compact('penggunaan', 'pelanggans'));
    }

    public function update(Request $request, Penggunaan $penggunaan)
    {
        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2000',
            'meter_awal' => 'required|integer|min:0',
            'meter_akhir' => 'required|integer|gte:meter_awal',
        ]);

        $penggunaan->update($request->all());

        // Update tagihan terkait
        if ($penggunaan->tagihan) {
            $jumlah_meter = $request->meter_akhir - $request->meter_awal;
            $penggunaan->tagihan->update([
                'id_pelanggan' => $request->id_pelanggan,
                'bulan' => $request->bulan,
                'tahun' => $request->tahun,
                'jumlah_meter' => $jumlah_meter,
            ]);
        }

        return redirect()->route('penggunaan.index')->with('success', 'Penggunaan berhasil diupdate!');
    }

    public function destroy(Penggunaan $penggunaan)
    {
        $penggunaan->delete();
        return redirect()->route('penggunaan.index')->with('success', 'Penggunaan berhasil dihapus!');
    }
}
