<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::all();
        return view('tugas', compact('mahasiswas'));
    }

    public function store(Request $request)
    {
        Mahasiswa::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'jurusan' => $request->jurusan
        ]);
        return redirect()->back();
    }

    public function hapusSemua()
    {
        Mahasiswa::truncate(); // Perintah saktinya Laravel buat bersihin tabel
        return redirect()->back();
    }
}