<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\Admin;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayarans = Pembayaran::with(['tagihan', 'pelanggan', 'admin'])->get();
        return view('pembayaran.index', compact('pembayarans'));
    }

    public function create(Tagihan $tagihan)
    {
        $tagihan->load(['pelanggan.tarif', 'penggunaan']);
        $admins = Admin::all();
        
        // Hitung total bayar
        $tarif = $tagihan->pelanggan->tarif->tarifperkwh;
        $biaya_listrik = $tagihan->jumlah_meter * $tarif;
        $biaya_admin = 2500;
        $total_bayar = $biaya_listrik + $biaya_admin;

        return view('pembayaran.create', compact('tagihan', 'admins', 'biaya_listrik', 'biaya_admin', 'total_bayar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_tagihan' => 'required|exists:tagihan,id_tagihan',
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'id_user' => 'required|exists:admin,id_user',
            'total_bayar' => 'required|numeric',
        ]);

        $tagihan = Tagihan::find($request->id_tagihan);

        Pembayaran::create([
            'id_tagihan' => $request->id_tagihan,
            'id_pelanggan' => $request->id_pelanggan,
            'tanggal_pembayaran' => now(),
            'bulan_bayar' => $tagihan->bulan . '/' . $tagihan->tahun,
            'biaya_admin' => 2500,
            'total_bayar' => $request->total_bayar,
            'id_user' => $request->id_user,
        ]);

        // Update status tagihan
        $tagihan->update(['status' => 'sudah_bayar']);

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil!');
    }

    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load(['tagihan.penggunaan', 'pelanggan.tarif', 'admin']);
        return view('pembayaran.show', compact('pembayaran'));
    }
}
