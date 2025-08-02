<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Sales extends Model
{
    use HasFactory;

    protected $fillable = [
        "user_id",
        "area_id",
    ];

    public function sales_orders(){
        return $this->hasMany(SalesOrders::class);
    }
    public function sales_targets(){
        return $this->hasMany(SalesTargets::class);
    }

    public function users(){
        return $this->belongsTo(Users::class);
    }
    public function sales_areas(){
        return $this->belongsTo(SalesAreas::class);
    }
}
