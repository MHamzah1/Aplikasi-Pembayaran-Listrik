<?php

namespace App\Http\Controllers;

use App\Models\Tarif;
use Illuminate\Http\Request;

class TarifController extends Controller
{
    public function index()
    {
        $tarifs = Tarif::all();
        return view('tarif.index', compact('tarifs'));
    }

    public function create()
    {
        return view('tarif.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'daya' => 'required|integer',
            'tarifperkwh' => 'required|numeric',
        ]);

        Tarif::create($request->all());
        return redirect()->route('tarif.index')->with('success', 'Tarif berhasil ditambahkan!');
    }

    public function edit(Tarif $tarif)
    {
        return view('tarif.edit', compact('tarif'));
    }

    public function update(Request $request, Tarif $tarif)
    {
        $request->validate([
            'daya' => 'required|integer',
            'tarifperkwh' => 'required|numeric',
        ]);

        $tarif->update($request->all());
        return redirect()->route('tarif.index')->with('success', 'Tarif berhasil diupdate!');
    }

    public function destroy(Tarif $tarif)
    {
        $tarif->delete();
        return redirect()->route('tarif.index')->with('success', 'Tarif berhasil dihapus!');
    }
}
