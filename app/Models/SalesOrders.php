<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalesOrders extends Model
{
    use HasFactory;

    protected $fillable = [
        "reference_number",
        "sales_id",
        "customer_id",
    ];

    public function sales_order_items(){
        return $this->hasMany(Sales_Order_Items::class);
    }

    public function sales(){
        return $this->belongsTo(Sales::class);
    }
    public function customers(){
        return $this->belongsTo(Customers::class);
    }
}
