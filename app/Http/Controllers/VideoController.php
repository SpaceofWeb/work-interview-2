<?php

namespace App\Http\Controllers;

use App\Enums\RelationMorphNames;
use App\Http\Requests\StoreVideoRequest;
use App\Http\Resources\VideoResource;
use App\Models\Comment;
use App\Models\Video;
use Illuminate\Support\Facades\DB;

class VideoController extends Controller
{
    public function index()
    {
        return VideoResource::collection(Video::paginate(10));
    }

    public function store(StoreVideoRequest $request)
    {
        $video = Video::create($request->validated());

        return VideoResource::make($video);
    }

    public function show(Video $video)
    {
        $rootComments = Comment::query()
            ->where('commentable_type', RelationMorphNames::VIDEO)
            ->where('commentable_id', $video->id)
            ->whereNull('parent_comment_id')
            ->orderBy('id')
            ->cursorPaginate(2);

        $rootIds = $rootComments->pluck('id');

        // No comments
        if (empty($rootIds)) {
            return VideoResource::make($video);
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

        // Build comments tree
        $byParent = [];
        $byId = [];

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

        $video->comments = [
            'data' => $tree,
            'path' => $rootComments->url($rootComments->cursor()),
            'per_page' => $rootComments->perPage(),
            'next_cursor' => $rootComments->nextCursor(),
            'next_page_url' => $rootComments->nextPageUrl(),
            'prev_cursor' => $rootComments->previousCursor(),
            'prev_page_url' => $rootComments->previousPageUrl(),
        ];

        return VideoResource::make($video);
    }
}
