<?php

namespace Tests\Unit;

use App\Models\Comment;
use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic unit test example.
     */
    public function test_comment_can_have_replies(): void
    {
        $parent = Comment::factory()->create();

        $reply = Comment::factory()->create([
            'parent_id' => $parent->id,
        ]);

        $this->assertCount(1, $parent->replies);
        $this->assertTrue($parent->replies->first()->is($reply));
    }

    public function test_comment_knows_its_commentable(): void
    {
        $news = News::factory()->create();

        $comment = Comment::factory()->create([
            'commentable_id' => $news->id,
            'commentable_type' => News::class,
        ]);

        $this->assertInstanceOf(News::class, $comment->commentable);
    }

    public function test_comments_are_cursor_paginated(): void
    {
        $news = News::factory()->create();

        Comment::factory()
            ->count(15)
            ->create([
                'commentable_id' => $news->id,
                'commentable_type' => News::class,
            ]);

        $comments = $news->comments()
            ->orderBy('created_at')
            ->cursorPaginate(10);

        $this->assertCount(10, $comments);
        $this->assertNotNull($comments->nextCursor());
    }

}
