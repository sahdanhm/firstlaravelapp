<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call([UserSeeder::class, CategorySeeder::class]);
        Post::factory(100)->recycle([
            User::all(),
            Category::all()
            // User::factory(5)->create(),
            // Category::factory(5)->create()
        ])->create();
    }
}
