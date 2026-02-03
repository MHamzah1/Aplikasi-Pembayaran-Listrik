<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class TagihanController extends Controller
{
    public function index()
    {
        $tagihans = Tagihan::with(['pelanggan', 'penggunaan'])->get();
        return view('tagihan.index', compact('tagihans'));
    }

    public function show(Tagihan $tagihan)
    {
        $tagihan->load(['pelanggan.tarif', 'penggunaan']);
        return view('tagihan.show', compact('tagihan'));
    }
}
