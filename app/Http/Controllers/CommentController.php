<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\News;
use App\Models\VideoPost;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request)
    {
        $map = [
            'news' => News::class,
            'video' => VideoPost::class,
            'comment' => Comment::class,
        ];

        $model = $map[$request->commentable_type]::findOrFail(
            $request->commentable_id
        );

        $comment = $model->comments()->create([
            'user_id' => auth()->id() ?? 1,
            'body' => $request->body,
            'parent_id' => $request->parent_id,
        ]);

        return new CommentResource($comment);
    }

    public function show(Comment $comment)
    {
        return new CommentResource(
            $comment->load('replies')
        );
    }

    public function update(UpdateCommentRequest $request, Comment $comment)
    {
        $comment->update($request->validated());

        return new CommentResource($comment);
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();
        return response()->noContent();
    }
}
