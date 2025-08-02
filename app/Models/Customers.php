<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Customers extends Model
{
    use HasFactory;

    protected $fillable = [
        "customer_names",
        "customer_address",
        "customer_phone",
    ];

    public function sales_orders(){
        return $this->hasMany(sales_orders::class);
    }
}
