<?php

use App\Models\Customers;
use App\Models\Sales;


test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('api is connected', function(){
    $response = $this->get('/api/v1/welcome');

    $response->assertStatus(200);
    
    expect($response->json())->toMatchArray([
        'message' => 'api works.',
        'code' => 200
    ]);
});

test('customer can be created', function(){
    $newCustomer = [
        "customer_names" => fake()->name(),
        "customer_address" => fake()->address(),
        "customer_phone" => fake()->unique()->phoneNumber()
    ];

    $response = $this->postJson('/api/v1/customer/add', $newCustomer);
    $response->assertStatus(201);

});

test('customer phone number already registered', function(){
    $newCustomer = [
        "customer_names" => fake()->name(),
        "customer_address" => fake()->address(),
        "customer_phone" => fake()->unique()->phoneNumber()
    ];

    $response = $this->postJson('/api/v1/customer/add', $newCustomer);
    $response->assertStatus(201);

    $sameCustomer = $response->json();
    $object = (object)$sameCustomer;
    $cObject = (object)$object->data;

    $sameCustomer = [
        "customer_names" => $cObject->customer_names,
        "customer_address" => $cObject->customer_address,
        "customer_phone" => $cObject->customer_phone
    ];

    $phoneCheck = $this->post('/api/v1/customer/add', $sameCustomer);
    $phoneCheck->assertStatus(400);

});

test('customer fields cannot be empty', function(){
    $newCustomer = [];

    $response = $this->post('/api/v1/customer/add', $newCustomer);

    $response->assertStatus(302);
});

test('customer can be updated', function(){
    $newCustomer = [
        "customer_names" => fake()->name(),
        "customer_address" => fake()->address(),
        "customer_phone" => fake()->unique()->phoneNumber()
    ];

    $latest = Customers::latest('id')->get();

    $response = $this->putJson('/api/v1/customer/update/'.$latest[0]->id, $newCustomer);
    $response->assertStatus(200);
});

test('customer id is not found.', function(){
    $newCustomer = [];
    $id = 55555;
    
    $response = $this->putJson('/api/v1/customer/update/'.$id, $newCustomer);
    $response->assertStatus(400);
});