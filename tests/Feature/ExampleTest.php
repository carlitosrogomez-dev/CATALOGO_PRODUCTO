<?php

use Database\Seeders\ProductSeeder;

test('the application returns a successful response', function () {
    $this->seed(ProductSeeder::class);

    $response = $this->get('/');

    $response->assertStatus(200);
});
