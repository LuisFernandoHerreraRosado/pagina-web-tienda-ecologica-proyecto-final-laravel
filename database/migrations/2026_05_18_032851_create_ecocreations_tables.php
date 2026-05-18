<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id('id_cliente');
            $table->string('nombre');
            $table->string('apellido');
            $table->string('correo');
            $table->string('teléfono');
            $table->datetime('fecha_registro');
            $table->datetime('fecha_creacion');
            $table->datetime('frecha_modificacion');
            $table->string('usuario_creacion');
            $table->string('usuario_modificacion');
        });

        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('id_usuario');
            $table->unsignedBigInteger('id_cliente');
            $table->string('usuario');
            $table->string('contraseña');
            $table->datetime('fecha_creacion');
            $table->datetime('frecha_modificacion');
            $table->string('usuario_creacion');
            $table->string('usuario_modificacion');

            $table->foreign('id_cliente')->references('id_cliente')->on('clientes');
        });

        Schema::create('categorías', function (Blueprint $table) {
            $table->id('id_categoria');
            $table->string('nombre_categoria');
            $table->text('descripción');
            $table->datetime('fecha_creacion');
            $table->datetime('frecha_modificacion');
            $table->string('usuario_creacion');
            $table->string('usuario_modificacion');
        });

        Schema::create('productos', function (Blueprint $table) {
            $table->id('id_producto');
            $table->unsignedBigInteger('id_categoria');
            $table->string('nombre_producto');
            $table->text('descripción');
            $table->decimal('precio', 10, 2);
            $table->integer('stock');
            $table->string('material');
            $table->string('imagen');
            $table->string('estado');
            $table->boolean('oferta')->default(false);
            $table->decimal('precio_oferta', 10, 2)->nullable();
            $table->datetime('fecha_inicio_oferta')->nullable();
            $table->datetime('fecha_fin_oferta')->nullable();
            $table->datetime('fecha_creacion');
            $table->datetime('frecha_modificacion');
            $table->string('usuario_creacion');
            $table->string('usuario_modificacion');

            $table->foreign('id_categoria')->references('id_categoria')->on('categorías');
        });

        Schema::create('pedidos', function (Blueprint $table) {
            $table->id('id_pedido');
            $table->unsignedBigInteger('id_cliente');
            $table->datetime('fecha_pedido');
            $table->decimal('total', 10, 2);
            $table->integer('cantidad_pedido');
            $table->string('método_pago');
            $table->string('empresa_transporte');
            $table->datetime('fecha_envio');
            $table->string('dirección_envio');
            $table->datetime('fecha_creacion');
            $table->datetime('frecha_modificacion');
            $table->string('usuario_creacion');
            $table->string('usuario_modificacion');

            $table->foreign('id_cliente')->references('id_cliente')->on('clientes');
        });

        Schema::create('detalle_pedido', function (Blueprint $table) {
            $table->id('id_detalle');
            $table->unsignedBigInteger('id_pedido');
            $table->unsignedBigInteger('id_producto');
            $table->integer('cantidad');
            $table->decimal('precio_unitario', 10, 2);
            $table->decimal('sub_total', 10, 2);
            $table->datetime('fecha_creacion');
            $table->datetime('frecha_modificacion');
            $table->string('usuario_creacion');
            $table->string('usuario_modificacion');

            $table->foreign('id_pedido')->references('id_pedido')->on('pedidos');
            $table->foreign('id_producto')->references('id_producto')->on('productos');
        });

        Schema::create('pagos', function (Blueprint $table) {
            $table->id('id_pago');
            $table->unsignedBigInteger('id_pedido');
            $table->datetime('fecha_pago');
            $table->decimal('monto', 10, 2);
            $table->string('tipo_pago');
            $table->string('estado_pago');
            $table->datetime('fecha_creacion');
            $table->datetime('frecha_modificacion');
            $table->string('usuario_creacion');
            $table->string('usuario_modificacion');

            $table->foreign('id_pedido')->references('id_pedido')->on('pedidos');
        });

        Schema::create('reseñas', function (Blueprint $table) {
            $table->id('id_reseña');
            $table->unsignedBigInteger('id_producto');
            $table->unsignedBigInteger('id_cliente')->nullable();
            $table->string('nombre_cliente');
            $table->integer('calificacion');
            $table->text('comentario');
            $table->datetime('fecha_creacion');
            $table->datetime('frecha_modificacion');
            $table->string('usuario_creacion');
            $table->string('usuario_modificacion');

            $table->foreign('id_producto')->references('id_producto')->on('productos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reseñas');
        Schema::dropIfExists('pagos');
        Schema::dropIfExists('detalle_pedido');
        Schema::dropIfExists('pedidos');
        Schema::dropIfExists('productos');
        Schema::dropIfExists('categorías');
        Schema::dropIfExists('usuarios');
        Schema::dropIfExists('clientes');
    }
};
