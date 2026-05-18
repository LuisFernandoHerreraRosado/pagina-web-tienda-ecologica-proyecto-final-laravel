<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EcocreationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_works()
    {
        $this->artisan('db:seed');

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('ECOCREATIONS');
    }

    public function test_tienda_page_works()
    {
        $this->artisan('db:seed');

        $response = $this->get('/tienda');

        $response->assertStatus(200);
        $response->assertSee('Colecciones');
    }

    public function test_cart_functionality()
    {
        $this->artisan('db:seed');

        $response = $this->from('/tienda')->post('/carrito/agregar', [
            'id_producto' => 1,
            'cantidad' => 1
        ]);

        $response->assertRedirect('/tienda');

        $response = $this->get('/carrito');
        $response->assertStatus(200);
        $response->assertSee('Tu Carrito');
    }
}
