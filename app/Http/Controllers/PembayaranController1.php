<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembayaran1;

class PembayaranController1 extends Controller
{
    public function index()
{
    $pembayaran = Pembayaran1::cursor(); // bukan all()

    return view('pembayaran.index', compact('pembayaran'));
}

}
