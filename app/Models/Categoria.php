<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorías';
    protected $primaryKey = 'id_categoria';
    public $timestamps = false; // Using custom timestamp fields

    protected $fillable = [
        'nombre_categoria', 'descripción', 'fecha_creacion', 'frecha_modificacion', 'usuario_creacion', 'usuario_modificacion'
    ];
}
