<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(array $overrides = []): Product
    {
        return Product::create(array_merge([
            'name'        => 'Produit test',
            'description' => 'Description',
            'price'       => 100,
            'quantity'    => 5,
        ], $overrides));
    }

    public function test_index_returns_paginated_products(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            $this->makeProduct(['name' => "Produit $i"]);
        }

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('meta.total', 12)
            ->assertJsonStructure(['data', 'links', 'meta']);
    }

    public function test_index_filters_by_name(): void
    {
        $this->makeProduct(['name' => 'Lenovo Laptop']);
        $this->makeProduct(['name' => 'Souris']);

        $this->getJson('/api/products?name=Lenovo')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Lenovo Laptop');
    }

    public function test_index_filters_by_price_range(): void
    {
        $this->makeProduct(['name' => 'A', 'price' => 50]);
        $this->makeProduct(['name' => 'B', 'price' => 150]);
        $this->makeProduct(['name' => 'C', 'price' => 500]);

        $this->getJson('/api/products?price_min=100&price_max=200')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'B');
    }

    public function test_index_sorts_by_price(): void
    {
        $this->makeProduct(['name' => 'A', 'price' => 30]);
        $this->makeProduct(['name' => 'B', 'price' => 10]);
        $this->makeProduct(['name' => 'C', 'price' => 20]);

        $this->getJson('/api/products?sort=price&direction=asc')
            ->assertOk()
            ->assertJsonPath('data.0.price', '10.00')
            ->assertJsonPath('data.2.price', '30.00');
    }

    public function test_index_ignores_unauthorized_sort_column(): void
    {
        $this->makeProduct();

        $this->getJson('/api/products?sort=password')->assertOk();
    }

    public function test_store_creates_a_product(): void
    {
        $category = Category::create(['name' => 'Informatique']);

        $this->postJson('/api/products', [
            'name'        => 'Ordinateur portable Lenovo',
            'description' => 'Intel Core i7',
            'price'       => 8500,
            'quantity'    => 10,
            'category_id' => $category->id,
        ])
            ->assertCreated()
            ->assertJsonPath('data.name', 'Ordinateur portable Lenovo')
            ->assertJsonPath('data.price', '8500.00');

        $this->assertDatabaseHas('products', ['name' => 'Ordinateur portable Lenovo']);
    }

    public function test_store_validates_input(): void
    {
        $this->postJson('/api/products', [
            'name'     => '',
            'price'    => -100,
            'quantity' => -5,
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'price', 'quantity']);
    }

    public function test_store_rejects_unknown_category(): void
    {
        $this->postJson('/api/products', [
            'name'        => 'Test',
            'price'       => 10,
            'quantity'    => 1,
            'category_id' => 9999,
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['category_id']);
    }

    public function test_show_returns_a_product(): void
    {
        $product = $this->makeProduct(['name' => 'Clavier']);

        $this->getJson("/api/products/{$product->id}")
            ->assertOk()
            ->assertJsonPath('data.name', 'Clavier');
    }

    public function test_show_returns_404_when_missing(): void
    {
        $this->getJson('/api/products/9999')->assertNotFound();
    }

    public function test_patch_updates_only_given_fields(): void
    {
        $product = $this->makeProduct(['name' => 'Écran', 'price' => 1000, 'quantity' => 5]);

        $this->patchJson("/api/products/{$product->id}", [
            'price'    => 7900,
            'quantity' => 15,
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Écran')
            ->assertJsonPath('data.price', '7900.00')
            ->assertJsonPath('data.quantity', 15);
    }

    public function test_destroy_deletes_a_product(): void
    {
        $product = $this->makeProduct();

        $this->deleteJson("/api/products/{$product->id}")->assertNoContent();

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
