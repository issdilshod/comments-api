<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNewsRequest;
use App\Http\Resources\CommentResource;
use App\Http\Resources\NewsResource;
use App\Models\News;

class NewsController extends Controller
{
    public function store(StoreNewsRequest $request)
    {
        $news = News::create($request->validated());

        return new NewsResource($news);
    }

    public function show(News $news)
    {
        $comments = $news->comments()
            ->whereNull('parent_id')
            ->with('replies')
            ->orderBy('created_at')
            ->cursorPaginate(10);

        return response()->json([
            'news' => new NewsResource($news),
            'comments' => CommentResource::collection($comments),
            'cursor' => $comments->nextCursor()?->encode(),
        ]);
    }
}
