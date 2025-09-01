<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Profile;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Post;
use App\Models\Comment;

class BaseSeeder extends Seeder
{
    public function run()
    {
        // Create Users + Profiles
        User::factory(5)->create()->each(function ($user) {
            Profile::factory()->create([
                'user_id' => $user->id,
            ]);
        });

        // Categories
        $categories = ['Technology', 'Business', 'Lifestyle', 'Education', 'Sports'];
        foreach ($categories as $cat) {
            Category::create(['name' => $cat]);
        }

        // Tags
        $tags = ['Laravel', 'PHP', 'JavaScript', 'CSS', 'HTML', 'React'];
        foreach ($tags as $tag) {
            Tag::create(['name' => $tag]);
        }

        // Posts + Tags + Comments
        $tags = Tag::all();
        User::all()->each(function ($user) use ($tags) {
            Post::factory(3)
                ->create(['user_id' => $user->id])
                ->each(function ($post) use ($tags, $user) {   

                    // Attach random tags
                    $post->tags()->attach(
                        $tags->random(rand(1, 3))->pluck('id')->toArray()
                    );

                    // Add comments
                    Comment::factory(2)
                        ->state([
                            'post_id' => $post->id,
                            'user_id' => $user->id,
                        ])
                        ->create();
                });
        });
    }
}
