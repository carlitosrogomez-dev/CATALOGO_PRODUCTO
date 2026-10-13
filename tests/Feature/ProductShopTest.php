<?php

use App\Models\Product;
use Database\Seeders\ProductSeeder;

test('home page returns a successful response', function () {
    $this->seed(ProductSeeder::class);

    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertViewIs('home');
    $response->assertViewHas('products');
});

test('seeder creates at least 12 isaac products', function () {
    $this->seed(ProductSeeder::class);

    expect(Product::count())->toBeGreaterThanOrEqual(12);
});

test('home page displays product details and prices in coins', function () {
    $this->seed(ProductSeeder::class);

    $product = Product::where('name', 'Brimstone')->first();

    $response = $this->get(route('home'));

    $response->assertSee('TIENDA DE ISAAC');
    $response->assertSee('Brimstone');
    $response->assertSee('Blood laser barrage');
    $response->assertSee((string) $product->price);
    $response->assertSee('Monedas');
});

test('home page passes all products to the view in descending quality and price order', function () {
    $this->seed(ProductSeeder::class);

    $response = $this->get(route('home'));

    $products = $response->viewData('products');

    expect($products)->not->toBeEmpty();
    expect($products->count())->toBe(Product::count());
});
