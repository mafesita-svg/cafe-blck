<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $baseDatos = DB::selectOne('SELECT DATABASE() AS nombre')->nombre;

        return view('home', compact('baseDatos'));
    }
}