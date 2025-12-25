<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AhliGizi;

class AhliGiziController extends Controller
{
    public function index() {
        $ahligizi = AhliGizi::all();
        return view('ahligizi.index', compact('ahligizi'));
    }

    public function create() {
        return view('ahligizi.create');
    }

    public function store(Request $request) {

        $request->validate([
            'nama' => 'required',
            'no_telepon' => 'required',
            'email' => 'required',
            'sertifikasi' => 'required',
            'spesialisasi' => 'required',
         
        ]);


        AhliGizi::create([
            'nama' => $request->nama,
            'no_telepon' => $request->no_telepon,
            'email' => $request->email,
            'sertifikasi' => $request->sertifikasi,
            'spesialisasi' => $request->spesialisasi,
        ]);
    }
}
