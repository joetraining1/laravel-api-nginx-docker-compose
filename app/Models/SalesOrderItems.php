<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class SalesOrderItems extends Model
{
    use HasFactory;

    protected $fillable = [
        "quantities",
        "production_prices",
        "selling_prices",
        "order_id",
        "product_id",
    ];

    public function sales_orders(){
        return $this->belongsTo(SalesOrders::class);
    }
    public function products(){
        return $this->belongsTo(Products::class);
    }
}
