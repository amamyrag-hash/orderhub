<?php

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

uses(RefreshDatabase::class);

it('returns 401 for product', function () {
    $response = $this->getJson('api/v1/products');

    $response->assertStatus(401);

    expect(Order::count())->toBe(0);
});

it('returns 200 for products with tokens', function () {
    $customer = Customer::factory()->create();

    Sanctum::actingAs($customer);

    $response = $this->getJson('api/v1/products');

    $response->assertStatus(200);
});

it('returns 404 when products dose not exist', function () {
    $customer = Customer::factory()->create();

    Sanctum::actingAs($customer);

    $response = $this->getJson('api/v1/products/99999');

    $response->assertStatus(404);
});
