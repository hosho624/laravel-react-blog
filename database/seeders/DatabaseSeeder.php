<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Tags first
        $this->call(TagSeeder::class);

        // === Create Specific Users ===
        $specificUsers = [
            [
                'name' => 'user001',
                'email' => 'user001@example.com',
                'password' => Hash::make('user001'),
            ],
            [
                'name' => 'user002',
                'email' => 'user002@example.com',
                'password' => Hash::make('user002'),
            ],
            [
                'name' => 'user003',
                'email' => 'user003@example.com',
                'password' => Hash::make('user003'),
            ],
        ];

        foreach ($specificUsers as $userData) {
            User::factory()->create($userData);
        }

        // === Create Random Users ===
        $randomUsers = User::factory(5)->create();

        // === Create Posts ===
        $allUsers = User::all();
        $specificUserCollection = User::whereIn('name', ['user001', 'user002', 'user003'])->get();

        // Create more posts for specific users
        foreach ($specificUserCollection as $user) {
            Post::factory(15)->create(['user_id' => $user->id]);
        }

        // Create posts for random users
        foreach ($randomUsers as $user) {
            Post::factory(5)->create(['user_id' => $user->id]);
        }

        // === Create Comments ===
        $allPosts = Post::all();
        foreach ($allPosts as $post) {
            // Create 3 comments for each post from random users
            $commenters = $allUsers->random(3);
            foreach ($commenters as $commenter) {
                Comment::factory()->create([
                    'post_id' => $post->id,
                    'user_id' => $commenter->id,
                ]);
            }
        }
    }
}