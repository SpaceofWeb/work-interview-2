<?php

use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns paginated list of videos', function () {
    Video::factory()->count(15)->create();

    $response = $this->getJson('/api/videos');

    $response
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'title', 'description', 'created_at', 'updated_at'],
            ],
            'meta' => ['current_page', 'last_page'],
            'links' => ['first', 'last', 'next', 'prev'],
        ]);
});

it('returns one entity of videos with comments', function () {
    $video = Video::factory()->create();

    $response = $this->getJson('/api/videos/'.$video->id);

    $response
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                'id', 'title', 'description', 'created_at', 'updated_at', 'comments' => [
                    'data' => ['*' => ['id', 'message', 'user_id']],
                ],
            ],
        ]);
});

it('returns 404 for missing videos', function () {
    $this->getJson('/api/videos/999')->assertNotFound();
});

it('can store new entity', function () {
    $response = $this->postJson('/api/videos', [
        'title' => 'Test title',
        'description' => 'Description',
    ]);

    $response
        ->assertCreated()
        ->assertValid()
        ->assertJsonStructure([
            'data' => [
                'id', 'title', 'description', 'created_at', 'updated_at',
            ],
        ]);
});

it('validation works on store', function () {
    $response = $this->postJson('/api/videos', [
        'title' => 'Test title, too long title too long title too long title too long title too long title',
    ]);

    $response
        ->assertUnprocessable()
        ->assertInvalid([
            'title', 'description',
        ]);
});
