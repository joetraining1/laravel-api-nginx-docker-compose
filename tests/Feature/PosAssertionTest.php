<?php

use App\Models\Users;
use App\Models\Customers;
use App\Models\Sales;
use Carbon\Carbon;

test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('Pos Service able to get recent 3 years data of sales.', function(){
    $customer = Customers::select('customers.id')
                    ->addSelect('customers.customer_names')
                    ->inRandomOrder()->get();
    $sales = Sales::select('id')->inRandomOrder()->get();
    $users = Sales::find($sales[0]->id);

    $newCustomer = [
        "customer" => null,
        "sales" => null
    ];

    $response = $this->postJson('/api/v1/pos/recent-years', $newCustomer);
    $response->assertStatus(200);
    
    $data = (object)$response->json();
    $salesData = (object)$data->data;

    $this->assertObjectHasProperty('message', $salesData);
});

test('Recent 3 years with customer filter.', function(){
    $customer = Customers::select('customers.id')
                    ->addSelect('customers.customer_names')
                    ->inRandomOrder()->get();

    $newCustomer = [
        "customer" => $customer[0]->customer_names,
        "sales" => null
    ];

    $response = $this->postJson('/api/v1/pos/recent-years', $newCustomer);
    $response->assertStatus(200);
    
    $data = (object)$response->json();
    $salesData = (object)$data->data;

    $this->assertObjectHasProperty('message', $salesData);
});

test('Recent 3 years with sales filter.', function(){
    $sales = Sales::select()->inRandomOrder()->get();
    $users = Users::find($sales[0]->user_id);

    $newCustomer = [
        "customer" => null,
        "sales" => $users->user_names
    ];

    $response = $this->postJson('/api/v1/pos/recent-years', $newCustomer);
    $response->assertStatus(200);
    
    $data = (object)$response->json();
    $salesData = (object)$data->data;

    $this->assertObjectHasProperty('message', $salesData);
});

test('Recent 3 years with both customer and sales filter.', function(){
    $customer = Customers::select('customers.id')
                    ->addSelect('customers.customer_names')
                    ->inRandomOrder()->get();
    $sales = Sales::select()->inRandomOrder()->get();
    $users = Users::find($sales[0]->user_id);
    // print_r($users);

    $newCustomer = [
        "customer" => $customer[0]->customer_names,
        "sales" => $users->user_names
    ];

    $response = $this->postJson('/api/v1/pos/recent-years', $newCustomer);
    $response->assertStatus(200);
    
    $data = (object)$response->json();
    $salesData = (object)$data->data;

    $this->assertObjectHasProperty('message', $salesData);
});

test('Monthly Sales Report.', function(){
    $sales = Sales::select()->inRandomOrder()->get();
    $users = Users::find($sales[0]->user_id);

    $newCustomer = [
        // "sales" => $users->user_names,
        "sales" => null,
        "year" => null
    ];

    $response = $this->post('/api/v1/pos/monthly', $newCustomer);
    $response->assertStatus(200);
    
});

test('Monthly Sales Report with year filter.', function(){
    $sales = Sales::select()->inRandomOrder()->get();
    $users = Users::find($sales[0]->user_id);

    $cy = Carbon::now()->year;
    $year = rand($cy-5, $cy);

    $newCustomer = [
        "sales" => null,
        "year" => $year
    ];

    $response = $this->post('/api/v1/pos/monthly', $newCustomer);
    $response->assertStatus(200);

});

test('Monthly Sales Report with sales filter.', function(){
    $sales = Sales::select()->inRandomOrder()->get();
    $users = Users::find($sales[0]->user_id);

    $newCustomer = [
        "sales" => $users->user_names,
        "year" => null
    ];

    $response = $this->post('/api/v1/pos/monthly', $newCustomer);
    $response->assertStatus(200);

});

test('Monthly Sales Report with both year and sales filter.', function(){
    $sales = Sales::select()->inRandomOrder()->get();
    $users = Users::find($sales[0]->user_id);

    $cy = Carbon::now()->year;
    $year = rand($cy-5, $cy);

    $newCustomer = [
        "sales" => $users->user_names,
        "year" => $year
    ];

    $response = $this->post('/api/v1/pos/monthly', $newCustomer);
    $response->assertStatus(200);

});

test('convert string to date', function(){
    $date = 'March 2025';
    $dt = Carbon::now()->englishMonth;
    $cy = Carbon::now()->year;
    
    $day = rand(1,31);
    $month = rand(1,12);
    $year = rand($cy-5, $cy);
    $dates = $day.'-'.$month.'-'.$year;
    $cDt = Carbon::create($year, $month, $day);

    expect($cDt)->toBeInstanceOf(DateTime::class);
});

test('Sales Report by month.', function(){
    $cy = Carbon::now()->year;
    
    $day = rand(1,31);
    $month = rand(1,12);
    $year = rand($cy-5, $cy);
    $dates = $day.'-'.$month.'-'.$year;
    $cDt = Carbon::create($year, $month, $day);
    $bool = [null, true, false];

    $att = [
        "month" => $cDt->englishMonth.' '.$cDt->year,
        // "is_underperform" => $bool[rand(0,2)]
        "is_underperform" => null
    ];

    $response = $this->post('/api/v1/pos/current', $att);

    $response->assertStatus(200);

});

test('Sales underperform Report by month.', function(){
    $cy = Carbon::now()->year;
    
    $day = rand(1,31);
    $month = rand(1,12);
    $year = rand($cy-5, $cy);
    $dates = $day.'-'.$month.'-'.$year;
    $cDt = Carbon::create($year, $month, $day);
    $bool = [null, true, false];

    $att = [
        "month" => $cDt->englishMonth.' '.$cDt->year,
        "is_underperform" => true
    ];

    $response = $this->post('/api/v1/pos/current', $att);

    $response->assertStatus(200);

});

test('Sales achieving target Report by month.', function(){
    $cy = Carbon::now()->year;
    
    $day = rand(1,31);
    $month = rand(1,12);
    $year = rand($cy-5, $cy);
    $dates = $day.'-'.$month.'-'.$year;
    $cDt = Carbon::create($year, $month, $day);
    $bool = [null, true, false];

    $att = [
        "month" => $cDt->englishMonth.' '.$cDt->year,
        "is_underperform" => false
    ];

    $response = $this->post('/api/v1/pos/current', $att);

    $response->assertStatus(200);

});