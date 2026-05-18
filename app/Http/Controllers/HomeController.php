<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class HomeController extends Controller
{
    public function index()
    {
        $destacados = Producto::where('estado', 'activo')->take(4)->get();
        $ofertas = Producto::where('oferta', true)->take(4)->get();
        return view('home', compact('destacados', 'ofertas'));
    }

    public function somos()
    {
        return view('somos');
    }

    public function politicas()
    {
        return view('politicas');
    }
}
