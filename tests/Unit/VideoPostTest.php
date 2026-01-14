<?php

namespace Tests\Unit;

use App\Models\Comment;
use App\Models\VideoPost;
use PHPUnit\Framework\TestCase;

class VideoPostTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_video_post_can_have_comments(): void
    {
        $video = VideoPost::factory()->create();

        $comment = Comment::factory()->create([
            'commentable_id' => $video->id,
            'commentable_type' => VideoPost::class,
        ]);

        $this->assertCount(1, $video->comments);
    }
}
