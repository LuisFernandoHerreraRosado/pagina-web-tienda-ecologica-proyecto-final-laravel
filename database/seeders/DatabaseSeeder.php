<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Reseña;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $cat1 = Categoria::create([
            'nombre_categoria' => 'Botellas Reutilizables',
            'descripción' => 'Botellas de materiales sostenibles para hidratación diaria.',
            'fecha_creacion' => Carbon::now(),
            'frecha_modificacion' => Carbon::now(),
            'usuario_creacion' => 'admin',
            'usuario_modificacion' => 'admin'
        ]);

        $cat2 = Categoria::create([
            'nombre_categoria' => 'Bolsas Reciclables',
            'descripción' => 'Bolsas de tela y materiales reciclados para compras.',
            'fecha_creacion' => Carbon::now(),
            'frecha_modificacion' => Carbon::now(),
            'usuario_creacion' => 'admin',
            'usuario_modificacion' => 'admin'
        ]);

        $cat3 = Categoria::create([
            'nombre_categoria' => 'Utensilios Sostenibles',
            'descripción' => 'Utensilios para el hogar hechos de madera, bambú o materiales reciclados.',
            'fecha_creacion' => Carbon::now(),
            'frecha_modificacion' => Carbon::now(),
            'usuario_creacion' => 'admin',
            'usuario_modificacion' => 'admin'
        ]);

        $p1 = Producto::create([
            'id_categoria' => $cat1->id_categoria,
            'nombre_producto' => 'Botella de Bambú Personalizada',
            'descripción' => 'Botella de acero inoxidable con recubrimiento de bambú natural. Mantiene frío 24h y calor 12h.',
            'precio' => 45.00,
            'stock' => 50,
            'material' => 'Bambú / Acero',
            'imagen' => 'https://images.unsplash.com/photo-1602143394807-a23475a7b716?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
            'estado' => 'activo',
            'oferta' => false,
            'fecha_creacion' => Carbon::now(),
            'frecha_modificacion' => Carbon::now(),
            'usuario_creacion' => 'admin',
            'usuario_modificacion' => 'admin'
        ]);

        $p2 = Producto::create([
            'id_categoria' => $cat2->id_categoria,
            'nombre_producto' => 'Bolsa de Algodón Orgánico',
            'descripción' => 'Bolsa espaciosa de algodón 100% orgánico, ideal para compras de mercado.',
            'precio' => 15.00,
            'stock' => 100,
            'material' => 'Algodón Orgánico',
            'imagen' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
            'estado' => 'activo',
            'oferta' => true,
            'precio_oferta' => 12.00,
            'fecha_inicio_oferta' => Carbon::now(),
            'fecha_fin_oferta' => Carbon::now()->addMonth(),
            'fecha_creacion' => Carbon::now(),
            'frecha_modificacion' => Carbon::now(),
            'usuario_creacion' => 'admin',
            'usuario_modificacion' => 'admin'
        ]);

        $p3 = Producto::create([
            'id_categoria' => $cat3->id_categoria,
            'nombre_producto' => 'Set de Cubiertos de Madera',
            'descripción' => 'Set completo de cuchara, tenedor y cuchillo de madera tratada, incluye estuche de tela.',
            'precio' => 25.00,
            'stock' => 30,
            'material' => 'Madera / Tela',
            'imagen' => 'https://images.unsplash.com/photo-1584346133934-a3afd2a33c4c?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
            'estado' => 'activo',
            'oferta' => false,
            'fecha_creacion' => Carbon::now(),
            'frecha_modificacion' => Carbon::now(),
            'usuario_creacion' => 'admin',
            'usuario_modificacion' => 'admin'
        ]);

        $p4 = Producto::create([
            'id_categoria' => $cat1->id_categoria,
            'nombre_producto' => 'Botella de Vidrio Templado',
            'descripción' => 'Botella de vidrio resistente a impactos con funda de silicona protectora.',
            'precio' => 35.00,
            'stock' => 20,
            'material' => 'Vidrio / Silicona',
            'imagen' => 'https://images.unsplash.com/photo-1544003387-421831c5040d?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
            'estado' => 'activo',
            'oferta' => false,
            'fecha_creacion' => Carbon::now(),
            'frecha_modificacion' => Carbon::now(),
            'usuario_creacion' => 'admin',
            'usuario_modificacion' => 'admin'
        ]);

        Reseña::create([
            'id_producto' => $p1->id_producto,
            'nombre_cliente' => 'Maria Lopez',
            'calificacion' => 5,
            'comentario' => 'Excelente producto, el bambú se siente muy suave y mantiene mi agua helada por horas.',
            'fecha_creacion' => Carbon::now(),
            'frecha_modificacion' => Carbon::now(),
            'usuario_creacion' => 'admin',
            'usuario_modificacion' => 'admin'
        ]);

        Reseña::create([
            'id_producto' => $p1->id_producto,
            'nombre_cliente' => 'Carlos Ruiz',
            'calificacion' => 4,
            'comentario' => 'Muy bonita, pero un poco pesada. Igual la recomiendo.',
            'fecha_creacion' => Carbon::now(),
            'frecha_modificacion' => Carbon::now(),
            'usuario_creacion' => 'admin',
            'usuario_modificacion' => 'admin'
        ]);
    }
}
