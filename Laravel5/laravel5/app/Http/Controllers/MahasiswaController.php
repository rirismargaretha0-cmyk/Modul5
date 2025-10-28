<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa; // Memanggil Model Mahasiswa
use Illuminate\Http\Request;
use Illuminate\Routing\Controller; // Pastikan menggunakan base Controller yang benar

class MahasiswaController extends Controller
{
    // Tampilkan form input
    public function form()
    {
        return view('form');
    }

    // Simpan data dari form (CREATE)
    public function simpan(Request $request)
    {
        Mahasiswa::create([
            'nama'    => $request->nama,
            'nim'     => $request->nim,
            'jurusan' => $request->jurusan,
        ]);

        return "Data mahasiswa berhasil disimpan!";
    }

    // Tampilkan daftar mahasiswa (READ)
    public function daftar()
    {
        $data = Mahasiswa::all();
        return view('mahasiswa', ['mahasiswa' => $data]);
    }
}