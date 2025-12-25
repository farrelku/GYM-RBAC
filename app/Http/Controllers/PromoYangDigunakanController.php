<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PromoYangDigunakan;

class PromoYangDigunakanController extends Controller
{
    public function index() {
        $promoyangdigunakan = PromoYangDigunakan::all();
        return view('promoyangdigunakan.index', compact('promoyangdigunakan'));
    }
}
