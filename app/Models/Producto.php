<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';
    protected $primaryKey = 'id_producto';
    public $timestamps = false;

    protected $fillable = [
        'id_categoria', 'nombre_producto', 'descripción', 'precio', 'stock', 'material', 'imagen', 'estado', 'oferta', 'precio_oferta', 'fecha_inicio_oferta', 'fecha_fin_oferta', 'fecha_creacion', 'frecha_modificacion', 'usuario_creacion', 'usuario_modificacion'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }

    public function reseñas()
    {
        return $this->hasMany(Reseña::class, 'id_producto');
    }
}
