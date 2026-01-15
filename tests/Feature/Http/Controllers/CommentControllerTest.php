<?php

use App\Models\Comment;
use App\Models\News;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('can store new comment to video', function () {
    $user = User::factory()->create();
    $video = Video::factory()->create();

    $response = $this->postJson('/api/comments', [
        'message' => fake()->paragraph(),
        'commentable_id' => $video->id,
        'commentable_type' => $video->getMorphClass(),
        'parent_comment_id' => null,
        'user_id' => $user->id,
    ]);

    $response
        ->assertCreated()
        ->assertValid()
        ->assertJsonStructure([
            'data' => [
                'id', 'message', 'commentable_id', 'commentable_type', 'parent_comment_id', 'user_id', 'created_at', 'updated_at',
            ],
        ]);
});

it('can store new comment to news', function () {
    $user = User::factory()->create();
    $news = News::factory()->create();

    $response = $this->postJson('/api/comments', [
        'message' => fake()->paragraph(),
        'commentable_id' => $news->id,
        'commentable_type' => $news->getMorphClass(),
        'parent_comment_id' => null,
        'user_id' => $user->id,
    ]);

    $response
        ->assertCreated()
        ->assertValid()
        ->assertJsonStructure([
            'data' => [
                'id', 'message', 'commentable_id', 'commentable_type', 'parent_comment_id', 'user_id', 'created_at', 'updated_at',
            ],
        ]);
});

it('validation works for commentable type', function () {
    $user = User::factory()->create();

    $response = $this->postJson('/api/comments', [
        'message' => fake()->paragraph(),
        'commentable_id' => 1,
        'commentable_type' => 'asd',
        'parent_comment_id' => null,
        'user_id' => $user->id,
    ]);

    $response
        ->assertUnprocessable()
        ->assertInvalid([
            'commentable_type',
        ]);
});

it('validation works for commentable id', function () {
    $user = User::factory()->create();
    $video = Video::factory()->create();

    $response = $this->postJson('/api/comments', [
        'message' => fake()->paragraph(),
        'commentable_id' => 999,
        'commentable_type' => $video->getMorphClass(),
        'parent_comment_id' => null,
        'user_id' => $user->id,
    ]);

    $response
        ->assertUnprocessable()
        ->assertInvalid([
            'commentable_id',
        ]);
});

it('can store new nested comment to video', function () {
    $user = User::factory()->create();
    $video = Video::factory()->create();

    $comment = Comment::factory()->create([
        'message' => fake()->paragraph(),
        'commentable_id' => $video->id,
        'commentable_type' => $video->getMorphClass(),
        'parent_comment_id' => null,
        'user_id' => $user->id,
    ]);

    $response = $this->postJson('/api/comments', [
        'message' => fake()->paragraph(),
        'commentable_id' => $video->id,
        'commentable_type' => $video->getMorphClass(),
        'parent_comment_id' => $comment->id,
        'user_id' => $user->id,
    ]);

    $response
        ->assertCreated()
        ->assertValid()
        ->assertJsonStructure([
            'data' => [
                'id', 'message', 'commentable_id', 'commentable_type', 'parent_comment_id', 'user_id', 'created_at', 'updated_at',
            ],
        ])
        ->assertJsonFragment(['parent_comment_id' => $comment->id]);
});

it('can store new nested comment to news', function () {
    $user = User::factory()->create();
    $news = News::factory()->create();

    $comment = Comment::factory()->create([
        'message' => fake()->paragraph(),
        'commentable_id' => $news->id,
        'commentable_type' => $news->getMorphClass(),
        'parent_comment_id' => null,
        'user_id' => $user->id,
    ]);

    $response = $this->postJson('/api/comments', [
        'message' => fake()->paragraph(),
        'commentable_id' => $news->id,
        'commentable_type' => $news->getMorphClass(),
        'parent_comment_id' => $comment->id,
        'user_id' => $user->id,
    ]);

    $response
        ->assertCreated()
        ->assertValid()
        ->assertJsonStructure([
            'data' => [
                'id', 'message', 'commentable_id', 'commentable_type', 'parent_comment_id', 'user_id', 'created_at', 'updated_at',
            ],
        ])
        ->assertJsonFragment(['parent_comment_id' => $comment->id]);
});

it('validation works for parent comment id', function () {
    $user = User::factory()->create();
    $video = Video::factory()->create();

    $response = $this->postJson('/api/comments', [
        'message' => fake()->paragraph(),
        'commentable_id' => 999,
        'commentable_type' => $video->getMorphClass(),
        'parent_comment_id' => null,
        'user_id' => $user->id,
    ]);

    $response
        ->assertUnprocessable()
        ->assertInvalid([
            'commentable_id',
        ]);
});
