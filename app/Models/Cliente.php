<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';
    protected $primaryKey = 'id_cliente';
    public $timestamps = false;

    protected $fillable = [
        'nombre', 'apellido', 'correo', 'teléfono', 'fecha_registro', 'fecha_creacion', 'frecha_modificacion', 'usuario_creacion', 'usuario_modificacion'
    ];
}
