<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembelian;
use App\Models\Pembeli; // Pastikan model Pembeli sudah ada

class PembelianController extends Controller
{
    public function create()
    {
        // Ambil data semua pembeli untuk isi dropdown/select
        $pembelis = Pembeli::all();
        return view('admin.pembelian.create', compact('pembelis'));
    }

    public function store(Request $request)
    {
        // 1. Validasi data
        $request->validate([
            'pembeli_id' => 'required',
            'tanggal_pembelian' => 'required|date',
            'total_harga' => 'required|numeric',
        ]);

        // 2. Simpan ke database
        Pembelian::create([
            'pembeli_id' => $request->pembeli_id,
            'tanggal_pembelian' => $request->tanggal_pembelian,
            'total_harga' => $request->total_harga,
        ]);

        // 3. Kembali ke halaman list dengan pesan sukses
        return redirect()->route('pembelian.index')->with('success', 'Transaksi berhasil disimpan!');
    }
}