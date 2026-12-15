<?php

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

it('returns 401 for fals password' , function(){
    $customer = Customer::factory()->create([
        'password'=>1254645
    ]);

    $response = $this->postJson('api/login' ,[
        'email'=>$customer->email,
        'password'=>'wtdyfkgjbln'
    ]);

    $response->assertStatus(401);
});
