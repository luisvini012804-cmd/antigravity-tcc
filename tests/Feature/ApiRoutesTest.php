<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ApiRoutesTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_api_status(): void
    {
        $response = $this->get('/api/status');
        $response->assertStatus(200)
                 ->assertJson(['status' => 'online']);
    }

    public function test_api_restaurantes(): void
    {
        $response = $this->get('/api/restaurantes');
        $response->assertStatus(200)
                 ->assertJsonCount(2);
    }

    public function test_api_restaurante_detalhes(): void
    {
        $response = $this->get('/api/restaurantes/1');
        $response->assertStatus(200)
                 ->assertJson(['id' => 1]);
    }

    public function test_api_cardapio(): void
    {
        $response = $this->get('/api/restaurantes/1/cardapio');
        $response->assertStatus(200)
                 ->assertJsonStructure(['restaurante_id', 'itens']);
    }
}
