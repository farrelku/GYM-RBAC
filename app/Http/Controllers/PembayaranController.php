<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembayaran;

class PembayaranController extends Controller
{
     public function index()
{
    $pembayaran = Pembayaran::cursor(); // bukan all()

    return view('pembayaran1.index', compact('pembayaran'));
}
}
