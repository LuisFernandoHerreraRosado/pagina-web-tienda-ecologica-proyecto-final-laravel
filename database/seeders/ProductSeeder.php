<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Limpiar tablas para evitar duplicados
        DB::statement('DELETE FROM productos');
        DB::statement('DELETE FROM categorias');

        // Insertar categorías
        DB::table('categorias')->insert([
            ['id_categoria' => 1, 'nombre' => 'Decoración', 'descripcion' => 'Artículos para embellecer tu hogar.'],
            ['id_categoria' => 2, 'nombre' => 'Accesorios', 'descripcion' => 'Complementos sostenibles para tu outfit.'],
            ['id_categoria' => 3, 'nombre' => 'Oficina', 'descripcion' => 'Todo lo que necesitas para un espacio de trabajo eco-amigable.'],
        ]);

        // Insertar 15 productos
        DB::table('productos')->insert([
            // Decoración
            ['nombre' => 'Maceta de Cerámica Artesanal', 'descripcion' => 'Maceta pintada a mano con motivos naturales.', 'precio' => 45.00, 'stock' => 20, 'imagen_url' => 'https://images.unsplash.com/photo-1596516109370-29001ec8ec36?q=80&w=1000&auto=format&fit=crop', 'id_categoria' => 1],
            ['nombre' => 'Lámpara de Bambú', 'descripcion' => 'Lámpara de pie hecha con bambú sostenible.', 'precio' => 120.00, 'stock' => 10, 'imagen_url' => 'https://images.unsplash.com/photo-1542728928-1413d1894ed1?q=80&w=1000&auto=format&fit=crop', 'id_categoria' => 1],
            ['nombre' => 'Espejo con Marco de Mimbre', 'descripcion' => 'Espejo redondo decorativo para salas.', 'precio' => 85.00, 'stock' => 15, 'imagen_url' => 'https://images.unsplash.com/photo-1618220179428-22790b461013?q=80&w=1000&auto=format&fit=crop', 'id_categoria' => 1],
            ['nombre' => 'Cojín de Algodón Orgánico', 'descripcion' => 'Cojín suave y ecológico para tu sofá.', 'precio' => 35.00, 'stock' => 50, 'imagen_url' => 'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?q=80&w=1000&auto=format&fit=crop', 'id_categoria' => 1],
            ['nombre' => 'Cuadro Botánico', 'descripcion' => 'Lámina enmarcada con ilustraciones de plantas.', 'precio' => 55.00, 'stock' => 30, 'imagen_url' => 'https://images.unsplash.com/photo-1582555172866-f73bb12a2ab3?q=80&w=1000&auto=format&fit=crop', 'id_categoria' => 1],

            // Accesorios
            ['nombre' => 'Bolso de Yute', 'descripcion' => 'Bolso resistente y espacioso para el diario.', 'precio' => 40.00, 'stock' => 25, 'imagen_url' => 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?q=80&w=1000&auto=format&fit=crop', 'id_categoria' => 2],
            ['nombre' => 'Collar de Madera Reciclada', 'descripcion' => 'Accesorio único hecho a mano.', 'precio' => 25.00, 'stock' => 15, 'imagen_url' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?q=80&w=1000&auto=format&fit=crop', 'id_categoria' => 2],
            ['nombre' => 'Sombrero de Paja', 'descripcion' => 'Sombrero elegante para protegerse del sol.', 'precio' => 30.00, 'stock' => 20, 'imagen_url' => 'https://images.unsplash.com/photo-1514327605112-b887c0e61c0a?q=80&w=1000&auto=format&fit=crop', 'id_categoria' => 2],
            ['nombre' => 'Cartera de Corcho', 'descripcion' => 'Cartera vegana y duradera.', 'precio' => 50.00, 'stock' => 12, 'imagen_url' => 'https://images.unsplash.com/photo-1627123424574-724758594e93?q=80&w=1000&auto=format&fit=crop', 'id_categoria' => 2],
            ['nombre' => 'Pulsera de Piedra Natural', 'descripcion' => 'Pulsera ajustable con piedras semi-preciosas.', 'precio' => 20.00, 'stock' => 40, 'imagen_url' => 'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?q=80&w=1000&auto=format&fit=crop', 'id_categoria' => 2],

            // Oficina
            ['nombre' => 'Libreta de Papel Reciclado', 'descripcion' => 'Cuaderno A5 con hojas de alta calidad.', 'precio' => 15.00, 'stock' => 100, 'imagen_url' => 'https://images.unsplash.com/photo-1531346878377-a5be20888e57?q=80&w=1000&auto=format&fit=crop', 'id_categoria' => 3],
            ['nombre' => 'Organizador de Escritorio de Madera', 'descripcion' => 'Mantén tus herramientas de trabajo en orden.', 'precio' => 45.00, 'stock' => 18, 'imagen_url' => 'https://images.unsplash.com/photo-1591123120675-6f7f1aae0e5b?q=80&w=1000&auto=format&fit=crop', 'id_categoria' => 3],
            ['nombre' => 'Portalápices de Concreto', 'descripcion' => 'Diseño minimalista para tu oficina.', 'precio' => 18.00, 'stock' => 30, 'imagen_url' => 'https://images.unsplash.com/photo-1513001900722-370f803f498d?q=80&w=1000&auto=format&fit=crop', 'id_categoria' => 3],
            ['nombre' => 'Alfombrilla de Corcho', 'descripcion' => 'Alfombrilla para ratón suave y natural.', 'precio' => 22.00, 'stock' => 35, 'imagen_url' => 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?q=80&w=1000&auto=format&fit=crop', 'id_categoria' => 3],
            ['nombre' => 'Lámpara de Escritorio Vintage', 'descripcion' => 'Lámpara metálica con bombilla LED cálida.', 'precio' => 65.00, 'stock' => 8, 'imagen_url' => 'https://images.unsplash.com/photo-1534073828943-f801091bb18c?q=80&w=1000&auto=format&fit=crop', 'id_categoria' => 3],
        ]);
    }
}
