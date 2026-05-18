<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedidos';
    protected $primaryKey = 'id_pedido';
    public $timestamps = false;

    protected $fillable = [
        'id_cliente', 'fecha_pedido', 'total', 'cantidad_pedido', 'método_pago', 'empresa_transporte', 'fecha_envio', 'dirección_envio', 'fecha_creacion', 'frecha_modificacion', 'usuario_creacion', 'usuario_modificacion'
    ];
}
