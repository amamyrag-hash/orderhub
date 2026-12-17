<?php

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;

test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

uses(RefreshDatabase::class);

it('returns 201 for register customer', function () {
    $response = $this->postJson('api/register', [
        'name' => 'hossein',
        'email' => 'hossein@gmail.com',
        'password' => '33292187219',
        'password_confirmation' => '33292187219',
        'role' => 'admin',
    ]);

    $response->assertStatus(201);
});

it('returns 422 for again email register', function () {
    $customer = Customer::factory()->create([
        'email' => 'hossein@gmail.com',
    ]);

    $reponse = $this->postJson('api/register', [
        'name' => 'hossein',
        'email' => $customer->email,
        'password' => '782y7yedeow',
    ]);

    $reponse->assertStatus(422);
});
