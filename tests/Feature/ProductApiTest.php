<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_can_be_managed(): void
    {
        $created = $this->postJson('/api/products', [
            'name' => 'Demo Product',
            'description' => 'Created by test',
            'price' => 19.99,
            'stock' => 5,
            'is_active' => true,
        ]);

        $created->assertCreated()
            ->assertJsonPath('name', 'Demo Product')
            ->assertJsonPath('stock', 5);

        $productId = $created->json('id');

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Demo Product']);

        $this->getJson("/api/products/{$productId}")
            ->assertOk()
            ->assertJsonPath('id', $productId);

        $this->patchJson("/api/products/{$productId}", [
            'price' => 24.50,
            'stock' => 9,
        ])
            ->assertOk()
            ->assertJsonPath('price', '24.50')
            ->assertJsonPath('stock', 9);

        $this->deleteJson("/api/products/{$productId}")
            ->assertNoContent();

        $this->getJson("/api/products/{$productId}")
            ->assertNotFound();
    }
}
