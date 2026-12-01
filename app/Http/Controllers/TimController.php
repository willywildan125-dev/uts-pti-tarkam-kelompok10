<?php

namespace App\Http\Controllers;

use App\Models\Tim;

class TimController extends Controller
{
    public function index()
    {
        $tims = Tim::orderBy('Nama_tim')->get();

        return view('tim.index', compact('tims'));
    }
}