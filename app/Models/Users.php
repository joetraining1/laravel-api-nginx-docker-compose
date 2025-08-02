<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Users extends Model
{
    use HasFactory;

    protected $fillable = [
        "user_names",
        "user_phone",
        "user_password",
        "is_active",
        "role_id",
    ];

    public function sales_orders(){
        return $this->hasMany(Sales::class);
    }

    public function user_roles(){
        return $this->belongsTo(UserRoles::class);
    }

    
}
