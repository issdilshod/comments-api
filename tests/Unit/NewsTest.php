<?php

namespace Tests\Unit;

use App\Models\Comment;
use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\TestCase;

class NewsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic unit test example.
     */
    public function test_news_can_have_comments(): void
    {
        $news = News::factory()->create();

        $comment = Comment::factory()->create([
            'commentable_id' => $news->id,
            'commentable_type' => News::class,
        ]);

        $this->assertCount(1, $news->comments);
        $this->assertTrue($news->comments->first()->is($comment));
    }
}
