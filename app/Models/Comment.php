<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Comment extends Model
{
    /** @use HasFactory<\Database\Factories\CommentFactory> */
    use HasFactory;

    protected $table = 'comments';

    protected $fillable = [
        'message',
        'commentable_type',
        'commentable_id',
        'parent_comment_id',
        'user_id',
    ];

    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }

    public function oneLevelComments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function comments(): MorphMany
    {
        return $this->oneLevelComments()->with('comments');
    }
}
