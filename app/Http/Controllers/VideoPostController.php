<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVideoPostRequest;
use App\Http\Resources\CommentResource;
use App\Http\Resources\VideoPostResource;
use App\Models\VideoPost;

class VideoPostController extends Controller
{
    public function store(StoreVideoPostRequest $request)
    {
        $video = VideoPost::create($request->validated());

        return new VideoPostResource($video);
    }

    public function show(VideoPost $video)
    {
        $comments = $video->comments()
            ->whereNull('parent_id')
            ->with('replies')
            ->orderBy('created_at')
            ->cursorPaginate(10);

        return response()->json([
            'video' => new VideoPostResource($video),
            'comments' => CommentResource::collection($comments),
            'cursor' => $comments->nextCursor()?->encode(),
        ]);
    }
}
