<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RencanaDiet;

class RencanaDietController extends Controller
{
     public function index() {
        $rencanadiet = RencanaDiet::all();
        return view('rencanadiet.index', compact('rencanadiet'));
    }
}
