<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Products extends Model
{
    use HasFactory;

    protected $fillable = [
        "product_names",
        "production_price",
        "selling_price"
    ];

    public function sales_orders(){
        return $this->hasMany(sales_orders::class);
    }
}
