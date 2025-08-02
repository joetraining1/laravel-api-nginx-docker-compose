<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use App\Models\UserRoles;
use App\Enums\UsersEnum;
use App\Enums\UserRolesEnum;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Users>
 */
class UsersFactory extends Factory
{
    protected static ?string $password;


    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $roles = UserRoles::pluck('id');

        return [
            "user_names" => fake()->name(),
            "user_phone" => fake()->phoneNumber(),
            "user_password" => static::$password ??= Hash::make('user_password'),
            "is_active" => fake()->randomElement(UsersEnum::cases()),
            "role_id" => UserRoles::where('role_names', '=', UserRolesEnum::Sales)
        ];
    }

}
