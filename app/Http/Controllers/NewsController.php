<?php

namespace App\Http\Controllers;

use App\Enums\RelationMorphNames;
use App\Http\Requests\StoreNewsRequest;
use App\Http\Resources\NewsResource;
use App\Models\Comment;
use App\Models\News;
use Illuminate\Support\Facades\DB;

class NewsController extends Controller
{
    public function index()
    {
        return NewsResource::collection(News::paginate(10));
    }

    public function store(StoreNewsRequest $request)
    {
        $news = News::create($request->validated());

        return NewsResource::make($news);
    }

    public function show(News $news)
    {
        $rootComments = Comment::query()
            ->where('commentable_type', RelationMorphNames::NEWS)
            ->where('commentable_id', $news->id)
            ->whereNull('parent_comment_id')
            ->orderBy('id')
            ->cursorPaginate(2);

        $rootIds = $rootComments->pluck('id');

        // No comments
        if (empty($rootIds)) {
            return NewsResource::make($news);
        }

        // build '?,?,?' string for mysql
        $s = implode(',', array_fill(0, count($rootIds), '?'));

        // get all comments recursively
        $comments = DB::select(
            "
                WITH RECURSIVE comment_tree AS (
                    SELECT *
                    FROM comments
                    WHERE id IN ({$s})

                    UNION ALL

                    SELECT c.*
                    FROM comments c
                    INNER JOIN comment_tree ct
                        ON c.parent_comment_id = ct.id
                )
                SELECT *
                FROM comment_tree
                ORDER BY id
            ",
            $rootIds->all()
        );

        $byParent = [];
        $byId = [];

        // Build comments tree
        foreach ($comments as $comment) {
            $comment->comments = [];
            $byId[$comment->id] = $comment;
            $byParent[$comment->parent_comment_id][] = $comment;
        }

        foreach ($byParent as $parentId => $replies) {
            if ($parentId !== null && isset($byId[$parentId])) {
                $byId[$parentId]->comments = $replies;
            }
        }

        $tree = $byParent[null] ?? [];

        $news->comments = [
            'data' => $tree,
            'path' => $rootComments->url($rootComments->cursor()),
            'per_page' => $rootComments->perPage(),
            'next_cursor' => $rootComments->nextCursor(),
            'next_page_url' => $rootComments->nextPageUrl(),
            'prev_cursor' => $rootComments->previousCursor(),
            'prev_page_url' => $rootComments->previousPageUrl(),
        ];

        return NewsResource::make($news);
    }
}
