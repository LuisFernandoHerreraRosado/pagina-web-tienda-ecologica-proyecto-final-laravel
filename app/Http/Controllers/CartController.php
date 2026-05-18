<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }
        return view('carrito', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $producto = Producto::findOrFail($request->id_producto);
        $cantidad = $request->cantidad ?? 1;

        $cart = session()->get('cart', []);
        $id = $producto->id_producto;

        if(isset($cart[$id])) {
            $cart[$id]['cantidad'] += $cantidad;
        } else {
            $precio = $producto->oferta ? $producto->precio_oferta : $producto->precio;
            $cart[$id] = [
                "nombre" => $producto->nombre_producto,
                "cantidad" => $cantidad,
                "precio" => $precio,
                "imagen" => $producto->imagen
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Producto agregado al carrito!');
    }

    public function remove(Request $request)
    {
        if($request->id_producto) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id_producto])) {
                unset($cart[$request->id_producto]);
                session()->put('cart', $cart);
            }
            return redirect()->back()->with('success', 'Producto eliminado!');
        }
        return redirect()->back();
    }
}
