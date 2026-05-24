<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id('id_categoria');
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('frecha_modificacion')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('productos', function (Blueprint $table) {
            $table->id('id_producto');
            $table->string('nombre');
            $table->text('descripcion');
            $table->decimal('precio', 10, 2);
            $table->integer('stock');
            $table->string('imagen_url')->nullable();
            $table->foreignId('id_categoria')->constrained('categorias', 'id_categoria');
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('frecha_modificacion')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('clientes', function (Blueprint $table) {
            $table->id('id_cliente');
            $table->string('nombre');
            $table->string('email')->unique();
            $table->string('telefono')->nullable();
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('frecha_modificacion')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('id_usuario');
            $table->string('username')->unique();
            $table->string('password');
            $table->foreignId('id_cliente')->nullable()->constrained('clientes', 'id_cliente');
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('frecha_modificacion')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('pedidos', function (Blueprint $table) {
            $table->id('id_pedido');
            $table->foreignId('id_cliente')->constrained('clientes', 'id_cliente');
            $table->decimal('total', 10, 2);
            $table->string('estado')->default('pendiente');
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('frecha_modificacion')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('detalle_pedido', function (Blueprint $table) {
            $table->id('id_detalle');
            $table->foreignId('id_pedido')->constrained('pedidos', 'id_pedido');
            $table->foreignId('id_producto')->constrained('productos', 'id_producto');
            $table->integer('cantidad');
            $table->decimal('precio_unitario', 10, 2);
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('frecha_modificacion')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('pagos', function (Blueprint $table) {
            $table->id('id_pago');
            $table->foreignId('id_pedido')->constrained('pedidos', 'id_pedido');
            $table->string('metodo_pago');
            $table->decimal('monto', 10, 2);
            $table->timestamp('fecha_pago')->useCurrent();
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('frecha_modificacion')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('reseñas', function (Blueprint $table) {
            $table->id('id_reseña');
            $table->foreignId('id_producto')->constrained('productos', 'id_producto');
            $table->foreignId('id_cliente')->constrained('clientes', 'id_cliente');
            $table->integer('calificacion');
            $table->text('comentario')->nullable();
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('frecha_modificacion')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reseñas');
        Schema::dropIfExists('pagos');
        Schema::dropIfExists('detalle_pedido');
        Schema::dropIfExists('pedidos');
        Schema::dropIfExists('usuarios');
        Schema::dropIfExists('clientes');
        Schema::dropIfExists('productos');
        Schema::dropIfExists('categorias');
    }
};
