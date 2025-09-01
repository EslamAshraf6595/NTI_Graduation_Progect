<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Post;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
    public function definition()
    {
        return [
            'content' => $this->faker->sentence(),
            'user_id' => User::factory(), // default, overridden in seeder
            'post_id' => Post::factory(), // default, overridden in seeder
        ];
    }
}
