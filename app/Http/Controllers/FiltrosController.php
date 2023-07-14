<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FiltrosController extends Controller
{
    public function index()
    {
        return view('general.filtros.index');
    }
}
