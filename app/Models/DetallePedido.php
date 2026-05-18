<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePedido extends Model
{
    protected $table = 'detalle_pedido';
    protected $primaryKey = 'id_detalle';
    public $timestamps = false;

    protected $fillable = [
        'id_pedido', 'id_producto', 'cantidad', 'precio_unitario', 'sub_total', 'fecha_creacion', 'frecha_modificacion', 'usuario_creacion', 'usuario_modificacion'
    ];
}
