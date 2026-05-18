<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Categoria;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Producto::query();
        if ($request->has('category')) {
            $query->where('id_categoria', $request->category);
        }
        if ($request->has('search')) {
            $query->where('nombre_producto', 'like', '%' . $request->search . '%');
        }
        $productos = $query->get();
        $categorias = Categoria::all();
        return view('tienda', compact('productos', 'categorias'));
    }

    public function show($id)
    {
        $producto = Producto::with('reseñas')->findOrFail($id);
        return view('producto', compact('producto'));
    }
}
