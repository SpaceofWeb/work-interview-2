<?php

namespace Database\Seeders;

use App\Models\Comment;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Comment::factory(5)->create();

        // Seed a few times to create multilevel comments
        for ($i = 0; $i < 10; $i++) {
            Comment::factory()->multilevel()->create();
        }
    }
}
