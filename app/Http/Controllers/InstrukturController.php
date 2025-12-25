<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Instruktur;

class InstrukturController extends Controller
{
    public function index() {
        $instruktur =  Instruktur::all();
        return view('instruktur.index', compact('instruktur'));
    }

    public function create() {
        return view('instruktur.create');

    }

    public function store(Request $request) {
        
        $request->validate([
            'nama' => 'required',
            'spesialisasi' => 'required',
            'no_telepon' => 'required',
            'email' => 'required',
            'pengalaman' => 'required',
            'sertifikasi' => 'required',
    
        ]);

        Instruktur::create([
            'nama' => $request->nama,
            'spesialisasi' => $request->spesialisasi,
            'no_telepon' => $request->no_telepon,
            'email' => $request->email,
            'pengalaman' => $request->pengalaman,
            'sertifikasi' => $request->sertifikasi,
      
        ]);

        return redirect()->route('instruktur.index');
}
}
