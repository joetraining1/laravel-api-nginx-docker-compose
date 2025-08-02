<?php

use Illuminate\Support\Str;
use App\Models\Sales;
use App\Models\Customers;

test('sales order can be created', function(){
    $customer = Customers::select('id')->inRandomOrder()->get();
    $sales = Sales::select('id')->inRandomOrder()->get();

    $newOrder = [
        "customer_id" => $customer[0]->id,
        "sales_id" => $sales[0]->id
    ];

    $response = $this->postJson('/api/v1/sales/orders/add', $newOrder);
    $response->assertStatus(201);
});

test('sales order missing customer', function(){
    $customer = 555555;
    $sales = Sales::select('id')->inRandomOrder()->get();

    $newOrder = [
        "customer_id" => $customer,
        "sales_id" => $sales[0]->id
    ];

    $response = $this->postJson('/api/v1/sales/orders/add', $newOrder);
    $response->assertStatus(400);

});

test('sales order missing sales', function(){
    $customer = Customers::select('id')->inRandomOrder()->get();
    $sales = 555555;

    $newOrder = [
        "customer_id" => $customer[0]->id,
        "sales_id" => $sales
    ];

    $response = $this->postJson('/api/v1/sales/orders/add', $newOrder);
    $response->assertStatus(400);

});

test('sales order missing both sales and customer', function(){
    $customer = 555555;
    $sales = 555555;

    $newOrder = [
        "customer_id" => $customer,
        "sales_id" => $sales
    ];

    $response = $this->postJson('/api/v1/sales/orders/add', $newOrder);
    $response->assertStatus(400);

});