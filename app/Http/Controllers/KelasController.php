<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    public function index () {
        $kelas = Kelas::all();
        return view('kelas.index', compact('kelas'));
    }

    public function create() {
        return view('kelas.create');
    }

    public function store(Request $request) {

        $request->validate([
            'class_id' => 'required',
            'nama_kelas' => 'required',
            'kapasitas' => 'required',
            'jadwal' => 'required',
            'instruktur_id' => 'required',
            'harga_kelas' => 'required',
         
        ]);


        HargaKelas::create([
            'class_id' => $request->class_id,
            'nama_kelas' => $request->nama_kelas,
            'kapasitas' => $request->kapasitas,
            'jadwal' => $request->jadwal,
            'instruktur_id' => $request->instruktur_id,
            'harga_kelas' => $request->harga_kelas,
        ]);
    }
}
