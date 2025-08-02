<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class SalesAreas extends Model
{
    use HasFactory;

    protected $fillable = [
        "area_names",
    ];

    public function sales_orders(){
        return $this->hasMany(Sales::class);
    }
}
