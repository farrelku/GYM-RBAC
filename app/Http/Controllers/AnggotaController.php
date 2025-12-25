<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;

class AnggotaController extends Controller
{
    public function index() {
        $anggota = Anggota::all();
        return view('anggota.index', compact('anggota'));
    }

    public function create() {
        return view('anggota.create');
    }

    public function store(Request $request) {
        
        $request->validate([
            'nama_anggota' => 'required',
            'alamat' => 'required',
            'no_telepon' => 'required',
            'jenis_anggota' => 'required',
            'tanggal_mulai' => 'required',
            'tanggal_kadaluarsa' => 'required',
            'status_anggota' => 'required'
        ]);

        Anggota::create([
            'nama' => $request->nama_anggota,
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
            'jenis_anggota' => $request->jenis_anggota,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_kadaluarsa' => $request->tanggal_kadaluarsa,
            'status_anggota' => $request->status_anggota,
        ]);

        return redirect()->route('anggota.index');
    }

    
}
