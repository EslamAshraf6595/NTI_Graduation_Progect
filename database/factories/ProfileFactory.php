<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class ProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'bio' => $this->faker->sentence(10),
            'user_id' => User::factory(), 
        ];
    }
}
