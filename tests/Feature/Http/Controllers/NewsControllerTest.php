<?php

use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns paginated list of news', function () {
    News::factory()->count(15)->create();

    $response = $this->getJson('/api/news');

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

it('returns one entity of news with comments', function () {
    $news = News::factory()->create();

    $response = $this->getJson('/api/news/'.$news->id);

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

it('returns 404 for missing news', function () {
    $this->getJson('/api/news/999')->assertNotFound();
});

it('can store new entity', function () {
    $response = $this->postJson('/api/news', [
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
    $response = $this->postJson('/api/news', [
        'title' => 'Test title, too long title too long title too long title too long title too long title',
    ]);

    $response
        ->assertUnprocessable()
        ->assertInvalid([
            'title', 'description',
        ]);
});
