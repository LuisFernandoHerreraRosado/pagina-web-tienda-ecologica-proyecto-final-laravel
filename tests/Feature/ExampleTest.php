<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        // Seed the database so the homepage has products to display
        $this->seed();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('ECOCREATIONS');
    }
}
