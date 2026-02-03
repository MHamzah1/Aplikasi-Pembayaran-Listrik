<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Tarif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggans = Pelanggan::with('tarif')->get();
        return view('pelanggan.index', compact('pelanggans'));
    }

    public function create()
    {
        $tarifs = Tarif::all();
        return view('pelanggan.create', compact('tarifs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:pelanggan|max:50',
            'password' => 'required|min:6',
            'nomor_kwh' => 'required|unique:pelanggan|max:20',
            'nama_pelanggan' => 'required|max:100',
            'alamat' => 'required',
            'id_tarif' => 'required|exists:tarif,id_tarif',
        ]);

        $data = $request->all();
        $data['password'] = Hash::make($request->password);

        Pelanggan::create($data);
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    public function edit(Pelanggan $pelanggan)
    {
        $tarifs = Tarif::all();
        return view('pelanggan.edit', compact('pelanggan', 'tarifs'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $request->validate([
            'username' => 'required|max:50|unique:pelanggan,username,' . $pelanggan->id_pelanggan . ',id_pelanggan',
            'nomor_kwh' => 'required|max:20|unique:pelanggan,nomor_kwh,' . $pelanggan->id_pelanggan . ',id_pelanggan',
            'nama_pelanggan' => 'required|max:100',
            'alamat' => 'required',
            'id_tarif' => 'required|exists:tarif,id_tarif',
        ]);

        $data = $request->all();
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']);
        }

        $pelanggan->update($data);
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil diupdate!');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil dihapus!');
    }
}
