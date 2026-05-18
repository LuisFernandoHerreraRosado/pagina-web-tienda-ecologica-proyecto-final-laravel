<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\Cliente;
use App\Models\Pago;
use Carbon\Carbon;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('tienda')->with('error', 'El carrito está vacío');
        }
        $total = 0;
        foreach($cart as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }
        return view('checkout', compact('cart', 'total'));
    }

    public function place(Request $request)
    {
        $cart = session()->get('cart', []);
        $total = 0;
        $cantidad_total = 0;
        foreach($cart as $item) {
            $total += $item['precio'] * $item['cantidad'];
            $cantidad_total += $item['cantidad'];
        }

        // Crear cliente ficticio o buscar existente
        $cliente = Cliente::create([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'correo' => $request->correo ?? 'anonimo@example.com',
            'teléfono' => $request->telefono,
            'fecha_registro' => Carbon::now(),
            'fecha_creacion' => Carbon::now(),
            'frecha_modificacion' => Carbon::now(),
            'usuario_creacion' => 'system',
            'usuario_modificacion' => 'system'
        ]);

        $pedido = Pedido::create([
            'id_cliente' => $cliente->id_cliente,
            'fecha_pedido' => Carbon::now(),
            'total' => $total,
            'cantidad_pedido' => $cantidad_total,
            'método_pago' => $request->metodo_pago ?? 'PayPal',
            'empresa_transporte' => 'EcoExpress',
            'fecha_envio' => Carbon::now()->addDays(2),
            'dirección_envio' => $request->direccion,
            'fecha_creacion' => Carbon::now(),
            'frecha_modificacion' => Carbon::now(),
            'usuario_creacion' => 'system',
            'usuario_modificacion' => 'system'
        ]);

        foreach($cart as $id => $details) {
            DetallePedido::create([
                'id_pedido' => $pedido->id_pedido,
                'id_producto' => $id,
                'cantidad' => $details['cantidad'],
                'precio_unitario' => $details['precio'],
                'sub_total' => $details['precio'] * $details['cantidad'],
                'fecha_creacion' => Carbon::now(),
                'frecha_modificacion' => Carbon::now(),
                'usuario_creacion' => 'system',
                'usuario_modificacion' => 'system'
            ]);
        }

        Pago::create([
            'id_pedido' => $pedido->id_pedido,
            'fecha_pago' => Carbon::now(),
            'monto' => $total,
            'tipo_pago' => $request->metodo_pago ?? 'PayPal',
            'estado_pago' => 'Completado',
            'fecha_creacion' => Carbon::now(),
            'frecha_modificacion' => Carbon::now(),
            'usuario_creacion' => 'system',
            'usuario_modificacion' => 'system'
        ]);

        session()->forget('cart');

        return redirect()->route('payment.success');
    }

    public function success()
    {
        return view('success');
    }
}
