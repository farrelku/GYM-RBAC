<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PersonalTraining;

class PersonalTrainingController extends Controller
{
    public function index() {
        $personaltraining = PersonalTraining::all();
        return view('personaltraining.index', compact('personaltraining'));
    }
}
