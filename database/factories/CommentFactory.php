<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\News;
use App\Models\User;
use App\Models\Video;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Create morphed comments for existing News, Videos and Comments or create new ones.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $commentableTypes = [
            News::class,
            Video::class,
        ];

        $commentableType = fake()->randomElement($commentableTypes);
        $commentable = $commentableType::inRandomOrder()->first();

        if (! $commentable) {
            $commentable = $commentableType::factory()->create();
        }

        $user = User::select('id')->first();

        return [
            'message' => fake()->paragraph(),
            'commentable_id' => $commentable->id,
            'commentable_type' => $commentable->getMorphClass(),
            'parent_comment_id' => null,
            'user_id' => $user->id,
        ];
    }

    public function multilevel(): CommentFactory|Factory
    {
        $parentComment = Comment::inRandomOrder()->first();

        return $this->state([
            'commentable_id' => $parentComment->commentable_id,
            'commentable_type' => $parentComment->commentable_type,
            'parent_comment_id' => $parentComment->id,
        ]);
    }
}
