<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reseña extends Model
{
    protected $table = 'reseñas';
    protected $primaryKey = 'id_reseña';
    public $timestamps = false;

    protected $fillable = [
        'id_producto', 'id_cliente', 'nombre_cliente', 'calificacion', 'comentario', 'fecha_creacion', 'frecha_modificacion', 'usuario_creacion', 'usuario_modificacion'
    ];
}
