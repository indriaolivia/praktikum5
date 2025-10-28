<?php

namespace App\Http\Controllers;
use App\Models\DaftarTamu;
use Illuminate\Http\Request;

class DaftarTamuController extends Controller
{
    // Tampilkan form input tamu
    public function form()
    {
        return view('form_tamu');
    }

    // Simpan data tamu ke database
    public function simpan(Request $request)
    {
        DaftarTamu::create([
            'nomor_tamu' => $request->nomor_tamu,
            'nomor_kamar' => $request->nomor_kamar,
            'tanggal_checkin' => $request->tanggal_checkin,
            'tanggal_checkout' => $request->tanggal_checkout,
            'status_pembayaran' => $request->status_pembayaran,
        ]);

        return redirect()->route('tamu.daftar')->with('success', 'Data tamu berhasil disimpan!');
    }

    // Menampilkan daftar tamu
    public function daftar()
    {
        $data = DaftarTamu::all();
        return view('daftartamu', ['daftartamu' => $data]);
    }
}
