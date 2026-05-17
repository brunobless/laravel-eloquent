<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Post::create([
            'title' => 'Test Title 1',
            'content' => 'Test Content 1',
        ]);
        Post::create([
            'title' => 'Test Title 2',
            'content' => 'Test Content 2',
        ]);
        Post::create([
            'title' => 'Test Title 3',
            'content' => 'Test Content 3',
        ]);
        Post::create([
            'title' => 'Test Title 4',
            'content' => 'Test Content 4',
        ]);
    }
}
