<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Layanan; // Pastikan kamu sudah buat Model Layanan

class LayananController extends Controller
{
    /**
     * Menampilkan daftar layanan untuk Owner & Pegawai
     */
    public function index()
    {
        // Mengambil semua data dari tabel layanans
        $layanans = Layanan::all();

        // Mengirim data ke view layanan/index.blade.php
        return view('layanan.index', compact('layanans'));
    }

    /**
     * Menyimpan layanan baru (Khusus Owner)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required',
            'harga' => 'required|numeric',
            'satuan' => 'required',
            'estimasi_hari' => 'required|numeric',
        ]);

        Layanan::create($request->all());

        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil ditambahkan!');
    }

    /**
     * Menghapus layanan (Khusus Owner)
     */
    public function destroy($id)
    {
        $layanan = Layanan::findOrFail($id);
        $layanan->delete();

        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil dihapus!');
    }
}