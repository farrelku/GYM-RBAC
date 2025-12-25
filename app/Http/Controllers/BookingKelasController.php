<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BookingKelas;

class BookingKelasController extends Controller
{
    public function index()
    {
        $bookingkelas = BookingKelas::all();
        return view('bookingkelas.index', compact('bookingkelas'));
    }

    public function create() {
        return view('bookingkelas.create');
    }

     public function store(Request $request) {

        $request->validate([
            'booking_id' => 'required',
            'member_id' => 'required',
            'class_id' => 'required',
            'tanggal_booking' => 'required',
            'status' => 'required',
         
        ]);


        BookingKelas::create([
            'booking_id' => $request->booking_id,
            'member_id' => $request->member_id,
            'class_id' => $request->class_id,
            'tanggal_booking' => $request->tanggal_booking,
            'status' => $request->status,
        ]);
    }
}
