<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class UserRoles extends Model
{
    use HasFactory;

    protected $fillable = [
        "role_name",
    ];

    public function users(){
        return $this->hasMany(Users::class);
    }
}
