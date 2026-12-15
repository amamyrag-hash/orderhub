<?php

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Console\Migrations\RefreshCommand;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

uses(RefreshDatabase::class);

it('places an order and decreasses stock' , function(){
    $customer = Customer::factory()->create();

    Sanctum::actingAs($customer);

    $category = Category::factory()->create();

    $product =  Product::factory()->outOfStock()->create();

    $response= $this->postJson('api/orders',[
        'items'=>[
            ['product_id'=>$product->id, 'quantity'=>3]
        ]
    ]);

    $response->assertStatus(201);

    expect(Order::count())->toBe(1);
    expect($product->fresh()->stock)->toBe(7);
});

it('does not place on order when stock is insufficient' , function(){
    $customer = Customer::factory()->create();

    Sanctum::actingAs($customer);

    $category = Category::factory()->create();

    $product=Product::factory()->outOfStock()->create();

    $response= $this->postJson('api/orders' , [
        'items'=>[
            ['product_id'=>$product->id , 'quantity'=>11]
        ]
    ]);

    $response->assertStatus(422);

    expect(Order::count())->toBe(0);
    expect($product->refresh()->stock)->tobe(10);
});

it('rolls back everything when an error happens mid-order' , function(){
    $customer = Customer::factory()->create();
  
    Sanctum::actingAs($customer);

    $category = Category::factory()->create();

    $product = Product::factory()->outOfStock()->create();

    Order::creating(function(){ // هر جا خواست سفارش ساخته شه
        throw new InvalidArgumentException('simulated failure');
    });

    $response= $this->postJson('api/orders',[
        'items'=>[
            ['product_id'=>$product->id , 'quantity'=>4]
        ]
    ]);

    $response->assertStatus(500);

    expect(Order::count())->toBe(0);

    expect($product->fresh()->stock)->toBe(10);
});