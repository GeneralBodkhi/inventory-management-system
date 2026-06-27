<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'password' => Hash::make('password'), 
            'role' => $this->faker->randomElement(UserRole::cases()),
            'branch_id' => Branch::factory(),
            'remember_token' => null,
        ];
    }
}