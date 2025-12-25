<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PromoDanDiskon;

class PromoDanDiskonController extends Controller
{
     public function index() {
        $promodandiskon = PromoDanDiskon::all();
        return view('promodandiskon.index', compact('promodandiskon'));
    }
}
