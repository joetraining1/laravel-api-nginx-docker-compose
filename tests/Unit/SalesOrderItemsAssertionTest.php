<?php

use Illuminate\Support\Str;
use App\Models\Sales;
use App\Models\Customers;
use App\Models\SalesOrders;
use App\Models\Products;

test('sales order item can be stored', function(){
    $order = SalesOrders::select('id')->inRandomOrder()->get();
    $product = Products::select('id')->inRandomOrder()->get();

    $newItems = [
        "quantities" => rand(1, 255),
        "order_id" => $order[0]->id,
        "product_id" => $product[0]->id
    ];

    $response = $this->postJson('/api/v1/sales/orders/items/add', $newItems);
    $response->assertStatus(201);

});

test('order items missing order', function(){
    $order = rand(400000, 500000);
    $product = Products::select('id')->inRandomOrder()->get();

    $newOrder = [
        "quantities" => rand(1, 255),
        "order_id" => $order,
        "product_id" => $product[0]->id
    ];

    $response = $this->postJson('/api/v1/sales/orders/items/add', $newOrder);
    $response->assertStatus(400);
});

test('order items missing products', function(){
    $order = SalesOrders::select('id')->inRandomOrder()->get();
    $product = rand(400000, 500000);

    $newOrder = [
        "quantities" => rand(1, 255),
        "order_id" => $order[0]->id,
        "product_id" => $product
    ];

    $response = $this->postJson('/api/v1/sales/orders/items/add', $newOrder);
    $response->assertStatus(400);

});

test('order items missing both order and product', function(){

    $newOrder = [
        "quantities" => rand(1, 255),
        "order_id" => rand(400000, 500000),
        "product_id" => rand(400000, 500000)
    ];

    $response = $this->postJson('/api/v1/sales/orders/items/add', $newOrder);
    $response->assertStatus(400);

});
