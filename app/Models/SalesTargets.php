<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class SalesTargets extends Model
{
    use HasFactory;

    protected $fillable = [
        "active_date",
        "amount",
        "sales_id",
    ];

    public function sales_orders(){
        return $this->belongsTo(Sales::class);
    }
}
