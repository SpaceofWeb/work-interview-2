<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->string('message', 512);

            // commentable_type can't be comment
            // it always links to parent entity (news, post)
            $table->morphs('commentable');

            // id of parent comment. Null if root comment
            $table->bigInteger('parent_comment_id')->nullable()->default(null);

            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->timestamps();

            $table->index(['commentable_id', 'commentable_type']);
            $table->index(['parent_comment_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
