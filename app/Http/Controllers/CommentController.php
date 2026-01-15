<?php

namespace App\Http\Controllers;

use App\Enums\RelationMorphNames;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\News;
use App\Models\Video;

class CommentController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCommentRequest $request)
    {
        $data = $request->validated();

        // Check if parent comment belongs to the same entity, if present
        if ($data['parent_comment_id'] !== null
            && ! Comment::where('commentable_id', $data['commentable_id'])
                ->where('commentable_type', $data['commentable_type'])
                ->where('id', $data['parent_comment_id'])
                ->exists()
        ) {
            return response()->json([
                'message' => 'The selected parent comment id is invalid.',
                'errors' => [
                    'parent_comment_id' => [
                        'The selected parent comment id is invalid.',
                    ],
                ],
            ], 422);
        }

        if ($data['commentable_type'] === RelationMorphNames::NEWS->value) {
            // Check if relation exists
            if (! News::where('id', $data['commentable_id'])->exists()) {
                return response()->json([
                    'message' => 'The selected commentable id is invalid.',
                    'errors' => [
                        'commentable_id' => [
                            'The selected commentable id is invalid.',
                        ],
                    ],
                ], 422);
            }

            $comment = Comment::create($data);

        } else {
            // Check if relation exists
            if (! Video::where('id', $data['commentable_id'])->exists()) {
                return response()->json([
                    'message' => 'The selected commentable id is invalid.',
                    'errors' => [
                        'commentable_id' => [
                            'The selected commentable id is invalid.',
                        ],
                    ],
                ], 422);
            }

            $comment = Comment::create($data);
        }

        return CommentResource::make($comment);
    }

    /**
     * Display the specified resource.
     */
    public function show(Comment $comment)
    {
        return CommentResource::make($comment);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCommentRequest $request, Comment $comment)
    {
        $data = $request->validated();

        if ($data['message'] !== $comment->message) {
            $comment->message = $data['message'];
            $comment->save();
        }

        return CommentResource::make($comment);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        // Check if comment has child replies
        if (Comment::where('parent_comment_id', $comment->id)->exists()) {
            return response()->json([
                'message' => 'Can\'t delete comment with child replies.',
                'errors' => [
                    'id' => [
                        'Can\'t delete comment with child replies.',
                    ],
                ],
            ], 422);
        }

        return response()->json(null, 204);
    }
}
